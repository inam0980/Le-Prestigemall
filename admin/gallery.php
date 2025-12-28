<?php
session_start();
include '../config.php';

// Check if user is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Create gallery table if not exists and migrate image column
try {
    $pdo->exec("CREATE TABLE IF NOT EXISTS gallery (
        id INT PRIMARY KEY AUTO_INCREMENT,
        title VARCHAR(255) NOT NULL,
        description TEXT,
        image_url VARCHAR(500) NOT NULL,
        category VARCHAR(100),
        sort_order INT DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    // Migrate old 'image' column to 'image_url'
    $stmt = $pdo->query("SHOW COLUMNS FROM gallery LIKE 'image'");
    if ($stmt->rowCount() > 0) {
        $pdo->exec("ALTER TABLE gallery CHANGE COLUMN image image_url VARCHAR(500)");
    }
    // Add image_url column if missing
    $stmt = $pdo->query("SHOW COLUMNS FROM gallery LIKE 'image_url'");
    if ($stmt->rowCount() == 0) {
        $pdo->exec("ALTER TABLE gallery ADD COLUMN image_url VARCHAR(500) NOT NULL");
    }
} catch(PDOException $e) {}

// Create upload directory if not exists
$upload_dir = '../uploads/gallery/';
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}

// Handle add image
$message = '';
$error = '';

// Add image
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    try {
        $image_url = '';
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            $file_type = $_FILES['image']['type'];
            if (in_array($file_type, $allowed_types)) {
                $file_extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                $unique_filename = 'gallery_' . uniqid() . '.' . $file_extension;
                $upload_path = $upload_dir . $unique_filename;
                if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                    $image_url = 'uploads/gallery/' . $unique_filename;
                } else {
                    $error = 'Failed to upload image.';
                }
            } else {
                $error = 'Invalid image type.';
            }
        } else {
            $error = 'No image uploaded.';
        }
        if (!$error) {
            $stmt = $pdo->prepare("INSERT INTO gallery (title, description, image_url, category) VALUES (?, ?, ?, ?)");
            $stmt->execute([
                $_POST['title'],
                $_POST['description'],
                $image_url,
                $_POST['category'] ?? ''
            ]);
            $message = 'Image added to gallery!';
        }
    } catch(PDOException $e) {
        $error = 'Error adding image: ' . $e->getMessage();
    }
}

// Edit image
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'edit') {
    try {
        $image_url = $_POST['existing_image_url'] ?? '';
        // Handle new image upload
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            $file_type = $_FILES['image']['type'];
            if (in_array($file_type, $allowed_types)) {
                // Delete old image file
                if (!empty($image_url) && file_exists('../' . $image_url)) {
                    unlink('../' . $image_url);
                }
                $file_extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                $unique_filename = 'gallery_' . uniqid() . '.' . $file_extension;
                $upload_path = $upload_dir . $unique_filename;
                if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                    $image_url = 'uploads/gallery/' . $unique_filename;
                } else {
                    $error = 'Failed to upload new image.';
                }
            } else {
                $error = 'Invalid image type.';
            }
        }
        if (!$error) {
            $stmt = $pdo->prepare("UPDATE gallery SET title=?, description=?, image_url=?, category=? WHERE id=?");
            $stmt->execute([
                $_POST['title'],
                $_POST['description'],
                $image_url,
                $_POST['category'] ?? '',
                $_POST['id']
            ]);
            $message = 'Gallery image updated!';
        }
    } catch(PDOException $e) {
        $error = 'Error updating image: ' . $e->getMessage();
    }
}

// Delete image
if (isset($_GET['delete'])) {
    try {
        $stmt = $pdo->prepare("SELECT image_url FROM gallery WHERE id = ?");
        $stmt->execute([$_GET['delete']]);
        $img = $stmt->fetch(PDO::FETCH_ASSOC);
        $stmt = $pdo->prepare("DELETE FROM gallery WHERE id = ?");
        $stmt->execute([$_GET['delete']]);
        if ($img && !empty($img['image_url']) && file_exists('../' . $img['image_url'])) {
            unlink('../' . $img['image_url']);
        }
        $message = 'Gallery image deleted!';
    } catch(PDOException $e) {
        $error = 'Error deleting image: ' . $e->getMessage();
    }
}

// Get image for editing
$edit_img = null;
if (isset($_GET['edit'])) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM gallery WHERE id = ?");
        $stmt->execute([$_GET['edit']]);
        $edit_img = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch(PDOException $e) {}
}

