<?php 
session_start();
include 'config.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Special Offers - <?php echo SITE_NAME; ?></title>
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
        .offer-image-container {
            height: 220px;
            width: 100%;
        }
        .offer-image-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
    </style>
</head>
<body class="vintage-bg min-h-screen">
    
    <?php include 'includes/header.php'; ?>

    <!-- Page Header -->
    <section class="py-4">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="glass-effect rounded-3xl p-12 mx-auto max-w-4xl">
                <h1 class="text-4xl font-bold text-white mb-4">Special Offers & Deals</h1>
                <p class="text-xl text-white opacity-90">Save big with our exclusive mall-wide promotions</p>
            </div>
        </div>
    </section>

    <!-- Featured Offers -->
    <section class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-white text-center mb-12">Featured Deals</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php
                // Get offers from database
                $offers = [];
                $image_column = 'image_url';
                try {
                    // Check if table exists and what image column to use
                    $stmt = $pdo->query("SHOW COLUMNS FROM offers");
                    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    $column_names = array_column($columns, 'Field');
                    
                    if (in_array('image', $column_names) && !in_array('image_url', $column_names)) {
                        $image_column = 'image';
                    }
                    
                    // Get all active offers (remove date restriction to debug)
                    $stmt = $pdo->query("SELECT * FROM offers WHERE status = 'active' ORDER BY created_at DESC");
                    $offers = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    
                    // Debug: Log the query result
                    error_log("Offers found: " . count($offers));
                    foreach($offers as $offer) {
                        error_log("Offer: " . $offer['title'] . " - Valid until: " . ($offer['valid_until'] ?? 'NULL'));
                    }
                    
                } catch(PDOException $e) {
                    // Database error - continue with empty array
                    error_log("Database error in offers: " . $e->getMessage());
                }

                // If no database offers, show fallback static offers
                if (empty($offers)) {
                    $offers = [
                        [
                            'title' => 'Jeddah Mall Exclusive',
                            'discount_percentage' => 60,
                            'description' => 'Special discounts exclusively for Le Prestige Mall Jeddah shoppers on premium brands',
                            'valid_until' => '2025-10-15',
                            'store_name' => 'Le Prestige Mall - All Stores',
                            $image_column => ''
                        ],
                        [
                            'title' => 'Saudi Weekend Sale',
                            'discount_percentage' => 45,
                            'description' => 'Weekend special offers for Saudi Arabian families at Le Prestige Mall',
                            'valid_until' => '2025-10-12',
                            'store_name' => 'Le Prestige Mall - Fashion & Electronics',
                            $image_column => ''
                        ],
                        [
                            'title' => 'Red Sea Coast Special',
                            'discount_percentage' => 30,
                            'description' => 'Exclusive coastal mall offers for beauty and lifestyle products',
                            'valid_until' => '2025-10-20',
                            'store_name' => 'Le Prestige Mall - Beauty & Wellness',
                            $image_column => ''
                        ]
                    ];
                }
                
                // Define gradient backgrounds for offers
                $offer_gradients = [
                    'bg-gradient-to-br from-violet-500 via-purple-500 to-blue-500',
                    'bg-gradient-to-br from-pink-400 via-red-400 to-orange-400',
                    'bg-gradient-to-br from-green-400 via-blue-500 to-purple-600',
                    'bg-gradient-to-br from-yellow-400 via-red-500 to-pink-500',
                    'bg-gradient-to-br from-blue-400 via-indigo-500 to-purple-600',
                    'bg-gradient-to-br from-teal-400 via-green-500 to-blue-500'
                ];
                
                $offer_index = 0;
                foreach($offers as $offer): 
                    $image_url = $offer[$image_column] ?? '';
                    $gradient_class = $offer_gradients[$offer_index % count($offer_gradients)];
                    $offer_index++;
                ?>
                <div class="glass-effect rounded-2xl overflow-hidden hover:scale-105 transition transform flex flex-col h-full">
                    <?php if (!empty($image_url)): ?>
                        <div class="offer-image-container">
                            <img src="<?php echo htmlspecialchars($image_url); ?>" 
                                 alt="<?php echo htmlspecialchars($offer['title']); ?>"
                                 onerror="this.parentElement.style.display='none';">
                        </div>
                    <?php else: ?>
                        <div class="offer-image-container bg-gray-700 flex items-center justify-center">
                            <i class="fas fa-percent text-white text-4xl opacity-70"></i>
                        </div>
                    <?php endif; ?>
                    <div class="bg-gradient-to-r from-green-600 to-yellow-500 p-6 text-center">
                        <h3 class="text-xl font-bold text-white mb-2"><?php echo htmlspecialchars($offer['title']); ?></h3>
                        <div class="text-2xl font-black text-white"><?php echo $offer['discount_percentage']; ?>% OFF</div>
                    </div>
                    <div class="p-6 flex-1 flex flex-col">
                        <p class="text-white mb-4 flex-1"><?php echo htmlspecialchars($offer['description']); ?></p>
                        <div class="space-y-2 text-sm text-white opacity-80 mb-4">
                            <p><i class="fas fa-calendar mr-2"></i>Valid until: <?php echo date('M d, Y', strtotime($offer['valid_until'])); ?></p>
                            <p><i class="fas fa-store mr-2"></i><?php echo htmlspecialchars($offer['store_name']); ?></p>
                            <?php if (isset($offer['valid_from'])): ?>
                                <p><i class="fas fa-calendar-check mr-2"></i>Valid from: <?php echo date('M d, Y', strtotime($offer['valid_from'])); ?></p>
                            <?php endif; ?>
                        </div>
                        <button class="w-full bg-yellow-500 hover:bg-yellow-600 text-black font-bold py-3 rounded-lg transition">
                            Get This Deal
                        </button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <?php if (empty($offers)): ?>
                <div class="text-center py-12">
                    <div class="glass-effect rounded-2xl p-8 max-w-md mx-auto">
                        <i class="fas fa-tags text-yellow-400 text-4xl mb-4"></i>
                        <h3 class="text-xl font-bold text-white mb-2">No Active Offers</h3>
                        <p class="text-white opacity-70">Check back soon for amazing deals and promotions!</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- How to Redeem -->
    <section class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="glass-effect rounded-2xl p-8">
                <div class="text-center mb-8">
                    <h2 class="text-2xl font-bold text-white">How to Redeem Offers</h2>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="text-center">
                        <div class="bg-yellow-500 text-black w-12 h-12 rounded-full flex items-center justify-center mx-auto mb-4 font-bold text-xl">1</div>
                        <h3 class="text-white font-semibold mb-2">Choose Your Deal</h3>
                        <p class="text-white opacity-80 text-sm">Browse through our amazing offers and select the ones you like</p>
                    </div>
                    <div class="text-center">
                        <div class="bg-yellow-500 text-black w-12 h-12 rounded-full flex items-center justify-center mx-auto mb-4 font-bold text-xl">2</div>
                        <h3 class="text-white font-semibold mb-2">Visit the Store</h3>
                        <p class="text-white opacity-80 text-sm">Go to the participating store and shop for your favorite items</p>
                    </div>
                    <div class="text-center">
                        <div class="bg-yellow-500 text-black w-12 h-12 rounded-full flex items-center justify-center mx-auto mb-4 font-bold text-xl">3</div>
                        <h3 class="text-white font-semibold mb-2">Show Offer Code</h3>
                        <p class="text-white opacity-80 text-sm">Present the offer code at checkout to get your discount</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

</body>
</html>