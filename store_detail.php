<?php
session_start();
include 'config.php';

$store = null;
$gallery_images = [];
$gallery_videos = [];

if (isset($_GET['id'])) {
    $store_id = $_GET['id'];
    try {
        // Fetch store details
        $stmt = $pdo->prepare("SELECT * FROM stores WHERE id = ?");
        $stmt->execute([$store_id]);
        $store = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($store) {
            // Fetch gallery images for the store
            $stmt_media = $pdo->prepare("SELECT media_path FROM store_media WHERE store_id = ? AND media_type = 'image'");
            $stmt_media->execute([$store_id]);
            $gallery_images = $stmt_media->fetchAll(PDO::FETCH_COLUMN);

            // Fetch gallery videos for the store
            $stmt_videos = $pdo->prepare("SELECT media_path FROM store_media WHERE store_id = ? AND media_type = 'video'");
            $stmt_videos->execute([$store_id]);
            $gallery_videos = $stmt_videos->fetchAll(PDO::FETCH_COLUMN);
        }

    } catch (PDOException $e) {
        // Log error or display a user-friendly message
        error_log("Error fetching store details: " . $e->getMessage());
        $store = null;
    }
}

if (!$store) {
    // Redirect to stores list if store not found
    header('Location: stores.php');
    exit;
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo htmlspecialchars($store['name']); ?> Details - <?php echo SITE_NAME; ?></title>
  <?php include 'includes/meta_tags.php'; ?>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  <style>
    .vintage-bg {
      background-image: url('image/bg_style5.gif');
      background-repeat: repeat;
      background-size: auto;
    }
    .glass-effect {
      backdrop-filter: blur(10px);
      background: rgba(255, 255, 255, 0.1);
      border: 1px solid rgba(255, 255, 255, 0.2);
    }
    .store-logo-detail {
      max-width: 250px;
      max-height: 250px;
      object-fit: contain;
      filter: drop-shadow(0 8px 10px rgba(0, 0, 0, 0.4));
    }
    .gallery-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
      gap: 1rem;
    }
    .gallery-item img {
      width: 100%;
      height: 150px;
      object-fit: cover;
      border-radius: 8px;
      transition: transform 0.2s ease;
    }
    .gallery-item img:hover {
      transform: scale(1.05);
    }
  </style>