// Get gallery images
$gallery = [];
try {
    $stmt = $pdo->query("SELECT * FROM gallery ORDER BY created_at DESC");
    $gallery = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {}

$page_title = "Manage Gallery";
include 'includes/admin_header.php';
?>

        <div class="mb-8">
            <h1 class="text-3xl font-bold text-white mb-2">Gallery Management</h1>
            <p class="text-white opacity-80">Manage mall images and photo galleries</p>
        </div>

        <!-- Gallery Upload Form -->
        <div class="glass-effect rounded-2xl p-6 mb-8">
                <h3 class="text-xl font-bold text-white mb-6"><?php echo $edit_img ? 'Edit Gallery Image' : 'Add Image to Gallery'; ?></h3>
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
                <form method="POST" enctype="multipart/form-data" class="space-y-4">
                    <input type="hidden" name="action" value="<?php echo $edit_img ? 'edit' : 'add'; ?>">
                    <?php if ($edit_img): ?>
                        <input type="hidden" name="id" value="<?php echo $edit_img['id']; ?>">
                        <input type="hidden" name="existing_image_url" value="<?php echo $edit_img['image_url']; ?>">
                    <?php endif; ?>
                    <div>
                        <label class="block text-white text-sm font-semibold mb-2">Image Title</label>
                        <input type="text" name="title" required class="w-full px-4 py-3 rounded-lg bg-white bg-opacity-20 text-white border border-white border-opacity-30 focus:outline-none focus:border-yellow-400" placeholder="e.g., Mall Entrance" value="<?php echo $edit_img['title'] ?? ''; ?>">
                    </div>
                    <div>
                        <label class="block text-white text-sm font-semibold mb-2">Description</label>
                        <textarea name="description" rows="2" class="w-full px-4 py-3 rounded-lg bg-white bg-opacity-20 text-white border border-white border-opacity-30 focus:outline-none focus:border-yellow-400" placeholder="Describe the image..."><?php echo $edit_img['description'] ?? ''; ?></textarea>
                    </div>
                    <div>
                        <label class="block text-white text-sm font-semibold mb-2">Category</label>
                        <input type="text" name="category" class="w-full px-4 py-3 rounded-lg bg-white bg-opacity-20 text-white border border-white border-opacity-30 focus:outline-none focus:border-yellow-400" placeholder="e.g., Events, Stores, Facilities" value="<?php echo $edit_img['category'] ?? ''; ?>">
                    </div>
                    <div>
                        <label class="block text-white text-sm font-semibold mb-2">Image File</label>
                        <?php if ($edit_img && !empty($edit_img['image_url'])): ?>
                            <div class="mb-3">
                                <img src="../<?php echo htmlspecialchars($edit_img['image_url']); ?>" alt="Current image" class="w-32 h-24 object-cover rounded-lg border border-white border-opacity-30" onerror="this.style.display='none'">
                                <p class="text-white opacity-70 text-sm mt-1">Current image</p>
                            </div>
                        <?php endif; ?>
                        <input type="file" name="image" accept="image/*" class="w-full px-4 py-3 rounded-lg bg-white bg-opacity-20 text-white border border-white border-opacity-30 focus:outline-none focus:border-yellow-400 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-yellow-500 file:text-black file:font-semibold hover:file:bg-yellow-600" onchange="previewGalleryImage(this)">
                        <div id="galleryImagePreview" class="mt-3 hidden">
                            <img id="galleryPreviewImg" class="w-32 h-24 object-cover rounded-lg border border-white border-opacity-30">
                            <p class="text-white opacity-70 text-sm mt-1">New image preview</p>
                        </div>
                        <p class="text-white opacity-60 text-xs mt-2">Upload JPEG, PNG, GIF, or WebP images</p>
                    </div>
                    <div class="flex space-x-4">
                        <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-black font-bold py-3 px-6 rounded-lg transition">
                            <i class="fas fa-upload mr-2"></i><?php echo $edit_img ? 'Update Image' : 'Add to Gallery'; ?>
                        </button>
                        <?php if ($edit_img): ?>
                            <a href="gallery.php" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-3 px-6 rounded-lg transition">
                                <i class="fas fa-times mr-2"></i>Cancel
                            </a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <!-- Gallery List -->
            <div class="glass-effect rounded-2xl p-6">
                <h3 class="text-xl font-bold text-white mb-6">Gallery Images</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <?php if (empty($gallery)): ?>
                        <p class="text-white opacity-70 text-center py-8">No images uploaded yet</p>
                    <?php else: ?>
                        <?php foreach ($gallery as $img): ?>
                            <div class="bg-white bg-opacity-10 rounded-lg p-4 flex flex-col items-center relative">
                                <div class="w-full h-40 mb-3 flex items-center justify-center overflow-hidden rounded-lg border border-white border-opacity-30 bg-gray-900">
                                    <img src="../<?php echo htmlspecialchars($img['image_url']); ?>" alt="<?php echo htmlspecialchars($img['title']); ?>" class="object-cover w-full h-full" onerror="this.style.display='none';">
                                </div>
                                <h4 class="text-white font-semibold text-lg mb-1 text-center"><?php echo htmlspecialchars($img['title']); ?></h4>
                                <p class="text-white opacity-70 text-sm mb-1 text-center"><?php echo htmlspecialchars($img['description']); ?></p>
                                <span class="bg-yellow-500 text-black px-2 py-1 rounded-full text-xs font-bold mb-2"><?php echo htmlspecialchars($img['category']); ?></span>
                                <span class="text-white opacity-50 text-xs">Uploaded: <?php echo date('M j, Y', strtotime($img['created_at'])); ?></span>
                                <div class="absolute top-2 right-2 flex space-x-2">
                                    <a href="gallery.php?edit=<?php echo $img['id']; ?>" class="bg-blue-500 hover:bg-blue-600 text-white px-2 py-1 rounded-lg text-xs font-bold transition"><i class="fas fa-edit"></i></a>
                                    <a href="gallery.php?delete=<?php echo $img['id']; ?>" class="bg-red-500 hover:bg-red-600 text-white px-2 py-1 rounded-lg text-xs font-bold transition" onclick="return confirm('Delete this image?')"><i class="fas fa-trash"></i></a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

<?php include 'includes/admin_footer.php'; ?>