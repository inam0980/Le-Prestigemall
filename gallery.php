<?php 
session_start();
include 'config.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery - <?php echo SITE_NAME; ?></title>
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
        .gallery-item {
            transition: all 0.3s ease;
            transform-origin: center;
            cursor: pointer;
        }
        .gallery-item:hover {
            transform: scale(1.03);
            box-shadow: 0 25px 45px rgba(0, 0, 0, 0.4);
        }
        .gallery-item:hover .overlay {
            opacity: 1;
        }
        .gallery-image-container {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0.125rem;
            height: 220px;
            width: 100%;
            border-radius: 1.5rem;
            overflow: hidden;
        }
        .gallery-image-container img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            border-radius: 1.375rem;
            filter: drop-shadow(0 4px 6px rgba(0, 0, 0, 0.3));
        }
        .overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, rgba(255, 193, 7, 0.8), rgba(255, 152, 0, 0.8));
            opacity: 0;
            transition: opacity 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .lightbox {
            display: none;
            position: fixed;
            z-index: 999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.9);
            backdrop-filter: blur(5px);
        }
        .lightbox-content {
            margin: auto;
            display: block;
            width: 80%;
            max-width: 700px;
            max-height: 80%;
            object-fit: contain;
        }
        .close {
            position: absolute;
            top: 15px;
            right: 35px;
            color: #f1f1f1;
            font-size: 40px;
            font-weight: bold;
            cursor: pointer;
        }
        /* Hide scrollbar for horizontal gallery */
        #gallery-grid::-webkit-scrollbar {
            display: none;
        }
        #gallery-grid {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
        /* Smooth scroll animation */
        .scroll-smooth {
            scroll-behavior: smooth;
        }
    </style>