</head>
<body class="vintage-bg min-h-screen">
  
  <?php include 'includes/header.php'; ?>

  <section class="py-12">
    <div class="max-w-4xl mx-auto px-6">
      <div class="glass-effect rounded-3xl p-8 text-white">
        <div class="flex flex-col items-center mb-8">
          <img src="<?php echo htmlspecialchars($store['image']); ?>" alt="<?php echo htmlspecialchars($store['name']); ?> Logo" class="store-logo-detail rounded-full bg-gradient-to-br from-gray-700 to-gray-900 p-4 mb-6">
          <h1 class="text-5xl font-bold mb-3 text-yellow-300"><?php echo htmlspecialchars($store['name']); ?></h1>
          <p class="text-xl opacity-90"><?php echo htmlspecialchars($store['category']); ?> - Floor: <?php echo htmlspecialchars($store['floor']); ?></p>
        </div>

        <div class="mb-8">
          <h2 class="text-3xl font-bold text-yellow-400 mb-4">About Us</h2>
          <p class="text-lg opacity-90 leading-relaxed"><?php echo nl2br(htmlspecialchars($store['description'])); ?></p>
        </div>

        <div class="grid md:grid-cols-2 gap-8 mb-8">
          <!-- Contact Info -->
          <div>
            <h2 class="text-3xl font-bold text-yellow-400 mb-4">Contact & Info</h2>
            <p class="text-lg opacity-90 mb-2"><i class="fas fa-phone mr-3 text-yellow-300"></i>Phone: <?php echo htmlspecialchars($store['phone']); ?></p>
            <?php if (!empty($store['website'])): ?>
              <p class="text-lg opacity-90 mb-2"><i class="fas fa-globe mr-3 text-yellow-300"></i>Website: <a href="<?php echo htmlspecialchars($store['website']); ?>" target="_blank" class="text-blue-400 hover:underline"><?php echo htmlspecialchars($store['website']); ?></a></p>
            <?php endif; ?>
            <p class="text-lg opacity-90 mb-2"><i class="fas fa-clock mr-3 text-yellow-300"></i>Opening Hours: 10:00 AM - 12:00 AM</p>
            <p class="text-lg opacity-90 mb-2"><i class="fas fa-map-marker-alt mr-3 text-yellow-300"></i>Floor: <?php echo htmlspecialchars($store['floor']); ?></p>
          </div>

          <!-- Location Map -->
          <div>
            <h2 class="text-3xl font-bold text-yellow-400 mb-4">Location</h2>
            <div class="bg-gray-800 rounded-lg overflow-hidden h-64 flex items-center justify-center">
              <div class="text-center">
                <i class="fas fa-map-marker-alt text-yellow-400 text-5xl mb-3 block"></i>
                <p class="text-white opacity-80">Le Prestige Mall</p>
                <p class="text-white opacity-60 text-sm mt-2">Floor: <?php echo htmlspecialchars($store['floor']); ?></p>
                <a href="map.php" class="text-blue-400 hover:underline mt-3 inline-block text-sm">
                  <i class="fas fa-directions mr-1"></i>View Full Map
                </a>
              </div>
            </div>
          </div>
        </div>

        <!-- Images Section -->
        <?php if (!empty($gallery_images)): ?>
        <div class="mb-8">
          <div class="glass-effect rounded-2xl p-6 border-2 border-blue-400">
            <h2 class="text-3xl font-bold text-white mb-6 flex items-center">
              <i class="fas fa-images text-blue-400 mr-3 text-4xl"></i>
              <span>Store Photos</span>
              <span class="ml-auto text-sm bg-blue-500 px-4 py-2 rounded-full"><?php echo count($gallery_images); ?> Photos</span>
            </h2>
            <div class="gallery-grid">
              <?php foreach ($gallery_images as $img_path): ?>
                <div class="gallery-item cursor-pointer hover:opacity-80 transform hover:scale-105 transition" onclick="openLightbox('<?php echo htmlspecialchars($img_path); ?>')">
                  <img src="<?php echo htmlspecialchars($img_path); ?>" alt="Store Image" class="border-2 border-blue-300 border-opacity-30 shadow-lg">
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
        <?php endif; ?>

        <!-- Videos Section -->
        <?php if (!empty($gallery_videos)): ?>
        <div class="mb-8">
          <div class="glass-effect rounded-2xl p-6 border-2 border-purple-400">
            <h2 class="text-3xl font-bold text-white mb-6 flex items-center">
              <i class="fas fa-video text-purple-400 mr-3 text-4xl"></i>
              <span>Store Videos</span>
              <span class="ml-auto text-sm bg-purple-500 px-4 py-2 rounded-full"><?php echo count($gallery_videos); ?> Videos</span>
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <?php foreach ($gallery_videos as $vid_path): ?>
                <div class="bg-black rounded-lg overflow-hidden border-2 border-purple-300 shadow-xl hover:shadow-purple-500/50 transition transform hover:scale-105">
                  <video width="100%" height="280" controls class="w-full">
                    <source src="<?php echo htmlspecialchars($vid_path); ?>" type="video/mp4">
                    Your browser does not support the video tag.
                  </video>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
        <?php endif; ?>

        <div class="text-center mt-10">
          <a href="stores.php" class="bg-yellow-500 hover:bg-yellow-600 text-black font-semibold py-3 px-8 rounded-lg transition inline-flex items-center">
            <i class="fas fa-arrow-left mr-3"></i>Back to Stores
          </a>
        </div>

      </div>
    </div>
  </section>

  <?php include 'includes/footer.php'; ?>

  <!-- Lightbox for images -->
  <script>
    function openLightbox(imageSrc) {
      const modal = document.createElement('div');
      modal.className = 'fixed inset-0 bg-black bg-opacity-90 z-50 flex items-center justify-center p-4 cursor-pointer';
      modal.innerHTML = `
        <div class="relative max-w-4xl w-full" onclick="event.stopPropagation()">
          <img src="${imageSrc}" alt="Full size image" class="w-full h-auto rounded-lg">
          <button onclick="this.closest('.fixed').remove()" class="absolute top-4 right-4 bg-red-500 hover:bg-red-600 text-white w-12 h-12 rounded-full flex items-center justify-center transition">
            <i class="fas fa-times text-xl"></i>
          </button>
        </div>
      `;
      modal.onclick = () => modal.remove();
      document.body.appendChild(modal);
    }
  </script>

</body>
</html>