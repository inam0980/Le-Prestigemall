<?php
session_start();
include '../config.php';

// Check if user is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Create offers table if it doesn't exist
try {
    $pdo->exec("CREATE TABLE IF NOT EXISTS offers (
        id INT PRIMARY KEY AUTO_INCREMENT,
        title VARCHAR(255) NOT NULL,
        description TEXT,
        discount_percentage INT,
        valid_from DATE,
        valid_until DATE,
        store_name VARCHAR(255),
        image_url VARCHAR(500),
        status ENUM('active', 'inactive') DEFAULT 'active',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
} catch(PDOException $e) {
    // Table creation failed - continue anyway
}

// Comprehensive database migration for offers table
try {
    // Get current table structure
    $stmt = $pdo->query("SHOW COLUMNS FROM offers");
    $existing_columns = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $existing_columns[] = $row['Field'];
    }
    
    // Define required columns with their specifications
    $required_columns = [
        'id' => 'INT PRIMARY KEY AUTO_INCREMENT',
        'title' => 'VARCHAR(255) NOT NULL',
        'description' => 'TEXT',
        'discount_percentage' => 'INT',
        'valid_from' => 'DATE',
        'valid_until' => 'DATE',
        'store_name' => 'VARCHAR(255)',
        'image_url' => 'VARCHAR(500)',
        'status' => "ENUM('active', 'inactive') DEFAULT 'active'",
        'created_at' => 'TIMESTAMP DEFAULT CURRENT_TIMESTAMP'
    ];
    
    // Add missing columns
    foreach ($required_columns as $column => $definition) {
        if (!in_array($column, $existing_columns)) {
            $pdo->exec("ALTER TABLE offers ADD COLUMN $column $definition");
        }
    }
    
    // Handle old 'image' column rename if it exists and 'image_url' doesn't
    if (in_array('image', $existing_columns) && !in_array('image_url', $existing_columns)) {
        $pdo->exec("ALTER TABLE offers CHANGE COLUMN image image_url VARCHAR(500)");
    }

    // Force add missing columns for diagnostic result
    $force_columns = [
        'discount_percentage' => 'INT',
        'valid_from' => 'DATE',
        'valid_until' => 'DATE',
        'store_name' => 'VARCHAR(255)'
    ];
    foreach ($force_columns as $col => $def) {
        try {
            $stmt = $pdo->query("SHOW COLUMNS FROM offers LIKE '$col'");
            if ($stmt->rowCount() == 0) {
                $pdo->exec("ALTER TABLE offers ADD COLUMN $col $def");
            }
        } catch (PDOException $e) {
            // Ignore errors
        }
    }
    
} catch(PDOException $e) {
    // Migration failed - continue anyway
}

// Create upload directory if it doesn't exist
$upload_dir = '../uploads/offers/';
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}

// Handle offer operations
$message = '';
$error = '';

// Add new offer
if ($_POST && isset($_POST['action']) && $_POST['action'] === 'add') {
    try {
        $image_url = '';
        
        // Handle image upload
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            $file_type = $_FILES['image']['type'];
            
            if (in_array($file_type, $allowed_types)) {
                $file_extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                $unique_filename = 'offer_' . uniqid() . '.' . $file_extension;
                $upload_path = $upload_dir . $unique_filename;
                
                if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                    $image_url = 'uploads/offers/' . $unique_filename;
                } else {
                    $error = 'Failed to upload image. Please try again.';
                }
            } else {
                $error = 'Invalid image type. Please upload JPEG, PNG, GIF, or WebP images only.';
            }
        }
        
        if (!$error) {
            $stmt = $pdo->prepare("INSERT INTO offers (title, description, discount_percentage, valid_from, valid_until, store_name, image_url, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                $_POST['title'],
                $_POST['description'],
                $_POST['discount_percentage'],
                $_POST['valid_from'],
                $_POST['valid_until'],
                $_POST['store_name'],
                $image_url,
                $_POST['status']
            ]);
            $message = 'Offer added successfully!';
        }
    } catch(PDOException $e) {
        $error = 'Error adding offer: ' . $e->getMessage();
    }
}

