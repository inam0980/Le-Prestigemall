<?php
session_start();
include '../config.php';

// ✅ Check login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

/* ---------------------------------------------------
   DATABASE SETUP
--------------------------------------------------- */
try {
    // Main store table
    $pdo->exec("CREATE TABLE IF NOT EXISTS stores (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        description TEXT,
        category VARCHAR(100),
        floor VARCHAR(50),
        phone VARCHAR(50),
        website VARCHAR(255),
        image VARCHAR(255),
        status ENUM('active','inactive') DEFAULT 'active',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    // ✅ New store_media table
    $pdo->exec("CREATE TABLE IF NOT EXISTS store_media (
        id INT AUTO_INCREMENT PRIMARY KEY,
        store_id INT NOT NULL,
        media_type ENUM('image','video') DEFAULT 'image',
        media_path VARCHAR(255) NOT NULL,
        uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (store_id) REFERENCES stores(id) ON DELETE CASCADE
    )");
} catch (PDOException $e) {
    echo "<script>console.log('DB setup error: {$e->getMessage()}');</script>";
}

/* ---------------------------------------------------
   ADD / EDIT / DELETE
--------------------------------------------------- */
$message = $error = '';

// ✅ ADD store
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'add') {
    try {
        // single logo
        $image_path = '';
        if (!empty($_FILES['image']['name'])) {
            $upload_dir = '../uploads/stores/';
            if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
            $file = uniqid() . '.' . pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $file);
            $image_path = 'uploads/stores/' . $file;
        }

        $stmt = $pdo->prepare("INSERT INTO stores (name,description,category,floor,phone,website,image,status) VALUES (?,?,?,?,?,?,?,?)");
        $stmt->execute([
            $_POST['name'], $_POST['description'], $_POST['category'],
            $_POST['floor'], $_POST['phone'], $_POST['website'], $image_path, $_POST['status']
        ]);
        $store_id = $pdo->lastInsertId();

        // ✅ Handle gallery images
        if (!empty($_FILES['gallery_images']['name'][0])) {
            $gallery_dir = '../uploads/stores/gallery/';
            if (!is_dir($gallery_dir)) mkdir($gallery_dir, 0777, true);

            foreach ($_FILES['gallery_images']['tmp_name'] as $i => $tmp) {
                if ($_FILES['gallery_images']['error'][$i] === UPLOAD_ERR_OK) {
                    $ext = strtolower(pathinfo($_FILES['gallery_images']['name'][$i], PATHINFO_EXTENSION));
                    $fname = uniqid() . '.' . $ext;
                    move_uploaded_file($tmp, $gallery_dir . $fname);
                    $pdo->prepare("INSERT INTO store_media (store_id,media_type,media_path) VALUES (?,?,?)")
                        ->execute([$store_id, 'image', 'uploads/stores/gallery/' . $fname]);
                }
            }
        }

        // ✅ Handle gallery videos
        if (!empty($_FILES['gallery_videos']['name'][0])) {
            $gallery_dir = '../uploads/stores/gallery/';
            if (!is_dir($gallery_dir)) mkdir($gallery_dir, 0777, true);

            foreach ($_FILES['gallery_videos']['tmp_name'] as $i => $tmp) {
                if ($_FILES['gallery_videos']['error'][$i] === UPLOAD_ERR_OK) {
                    $ext = strtolower(pathinfo($_FILES['gallery_videos']['name'][$i], PATHINFO_EXTENSION));
                    $fname = uniqid() . '.' . $ext;
                    move_uploaded_file($tmp, $gallery_dir . $fname);
                    $pdo->prepare("INSERT INTO store_media (store_id,media_type,media_path) VALUES (?,?,?)")
                        ->execute([$store_id, 'video', 'uploads/stores/gallery/' . $fname]);
                }
            }
        }

        $message = "Store added successfully with gallery!";
    } catch (PDOException $e) {
        $error = "Add error: " . $e->getMessage();
    }
}

