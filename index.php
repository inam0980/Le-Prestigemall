<!DOCTYPE html>
<?php session_start(); ?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="image/logo_icon100.png">
    <link rel="shortcut icon" type="image/png" href="image/logo_icon100.png">
    <link rel="apple-touch-icon" href="image/logo_icon100.png">
    
    <!-- SEO Meta Tags -->
    <meta name="description" content="Le Prestige Mall - The eighth wonder of the Arabian world. Premium shopping destination in Jeddah featuring luxury brands, dining, and entertainment.">
    <meta name="keywords" content="Le Prestige Mall, Jeddah Mall, Shopping Center, Luxury Shopping, Saudi Arabia, Jeddah Shopping">
    <meta name="author" content="Le Prestige Mall">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://leprestigemall.com/">
    <meta property="og:title" content="Le Prestige Mall - Shopping Paradise">
    <meta property="og:description" content="The eighth wonder of the Arabian world. Premium shopping destination in Jeddah.">
    <meta property="og:image" content="https://leprestigemall.com/image/logo_icon100.png">
    
    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="https://leprestigemall.com/">
    <meta property="twitter:title" content="Le Prestige Mall - Shopping Paradise">
    <meta property="twitter:description" content="The eighth wonder of the Arabian world. Premium shopping destination in Jeddah.">
    <meta property="twitter:image" content="https://leprestigemall.com/image/logo_icon100.png">
    
    <title>Le Prestige Mall - Shopping Paradise</title>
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
        .text-enhanced {
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.8);
            background: rgba(0, 0, 0, 0.3);
            padding: 20px;
            border-radius: 15px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
    </style>