</head>
<body class="vintage-bg min-h-screen">
    
    <?php include 'includes/header.php'; ?>

    <!-- Gallery Header -->
    <section class="py-4">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="glass-effect rounded-3xl p-8 mx-auto max-w-4xl">
                <h1 class="text-4xl lg:text-5xl font-bold text-white mb-2">Gallery</h1>
                <p class="text-xl text-white opacity-90">Explore the beauty and elegance of Le Prestige Mall</p>
            </div>
        </div>
    </section>

    <!-- Gallery Categories -->
    <section class="py-2">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap justify-center gap-4 mb-8">
                <button class="gallery-filter active bg-yellow-500 hover:bg-yellow-600 text-black font-semibold py-2 px-6 rounded-full transition" data-filter="all">
                    All Photos
                </button>
                <?php
                // Get unique categories from database
                try {
                    $stmt = $pdo->query("SELECT DISTINCT category FROM gallery WHERE category IS NOT NULL AND category != '' ORDER BY category");
                    $categories = $stmt->fetchAll(PDO::FETCH_COLUMN);
                    
                    foreach($categories as $category):
                ?>
                <button class="gallery-filter glass-effect text-white hover:bg-yellow-500 hover:text-black font-semibold py-2 px-6 rounded-full transition" data-filter="<?php echo strtolower(htmlspecialchars($category)); ?>">
                    <?php echo ucfirst(htmlspecialchars($category)); ?>
                </button>
                <?php 
                    endforeach;
                } catch(PDOException $e) {
                    // If error, show default categories
                }
                ?>
            </div>
        </div>
    </section>

    <!-- Gallery Grid -->
    <section class="py-8">
        <div class="max-w-full px-4 sm:px-6 lg:px-8">
            <!-- Horizontal Scroll Container -->
            <div class="relative">
                <!-- Scroll Navigation Buttons -->
                <button id="scrollLeft" class="absolute left-0 top-1/2 transform -translate-y-1/2 z-10 bg-yellow-500 hover:bg-yellow-600 text-black p-3 rounded-full shadow-lg transition-all duration-300">
                    <i class="fas fa-chevron-left text-xl"></i>
                </button>
                <button id="scrollRight" class="absolute right-0 top-1/2 transform -translate-y-1/2 z-10 bg-yellow-500 hover:bg-yellow-600 text-black p-3 rounded-full shadow-lg transition-all duration-300">
                    <i class="fas fa-chevron-right text-xl"></i>
                </button>
                
                <!-- Horizontal Gallery Container -->
                <div id="gallery-grid" class="flex overflow-x-auto scroll-smooth gap-6 pb-4 px-12" style="scrollbar-width: none; -ms-overflow-style: none;">
                    
                    <?php
                    // Get actual images from gallery folder with specific descriptions
                    $gallery_items = [];
                    $gallery_folder = 'gallery/';
                    
                    // Define specific descriptions for gallery images
                    $image_descriptions = [
                        'g1.png' => [
                            'title' => 'Le Prestige Designer Boutique Center',
                            'description' => 'Jeddah proudly welcomes shoppers to Le Prestige, a state-of-the-art designer boutique center, which features a collection of hand-picked, internationally-renowned retailers. Easily accessed and brimming with fine shops and other amenities, Le Prestige has quickly gained attention and become renowned for sophistication and satisfaction.',
                            'category' => 'interior'
                        ],
                        'g2.png' => [
                            'title' => 'Ideal Shopping Experience',
                            'description' => 'Le Prestige is designed to provide you with the ideal shopping experience. All your favorite outlets are spread across a space that is both airy and contemporary. Its beautiful interiors invite you to leisurely stroll around and look for whatever suits your tastes and needs in jewelry, trendy clothes, shoes, and accessories.',
                            'category' => 'exterior'
                        ],
                        'g3.png' => [
                            'title' => 'Premium Landscaped Shopping Complex',
                            'description' => 'Premium parking on finely landscaped grounds is just the beginning of your journey through Le Prestige. Palm trees outline this high-end shopping complex that highlights the finest of merchandise. Shoppers will enjoy browsing and spending leisure time at Le Prestige. Whether it\'s home furnishings, classic, chic, or trendy fashions, shoes, accessories, and more, Le Prestige was created for those with discerning taste.',
                            'category' => 'exterior'
                        ],
                        'g4.png' => [
                            'title' => 'VIP Shopping Convenience',
                            'description' => 'Designed with the ultimate shopping experience in mind, Le Prestige makes available VIP entrances at both the northern and southern ends of the mall. To maximize your shopping convenience, Le Prestige provides professional, multilingual concierges at your service.',
                            'category' => 'interior'
                        ],
                        'g5.png' => [
                            'title' => '51 Specialty Shops Paradise',
                            'description' => 'Boasting 51 specialty shops situated within a gorgeous, multilevel facility on spacious, tree-lined grounds, Le Prestige appeals to retailers, customers, and investors alike. Come indulge your shopping fantasy!',
                            'category' => 'stores'
                        ],
                        'g6.png' => [
                            'title' => 'Airy Interior Shopping Experience',
                            'description' => 'The lovely, airy interior of Le Prestige invites leisurely strolling through its multitude of high-end shops. Shoppers can discover an amazing collection of merchandise from jewelry to the latest fashion trends in clothing, shoes, and accessories.',
                            'category' => 'interior'
                        ],
                        'g7.png' => [
                            'title' => 'Upscale Dining Experience',
                            'description' => 'Enjoy upscale dining in an elegant atmosphere that lies just steps away from the shops. Le Prestige offers a number of fine dining facilities in which you can unwind and partake in an array of exquisite food.',
                            'category' => 'dining'
                        ],
                        'g8.png' => [
                            'title' => 'Eighth Wonder of the Arabian World',
                            'description' => 'Shoppers will be dazzled by the grandiose surroundings. Walls of glass adorn the entrances allowing brilliant sunlight to stream in. Multi-level ceilings with accent lighting accentuate the exquisite architecture. Premium acoustics allow shoppers, retailers, and investors to converse with ease in a glorious setting. Come visit Le Prestige and experience the eighth wonder of the Arabian world!',
                            'category' => 'interior'
                        ]
                    ];
                    
                    // Scan gallery folder for images

                    // Load gallery images from database
                    $gallery_items = [];
                    try {
                        $stmt = $pdo->query("SELECT * FROM gallery ORDER BY created_at DESC");
                        $gallery_items = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    } catch(PDOException $e) {}

                    // Gradient backgrounds like stores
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
                    foreach($gallery_items as $item): 
                        $gradientClass = $gradients[$index % count($gradients)];
                        $index++;
                    ?>
                    <div class="gallery-item glass-effect rounded-3xl overflow-hidden <?php echo htmlspecialchars($item['category']); ?> flex-shrink-0 w-96 store-card p-2" data-category="<?php echo htmlspecialchars($item['category']); ?>">
                        <div class="flex flex-col h-full">
                            <!-- Image Section with Gradient Background -->
                            <div class="gallery-image-container relative <?php echo $gradientClass; ?>" style="height: 220px; display: flex; align-items: center; justify-content: center; padding: 0.125rem;">
                                <img src="<?php echo htmlspecialchars($item['image_url']); ?>" alt="<?php echo htmlspecialchars($item['title']); ?>" 
                                     class="transition-transform duration-300 cursor-pointer w-full h-full object-contain bg-white" 
                                     onclick="openLightbox('<?php echo htmlspecialchars($item['image_url']); ?>', '<?php echo htmlspecialchars($item['title']); ?>', '<?php echo isset($item['description']) ? htmlspecialchars($item['description']) : ''; ?>')">
                                <div class="overlay">
                                    <div class="text-center">
                                        <i class="fas fa-search-plus text-white text-3xl mb-2"></i>
                                        <p class="text-white font-semibold">Click to Enlarge</p>
                                    </div>
                                </div>
                            </div>
                            <!-- Description Section -->
                            <div class="p-8 flex-1 flex flex-col">
                                <div class="flex justify-between items-start mb-4">
                                    <h3 class="text-2xl font-bold text-white"><?php echo htmlspecialchars($item['title']); ?></h3>
                                    <span class="bg-yellow-500 text-black text-sm px-3 py-1 rounded-full font-semibold capitalize">
                                        <?php echo htmlspecialchars($item['category']); ?>
                                    </span>
                                </div>
                                <?php if (!empty($item['description'])): ?>
                                <p class="text-white opacity-80 leading-relaxed text-base mb-5 flex-1"><?php echo substr($item['description'], 0, 150) . '...'; ?></p>
                                <?php endif; ?>
                                <div class="mt-auto">
                                    <button onclick="openLightbox('<?php echo htmlspecialchars($item['image_url']); ?>', '<?php echo htmlspecialchars($item['title']); ?>', '<?php echo isset($item['description']) ? htmlspecialchars($item['description']) : ''; ?>')" class="bg-yellow-500 hover:bg-yellow-600 text-black font-semibold py-3 px-5 rounded-lg transition w-full">
                                        <i class="fas fa-search-plus mr-2"></i>View Full Image
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>

                </div>
            </div>
        </div>
    </section>

    <!-- Gallery Statistics -->
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="glass-effect rounded-3xl p-8">
                <h2 class="text-3xl font-bold text-white text-center mb-8">Gallery Statistics</h2>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                    <div class="text-center">
                        <div class="text-3xl font-bold text-yellow-300 mb-2">50+</div>
                        <p class="text-white opacity-80">Interior Photos</p>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-yellow-300 mb-2">100+</div>
                        <p class="text-white opacity-80">Store Images</p>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-yellow-300 mb-2">25+</div>
                        <p class="text-white opacity-80">Event Photos</p>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-yellow-300 mb-2">30+</div>
                        <p class="text-white opacity-80">Dining Spaces</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Lightbox Modal -->
    <div id="lightbox" class="lightbox" onclick="closeLightbox()">
        <span class="close" onclick="closeLightbox()">&times;</span>
        <img class="lightbox-content" id="lightbox-img">
        <div id="lightbox-caption" class="text-center text-white mt-4 text-xl"></div>
    </div>

    <?php include 'includes/footer.php'; ?>

    <script>
        // Gallery Filter Functionality
        const filterButtons = document.querySelectorAll('.gallery-filter');
        const galleryItems = document.querySelectorAll('.gallery-item');

        filterButtons.forEach(button => {
            button.addEventListener('click', () => {
                // Remove active class from all buttons
                filterButtons.forEach(btn => {
                    btn.classList.remove('active', 'bg-yellow-500', 'text-black');
                    btn.classList.add('glass-effect', 'text-white');
                });

                // Add active class to clicked button
                button.classList.add('active', 'bg-yellow-500', 'text-black');
                button.classList.remove('glass-effect', 'text-white');

                const filter = button.getAttribute('data-filter');

                // Filter gallery items
                galleryItems.forEach(item => {
                    const itemCategory = item.getAttribute('data-category').toLowerCase();
                    const filterLower = filter.toLowerCase();
                    
                    if (filter === 'all' || itemCategory === filterLower) {
                        item.style.display = 'flex';
                        setTimeout(() => {
                            item.style.opacity = '1';
                            item.style.transform = 'scale(1)';
                        }, 100);
                    } else {
                        item.style.opacity = '0';
                        item.style.transform = 'scale(0.8)';
                        setTimeout(() => {
                            item.style.display = 'none';
                        }, 300);
                    }
                });
            });
        });

        // Lightbox Functionality
        function openLightbox(src, title, description = '') {
            const lightbox = document.getElementById('lightbox');
            const lightboxImg = document.getElementById('lightbox-img');
            const lightboxCaption = document.getElementById('lightbox-caption');

            lightbox.style.display = 'block';
            lightboxImg.src = src;
            
            // Display title and description
            let captionHTML = '<h3 class="text-xl font-bold mb-2">' + title + '</h3>';
            if (description && description.trim() !== '') {
                captionHTML += '<p class="text-sm opacity-90 leading-relaxed max-w-2xl mx-auto">' + description + '</p>';
            }
            lightboxCaption.innerHTML = captionHTML;

            // Prevent body scroll when lightbox is open
            document.body.style.overflow = 'hidden';
        }

        function closeLightbox() {
            const lightbox = document.getElementById('lightbox');
            lightbox.style.display = 'none';
            
            // Restore body scroll
            document.body.style.overflow = 'auto';
        }

        // Close lightbox with Escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeLightbox();
            }
        });

        // Horizontal Scroll Functionality
        function initializeHorizontalScroll() {
            const galleryContainer = document.getElementById('gallery-grid');
            const scrollLeftBtn = document.getElementById('scrollLeft');
            const scrollRightBtn = document.getElementById('scrollRight');
            
            if (!galleryContainer || !scrollLeftBtn || !scrollRightBtn) return;
            
            const scrollAmount = 400; // Amount to scroll in pixels
            
            scrollLeftBtn.addEventListener('click', () => {
                galleryContainer.scrollBy({
                    left: -scrollAmount,
                    behavior: 'smooth'
                });
            });
            
            scrollRightBtn.addEventListener('click', () => {
                galleryContainer.scrollBy({
                    left: scrollAmount,
                    behavior: 'smooth'
                });
            });
            
            // Update button visibility based on scroll position
            function updateScrollButtons() {
                const isAtStart = galleryContainer.scrollLeft <= 0;
                const isAtEnd = galleryContainer.scrollLeft >= (galleryContainer.scrollWidth - galleryContainer.clientWidth);
                
                scrollLeftBtn.style.opacity = isAtStart ? '0.5' : '1';
                scrollRightBtn.style.opacity = isAtEnd ? '0.5' : '1';
                scrollLeftBtn.style.pointerEvents = isAtStart ? 'none' : 'auto';
                scrollRightBtn.style.pointerEvents = isAtEnd ? 'none' : 'auto';
            }
            
            // Listen for scroll events to update buttons
            galleryContainer.addEventListener('scroll', updateScrollButtons);
            
            // Initial button state
            updateScrollButtons();
            
            // Keyboard navigation
            document.addEventListener('keydown', (e) => {
                if (e.key === 'ArrowLeft') {
                    e.preventDefault();
                    scrollLeftBtn.click();
                } else if (e.key === 'ArrowRight') {
                    e.preventDefault();
                    scrollRightBtn.click();
                }
            });
        }

        // Initialize gallery
        document.addEventListener('DOMContentLoaded', function() {
            // Add smooth transitions to gallery items
            galleryItems.forEach(item => {
                item.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
            });
            
            // Initialize horizontal scroll functionality
            initializeHorizontalScroll();
        });
    </script>

</body>
</html>