// ✅ EDIT store
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'edit') {
    try {
        $image_path = $_POST['current_image'] ?? '';
        if (!empty($_FILES['image']['name'])) {
            $upload_dir = '../uploads/stores/';
            if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
            $file = uniqid() . '.' . pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $file);
            $image_path = 'uploads/stores/' . $file;
        }

        $pdo->prepare("UPDATE stores SET name=?,description=?,category=?,floor=?,phone=?,website=?,image=?,status=? WHERE id=?")
            ->execute([
                $_POST['name'], $_POST['description'], $_POST['category'],
                $_POST['floor'], $_POST['phone'], $_POST['website'], $image_path,
                $_POST['status'], $_POST['id']
            ]);

        // ✅ Handle new gallery images
        if (!empty($_FILES['gallery_images']['name'][0])) {
            $gallery_dir = '../uploads/stores/gallery/';
            if (!is_dir($gallery_dir)) mkdir($gallery_dir, 0777, true);
            foreach ($_FILES['gallery_images']['tmp_name'] as $i => $tmp) {
                if ($_FILES['gallery_images']['error'][$i] === UPLOAD_ERR_OK) {
                    $ext = strtolower(pathinfo($_FILES['gallery_images']['name'][$i], PATHINFO_EXTENSION));
                    $fname = uniqid() . '.' . $ext;
                    move_uploaded_file($tmp, $gallery_dir . $fname);
                    $pdo->prepare("INSERT INTO store_media (store_id,media_type,media_path) VALUES (?,?,?)")
                        ->execute([$_POST['id'], 'image', 'uploads/stores/gallery/' . $fname]);
                }
            }
        }

        // ✅ Handle new gallery videos
        if (!empty($_FILES['gallery_videos']['name'][0])) {
            $gallery_dir = '../uploads/stores/gallery/';
            if (!is_dir($gallery_dir)) mkdir($gallery_dir, 0777, true);
            foreach ($_FILES['gallery_videos']['tmp_name'] as $i => $tmp) {
                if ($_FILES['gallery_videos']['error'][$i] === UPLOAD_ERR_OK) {
                    $ext = strtolower(pathinfo($_FILES['gallery_videos']['name'][$i], PATHINFO_EXTENSION));
                    $fname = uniqid() . '.' . $ext;
                    move_uploaded_file($tmp, $gallery_dir . $fname);
                    $pdo->prepare("INSERT INTO store_media (store_id,media_type,media_path) VALUES (?,?,?)")
                        ->execute([$_POST['id'], 'video', 'uploads/stores/gallery/' . $fname]);
                }
            }
        }

        $message = "Store updated successfully!";
    } catch (PDOException $e) {
        $error = "Update error: " . $e->getMessage();
    }
}

// ✅ DELETE store
if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM stores WHERE id=?")->execute([$_GET['delete']]);
    $message = "Store deleted!";
}

