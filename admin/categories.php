<?php
session_start();
include '../config.php';

// Check if user is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Initialize variables
$success_message = '';
$error_message = '';
$edit_category = null;

// Create categories table if it doesn't exist
try {
    $pdo->exec("CREATE TABLE IF NOT EXISTS categories (
        id INT PRIMARY KEY AUTO_INCREMENT,
        name VARCHAR(255) NOT NULL,
        description TEXT,
        icon VARCHAR(100),
        status ENUM('active','inactive') DEFAULT 'active',
        store_count INT DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    
    // Add status column if it doesn't exist
    try {
        $pdo->exec("ALTER TABLE categories ADD COLUMN status ENUM('active','inactive') DEFAULT 'active'");
    } catch(PDOException $e) {
        // Column already exists
    }
    
    // Add sample categories if table is empty
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM categories");
    $count = $stmt->fetch()['count'];
    
    if ($count == 0) {
        $sample_categories = [
            ['Fashion', 'Clothing, shoes, and accessories', 'fas fa-tshirt'],
            ['Electronics', 'Technology and gadgets', 'fas fa-mobile-alt'],
            ['Food & Dining', 'Restaurants and cafes', 'fas fa-utensils'],
            ['Beauty & Health', 'Cosmetics and wellness', 'fas fa-heart'],
            ['Home & Living', 'Furniture and decoration', 'fas fa-home'],
            ['Sports & Recreation', 'Sports equipment and activities', 'fas fa-dumbbell']
        ];
        
        $stmt = $pdo->prepare("INSERT INTO categories (name, description, icon) VALUES (?, ?, ?)");
        foreach ($sample_categories as $category) {
            $stmt->execute($category);
        }
    }
} catch(PDOException $e) {
    // Continue anyway
}

// Debug: Log form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    error_log("Categories Form Submitted: " . print_r($_POST, true));
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add':
                // Validate input
                if (empty(trim($_POST['name']))) {
                    $error_message = "Category name cannot be empty!";
                } else {
                    try {
                        // Check for duplicate names
                        $checkStmt = $pdo->prepare("SELECT COUNT(*) FROM categories WHERE name = ?");
                        $checkStmt->execute([trim($_POST['name'])]);
                        
                        if ($checkStmt->fetchColumn() > 0) {
                            $error_message = "A category with this name already exists!";
                        } else {
                            $stmt = $pdo->prepare("INSERT INTO categories (name, description, icon, status) VALUES (?, ?, ?, ?)");
                            $result = $stmt->execute([
                                trim($_POST['name']),
                                trim($_POST['description']),
                                trim($_POST['icon']),
                                $_POST['status'] ?? 'active'
                            ]);
                            
                            // Debug: Check if insert actually worked
                            $insertId = $pdo->lastInsertId();
                            error_log("Category INSERT result: " . ($result ? 'SUCCESS' : 'FAILED') . ", Insert ID: " . $insertId);
                            
                            if ($result && $insertId > 0) {
                                $success_message = "Category added successfully! (ID: $insertId)";
                            } else {
                                $error_message = "Category insert failed - no ID returned";
                            }
                        }
                    } catch(PDOException $e) {
                        $error_message = "Error adding category: " . $e->getMessage();
                    }
                }
                break;
                
            case 'edit':
                // Validate input
                if (empty(trim($_POST['name']))) {
                    $error_message = "Category name cannot be empty!";
                } else {
                    try {
                        // Check for duplicate names (excluding current category)
                        $checkStmt = $pdo->prepare("SELECT COUNT(*) FROM categories WHERE name = ? AND id != ?");
                        $checkStmt->execute([trim($_POST['name']), $_POST['id']]);
                        
                        if ($checkStmt->fetchColumn() > 0) {
                            $error_message = "A category with this name already exists!";
                        } else {
                            $stmt = $pdo->prepare("UPDATE categories SET name=?, description=?, icon=?, status=? WHERE id=?");
                            $stmt->execute([
                                trim($_POST['name']),
                                trim($_POST['description']),
                                trim($_POST['icon']),
                                $_POST['status'] ?? 'active',
                                $_POST['id']
                            ]);
                            $success_message = "Category updated successfully!";
                        }
                    } catch(PDOException $e) {
                        $error_message = "Error updating category: " . $e->getMessage();
                    }
                }
                break;
                
            case 'delete':
                try {
                    $stmt = $pdo->prepare("DELETE FROM categories WHERE id=?");
                    $stmt->execute([$_POST['id']]);
                    $success_message = "Category deleted successfully!";
                } catch(PDOException $e) {
                    $error_message = "Error deleting category: " . $e->getMessage();
                }
                break;
        }
    }
}