</head>
<body class="vintage-bg min-h-screen">
    
    <?php include 'config.php'; ?>
    <?php include 'includes/header.php'; ?>

    <!-- Logout Success Message -->
    <?php if (isset($_GET['logout']) && $_GET['logout'] == 'success'): ?>
    <section class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-green-500 bg-opacity-20 border border-green-500 rounded-lg p-4 text-center">
                <p class="text-green-200 font-semibold flex items-center justify-center">
                    <i class="fas fa-check-circle mr-2"></i>
                    You have been successfully logged out. Thank you for visiting Le Prestige Mall!
                </p>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Hero Section -->
    <section class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <!-- Text Content -->
                <div class="glass-effect rounded-3xl p-6 lg:p-8">
                    <div class="text-center mb-6">
                        <div class="inline-block bg-gradient-to-r from-amber-400 via-yellow-500 to-amber-400 bg-clip-text text-transparent text-5xl font-extrabold mb-3" style="line-height: 1.2; padding: 0.2rem 0;">
                            Le Prestige Mall
                        </div>
                        <h2 class="text-xl font-semibold text-white mb-2" style="text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.9);">
                            The Kingdom's Premier Luxury Destination
                        </h2>
                        <p class="text-sm text-yellow-300 mb-2 font-medium" style="text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.8);">
                            أهلاً وسهلاً - Welcome to Excellence
                        </p>
                        <div class="w-32 h-0.5 bg-gradient-to-r from-transparent via-yellow-400 to-transparent mx-auto"></div>
                    </div>
                    <div class="space-y-4 mb-6">
                        <p class="text-base leading-relaxed text-white font-medium text-center" style="text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.7);">
                            Discover the utmost in luxury shopping—Le Prestige, Saudi Arabia's breakthrough designer boutique center. Discerning shoppers from around the world are drawn to the posh atmosphere, top-notch retailers, and sumptuous services found at Le Prestige.
                        </p>
                        <p class="text-base font-bold text-white text-center" style="text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.8);">
                            Enjoy VIP access and concierge services, fine dining, and an array of unique artisan goods. An unparalleled shopping experience awaits!
                        </p>
                        <div class="bg-yellow-500 bg-opacity-20 rounded-lg p-4 border border-yellow-400 border-opacity-50" style="backdrop-filter: blur(5px);">
                            <p class="text-yellow-200 font-bold mb-2 text-base" style="text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.7);">
                                <i class="fas fa-map-marker-alt mr-2"></i>Prime Location
                            </p>
                            <p class="text-white font-bold text-sm" style="text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.7);">
                                Le Prestige is conveniently located just minutes from the Red Sea corniche on King Abdul Aziz Road at South Sari Street.
                            </p>
                        </div>
                        <p class="text-white font-bold italic text-sm text-center" style="text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.8);">
                            For more information about Le Prestige, please contact us.
                        </p>
                    </div>
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="stores.php" class="bg-yellow-500 hover:bg-yellow-600 text-black font-bold py-3 px-8 rounded-full transition transform hover:scale-105 text-center">
                            <i class="fas fa-store mr-2"></i>Explore Stores
                        </a>
                        <a href="contact.php" class="glass-effect text-white font-bold py-3 px-8 rounded-full hover:bg-white hover:text-black transition text-center">
                            <i class="fas fa-phone mr-2"></i>اتصل بنا Contact Us
                        </a>
                    </div>
                </div>
                
                <!-- Image Content -->
                <div class="glass-effect rounded-3xl p-4">
                    <img src="image/main.jpg" alt="Le Prestige Mall Interior" class="w-full h-auto rounded-2xl shadow-2xl">
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Categories -->
    <section class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-6">
                <h3 class="text-3xl font-bold text-white mb-4">Shop by Category</h3>
                <p class="text-white opacity-80">Find exactly what you're looking for</p>
            </div>
            
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-6">
                <?php
                // Fetch categories from actual stores in database
                $categories = [];
                try {
                    if (!isset($pdo)) {
                        throw new Exception("Database connection not available");
                    }
                    // Get distinct categories from stores table with counts
                    $stmt = $pdo->query("SELECT category, COUNT(*) as count FROM stores WHERE status='active' AND category IS NOT NULL AND category != '' GROUP BY category ORDER BY category");
                    $db_categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    
                    // Default icons for different categories
                    $category_icons = [
                        'Fashion' => 'fas fa-tshirt',
                        'Electronics' => 'fas fa-mobile-alt',
                        'Food & Dining' => 'fas fa-utensils',
                        'Beauty & Health' => 'fas fa-heart',
                        'Sports & Recreation' => 'fas fa-dumbbell',
                        'Cafe' => 'fas fa-coffee',
                        'Chocolatier' => 'fas fa-candy-cane',
                        'Juice' => 'fas fa-glass-whiskey',
                        'Office' => 'fas fa-building',
                        'Luxury Jewelry' => 'fas fa-gem',
                        'Healthcare' => 'fas fa-heartbeat'
                    ];
                    
                    if (!empty($db_categories)) {
                        foreach($db_categories as $cat) {
                            $categories[] = [
                                'name' => $cat['category'],
                                'icon' => $category_icons[$cat['category']] ?? 'fas fa-shopping-bag',
                                'count' => $cat['count'] . ' Store' . ($cat['count'] > 1 ? 's' : ''),
                                'description' => 'Browse ' . $cat['category'] . ' stores'
                            ];
                        }
                    }
                } catch(Exception $e) {
                    $categories = [];
                    // Debug: Uncomment to see error
                    // echo "<!-- Error: " . $e->getMessage() . " -->";
                }
                
                // If no categories in database, show message
                if (empty($categories)): ?>
                    <div class="col-span-full text-center text-white opacity-80 py-12">
                        <p class="text-lg">📦 No categories available yet. Please add categories from the admin panel.</p>
                    </div>
                <?php else:
                    foreach($categories as $category): ?>
                    <a href="stores.php?category=<?php echo urlencode($category['name']); ?>" class="glass-effect rounded-2xl p-6 text-center hover:scale-105 transition transform cursor-pointer group h-full flex flex-col justify-center no-underline"
                         title="<?php echo htmlspecialchars($category['description']); ?>">
                        <div class="text-4xl text-yellow-300 mb-4 group-hover:text-yellow-400 transition">
                            <i class="<?php echo htmlspecialchars($category['icon']); ?>"></i>
                        </div>
                        <h4 class="text-lg font-semibold text-white mb-2"><?php echo htmlspecialchars($category['name']); ?></h4>
                        <p class="text-sm text-white opacity-70"><?php echo htmlspecialchars($category['count']); ?></p>
                    </a>
                    <?php endforeach;
                endif; ?>
            </div>
        </div>
    </section>

    <!-- Featured Stores -->
    <section class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-6">
                <h3 class="text-3xl font-bold text-white mb-4">Featured Stores</h3>
                <p class="text-white opacity-80">Popular destinations in our mall</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php
                // Static Featured Stores - Always display these
                $featured_stores = [
                    [
                        'id' => 1,
                        'name' => 'Luxury Fashion Hub', 
                        'description' => 'Premium clothing and accessories from top designers', 
                        'floor' => 'Ground Floor',
                        'category' => 'Fashion',
                        'phone' => '+92-300-1234567',
                        'website' => 'www.luxuryfashion.com',
                        'status' => 'active', 
                        'image' => ''
                    ],
                    [
                        'id' => 2,
                        'name' => 'Tech Zone', 
                        'description' => 'Latest gadgets and electronics with warranty', 
                        'floor' => 'First Floor',
                        'category' => 'Electronics',
                        'phone' => '+92-300-2345678',
                        'website' => 'www.techzone.com',
                        'status' => 'active', 
                        'image' => ''
                    ],
                    [
                        'id' => 3,
                        'name' => 'Gourmet Corner', 
                        'description' => 'Fine dining and cafe experience with international cuisine', 
                        'floor' => 'Second Floor',
                        'category' => 'Food & Dining',
                        'phone' => '+92-300-3456789',
                        'website' => 'www.gourmetcorner.com',
                        'status' => 'active', 
                        'image' => ''
                    ],
                    [
                        'id' => 4,
                        'name' => 'Beauty Elegance', 
                        'description' => 'Cosmetics, skincare and spa services', 
                        'floor' => 'Ground Floor',
                        'category' => 'Beauty & Health',
                        'phone' => '+92-300-4567890',
                        'website' => 'www.beautyelegance.com',
                        'status' => 'active', 
                        'image' => ''
                    ],
                    [
                        'id' => 5,
                        'name' => 'Home Living', 
                        'description' => 'Furniture and home decor collection', 
                        'floor' => 'First Floor',
                        'category' => 'Home & Living',
                        'phone' => '+92-300-5678901',
                        'website' => 'www.homeliving.com',
                        'status' => 'active', 
                        'image' => ''
                    ],
                    [
                        'id' => 6,
                        'name' => 'Sports Arena', 
                        'description' => 'Sports equipment and fitness gear', 
                        'floor' => 'Second Floor',
                        'category' => 'Sports & Recreation',
                        'phone' => '+92-300-6789012',
                        'website' => 'www.sportsarena.com',
                        'status' => 'active', 
                        'image' => ''
                    ]
                ];
                
                foreach($featured_stores as $store): ?>
                <div class="glass-effect rounded-2xl overflow-hidden hover:scale-105 transition transform flex flex-col">
                    <div class="h-48 bg-gradient-to-br from-yellow-400 to-yellow-600 flex items-center justify-center">
                        <?php 
                        $imageFound = false;
                        $imageSrc = '';
                        
                        if(!empty($store['image'])) {
                            // Check different possible paths
                            $possiblePaths = [
                                'uploads/stores/' . $store['image'],
                                'uploads/' . $store['image'],
                                'stores/' . $store['image'],
                                $store['image']
                            ];
                            
                            foreach($possiblePaths as $path) {
                                if(file_exists($path)) {
                                    $imageFound = true;
                                    $imageSrc = $path;
                                    break;
                                }
                            }
                        }
                        
                        if($imageFound): ?>
                            <img src="<?php echo htmlspecialchars($imageSrc); ?>" alt="<?php echo htmlspecialchars($store['name']); ?>" class="w-full h-full object-contain bg-white">
                        <?php else: ?>
                            <i class="fas fa-store text-6xl text-white opacity-80"></i>
                        <?php endif; ?>
                    </div>
                    <div class="p-6 flex-1 flex flex-col">
                        <h4 class="text-xl font-bold text-white mb-2"><?php echo htmlspecialchars($store['name']); ?></h4>
                        <p class="text-white opacity-80 mb-4 flex-1"><?php echo htmlspecialchars($store['description'] ?? 'Premium store experience'); ?></p>
                        <div class="flex justify-between items-center mb-4">
                            <span class="text-sm text-yellow-300"><?php echo htmlspecialchars($store['floor'] ?? 'Main Floor'); ?></span>
                            <span class="text-sm text-green-400">● <?php echo ucfirst($store['status']); ?></span>
                        </div>
                        <a href="stores.php" class="w-full bg-yellow-500 hover:bg-yellow-600 text-black font-semibold py-2 rounded-lg transition text-center">
                            Visit Store
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Mall Info -->
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="glass-effect rounded-2xl p-8 text-center flex flex-col justify-center items-center">
                    <i class="fas fa-clock text-4xl text-yellow-300 mb-4"></i>
                    <h4 class="text-xl font-bold text-white mb-2">Mall Hours</h4>
                    <p class="text-white opacity-80">Mon - Sun: 10:00 AM - 10:00 PM</p>
                </div>
                <div class="glass-effect rounded-2xl p-8 text-center flex flex-col justify-center items-center">
                    <i class="fas fa-car text-4xl text-yellow-300 mb-4"></i>
                    <h4 class="text-xl font-bold text-white mb-2">Free Parking</h4>
                    <p class="text-white opacity-80">Over 1000 parking spaces available</p>
                </div>
                <div class="glass-effect rounded-2xl p-8 text-center flex flex-col justify-center items-center sm:col-span-2 lg:col-span-1">
                    <i class="fas fa-wifi text-4xl text-yellow-300 mb-4"></i>
                    <h4 class="text-xl font-bold text-white mb-2">Free WiFi</h4>
                    <p class="text-white opacity-80">High-speed internet throughout the mall</p>
                </div>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

</body>
</html>