// Edit offer
if ($_POST && isset($_POST['action']) && $_POST['action'] === 'edit') {
    try {
        $image_url = $_POST['existing_image'] ?? '';
        
        // Handle new image upload
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            $file_type = $_FILES['image']['type'];
            
            if (in_array($file_type, $allowed_types)) {
                // Delete old image if exists
                if (!empty($_POST['existing_image']) && file_exists('../' . $_POST['existing_image'])) {
                    unlink('../' . $_POST['existing_image']);
                }
                
                $file_extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                $unique_filename = 'offer_' . uniqid() . '.' . $file_extension;
                $upload_path = $upload_dir . $unique_filename;
                
                if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                    $image_url = 'uploads/offers/' . $unique_filename;
                } else {
                    $error = 'Failed to upload new image. Keeping existing image.';
                }
            } else {
                $error = 'Invalid image type. Please upload JPEG, PNG, GIF, or WebP images only.';
            }
        }
        
        if (!$error) {
            $stmt = $pdo->prepare("UPDATE offers SET title=?, description=?, discount_percentage=?, valid_from=?, valid_until=?, store_name=?, image_url=?, status=? WHERE id=?");
            $stmt->execute([
                $_POST['title'],
                $_POST['description'],
                $_POST['discount_percentage'],
                $_POST['valid_from'],
                $_POST['valid_until'],
                $_POST['store_name'],
                $image_url,
                $_POST['status'],
                $_POST['id']
            ]);
            $message = 'Offer updated successfully!';
        }
    } catch(PDOException $e) {
        $error = 'Error updating offer: ' . $e->getMessage();
    }
}

// Delete offer
if (isset($_GET['delete'])) {
    try {
        // Get offer details before deletion to remove image file
        $stmt = $pdo->prepare("SELECT image_url FROM offers WHERE id = ?");
        $stmt->execute([$_GET['delete']]);
        $offer = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Delete the offer
        $stmt = $pdo->prepare("DELETE FROM offers WHERE id = ?");
        $stmt->execute([$_GET['delete']]);
        
        // Remove image file if exists
        if ($offer && !empty($offer['image_url']) && file_exists('../' . $offer['image_url'])) {
            unlink('../' . $offer['image_url']);
        }
        
        $message = 'Offer deleted successfully!';
    } catch(PDOException $e) {
        $error = 'Error deleting offer: ' . $e->getMessage();
    }
}

// Add sample data if table is empty
try {
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM offers");
    $count = $stmt->fetch()['count'];
    
    if ($count == 0) {
        // Insert sample offers
        $sample_offers = [
            ['Summer Sale Extravaganza', 'Massive discounts on summer collection! Limited time offer.', 50, '2025-10-01', '2025-10-31', 'Luxury Fashion Boutique', '', 'active'],
            ['Tech Week Special', 'Latest gadgets at unbeatable prices during our tech week.', 30, '2025-10-15', '2025-10-30', 'Apple Premium Store', '', 'active'],
            ['Dine & Save', 'Enjoy authentic Lebanese cuisine with special family packages.', 25, '2025-10-10', '2025-11-10', 'Al Nakheel Lebanese Restaurant', '', 'active'],
            ['Beauty Bonanza', 'Premium cosmetics and skincare products at amazing discounts.', 40, '2025-10-05', '2025-10-25', 'Sephora Beauty', '', 'active'],
            ['Home Makeover Deal', 'Transform your living space with our exclusive furniture offers.', 35, '2025-10-01', '2025-11-15', 'Home Center', '', 'active']
        ];
        
        $stmt = $pdo->prepare("INSERT INTO offers (title, description, discount_percentage, valid_from, valid_until, store_name, image_url, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        foreach ($sample_offers as $offer) {
            $stmt->execute($offer);
        }
    }
} catch(PDOException $e) {
    // Sample data insertion failed - continue anyway
}

// Get offers
$offers = [];
try {
    $stmt = $pdo->query("SELECT * FROM offers ORDER BY created_at DESC");
    $offers = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    $error = 'Error fetching offers: ' . $e->getMessage();
}