// Handle edit request
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
        $stmt->execute([$_GET['edit']]);
        $edit_category = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch(PDOException $e) {
        $error_message = "Category not found.";
    }
}

// Get categories with calculated store counts
$categories = [];
try {
    // Get categories with calculated store counts (without updating table)
    $stmt = $pdo->query("
        SELECT c.*, 
        COALESCE((SELECT COUNT(*) FROM stores WHERE stores.category = c.name), 0) as store_count
        FROM categories c 
        ORDER BY c.name
    ");
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    // If the above query fails, try a simpler one
    try {
        $stmt = $pdo->query("SELECT * FROM categories ORDER BY name");
        $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Add store_count manually
        foreach ($categories as &$category) {
            try {
                $countStmt = $pdo->prepare("SELECT COUNT(*) FROM stores WHERE category = ?");
                $countStmt->execute([$category['name']]);
                $category['store_count'] = $countStmt->fetchColumn();
            } catch(PDOException $e2) {
                $category['store_count'] = 0;
            }
        }
    } catch(PDOException $e2) {
        $categories = [];
        error_log("Categories retrieval failed: " . $e2->getMessage());
    }
}

// Get statistics
$total_categories = count($categories);
$total_stores = 0;
foreach ($categories as $category) {
    $total_stores += $category['store_count'];
}

$page_title = "Manage Categories";
include 'includes/admin_header.php';
?>

        <div class="mb-8">
            <h1 class="text-3xl font-bold text-white mb-2">Categories Management</h1>
            <p class="text-white opacity-80">Manage store categories and classifications</p>
        </div>

        <!-- Success/Error Messages -->
        <?php if ($success_message): ?>
            <div class="mb-6 bg-green-500 bg-opacity-20 border border-green-500 text-green-100 px-4 py-3 rounded-lg">
                <?php echo htmlspecialchars($success_message); ?>
            </div>
        <?php endif; ?>
        
        <?php if ($error_message): ?>
            <div class="mb-6 bg-red-500 bg-opacity-20 border border-red-500 text-red-100 px-4 py-3 rounded-lg">
                <?php echo htmlspecialchars($error_message); ?>
            </div>
        <?php endif; ?>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="glass-effect rounded-xl p-6 text-center">
                <i class="fas fa-tags text-blue-400 text-3xl mb-3"></i>
                <h3 class="text-2xl font-bold text-white"><?php echo $total_categories; ?></h3>
                <p class="text-white opacity-70">Total Categories</p>
            </div>
            <div class="glass-effect rounded-xl p-6 text-center">
                <i class="fas fa-store text-green-400 text-3xl mb-3"></i>
                <h3 class="text-2xl font-bold text-white"><?php echo $total_stores; ?></h3>
                <p class="text-white opacity-70">Total Stores</p>
            </div>
            <div class="glass-effect rounded-xl p-6 text-center">
                <i class="fas fa-chart-line text-yellow-400 text-3xl mb-3"></i>
                <h3 class="text-2xl font-bold text-white"><?php echo $total_categories > 0 ? number_format($total_stores / $total_categories, 1) : '0'; ?></h3>
                <p class="text-white opacity-70">Avg Stores per Category</p>
            </div>
        </div>

        <!-- Add/Edit Category Form -->
        <div class="glass-effect rounded-2xl p-6 mb-8">
            <h3 class="text-xl font-bold text-white mb-6">
                <?php echo $edit_category ? 'Edit Category' : 'Add New Category'; ?>
            </h3>
            
            <form method="POST" class="space-y-4">
                <input type="hidden" name="action" value="<?php echo $edit_category ? 'edit' : 'add'; ?>">
                <?php if ($edit_category): ?>
                    <input type="hidden" name="id" value="<?php echo $edit_category['id']; ?>">
                <?php endif; ?>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-white text-sm font-medium mb-2">Category Name *</label>
                        <input type="text" name="name" required 
                               value="<?php echo $edit_category ? htmlspecialchars($edit_category['name']) : ''; ?>"
                               class="w-full px-4 py-3 bg-white bg-opacity-10 border border-white border-opacity-20 rounded-lg text-white placeholder-white placeholder-opacity-60 focus:outline-none focus:border-yellow-400"
                               placeholder="Enter category name">
                    </div>
                    
                    <div>
                        <label class="block text-white text-sm font-medium mb-2">Icon Class *</label>
                        <input type="text" name="icon" required 
                               value="<?php echo $edit_category ? htmlspecialchars($edit_category['icon']) : ''; ?>"
                               class="w-full px-4 py-3 bg-white bg-opacity-10 border border-white border-opacity-20 rounded-lg text-white placeholder-white placeholder-opacity-60 focus:outline-none focus:border-yellow-400"
                               placeholder="e.g., fas fa-tshirt">
                    </div>
                </div>
                
                <div>
                    <label class="block text-white text-sm font-medium mb-2">Description</label>
                    <textarea name="description" rows="3"
                              class="w-full px-4 py-3 bg-white bg-opacity-10 border border-white border-opacity-20 rounded-lg text-white placeholder-white placeholder-opacity-60 focus:outline-none focus:border-yellow-400"
                              placeholder="Enter category description"><?php echo $edit_category ? htmlspecialchars($edit_category['description']) : ''; ?></textarea>
                </div>

                <div>
                    <label class="block text-white text-sm font-medium mb-2">Status</label>
                    <select name="status" class="w-full px-4 py-3 bg-white bg-opacity-10 border border-white border-opacity-20 rounded-lg text-white focus:outline-none focus:border-yellow-400">
                        <option value="active" <?php echo ($edit_category && $edit_category['status'] === 'active') ? 'selected' : ''; ?>>Active</option>
                        <option value="inactive" <?php echo ($edit_category && $edit_category['status'] === 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                    </select>
                </div>
                
                <div class="flex gap-4">
                    <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-black font-semibold py-3 px-6 rounded-lg transition">
                        <i class="fas fa-save mr-2"></i><?php echo $edit_category ? 'Update Category' : 'Add Category'; ?>
                    </button>
                    <?php if ($edit_category): ?>
                        <a href="categories.php" class="bg-gray-500 hover:bg-gray-600 text-white font-semibold py-3 px-6 rounded-lg transition">
                            <i class="fas fa-times mr-2"></i>Cancel
                        </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- Categories List -->
        <div class="glass-effect rounded-2xl p-6">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-bold text-white">Store Categories</h3>
                <p class="text-white opacity-70 text-sm"><?php echo count($categories); ?> categories found</p>
            </div>
            
            <?php if (empty($categories)): ?>
                <div class="text-center py-12">
                    <i class="fas fa-tags text-white opacity-30 text-6xl mb-4"></i>
                    <p class="text-white opacity-70">No categories found. Add your first category above.</p>
                </div>
            <?php else: ?>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <?php foreach ($categories as $category): ?>
                        <div class="bg-white bg-opacity-10 rounded-lg p-6 hover:bg-opacity-20 transition">
                            <div class="text-center mb-4">
                                <i class="<?php echo htmlspecialchars($category['icon']); ?> text-yellow-400 text-3xl mb-3"></i>
                                <h4 class="text-white font-semibold text-lg mb-2"><?php echo htmlspecialchars($category['name']); ?></h4>
                                <p class="text-white opacity-70 text-sm mb-3"><?php echo htmlspecialchars($category['description']); ?></p>
                                <span class="bg-yellow-500 bg-opacity-20 text-yellow-200 px-3 py-1 rounded-full text-xs">
                                    <?php echo $category['store_count']; ?> stores
                                </span>
                            </div>
                            
                            <div class="flex gap-2 mt-4">
                                <a href="?edit=<?php echo $category['id']; ?>" 
                                   class="flex-1 bg-blue-500 bg-opacity-20 hover:bg-opacity-30 text-blue-200 text-center py-2 px-3 rounded-lg transition text-sm">
                                    <i class="fas fa-edit mr-1"></i>Edit
                                </a>
                                <form method="POST" class="flex-1" onsubmit="return confirm('Are you sure you want to delete this category?')">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?php echo $category['id']; ?>">
                                    <button type="submit" class="w-full bg-red-500 bg-opacity-20 hover:bg-opacity-30 text-red-200 py-2 px-3 rounded-lg transition text-sm">
                                        <i class="fas fa-trash mr-1"></i>Delete
                                    </button>
                                </form>
                            </div>
                            
                            <div class="mt-3 text-xs text-white opacity-50 text-center">
                                Created: <?php echo date('M j, Y', strtotime($category['created_at'])); ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Icon Reference -->
        <div class="glass-effect rounded-2xl p-6 mt-8">
            <h3 class="text-xl font-bold text-white mb-4">Icon Reference</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4 text-sm">
                <div class="text-center p-2">
                    <i class="fas fa-tshirt text-yellow-400 text-2xl mb-2"></i>
                    <p class="text-white opacity-70">fas fa-tshirt</p>
                </div>
                <div class="text-center p-2">
                    <i class="fas fa-mobile-alt text-yellow-400 text-2xl mb-2"></i>
                    <p class="text-white opacity-70">fas fa-mobile-alt</p>
                </div>
                <div class="text-center p-2">
                    <i class="fas fa-utensils text-yellow-400 text-2xl mb-2"></i>
                    <p class="text-white opacity-70">fas fa-utensils</p>
                </div>
                <div class="text-center p-2">
                    <i class="fas fa-heart text-yellow-400 text-2xl mb-2"></i>
                    <p class="text-white opacity-70">fas fa-heart</p>
                </div>
                <div class="text-center p-2">
                    <i class="fas fa-home text-yellow-400 text-2xl mb-2"></i>
                    <p class="text-white opacity-70">fas fa-home</p>
                </div>
                <div class="text-center p-2">
                    <i class="fas fa-dumbbell text-yellow-400 text-2xl mb-2"></i>
                    <p class="text-white opacity-70">fas fa-dumbbell</p>
                </div>
                <div class="text-center p-2">
                    <i class="fas fa-book text-yellow-400 text-2xl mb-2"></i>
                    <p class="text-white opacity-70">fas fa-book</p>
                </div>
                <div class="text-center p-2">
                    <i class="fas fa-gamepad text-yellow-400 text-2xl mb-2"></i>
                    <p class="text-white opacity-70">fas fa-gamepad</p>
                </div>
                <div class="text-center p-2">
                    <i class="fas fa-gem text-yellow-400 text-2xl mb-2"></i>
                    <p class="text-white opacity-70">fas fa-gem</p>
                </div>
                <div class="text-center p-2">
                    <i class="fas fa-car text-yellow-400 text-2xl mb-2"></i>
                    <p class="text-white opacity-70">fas fa-car</p>
                </div>
                <div class="text-center p-2">
                    <i class="fas fa-baby text-yellow-400 text-2xl mb-2"></i>
                    <p class="text-white opacity-70">fas fa-baby</p>
                </div>
                <div class="text-center p-2">
                    <i class="fas fa-paw text-yellow-400 text-2xl mb-2"></i>
                    <p class="text-white opacity-70">fas fa-paw</p>
                </div>
            </div>
        </div>
    </div>

<?php include 'includes/admin_footer.php'; ?>