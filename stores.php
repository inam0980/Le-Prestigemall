<?php 
session_start();
include 'config.php'; 

// Get category filter from URL
$selectedCategory = isset($_GET['category']) ? trim($_GET['category']) : 'all';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo ($selectedCategory && $selectedCategory != 'all') ? htmlspecialchars($selectedCategory) . ' Stores - ' : 'Stores - '; ?><?php echo SITE_NAME; ?></title>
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
    .store-logo {
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 0.125rem;
      height: 220px;
      width: 100%;
      border-radius: 1.5rem;
    }
    .store-logo img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      border-radius: 1.375rem;
      filter: drop-shadow(0 4px 6px rgba(0, 0, 0, 0.3));
    }
    .store-card {
      transition: all 0.3s ease;
      transform-origin: center;
    }
    .store-card:hover {
      transform: scale(1.03);
      box-shadow: 0 25px 45px rgba(0, 0, 0, 0.4);
    }
    .modal {
      display: none;
      position: fixed;
      z-index: 50;
      left: 0;
      top: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0, 0, 0, 0.8);
      animation: fadeIn 0.3s ease;
    }
    .modal.show {
      display: flex;
      align-items: center;
      justify-content: center;
    }
    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }
    .modal-content {
      background: rgba(255, 255, 255, 0.95);
      border-radius: 20px;
      max-width: 90vw;
      max-height: 90vh;
      overflow-y: auto;
      animation: slideUp 0.3s ease;
      position: relative;
    }
    @keyframes slideUp {
      from {
        transform: translateY(50px);
        opacity: 0;
      }
      to {
        transform: translateY(0);
        opacity: 1;
      }
    }
    .gallery-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
      gap: 1rem;
    }
    .gallery-item img {
      width: 100%;
      height: 120px;
      object-fit: cover;
      border-radius: 8px;
      transition: transform 0.2s ease;
      cursor: pointer;
    }
    .gallery-item img:hover {
      transform: scale(1.05);
    }
  </style>
