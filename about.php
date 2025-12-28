<?php 
session_start();
include 'config.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - <?php echo SITE_NAME; ?></title>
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
        .gradient-text {
            background: linear-gradient(135deg, #ffd700, #ffed4a, #f59e0b);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
    </style>
</head>
<body class="vintage-bg min-h-screen">
    
    <?php include 'includes/header.php'; ?>

    <!-- About Hero Section -->
    <section class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-6">
                <h1 class="text-5xl font-bold gradient-text mb-4">About Le Prestige</h1>
                <p class="text-xl text-white opacity-90 mb-6">Jeddah's Premier Shopping Destination</p>
                <div class="w-32 h-1 bg-gradient-to-r from-yellow-400 to-yellow-600 mx-auto rounded-full"></div>
            </div>
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <!-- Image Content -->
                <div class="glass-effect rounded-3xl p-4">
                    <img src="image/about.png" alt="Le Prestige Mall About" class="w-full h-auto rounded-2xl shadow-2xl">
                </div>
                
                <!-- Text Content -->
                <div class="glass-effect rounded-3xl p-8 lg:p-12">
                    <h2 class="text-3xl font-bold text-white mb-8">
                        <span class="text-yellow-300">Middle East's</span> Most Prestigious Shopping Emporium
                    </h2>
                    
                    <div class="text-white space-y-6">
                        <p class="text-lg leading-relaxed opacity-90">
                            Situated within Jeddah's fastest-growing upscale designer hub, Le Prestige has become one of the Middle East's most prestigious shopping emporiums. From pampering to fine dining to elegant shopping, Le Prestige offers an unforgettable shopping experience.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-6">
                <h2 class="text-3xl font-bold text-white mb-4">What Makes Us Special</h2>
                <p class="text-white opacity-80">Discover the Le Prestige difference</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="glass-effect rounded-2xl p-8 text-center hover:scale-105 transition transform">
                    <div class="bg-yellow-500 text-black w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-6 font-bold text-2xl">
                        1
                    </div>
                    <h3 class="text-xl font-bold text-white mb-4">51 Upscale Stores</h3>
                    <p class="text-white opacity-80 leading-relaxed">
                        Browse in 51 upscale stores as you stroll through a breathtaking contemporary interior.
                    </p>
                </div>
                
                <div class="glass-effect rounded-2xl p-8 text-center hover:scale-105 transition transform">
                    <div class="bg-yellow-500 text-black w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-6 font-bold text-2xl">
                        2
                    </div>
                    <h3 class="text-xl font-bold text-white mb-4">VIP Experience</h3>
                    <p class="text-white opacity-80 leading-relaxed">
                        Enjoy the ultimate in customer service by utilizing our VIP entrances and concierge assistance.
                    </p>
                </div>
                
                <div class="glass-effect rounded-2xl p-8 text-center hover:scale-105 transition transform">
                    <div class="bg-yellow-500 text-black w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-6 font-bold text-2xl">
                        3
                    </div>
                    <h3 class="text-xl font-bold text-white mb-4">Seven Days a Week</h3>
                    <p class="text-white opacity-80 leading-relaxed">
                        Shop at your convenience—Le Prestige is open seven days a week.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Location & Accessibility -->
    <section class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="glass-effect rounded-3xl p-8">
                <div class="text-center mb-8">
                    <h2 class="text-3xl font-bold text-white mb-4">Prime Location</h2>
                    <p class="text-white opacity-80">Conveniently accessible from anywhere in Jeddah</p>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="flex items-center space-x-4">
                        <div class="bg-yellow-500 text-black p-4 rounded-full">
                            <i class="fas fa-water text-2xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-white mb-2">Red Sea Corniche</h3>
                            <p class="text-white opacity-80">Located just 3 minutes from the beautiful Red Sea corniche</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center space-x-4">
                        <div class="bg-yellow-500 text-black p-4 rounded-full">
                            <i class="fas fa-plane text-2xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-white mb-2">Airport Access</h3>
                            <p class="text-white opacity-80">Only 20 minutes from King Abdulaziz International Airport</p>
                        </div>
                    </div>
                </div>
                
                    <div class="text-center mt-8">
                        <p class="text-lg text-white opacity-90 mb-6">
                            Le Prestige can be easily accessed. Take advantage of this exquisite shopping experience.
                        </p>
                        <p class="text-white opacity-80 italic mb-6">
                            For more information about Le Prestige, please contact us.
                        </p>
                    </div>
                
                    <div class="flex flex-col sm:flex-row gap-4 justify-center mt-8">
                        <a href="contact.php" class="bg-yellow-500 hover:bg-yellow-600 text-black font-bold py-3 px-8 rounded-full transition transform hover:scale-105 text-center">
                            <i class="fas fa-phone mr-2"></i>Contact Us
                        </a>
                        <a href="stores.php" class="glass-effect text-white font-bold py-3 px-8 rounded-full hover:bg-white hover:text-black transition text-center">
                            <i class="fas fa-store mr-2"></i>Browse Stores
                        </a>
                    </div>
                </div>
            </div>
        </div>
            </div>
        </div>
    </section>

    <!-- Statistics Section -->
    <section class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <div class="glass-effect rounded-2xl p-6 text-center">
                    <div class="text-3xl font-bold text-yellow-300 mb-2">51</div>
                    <p class="text-white opacity-80 text-sm">Upscale Stores</p>
                </div>
                <div class="glass-effect rounded-2xl p-6 text-center">
                    <div class="text-3xl font-bold text-yellow-300 mb-2">7</div>
                    <p class="text-white opacity-80 text-sm">Days Open</p>
                </div>
                <div class="glass-effect rounded-2xl p-6 text-center">
                    <div class="text-3xl font-bold text-yellow-300 mb-2">3</div>
                    <p class="text-white opacity-80 text-sm">Min from Corniche</p>
                </div>
                <div class="glass-effect rounded-2xl p-6 text-center">
                    <div class="text-3xl font-bold text-yellow-300 mb-2">20</div>
                    <p class="text-white opacity-80 text-sm">Min from Airport</p>
                </div>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

</body>
</html>