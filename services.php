<?php 
session_start();
include 'config.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Services - <?php echo SITE_NAME; ?></title>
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
        .service-card {
            transition: all 0.3s ease;
        }
        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        }
        .text-enhanced {
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.8);
            background: rgba(0, 0, 0, 0.3);
            padding: 20px;
            border-radius: 15px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .service-icon {
            background: linear-gradient(135deg, #ffd700, #ffed4e);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-size: 3rem;
        }
    </style>
</head>
<body class="vintage-bg min-h-screen">

    <?php include 'includes/header.php'; ?>

    <!-- Page Header -->
    <div class="container mx-auto px-4 py-8">
        <div class="text-enhanced text-center mb-12">
            <h1 class="text-5xl font-bold text-white mb-4">
                <i class="fas fa-concierge-bell text-yellow-400 mr-4"></i>
                Mall Services
            </h1>
            <p class="text-xl text-gray-200 max-w-3xl mx-auto">
                Discover the comprehensive range of services available at <?php echo SITE_NAME; ?> to enhance your shopping experience.
            </p>
        </div>

        <!-- Services Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
            
            <!-- Concierge Services -->
            <div class="service-card glass-effect rounded-xl p-8 text-center">
                <div class="service-icon mb-6">
                    <i class="fas fa-concierge-bell"></i>
                </div>
                <h3 class="text-2xl font-bold text-white mb-4">Concierge Services</h3>
                <p class="text-gray-200 mb-6">
                    Our professional concierge team is available to assist with information, directions, and special requests.
                </p>
                <ul class="text-gray-300 text-left space-y-2">
                    <li><i class="fas fa-check text-yellow-400 mr-2"></i>Information & Directions</li>
                    <li><i class="fas fa-check text-yellow-400 mr-2"></i>Special Assistance</li>
                    <li><i class="fas fa-check text-yellow-400 mr-2"></i>Event Information</li>
                    <li><i class="fas fa-check text-yellow-400 mr-2"></i>Store Locations</li>
                </ul>
            </div>

            <!-- Valet Parking -->
            <div class="service-card glass-effect rounded-xl p-8 text-center">
                <div class="service-icon mb-6">
                    <i class="fas fa-car"></i>
                </div>
                <h3 class="text-2xl font-bold text-white mb-4">Valet Parking</h3>
                <p class="text-gray-200 mb-6">
                    Convenient valet parking service available at the main entrance for a premium shopping experience.
                </p>
                <ul class="text-gray-300 text-left space-y-2">
                    <li><i class="fas fa-check text-yellow-400 mr-2"></i>Main Entrance Available</li>
                    <li><i class="fas fa-check text-yellow-400 mr-2"></i>Professional Attendants</li>
                    <li><i class="fas fa-check text-yellow-400 mr-2"></i>Secure Vehicle Handling</li>
                    <li><i class="fas fa-check text-yellow-400 mr-2"></i>Quick Service</li>
                </ul>
            </div>

            <!-- Prayer Room -->
            <div class="service-card glass-effect rounded-xl p-8 text-center">
                <div class="service-icon mb-6">
                    <i class="fas fa-place-of-worship"></i>
                </div>
                <h3 class="text-2xl font-bold text-white mb-4">Prayer Room</h3>
                <p class="text-gray-200 mb-6">
                    Clean and peaceful prayer facilities for all visitors, with separate areas for men and women.
                </p>
                <ul class="text-gray-300 text-left space-y-2">
                    <li><i class="fas fa-check text-yellow-400 mr-2"></i>Separate Areas</li>
                    <li><i class="fas fa-check text-yellow-400 mr-2"></i>Ablution Facilities</li>
                    <li><i class="fas fa-check text-yellow-400 mr-2"></i>Prayer Mats Available</li>
                    <li><i class="fas fa-check text-yellow-400 mr-2"></i>Qibla Direction Marked</li>
                </ul>
            </div>

            <!-- ATM Services -->
            <div class="service-card glass-effect rounded-xl p-8 text-center">
                <div class="service-icon mb-6">
                    <i class="fas fa-credit-card"></i>
                </div>
                <h3 class="text-2xl font-bold text-white mb-4">ATM Services</h3>
                <p class="text-gray-200 mb-6">
                    Multiple ATMs from major Saudi banks located throughout the mall for your convenience.
                </p>
                <ul class="text-gray-300 text-left space-y-2">
                    <li><i class="fas fa-check text-yellow-400 mr-2"></i>Major Saudi Banks</li>
                    <li><i class="fas fa-check text-yellow-400 mr-2"></i>24/7 Availability</li>
                    <li><i class="fas fa-check text-yellow-400 mr-2"></i>Multiple Locations</li>
                    <li><i class="fas fa-check text-yellow-400 mr-2"></i>Secure Environment</li>
                </ul>
            </div>

            <!-- Free WiFi -->
            <div class="service-card glass-effect rounded-xl p-8 text-center">
                <div class="service-icon mb-6">
                    <i class="fas fa-wifi"></i>
                </div>
                <h3 class="text-2xl font-bold text-white mb-4">Free WiFi</h3>
                <p class="text-gray-200 mb-6">
                    Complimentary high-speed internet access throughout the mall for all visitors.
                </p>
                <ul class="text-gray-300 text-left space-y-2">
                    <li><i class="fas fa-check text-yellow-400 mr-2"></i>Mall-wide Coverage</li>
                    <li><i class="fas fa-check text-yellow-400 mr-2"></i>High-Speed Connection</li>
                    <li><i class="fas fa-check text-yellow-400 mr-2"></i>Easy Registration</li>
                    <li><i class="fas fa-check text-yellow-400 mr-2"></i>Secure Network</li>
                </ul>
            </div>

            <!-- Baby Care -->
            <div class="service-card glass-effect rounded-xl p-8 text-center">
                <div class="service-icon mb-6">
                    <i class="fas fa-baby"></i>
                </div>
                <h3 class="text-2xl font-bold text-white mb-4">Baby Care Center</h3>
                <p class="text-gray-200 mb-6">
                    Fully equipped baby care facilities for families with young children.
                </p>
                <ul class="text-gray-300 text-left space-y-2">
                    <li><i class="fas fa-check text-yellow-400 mr-2"></i>Changing Stations</li>
                    <li><i class="fas fa-check text-yellow-400 mr-2"></i>Nursing Areas</li>
                    <li><i class="fas fa-check text-yellow-400 mr-2"></i>Baby Supplies</li>
                    <li><i class="fas fa-check text-yellow-400 mr-2"></i>Comfortable Seating</li>
                </ul>
            </div>

            <!-- Shopping Cart Service -->
            <div class="service-card glass-effect rounded-xl p-8 text-center">
                <div class="service-icon mb-6">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <h3 class="text-2xl font-bold text-white mb-4">Shopping Carts</h3>
                <p class="text-gray-200 mb-6">
                    Complimentary shopping carts and trolleys available at all main entrances.
                </p>
                <ul class="text-gray-300 text-left space-y-2">
                    <li><i class="fas fa-check text-yellow-400 mr-2"></i>Various Sizes Available</li>
                    <li><i class="fas fa-check text-yellow-400 mr-2"></i>Child-Friendly Options</li>
                    <li><i class="fas fa-check text-yellow-400 mr-2"></i>Well-maintained</li>
                    <li><i class="fas fa-check text-yellow-400 mr-2"></i>Easy to Handle</li>
                </ul>
            </div>

            <!-- Currency Exchange -->
            <div class="service-card glass-effect rounded-xl p-8 text-center">
                <div class="service-icon mb-6">
                    <i class="fas fa-exchange-alt"></i>
                </div>
                <h3 class="text-2xl font-bold text-white mb-4">Currency Exchange</h3>
                <p class="text-gray-200 mb-6">
                    Professional currency exchange services with competitive rates for international visitors.
                </p>
                <ul class="text-gray-300 text-left space-y-2">
                    <li><i class="fas fa-check text-yellow-400 mr-2"></i>Major Currencies</li>
                    <li><i class="fas fa-check text-yellow-400 mr-2"></i>Competitive Rates</li>
                    <li><i class="fas fa-check text-yellow-400 mr-2"></i>Licensed Service</li>
                    <li><i class="fas fa-check text-yellow-400 mr-2"></i>Quick Processing</li>
                </ul>
            </div>

            <!-- Package Delivery -->
            <div class="service-card glass-effect rounded-xl p-8 text-center">
                <div class="service-icon mb-6">
                    <i class="fas fa-truck"></i>
                </div>
                <h3 class="text-2xl font-bold text-white mb-4">Package Delivery</h3>
                <p class="text-gray-200 mb-6">
                    Home delivery service available for large purchases from participating stores.
                </p>
                <ul class="text-gray-300 text-left space-y-2">
                    <li><i class="fas fa-check text-yellow-400 mr-2"></i>Same-Day Delivery</li>
                    <li><i class="fas fa-check text-yellow-400 mr-2"></i>Jeddah Area Coverage</li>
                    <li><i class="fas fa-check text-yellow-400 mr-2"></i>Secure Handling</li>
                    <li><i class="fas fa-check text-yellow-400 mr-2"></i>Tracking Available</li>
                </ul>
            </div>
        </div>

        <!-- Additional Services Information -->
        <div class="glass-effect rounded-xl p-8 mb-12">
            <h2 class="text-3xl font-bold text-white mb-6 text-center">
                <i class="fas fa-info-circle text-yellow-400 mr-3"></i>
                Additional Information
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div>
                    <h3 class="text-xl font-bold text-yellow-400 mb-4">Service Hours</h3>
                    <p class="text-gray-200 mb-4"><?php echo MALL_HOURS; ?></p>
                    
                    <h3 class="text-xl font-bold text-yellow-400 mb-4">Special Assistance</h3>
                    <p class="text-gray-200 mb-4">
                        Our staff is trained to provide assistance to visitors with special needs. 
                        Please approach any of our team members or visit the information desk for help.
                    </p>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-yellow-400 mb-4">Contact Information</h3>
                    <div class="space-y-2 text-gray-200">
                        <p><i class="fas fa-phone text-yellow-400 mr-2"></i><?php echo SITE_PHONE; ?></p>
                        <p><i class="fas fa-envelope text-yellow-400 mr-2"></i><?php echo SITE_EMAIL; ?></p>
                        <p><i class="fas fa-map-marker-alt text-yellow-400 mr-2"></i><?php echo SITE_ADDRESS; ?></p>
                    </div>
                    
                    <h3 class="text-xl font-bold text-yellow-400 mb-4 mt-6">Emergency Services</h3>
                    <p class="text-gray-200">
                        In case of emergencies, please contact mall security immediately. 
                        Emergency phones are located throughout the mall.
                    </p>
                </div>
            </div>
        </div>

        <!-- Call to Action -->
        <div class="text-center">
            <div class="glass-effect rounded-xl p-8">
                <h2 class="text-3xl font-bold text-white mb-4">Need More Information?</h2>
                <p class="text-gray-200 mb-6">
                    Visit our customer service desk or contact us for any additional assistance you may need.
                </p>
                <div class="space-x-4">
                    <a href="customer_service.php" class="inline-block bg-yellow-500 hover:bg-yellow-600 text-black font-bold py-3 px-8 rounded-lg transition-all duration-300 transform hover:scale-105">
                        <i class="fas fa-headset mr-2"></i>
                        Customer Service
                    </a>
                    <a href="contact.php" class="inline-block bg-transparent border-2 border-yellow-400 text-yellow-400 hover:bg-yellow-400 hover:text-black font-bold py-3 px-8 rounded-lg transition-all duration-300 transform hover:scale-105">
                        <i class="fas fa-phone mr-2"></i>
                        Contact Us
                    </a>
                </div>
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>

</body>
</html>