</head>
<body class="vintage-bg min-h-screen">
  
  <?php include 'includes/header.php'; ?>

  <section class="py-6 text-center">
    <div class="glass-effect rounded-3xl p-6 mx-auto max-w-4xl">
      <h1 class="text-5xl font-bold text-white mb-3">Our Premium Stores</h1>
      <p class="text-xl text-white opacity-90">Discover luxury shopping in the heart of Jeddah</p>
    </div>
  </section>

  <!-- 🔍 Category Filter -->
  <section class="py-4">
    <div class="max-w-7xl mx-auto px-6">
      <div class="glass-effect rounded-2xl p-6">
        <label class="text-white font-semibold mb-3 block">Filter by Category:</label>
        <div class="flex flex-wrap gap-2">
          <a href="stores.php" class="<?php echo ($selectedCategory == 'all' || !$selectedCategory) ? 'bg-yellow-500 hover:bg-yellow-600 text-black' : 'bg-blue-500 hover:bg-blue-600 text-white'; ?> font-bold py-2 px-4 rounded-lg transition no-underline inline-block">
            <i class="fas fa-th mr-2"></i>All Categories
          </a>
          <?php
            try {
              // Get distinct categories directly from stores table
              $categories = $pdo->query("SELECT DISTINCT category FROM stores WHERE status='active' AND category IS NOT NULL AND category != '' ORDER BY category")->fetchAll(PDO::FETCH_COLUMN);
              foreach ($categories as $cat) {
                // Count stores in this category
                $countStmt = $pdo->prepare("SELECT COUNT(*) FROM stores WHERE status='active' AND category = ?");
                $countStmt->execute([$cat]);
                $storeCount = $countStmt->fetchColumn();
                
                $isActive = ($selectedCategory == $cat);
                $btnClass = $isActive ? 'bg-yellow-500 hover:bg-yellow-600 text-black' : 'bg-blue-500 hover:bg-blue-600 text-white';
                
                echo "<a href=\"stores.php?category=" . urlencode($cat) . "\" class=\"" . $btnClass . " font-semibold py-2 px-4 rounded-lg transition no-underline inline-block\">";
                echo "<i class=\"fas fa-filter mr-2\"></i>" . htmlspecialchars($cat);
                if ($storeCount > 0) {
                  echo " <span class=\"text-xs opacity-75\">($storeCount)</span>";
                }
                echo "</a>";
              }
            } catch (PDOException $e) {
              // Silently fail if query fails
            }
          ?>
        </div>
      </div>
    </div>
  </section>

  <section class="py-6">
    <div class="max-w-7xl mx-auto px-6">
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6" id="storesGrid">
        <?php
        try {
          // Filter stores by category if selected
          if ($selectedCategory && $selectedCategory != 'all') {
            $stmt = $pdo->prepare("SELECT * FROM stores WHERE status='active' AND category = ? ORDER BY name");
            $stmt->execute([$selectedCategory]);
          } else {
            $stmt = $pdo->query("SELECT * FROM stores WHERE status='active' ORDER BY name");
          }
          $stores = $stmt->fetchAll(PDO::FETCH_ASSOC);
          
          // Define array of attractive gradient backgrounds
          $gradients = [
            'bg-gradient-to-br from-violet-500 via-purple-500 to-blue-500',
            'bg-gradient-to-br from-pink-400 via-red-400 to-orange-400',
            'bg-gradient-to-br from-green-400 via-blue-500 to-purple-600',
            'bg-gradient-to-br from-yellow-400 via-red-500 to-pink-500',
            'bg-gradient-to-br from-blue-400 via-indigo-500 to-purple-600',
            'bg-gradient-to-br from-teal-400 via-green-500 to-blue-500',
            'bg-gradient-to-br from-orange-400 via-pink-500 to-red-500',
            'bg-gradient-to-br from-cyan-400 via-blue-500 to-indigo-600',
            'bg-gradient-to-br from-lime-400 via-green-500 to-emerald-600',
            'bg-gradient-to-br from-fuchsia-400 via-purple-500 to-violet-600',
            'bg-gradient-to-br from-amber-400 via-orange-500 to-red-500',
            'bg-gradient-to-br from-rose-400 via-pink-500 to-purple-600'
          ];
          
          $index = 0;
          foreach($stores as $store): 
            $gradientClass = $gradients[$index % count($gradients)];
            $index++;
          ?>
            <div class="glass-effect rounded-3xl overflow-hidden store-card p-2 store-item" data-category="<?php echo htmlspecialchars($store['category']); ?>">
              <div class="store-logo <?php echo $gradientClass; ?> relative">
                <img src="<?php echo htmlspecialchars($store['image']); ?>" alt="<?php echo htmlspecialchars($store['name']); ?>">
              </div>
              <div class="p-8">
                <div class="flex justify-between items-start mb-4">
                  <h3 class="text-2xl font-bold text-white"><?php echo htmlspecialchars($store['name']); ?></h3>
                  <span class="bg-yellow-500 text-black text-sm px-3 py-1 rounded-full font-semibold">
                    <?php echo htmlspecialchars($store['floor'] ?? 'Ground Floor'); ?>
                  </span>
                </div>
                <p class="text-yellow-300 text-base font-medium mb-3"><i class="fas fa-tag mr-2"></i><?php echo htmlspecialchars($store['category']); ?></p>
                <p class="text-white opacity-80 text-base mb-3"><i class="fas fa-phone mr-2 text-yellow-400"></i><?php echo htmlspecialchars($store['phone']); ?></p>
                <p class="text-white opacity-80 text-base mb-5"><i class="fas fa-clock mr-2 text-yellow-400"></i>10:00 AM - 12:00 AM</p>
                <div class="flex justify-between items-center">
                  <button onclick="openStoreModal(<?php echo $store['id']; ?>)" class="bg-yellow-500 hover:bg-yellow-600 text-black font-semibold py-3 px-5 rounded-lg transition flex-1 mr-3">
                    <i class="fas fa-info-circle mr-2"></i>Store Details
                  </button>
                  <button class="bg-blue-500 hover:bg-blue-600 text-white font-semibold py-3 px-5 rounded-lg transition">
                    <i class="fas fa-map-marker-alt"></i>
                  </button>
                </div>
              </div>
            </div>
          <?php endforeach;
        } catch(PDOException $e) {
          echo "<p class='text-white text-center'>Error fetching stores.</p>";
        }
        ?>
      </div>
    </div>
  </section>

  <?php include 'includes/footer.php'; ?>

  <!-- ✅ Store Details Modal -->
  <div id="storeModal" class="modal">
    <div class="modal-content rounded-3xl p-8 m-4 md:m-0" style="max-width: 800px;">
      <div class="flex justify-between items-start mb-4">
        <h2 class="text-3xl font-bold text-gray-900" id="modalStoreName"></h2>
        <button onclick="closeStoreModal()" class="text-gray-500 hover:text-gray-900 text-2xl">
          <i class="fas fa-times"></i>
        </button>
      </div>

      <div class="grid md:grid-cols-2 gap-6 mb-6">
        <!-- Store Logo -->
        <div class="flex items-center justify-center bg-gray-100 rounded-lg p-4">
          <img id="modalStoreImg" src="" alt="Store Logo" class="max-w-full max-h-64 object-contain">
        </div>

        <!-- Store Info -->
        <div>
          <p class="mb-3"><span class="font-bold text-yellow-600">Category:</span> <span id="modalStoreCategory"></span></p>
          <p class="mb-3"><span class="font-bold text-yellow-600">Floor:</span> <span id="modalStoreFloor"></span></p>
          <p class="mb-3"><i class="fas fa-phone text-yellow-600 mr-2"></i><span id="modalStorePhone"></span></p>
          <p class="mb-3"><i class="fas fa-clock text-yellow-600 mr-2"></i><span id="modalStoreHours"></span></p>
          <p class="mb-3" id="modalStoreWebsiteDiv">
            <i class="fas fa-globe text-yellow-600 mr-2"></i>
            <a id="modalStoreWebsite" href="#" target="_blank" class="text-blue-600 hover:underline"></a>
          </p>
        </div>
      </div>

      <!-- Description -->
      <div class="mb-6">
        <h3 class="text-xl font-bold text-gray-900 mb-2">About Us</h3>
        <p id="modalStoreDescription" class="text-gray-700"></p>
      </div>

      <!-- Gallery -->
      <div id="gallerySection" class="mb-6" style="display: none;">
        <h3 class="text-xl font-bold text-gray-900 mb-3">Gallery</h3>
        <div id="modalGallery" class="gallery-grid"></div>
      </div>

      <!-- Buttons -->
      <div class="flex justify-end gap-3">
        <button onclick="closeStoreModal()" class="bg-gray-400 hover:bg-gray-500 text-white px-6 py-2 rounded-lg">
          <i class="fas fa-times mr-2"></i>Close
        </button>
        <a id="viewMapBtn" href="map.php" class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded-lg inline-block">
          <i class="fas fa-map-marker-alt mr-2"></i>View Map
        </a>
      </div>
    </div>
  </div>

  <script>
  function openStoreModal(storeId) {
    // Fetch store data via AJAX
    fetch('get_store_data.php?id=' + storeId)
      .then(response => response.json())
      .then(data => {
        // Populate modal with store data
        document.getElementById('modalStoreName').textContent = data.name;
        document.getElementById('modalStoreImg').src = data.image;
        document.getElementById('modalStoreCategory').textContent = data.category;
        document.getElementById('modalStoreFloor').textContent = data.floor;
        document.getElementById('modalStorePhone').textContent = data.phone;
        document.getElementById('modalStoreHours').textContent = '10:00 AM - 12:00 AM';
        document.getElementById('modalStoreDescription').textContent = data.description;

        // Website link
        if (data.website) {
          document.getElementById('modalStoreWebsite').href = data.website;
          document.getElementById('modalStoreWebsite').textContent = data.website;
          document.getElementById('modalStoreWebsiteDiv').style.display = 'block';
        } else {
          document.getElementById('modalStoreWebsiteDiv').style.display = 'none';
        }

        // Gallery images
        const modalGallery = document.getElementById('modalGallery');
        modalGallery.innerHTML = ''; // Clear previous gallery content

        if (data.gallery && data.gallery.length > 0) {
          const imagesHtml = data.gallery.map(img => `
            <div class="gallery-item">
              <img src="${img}" alt="Store Image" onclick="this.style.width=this.style.width=='100%'?'150px':'100%';">
            </div>
          `).join('');
          modalGallery.innerHTML += imagesHtml;
          document.getElementById('gallerySection').style.display = 'block';
        } else {
          document.getElementById('gallerySection').style.display = 'none';
        }

        // Gallery videos
        if (data.videos && data.videos.length > 0) {
          const videosHtml = data.videos.map(vid => `
            <div class="gallery-item">
              <video controls src="${vid}" class="w-full h-32 object-cover rounded-lg"></video>
            </div>
          `).join('');
          modalGallery.innerHTML += videosHtml;
          document.getElementById('gallerySection').style.display = 'block'; // Ensure gallery section is visible if videos exist
        }

        // Show modal
        document.getElementById('storeModal').classList.add('show');
      })
      .catch(err => console.error('Error:', err));
  }

  function closeStoreModal() {
    document.getElementById('storeModal').classList.remove('show');
  }

  // Close modal when clicking outside
  document.getElementById('storeModal').addEventListener('click', function(e) {
    if (e.target === this) {
      closeStoreModal();
    }
  });

  // Map button handler removed - no popup needed

  // Auto-filter on page load if category parameter exists
  window.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    const category = urlParams.get('category');
    console.log('URL Category Parameter:', category); // Debug
    if (category) {
      // Slight delay to ensure DOM is fully loaded
      setTimeout(function() {
        filterStores(category);
      }, 100);
    }
  });

  // 🔍 Category Filter Function
  function filterStores(category) {
    console.log('Filtering by category:', category); // Debug
    const stores = document.querySelectorAll('.store-item');
    console.log('Found stores:', stores.length); // Debug
    
    // Update active button
    document.querySelectorAll('.category-filter').forEach(btn => {
      btn.classList.remove('active', 'bg-yellow-500', 'hover:bg-yellow-600');
      btn.classList.add('bg-blue-500', 'hover:bg-blue-600');
    });
    
    const activeBtn = document.querySelector(`[data-category="${category}"]`);
    if (activeBtn) {
      activeBtn.classList.add('active', 'bg-yellow-500', 'hover:bg-yellow-600');
      activeBtn.classList.remove('bg-blue-500', 'hover:bg-blue-600');
      // Scroll to filter section
      activeBtn.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    // Filter stores
    let visibleCount = 0;
    stores.forEach(store => {
      const storeCategory = store.getAttribute('data-category');
      console.log('Store category:', storeCategory, 'Filter:', category); // Debug
      if (category === 'all' || storeCategory === category) {
        store.style.display = '';
        store.style.opacity = '1';
        visibleCount++;
      } else {
        store.style.display = 'none';
        store.style.opacity = '0';
      }
    });
    
    console.log('Visible stores:', visibleCount); // Debug

    // Show message if no stores found
    const grid = document.getElementById('storesGrid');
    const existingMessage = grid.querySelector('.no-stores-message');
    if (existingMessage) {
      existingMessage.remove();
    }
    
    if (visibleCount === 0) {
      const noStoresMsg = document.createElement('p');
      noStoresMsg.className = 'col-span-full text-white text-center text-xl no-stores-message';
      noStoresMsg.textContent = 'No stores found in this category.';
      grid.appendChild(noStoresMsg);
    }
  }
  </script>

</body>
</html>