/* ---------------------------------------------------
   FETCH DATA
--------------------------------------------------- */
$stores = $pdo->query("SELECT * FROM stores ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
$edit_store = null;
if (!empty($_GET['edit'])) {
    $s = $pdo->prepare("SELECT * FROM stores WHERE id=?");
    $s->execute([$_GET['edit']]);
    $edit_store = $s->fetch(PDO::FETCH_ASSOC);
}

$page_title = "Manage Stores";
include 'includes/admin_header.php';
?>

<h1 class="text-3xl font-bold mb-6 text-white">Manage Stores</h1>

<?php if ($message): ?>
<div class="bg-green-600 bg-opacity-20 border border-green-500 text-green-300 p-3 rounded mb-4">
  <i class="fa fa-check mr-2"></i><?= $message ?>
</div>
<?php endif; ?>
<?php if ($error): ?>
<div class="bg-red-600 bg-opacity-20 border border-red-500 text-red-300 p-3 rounded mb-4">
  <i class="fa fa-exclamation mr-2"></i><?= $error ?>
</div>
<?php endif; ?>

<div class="grid md:grid-cols-2 gap-8">
  <!-- FORM -->
  <form method="POST" enctype="multipart/form-data" class="glass-effect rounded-2xl p-6">
    <input type="hidden" name="action" value="<?= $edit_store ? 'edit' : 'add' ?>">
    <?php if ($edit_store): ?>
      <input type="hidden" name="id" value="<?= $edit_store['id'] ?>">
      <input type="hidden" name="current_image" value="<?= $edit_store['image'] ?>">
    <?php endif; ?>

    <label class="block text-white text-sm font-semibold mb-2">Store Name</label>
    <input name="name" required class="w-full px-4 py-3 rounded-lg bg-white bg-opacity-20 text-white placeholder-gray-300 border border-white border-opacity-30 focus:outline-none focus:border-yellow-400 mb-4"
           value="<?= $edit_store['name'] ?? '' ?>" placeholder="Enter store name">

    <label class="block text-white text-sm font-semibold mb-2">Description</label>
    <textarea name="description" rows="3" class="w-full px-4 py-3 rounded-lg bg-white bg-opacity-20 text-white placeholder-gray-300 border border-white border-opacity-30 focus:outline-none focus:border-yellow-400 mb-4" placeholder="Store description"><?= $edit_store['description'] ?? '' ?></textarea>

    <label class="block text-white text-sm font-semibold mb-2">Logo Image</label>
    <input type="file" name="image" accept="image/*" class="w-full px-4 py-3 rounded-lg bg-white bg-opacity-20 text-white border border-white border-opacity-30 focus:outline-none focus:border-yellow-400 mb-4">

    <label class="block text-white text-sm font-bold mb-2 mt-4"><i class="fas fa-image mr-2"></i>Store Gallery</label>
    
    <label class="block text-white text-sm font-semibold mb-2"><i class="fas fa-images mr-1"></i> Upload Store Images (Multiple)</label>
    <input type="file" name="gallery_images[]" multiple accept="image/*" class="w-full px-4 py-3 rounded-lg bg-white bg-opacity-20 text-white border border-white border-opacity-30 focus:outline-none focus:border-yellow-400 mb-2">
    <p class="text-sm text-gray-300 mb-4">Select multiple images (JPG, PNG, GIF)</p>

    <label class="block text-white text-sm font-semibold mb-2"><i class="fas fa-video mr-1"></i> Upload Store Videos (Multiple)</label>
    <input type="file" name="gallery_videos[]" multiple accept="video/*" class="w-full px-4 py-3 rounded-lg bg-white bg-opacity-20 text-white border border-white border-opacity-30 focus:outline-none focus:border-yellow-400 mb-2">
    <p class="text-sm text-gray-300 mb-4">Select multiple videos (MP4, WebM, OGG)</p>

    <label class="block text-white text-sm font-semibold mb-2">Category</label>
    <select name="category" class="w-full px-4 py-3 rounded-lg bg-white bg-opacity-20 text-white border border-white border-opacity-30 focus:outline-none focus:border-yellow-400 mb-4" required>
      <option value="">-- Select Category --</option>
      <?php
        try {
          $categories = $pdo->query("SELECT DISTINCT name FROM categories ORDER BY name")->fetchAll(PDO::FETCH_COLUMN);
          foreach ($categories as $cat) {
            $selected = ($edit_store && $edit_store['category'] === $cat) ? 'selected' : '';
            echo "<option value='" . htmlspecialchars($cat) . "' $selected>" . htmlspecialchars($cat) . "</option>";
          }
        } catch (PDOException $e) {
          // Fallback to static categories if database fails
          $static_categories = ['Fashion', 'Electronics', 'Food & Dining', 'Beauty & Health', 'Home & Living', 'Sports & Recreation'];
          foreach ($static_categories as $cat) {
            $selected = ($edit_store && $edit_store['category'] === $cat) ? 'selected' : '';
            echo "<option value='" . htmlspecialchars($cat) . "' $selected>" . htmlspecialchars($cat) . "</option>";
          }
        }
      ?>
    </select>

    <label class="block text-white text-sm font-semibold mb-2">Floor</label>
    <input name="floor" class="w-full px-4 py-3 rounded-lg bg-white bg-opacity-20 text-white placeholder-gray-300 border border-white border-opacity-30 focus:outline-none focus:border-yellow-400 mb-4"
           value="<?= $edit_store['floor'] ?? '' ?>" placeholder="e.g., Ground Floor">

    <label class="block text-white text-sm font-semibold mb-2">Phone</label>
    <input name="phone" class="w-full px-4 py-3 rounded-lg bg-white bg-opacity-20 text-white placeholder-gray-300 border border-white border-opacity-30 focus:outline-none focus:border-yellow-400 mb-4"
           value="<?= $edit_store['phone'] ?? '' ?>" placeholder="Contact number">

    <label class="block text-white text-sm font-semibold mb-2">Website</label>
    <input name="website" class="w-full px-4 py-3 rounded-lg bg-white bg-opacity-20 text-white placeholder-gray-300 border border-white border-opacity-30 focus:outline-none focus:border-yellow-400 mb-4"
           value="<?= $edit_store['website'] ?? '' ?>" placeholder="https://example.com">

    <label class="block text-white text-sm font-semibold mb-2">Status</label>
    <select name="status" class="w-full px-4 py-3 rounded-lg bg-white bg-opacity-20 text-white border border-white border-opacity-30 focus:outline-none focus:border-yellow-400 mb-4">
      <option value="active" <?= ($edit_store['status'] ?? '')==='active'?'selected':'' ?>>Active</option>
      <option value="inactive" <?= ($edit_store['status'] ?? '')==='inactive'?'selected':'' ?>>Inactive</option>
    </select>

    <button class="bg-yellow-500 hover:bg-yellow-600 text-black px-6 py-3 rounded-lg font-bold transition">
      <i class="fas fa-save mr-2"></i><?= $edit_store ? 'Update Store' : 'Add Store' ?>
    </button>
    <?php if ($edit_store): ?>
      <a href="stores.php" class="ml-3 bg-gray-600 hover:bg-gray-700 text-white px-6 py-3 rounded-lg inline-block transition">
        <i class="fas fa-times mr-2"></i>Cancel
      </a>
    <?php endif; ?>
  </form>

  <!-- LIST -->
  <div class="glass-effect rounded-2xl p-6 overflow-y-auto max-h-[80vh]">
    <h2 class="text-xl font-bold mb-4 text-white">Stores List</h2>
    <?php foreach ($stores as $st): ?>
      <div class="border-b border-white border-opacity-20 py-3 flex justify-between items-start">
        <div>
          <p class="font-semibold text-white"><?= htmlspecialchars($st['name']) ?></p>
          <p class="text-sm text-white opacity-70"><?= htmlspecialchars($st['category']) ?> • <?= htmlspecialchars($st['floor']) ?></p>
        </div>
        <div class="space-x-3">
          <a href="?edit=<?= $st['id'] ?>" class="text-blue-400 hover:text-blue-300 transition"><i class="fa fa-edit"></i></a>
          <a href="?delete=<?= $st['id'] ?>" onclick="return confirm('Delete store?')" class="text-red-400 hover:text-red-300 transition"><i class="fa fa-trash"></i></a>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<?php include 'includes/admin_footer.php'; ?>
