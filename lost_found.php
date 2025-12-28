<?php 
session_start();
include 'config.php'; 

// Handle form submission
if ($_POST) {
    $item_type = $_POST['item_type'] ?? '';
    $description = $_POST['description'] ?? '';
    $location = $_POST['location'] ?? '';
    $date_lost = $_POST['date_lost'] ?? '';
    $contact_name = $_POST['contact_name'] ?? '';
    $contact_phone = $_POST['contact_phone'] ?? '';
    $contact_email = $_POST['contact_email'] ?? '';
    
    if ($item_type && $description && $contact_name && ($contact_phone || $contact_email)) {
        try {
            // Create lost_found table if it doesn't exist
            $pdo->exec("CREATE TABLE IF NOT EXISTS lost_found (
                id INT AUTO_INCREMENT PRIMARY KEY,
                item_type VARCHAR(100) NOT NULL,
                description TEXT NOT NULL,
                location VARCHAR(200),
                date_lost DATE,
                contact_name VARCHAR(100) NOT NULL,
                contact_phone VARCHAR(20),
                contact_email VARCHAR(100),
                status ENUM('reported', 'found', 'returned') DEFAULT 'reported',
                reported_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            )");
            
            $stmt = $pdo->prepare("INSERT INTO lost_found (item_type, description, location, date_lost, contact_name, contact_phone, contact_email) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$item_type, $description, $location, $date_lost, $contact_name, $contact_phone, $contact_email]);
            
            $success_message = "Your lost item report has been submitted successfully. We will contact you if we find your item.";
        } catch (PDOException $e) {
            $error_message = "Sorry, there was an error submitting your report. Please try again or contact our customer service.";
        }
    } else {
        $error_message = "Please fill in all required fields.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lost & Found - <?php echo SITE_NAME; ?></title>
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
                <i class="fas fa-search text-yellow-400 mr-4"></i>
                Lost & Found
            </h1>
            <p class="text-xl text-gray-200 max-w-3xl mx-auto">
                Lost something during your visit to <?php echo SITE_NAME; ?>? We're here to help you find it! Report lost items or check if we've found yours.
            </p>
        </div>

        <!-- Success/Error Messages -->
        <?php if (isset($success_message)): ?>
            <div class="glass-effect rounded-xl p-6 mb-8 border-2 border-green-400">
                <div class="flex items-center text-green-400">
                    <i class="fas fa-check-circle text-2xl mr-4"></i>
                    <p class="text-lg font-semibold"><?php echo $success_message; ?></p>
                </div>
            </div>
        <?php endif; ?>

        <?php if (isset($error_message)): ?>
            <div class="glass-effect rounded-xl p-6 mb-8 border-2 border-red-400">
                <div class="flex items-center text-red-400">
                    <i class="fas fa-exclamation-circle text-2xl mr-4"></i>
                    <p class="text-lg font-semibold"><?php echo $error_message; ?></p>
                </div>
            </div>
        <?php endif; ?>

        <!-- Quick Actions -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
            
            <!-- Report Lost Item -->
            <div class="service-card glass-effect rounded-xl p-8 text-center">
                <div class="service-icon mb-6">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <h3 class="text-2xl font-bold text-white mb-4">Report Lost Item</h3>
                <p class="text-gray-200 mb-6">
                    Fill out our form to report a lost item. We'll contact you if we find it.
                </p>
                <a href="#report-form" class="inline-block bg-yellow-500 hover:bg-yellow-600 text-black font-bold py-3 px-6 rounded-lg transition-all duration-300 transform hover:scale-105">
                    <i class="fas fa-plus mr-2"></i>
                    Report Lost Item
                </a>
            </div>

            <!-- Contact Security -->
            <div class="service-card glass-effect rounded-xl p-8 text-center">
                <div class="service-icon mb-6">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h3 class="text-2xl font-bold text-white mb-4">Contact Security</h3>
                <p class="text-gray-200 mb-6">
                    Speak directly with our security team for immediate assistance.
                </p>
                <div class="space-y-3">
                    <div class="bg-yellow-400 text-black rounded-lg p-3 font-bold">
                        <i class="fas fa-phone mr-2"></i>
                        Security Desk
                    </div>
                    <p class="text-sm text-gray-300">Available 24/7</p>
                </div>
            </div>

            <!-- Visit Information Desk -->
            <div class="service-card glass-effect rounded-xl p-8 text-center">
                <div class="service-icon mb-6">
                    <i class="fas fa-info-circle"></i>
                </div>
                <h3 class="text-2xl font-bold text-white mb-4">Information Desk</h3>
                <p class="text-gray-200 mb-6">
                    Visit our information desk at the main entrance for in-person assistance.
                </p>
                <div class="text-gray-300 space-y-2">
                    <p><i class="fas fa-map-marker-alt text-yellow-400 mr-2"></i>Main Entrance Lobby</p>
                    <p><i class="fas fa-clock text-yellow-400 mr-2"></i><?php echo MALL_HOURS; ?></p>
                </div>
            </div>
        </div>

        <!-- Lost & Found Guidelines -->
        <div class="glass-effect rounded-xl p-8 mb-12">
            <h2 class="text-3xl font-bold text-white mb-8 text-center">
                <i class="fas fa-clipboard-list text-yellow-400 mr-3"></i>
                How Our Lost & Found Works
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="text-center">
                    <div class="bg-yellow-400 text-black rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4 text-2xl font-bold">
                        1
                    </div>
                    <h4 class="text-xl font-bold text-white mb-3">Report</h4>
                    <p class="text-gray-200">Report your lost item using our online form or visit our information desk.</p>
                </div>
                
                <div class="text-center">
                    <div class="bg-yellow-400 text-black rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4 text-2xl font-bold">
                        2
                    </div>
                    <h4 class="text-xl font-bold text-white mb-3">Search</h4>
                    <p class="text-gray-200">Our security team will search the area where you lost your item.</p>
                </div>
                
                <div class="text-center">
                    <div class="bg-yellow-400 text-black rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4 text-2xl font-bold">
                        3
                    </div>
                    <h4 class="text-xl font-bold text-white mb-3">Secure</h4>
                    <p class="text-gray-200">Found items are safely stored in our secure lost & found office.</p>
                </div>
                
                <div class="text-center">
                    <div class="bg-yellow-400 text-black rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4 text-2xl font-bold">
                        4
                    </div>
                    <h4 class="text-xl font-bold text-white mb-3">Contact</h4>
                    <p class="text-gray-200">We'll contact you immediately if we find your item.</p>
                </div>
            </div>
        </div>

        <!-- Report Lost Item Form -->
        <div id="report-form" class="glass-effect rounded-xl p-8 mb-12">
            <h2 class="text-3xl font-bold text-white mb-8 text-center">
                <i class="fas fa-file-alt text-yellow-400 mr-3"></i>
                Report a Lost Item
            </h2>
            <form method="POST" class="max-w-3xl mx-auto space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-yellow-400 font-bold mb-2" for="item_type">
                            <i class="fas fa-tag mr-2"></i>Item Type *
                        </label>
                        <select id="item_type" name="item_type" required
                                class="w-full px-4 py-3 rounded-lg bg-white bg-opacity-20 text-white border border-gray-300 border-opacity-30 focus:border-yellow-400 focus:outline-none">
                            <option value="">Select item type...</option>
                            <option value="phone">Mobile Phone</option>
                            <option value="wallet">Wallet/Purse</option>
                            <option value="keys">Keys</option>
                            <option value="jewelry">Jewelry</option>
                            <option value="bag">Bag/Backpack</option>
                            <option value="clothing">Clothing</option>
                            <option value="glasses">Glasses/Sunglasses</option>
                            <option value="electronics">Electronics</option>
                            <option value="documents">Documents/ID</option>
                            <option value="toy">Toy/Game</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-yellow-400 font-bold mb-2" for="date_lost">
                            <i class="fas fa-calendar mr-2"></i>Date Lost
                        </label>
                        <input type="date" id="date_lost" name="date_lost"
                               class="w-full px-4 py-3 rounded-lg bg-white bg-opacity-20 text-white border border-gray-300 border-opacity-30 focus:border-yellow-400 focus:outline-none">
                    </div>
                </div>
                
                <div>
                    <label class="block text-yellow-400 font-bold mb-2" for="description">
                        <i class="fas fa-info-circle mr-2"></i>Detailed Description *
                    </label>
                    <textarea id="description" name="description" rows="4" required
                              placeholder="Please provide a detailed description including brand, color, size, distinctive features, etc."
                              class="w-full px-4 py-3 rounded-lg bg-white bg-opacity-20 text-white placeholder-gray-300 border border-gray-300 border-opacity-30 focus:border-yellow-400 focus:outline-none"></textarea>
                </div>
                
                <div>
                    <label class="block text-yellow-400 font-bold mb-2" for="location">
                        <i class="fas fa-map-marker-alt mr-2"></i>Where did you last see it?
                    </label>
                    <input type="text" id="location" name="location"
                           placeholder="e.g., Near the food court, Store name, Parking area, etc."
                           class="w-full px-4 py-3 rounded-lg bg-white bg-opacity-20 text-white placeholder-gray-300 border border-gray-300 border-opacity-30 focus:border-yellow-400 focus:outline-none">
                </div>
                
                <div class="border-t border-gray-600 pt-6">
                    <h3 class="text-xl font-bold text-yellow-400 mb-4">
                        <i class="fas fa-address-book mr-2"></i>Contact Information
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-yellow-400 font-bold mb-2" for="contact_name">
                                <i class="fas fa-user mr-2"></i>Full Name *
                            </label>
                            <input type="text" id="contact_name" name="contact_name" required
                                   class="w-full px-4 py-3 rounded-lg bg-white bg-opacity-20 text-white placeholder-gray-300 border border-gray-300 border-opacity-30 focus:border-yellow-400 focus:outline-none">
                        </div>
                        
                        <div>
                            <label class="block text-yellow-400 font-bold mb-2" for="contact_phone">
                                <i class="fas fa-phone mr-2"></i>Phone Number
                            </label>
                            <input type="tel" id="contact_phone" name="contact_phone"
                                   class="w-full px-4 py-3 rounded-lg bg-white bg-opacity-20 text-white placeholder-gray-300 border border-gray-300 border-opacity-30 focus:border-yellow-400 focus:outline-none">
                        </div>
                        
                        <div>
                            <label class="block text-yellow-400 font-bold mb-2" for="contact_email">
                                <i class="fas fa-envelope mr-2"></i>Email Address
                            </label>
                            <input type="email" id="contact_email" name="contact_email"
                                   class="w-full px-4 py-3 rounded-lg bg-white bg-opacity-20 text-white placeholder-gray-300 border border-gray-300 border-opacity-30 focus:border-yellow-400 focus:outline-none">
                        </div>
                    </div>
                    <p class="text-sm text-gray-300 mt-3">
                        * Please provide at least one contact method (phone or email)
                    </p>
                </div>
                
                <div class="text-center">
                    <button type="submit" 
                            class="bg-yellow-500 hover:bg-yellow-600 text-black font-bold py-3 px-8 rounded-lg transition-all duration-300 transform hover:scale-105">
                        <i class="fas fa-paper-plane mr-2"></i>
                        Submit Lost Item Report
                    </button>
                </div>
            </form>
        </div>

        <!-- Important Information -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="glass-effect rounded-xl p-8">
                <h3 class="text-2xl font-bold text-white mb-6">
                    <i class="fas fa-exclamation-circle text-yellow-400 mr-3"></i>
                    Important Information
                </h3>
                <div class="space-y-4 text-gray-200">
                    <div class="flex items-start">
                        <i class="fas fa-clock text-yellow-400 mr-3 mt-1"></i>
                        <div>
                            <h4 class="font-bold text-white mb-1">Storage Period</h4>
                            <p>Found items are kept for 30 days. After this period, items may be donated to charity.</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start">
                        <i class="fas fa-id-card text-yellow-400 mr-3 mt-1"></i>
                        <div>
                            <h4 class="font-bold text-white mb-1">Item Collection</h4>
                            <p>Valid ID is required to collect lost items. Items can only be released to the original owner.</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start">
                        <i class="fas fa-shield-alt text-yellow-400 mr-3 mt-1"></i>
                        <div>
                            <h4 class="font-bold text-white mb-1">Security</h4>
                            <p>All found items are stored securely in our lost & found office with restricted access.</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="glass-effect rounded-xl p-8">
                <h3 class="text-2xl font-bold text-white mb-6">
                    <i class="fas fa-lightbulb text-yellow-400 mr-3"></i>
                    Prevention Tips
                </h3>
                <div class="space-y-4 text-gray-200">
                    <div class="flex items-start">
                        <i class="fas fa-eye text-yellow-400 mr-3 mt-1"></i>
                        <div>
                            <h4 class="font-bold text-white mb-1">Stay Alert</h4>
                            <p>Keep track of your belongings, especially in busy areas like food courts and restrooms.</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start">
                        <i class="fas fa-bag-shopping text-yellow-400 mr-3 mt-1"></i>
                        <div>
                            <h4 class="font-bold text-white mb-1">Secure Storage</h4>
                            <p>Use shopping bags with zippers and keep valuables in inside pockets.</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start">
                        <i class="fas fa-mobile-alt text-yellow-400 mr-3 mt-1"></i>
                        <div>
                            <h4 class="font-bold text-white mb-1">Device Security</h4>
                            <p>Enable find my device features and keep important numbers written down separately.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>

</body>
</html>