// Get offer for editing
$edit_offer = null;
if (isset($_GET['edit'])) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM offers WHERE id = ?");
        $stmt->execute([$_GET['edit']]);
        $edit_offer = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch(PDOException $e) {
        $error = 'Error fetching offer: ' . $e->getMessage();
    }
}

$page_title = "Manage Offers";
include 'includes/admin_header.php';
?>
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-white mb-2">Offers & Promotions</h1>
            <p class="text-white opacity-80">Manage store offers and promotional campaigns</p>
        </div>

        <!-- Messages -->
        <?php if ($message): ?>
        <div class="bg-green-500 bg-opacity-20 border border-green-400 text-green-200 px-4 py-3 rounded-lg mb-6">
            <i class="fas fa-check-circle mr-2"></i><?php echo $message; ?>
        </div>
        <?php endif; ?>

        <?php if ($error): ?>
        <div class="bg-red-500 bg-opacity-20 border border-red-400 text-red-200 px-4 py-3 rounded-lg mb-6">
            <i class="fas fa-exclamation-circle mr-2"></i><?php echo $error; ?>
        </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Offer Form -->
            <div class="glass-effect rounded-2xl p-6">
                <h3 class="text-xl font-bold text-white mb-6">
                    <?php echo $edit_offer ? 'Edit Offer' : 'Add New Offer'; ?>
                </h3>
                
                <form method="POST" enctype="multipart/form-data" class="space-y-4">
                    <input type="hidden" name="action" value="<?php echo $edit_offer ? 'edit' : 'add'; ?>">
                    <?php if ($edit_offer): ?>
                        <input type="hidden" name="id" value="<?php echo $edit_offer['id']; ?>">
                        <input type="hidden" name="existing_image" value="<?php echo $edit_offer['image_url'] ?? ''; ?>">
                    <?php endif; ?>

                    <div>
                        <label class="block text-white text-sm font-semibold mb-2">Offer Title</label>
                        <input type="text" name="title" required
                               value="<?php echo $edit_offer['title'] ?? ''; ?>"
                               class="w-full px-4 py-3 rounded-lg bg-white bg-opacity-20 text-white placeholder-gray-300 border border-white border-opacity-30 focus:outline-none focus:border-yellow-400"
                               placeholder="e.g., Summer Sale 50% Off">
                    </div>

                    <div>
                        <label class="block text-white text-sm font-semibold mb-2">Description</label>
                        <textarea name="description" rows="3" required
                                  class="w-full px-4 py-3 rounded-lg bg-white bg-opacity-20 text-white placeholder-gray-300 border border-white border-opacity-30 focus:outline-none focus:border-yellow-400"
                                  placeholder="Describe the offer details..."><?php echo $edit_offer['description'] ?? ''; ?></textarea>
                    </div>

                    <div>
                        <label class="block text-white text-sm font-semibold mb-2">Offer Image</label>
                        <?php if ($edit_offer && !empty($edit_offer['image_url'])): ?>
                            <div class="mb-3">
                                <img src="../<?php echo htmlspecialchars($edit_offer['image_url']); ?>" 
                                     alt="Current image" 
                                     class="w-32 h-24 object-cover rounded-lg border border-white border-opacity-30"
                                     onerror="this.style.display='none'">
                                <p class="text-white opacity-70 text-sm mt-1">Current image</p>
                            </div>
                        <?php endif; ?>
                        <input type="file" name="image" accept="image/*"
                               class="w-full px-4 py-3 rounded-lg bg-white bg-opacity-20 text-white border border-white border-opacity-30 focus:outline-none focus:border-yellow-400 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-yellow-500 file:text-black file:font-semibold hover:file:bg-yellow-600"
                               onchange="previewOfferImage(this)">
                        <div id="imagePreview" class="mt-3 hidden">
                            <img id="previewImg" class="w-32 h-24 object-cover rounded-lg border border-white border-opacity-30">
                            <p class="text-white opacity-70 text-sm mt-1">New image preview</p>
                        </div>
                        <p class="text-white opacity-60 text-xs mt-2">Upload an image to make your offer more attractive (JPEG, PNG, GIF, WebP)</p>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-white text-sm font-semibold mb-2">Discount (%)</label>
                            <input type="number" name="discount_percentage" min="1" max="100" required
                                   value="<?php echo $edit_offer['discount_percentage'] ?? ''; ?>"
                                   class="w-full px-4 py-3 rounded-lg bg-white bg-opacity-20 text-white placeholder-gray-300 border border-white border-opacity-30 focus:outline-none focus:border-yellow-400"
                                   placeholder="e.g., 25">
                        </div>

                        <div>
                            <label class="block text-white text-sm font-semibold mb-2">Store Name</label>
                            <input type="text" name="store_name" required
                                   value="<?php echo $edit_offer['store_name'] ?? ''; ?>"
                                   class="w-full px-4 py-3 rounded-lg bg-white bg-opacity-20 text-white placeholder-gray-300 border border-white border-opacity-30 focus:outline-none focus:border-yellow-400"
                                   placeholder="Store name">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-white text-sm font-semibold mb-2">Valid From</label>
                            <input type="date" name="valid_from" required
                                   value="<?php echo $edit_offer['valid_from'] ?? ''; ?>"
                                   class="w-full px-4 py-3 rounded-lg bg-white bg-opacity-20 text-white border border-white border-opacity-30 focus:outline-none focus:border-yellow-400">
                        </div>

                        <div>
                            <label class="block text-white text-sm font-semibold mb-2">Valid Until</label>
                            <input type="date" name="valid_until" required
                                   value="<?php echo $edit_offer['valid_until'] ?? ''; ?>"
                                   class="w-full px-4 py-3 rounded-lg bg-white bg-opacity-20 text-white border border-white border-opacity-30 focus:outline-none focus:border-yellow-400">
                        </div>
                    </div>

                    <div>
                        <label class="block text-white text-sm font-semibold mb-2">Status</label>
                        <select name="status" required
                                class="w-full px-4 py-3 rounded-lg bg-white bg-opacity-20 text-white border border-white border-opacity-30 focus:outline-none focus:border-yellow-400">
                            <option value="active" <?php echo ($edit_offer['status'] ?? 'active') === 'active' ? 'selected' : ''; ?>>Active</option>
                            <option value="inactive" <?php echo ($edit_offer['status'] ?? '') === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                        </select>
                    </div>

                    <div class="flex space-x-4">
                        <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-black font-bold py-3 px-6 rounded-lg transition">
                            <i class="fas fa-save mr-2"></i><?php echo $edit_offer ? 'Update Offer' : 'Add Offer'; ?>
                        </button>
                        <?php if ($edit_offer): ?>
                            <a href="offers.php" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-3 px-6 rounded-lg transition">
                                <i class="fas fa-times mr-2"></i>Cancel
                            </a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <!-- Offers List -->
            <div class="glass-effect rounded-2xl p-6">
                <h3 class="text-xl font-bold text-white mb-6">Active Offers</h3>
                <div class="space-y-4 min-h-[16rem] max-h-[40rem] overflow-y-auto bg-black bg-opacity-10 rounded-xl p-2 border border-white border-opacity-10 flex flex-col justify-start">
                    <?php 
                    $activeOffers = array_filter($offers ?? [], function($o) { return $o['status'] === 'active'; });
                    if (empty($activeOffers)): ?>
                        <p class="text-white opacity-70 text-center py-8">No active offers available</p>
                    <?php else: ?>
                        <?php foreach ($activeOffers as $offer): ?>
                            <div class="bg-white bg-opacity-10 rounded-lg p-4 hover:bg-opacity-20 transition shadow-md">
                                <div class="flex justify-between items-start">
                                    <?php if (!empty($offer['image_url'])): ?>
                                        <div class="w-16 h-12 mr-4 flex-shrink-0">
                                            <img src="../<?php echo htmlspecialchars($offer['image_url']); ?>" 
                                                 alt="Offer image" 
                                                 class="w-full h-full object-cover rounded-lg border border-white border-opacity-30"
                                                 onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                                            <div class="w-full h-full bg-gray-600 rounded-lg flex items-center justify-center text-white text-xs" style="display:none;">
                                                <i class="fas fa-image opacity-50"></i>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                    <div class="flex-1">
                                        <div class="flex items-center mb-2">
                                            <h4 class="text-white font-semibold text-lg mr-3"><?php echo htmlspecialchars($offer['title']); ?></h4>
                                            <span class="bg-red-500 text-white px-2 py-1 rounded-full text-xs font-bold">
                                                <?php echo $offer['discount_percentage']; ?>% OFF
                                            </span>
                                        </div>
                                        <p class="text-yellow-300 text-sm font-medium mb-1">
                                            <i class="fas fa-store mr-1"></i><?php echo htmlspecialchars($offer['store_name']); ?>
                                        </p>
                                        <p class="text-white opacity-70 text-sm mb-2"><?php echo substr(htmlspecialchars($offer['description']), 0, 100); ?>...</p>
                                        <div class="flex items-center space-x-4 text-xs">
                                            <span class="text-green-300">
                                                <i class="fas fa-calendar-alt mr-1"></i><?php echo date('M j, Y', strtotime($offer['valid_from'])); ?>
                                            </span>
                                            <span class="text-red-300">
                                                <i class="fas fa-calendar-times mr-1"></i><?php echo date('M j, Y', strtotime($offer['valid_until'])); ?>
                                            </span>
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs bg-green-500 bg-opacity-20 text-green-200">
                                                Active
                                            </span>
                                        </div>
                                    </div>
                                    <div class="flex space-x-2 ml-4">
                                        <a href="?edit=<?php echo $offer['id']; ?>" class="text-blue-400 hover:text-blue-300 p-2">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="?delete=<?php echo $offer['id']; ?>" class="text-red-400 hover:text-red-300 p-2"
                                           onclick="return confirm('Are you sure you want to delete this offer?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Offers Statistics -->
        <div class="mt-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="glass-effect rounded-2xl p-6">
                    <div class="flex items-center">
                        <div class="p-3 bg-green-500 bg-opacity-20 rounded-lg">
                            <i class="fas fa-tags text-green-400 text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-white opacity-70 text-sm">Total Offers</p>
                            <p class="text-white text-2xl font-bold"><?php echo count($offers); ?></p>
                        </div>
                    </div>
                </div>

                <div class="glass-effect rounded-2xl p-6">
                    <div class="flex items-center">
                        <div class="p-3 bg-blue-500 bg-opacity-20 rounded-lg">
                            <i class="fas fa-chart-line text-blue-400 text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-white opacity-70 text-sm">Active Offers</p>
                            <p class="text-white text-2xl font-bold"><?php echo count(array_filter($offers, function($o) { return $o['status'] === 'active'; })); ?></p>
                        </div>
                    </div>
                </div>

                <div class="glass-effect rounded-2xl p-6">
                    <div class="flex items-center">
                        <div class="p-3 bg-purple-500 bg-opacity-20 rounded-lg">
                            <i class="fas fa-percent text-purple-400 text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-white opacity-70 text-sm">Avg. Discount</p>
                            <p class="text-white text-2xl font-bold">
                                <?php 
                                    $total_discount = array_sum(array_column($offers, 'discount_percentage'));
                                    $avg_discount = count($offers) > 0 ? round($total_discount / count($offers)) : 0;
                                    echo $avg_discount; 
                                ?>%
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function previewOfferImage(input) {
            const preview = document.getElementById('imagePreview');
            const previewImg = document.getElementById('previewImg');
            
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    previewImg.src = e.target.result;
                    preview.classList.remove('hidden');
                };
                
                reader.readAsDataURL(input.files[0]);
            } else {
                preview.classList.add('hidden');
            }
        }

        // Validate dates
        function validateDates() {
            const validFrom = document.querySelector('input[name="valid_from"]');
            const validUntil = document.querySelector('input[name="valid_until"]');
            
            if (validFrom.value && validUntil.value) {
                if (new Date(validFrom.value) >= new Date(validUntil.value)) {
                    alert('Valid until date must be after valid from date');
                    return false;
                }
            }
            return true;
        }

        // Add validation to form
        document.querySelector('form').addEventListener('submit', function(e) {
            if (!validateDates()) {
                e.preventDefault();
            }
        });
    </script>

<?php include 'includes/admin_footer.php'; ?>