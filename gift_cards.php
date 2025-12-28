<?php 
session_start();
include 'config.php'; 

// Handle form submission
if ($_POST) {
    $card_type = $_POST['card_type'] ?? '';
    $amount = $_POST['amount'] ?? '';
    $recipient_name = $_POST['recipient_name'] ?? '';
    $recipient_email = $_POST['recipient_email'] ?? '';
    $purchaser_name = $_POST['purchaser_name'] ?? '';
    $purchaser_email = $_POST['purchaser_email'] ?? '';
    $purchaser_phone = $_POST['purchaser_phone'] ?? '';
    $message = $_POST['message'] ?? '';
    $delivery_method = $_POST['delivery_method'] ?? '';
    
    if ($card_type && $amount && $purchaser_name && $purchaser_email) {
        try {
            // Create gift_cards table if it doesn't exist
            $pdo->exec("CREATE TABLE IF NOT EXISTS gift_card_requests (
                id INT AUTO_INCREMENT PRIMARY KEY,
                card_type VARCHAR(50) NOT NULL,
                amount DECIMAL(10,2) NOT NULL,
                recipient_name VARCHAR(100),
                recipient_email VARCHAR(100),
                purchaser_name VARCHAR(100) NOT NULL,
                purchaser_email VARCHAR(100) NOT NULL,
                purchaser_phone VARCHAR(20),
                message TEXT,
                delivery_method VARCHAR(50),
                status ENUM('pending', 'processed', 'delivered', 'cancelled') DEFAULT 'pending',
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )");
            
            $stmt = $pdo->prepare("INSERT INTO gift_card_requests (card_type, amount, recipient_name, recipient_email, purchaser_name, purchaser_email, purchaser_phone, message, delivery_method) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$card_type, $amount, $recipient_name, $recipient_email, $purchaser_name, $purchaser_email, $purchaser_phone, $message, $delivery_method]);
            
            $success_message = "Your gift card request has been submitted successfully! We will contact you within 24 hours with payment instructions and delivery details.";
        } catch (PDOException $e) {
            $error_message = "Sorry, there was an error processing your request. Please try again or contact our customer service.";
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
    <title>Gift Cards - <?php echo SITE_NAME; ?></title>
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
        .gift-card {
            background: linear-gradient(135deg, #ffd700, #ffed4e, #ffd700);
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            position: relative;
            overflow: hidden;
        }
        .gift-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="50" cy="50" r="2" fill="rgba(255,255,255,0.1)"/></svg>') repeat;
            opacity: 0.3;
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
        .amount-button {
            transition: all 0.3s ease;
        }
        .amount-button:hover {
            transform: scale(1.05);
        }
        .amount-button.selected {
            background: linear-gradient(135deg, #ffd700, #ffed4e);
            color: #000;
            border-color: #ffd700;
        }
    </style>
    <script>
        function selectAmount(amount, button) {
            document.getElementById('amount').value = amount;
            document.querySelectorAll('.amount-button').forEach(btn => {
                btn.classList.remove('selected');
            });
            button.classList.add('selected');
        }
        
        function selectCustomAmount() {
            const customInput = document.getElementById('custom_amount');
            const amountInput = document.getElementById('amount');
            document.querySelectorAll('.amount-button').forEach(btn => {
                btn.classList.remove('selected');
            });
            amountInput.value = customInput.value;
        }
    </script>
</head>
<body class="vintage-bg min-h-screen">

    <?php include 'includes/header.php'; ?>

    <!-- Page Header -->
    <div class="container mx-auto px-4 py-8">
        <div class="text-enhanced text-center mb-12">
            <h1 class="text-5xl font-bold text-white mb-4">
                <i class="fas fa-gift text-yellow-400 mr-4"></i>
                Gift Cards
            </h1>
            <p class="text-xl text-gray-200 max-w-3xl mx-auto">
                Give the gift of choice with <?php echo SITE_NAME; ?> gift cards. Perfect for any occasion, valid at all participating stores.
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

        <!-- Gift Card Preview -->
        <div class="flex justify-center mb-12">
            <div class="gift-card p-8 max-w-md w-full text-black relative z-10">
                <div class="flex items-center justify-between mb-6">
                    <img src="image/logo_icon100.png" alt="<?php echo SITE_NAME; ?>" class="h-12 w-auto">
                    <div class="text-right">
                        <div class="text-2xl font-bold">GIFT CARD</div>
                        <div class="text-sm opacity-75">Valid at all stores</div>
                    </div>
                </div>
                <div class="text-center mb-6">
                    <div class="text-4xl font-bold mb-2">SAR 100</div>
                    <div class="text-lg">Sample Amount</div>
                </div>
                <div class="flex justify-between items-end">
                    <div>
                        <div class="text-xs opacity-75 mb-1">CARD NUMBER</div>
                        <div class="font-mono font-bold">1234 5678 9012 3456</div>
                    </div>
                    <div class="text-xs opacity-75">
                        No expiry date
                    </div>
                </div>
            </div>
        </div>

        <!-- Gift Card Benefits -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
            
            <!-- No Expiry -->
            <div class="service-card glass-effect rounded-xl p-8 text-center">
                <div class="text-yellow-400 text-4xl mb-6">
                    <i class="fas fa-infinity"></i>
                </div>
                <h3 class="text-2xl font-bold text-white mb-4">No Expiry Date</h3>
                <p class="text-gray-200">
                    Our gift cards never expire! Use them whenever you want, at your own pace.
                </p>
            </div>

            <!-- All Stores -->
            <div class="service-card glass-effect rounded-xl p-8 text-center">
                <div class="text-yellow-400 text-4xl mb-6">
                    <i class="fas fa-store"></i>
                </div>
                <h3 class="text-2xl font-bold text-white mb-4">All Participating Stores</h3>
                <p class="text-gray-200">
                    Valid at over 100 stores and restaurants throughout <?php echo SITE_NAME; ?>.
                </p>
            </div>

            <!-- Easy to Use -->
            <div class="service-card glass-effect rounded-xl p-8 text-center">
                <div class="text-yellow-400 text-4xl mb-6">
                    <i class="fas fa-credit-card"></i>
                </div>
                <h3 class="text-2xl font-bold text-white mb-4">Easy to Use</h3>
                <p class="text-gray-200">
                    Simply present your gift card at any participating store for instant payment.
                </p>
            </div>
        </div>

        <!-- Purchase Gift Card Form -->
        <div class="glass-effect rounded-xl p-8 mb-12">
            <h2 class="text-3xl font-bold text-white mb-8 text-center">
                <i class="fas fa-shopping-cart text-yellow-400 mr-3"></i>
                Purchase a Gift Card
            </h2>
            <form method="POST" class="max-w-4xl mx-auto space-y-8">
                
                <!-- Card Type Selection -->
                <div>
                    <h3 class="text-xl font-bold text-yellow-400 mb-4">
                        <i class="fas fa-tags mr-2"></i>Select Gift Card Type
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <label class="cursor-pointer">
                            <input type="radio" name="card_type" value="physical" class="sr-only" required>
                            <div class="border-2 border-gray-600 rounded-lg p-6 text-center hover:border-yellow-400 transition-all duration-300">
                                <i class="fas fa-credit-card text-3xl text-yellow-400 mb-3"></i>
                                <h4 class="text-white font-bold mb-2">Physical Card</h4>
                                <p class="text-gray-300 text-sm">Plastic gift card delivered to your address</p>
                                <p class="text-yellow-400 text-sm mt-2">Free delivery within Jeddah</p>
                            </div>
                        </label>
                        
                        <label class="cursor-pointer">
                            <input type="radio" name="card_type" value="digital" class="sr-only" required>
                            <div class="border-2 border-gray-600 rounded-lg p-6 text-center hover:border-yellow-400 transition-all duration-300">
                                <i class="fas fa-mobile-alt text-3xl text-yellow-400 mb-3"></i>
                                <h4 class="text-white font-bold mb-2">Digital Card</h4>
                                <p class="text-gray-300 text-sm">Electronic gift card sent via email</p>
                                <p class="text-yellow-400 text-sm mt-2">Instant delivery</p>
                            </div>
                        </label>
                        
                        <label class="cursor-pointer">
                            <input type="radio" name="card_type" value="premium" class="sr-only" required>
                            <div class="border-2 border-gray-600 rounded-lg p-6 text-center hover:border-yellow-400 transition-all duration-300">
                                <i class="fas fa-gem text-3xl text-yellow-400 mb-3"></i>
                                <h4 class="text-white font-bold mb-2">Premium Card</h4>
                                <p class="text-gray-300 text-sm">Elegant gift box with premium presentation</p>
                                <p class="text-yellow-400 text-sm mt-2">Perfect for special occasions</p>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Amount Selection -->
                <div>
                    <h3 class="text-xl font-bold text-yellow-400 mb-4">
                        <i class="fas fa-money-bill-wave mr-2"></i>Select Amount (SAR)
                    </h3>
                    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4 mb-4">
                        <button type="button" onclick="selectAmount(50, this)" 
                                class="amount-button border-2 border-gray-600 text-white py-3 px-4 rounded-lg font-bold hover:border-yellow-400">
                            50 SAR
                        </button>
                        <button type="button" onclick="selectAmount(100, this)" 
                                class="amount-button border-2 border-gray-600 text-white py-3 px-4 rounded-lg font-bold hover:border-yellow-400">
                            100 SAR
                        </button>
                        <button type="button" onclick="selectAmount(200, this)" 
                                class="amount-button border-2 border-gray-600 text-white py-3 px-4 rounded-lg font-bold hover:border-yellow-400">
                            200 SAR
                        </button>
                        <button type="button" onclick="selectAmount(300, this)" 
                                class="amount-button border-2 border-gray-600 text-white py-3 px-4 rounded-lg font-bold hover:border-yellow-400">
                            300 SAR
                        </button>
                        <button type="button" onclick="selectAmount(500, this)" 
                                class="amount-button border-2 border-gray-600 text-white py-3 px-4 rounded-lg font-bold hover:border-yellow-400">
                            500 SAR
                        </button>
                        <button type="button" onclick="selectAmount(1000, this)" 
                                class="amount-button border-2 border-gray-600 text-white py-3 px-4 rounded-lg font-bold hover:border-yellow-400">
                            1000 SAR
                        </button>
                    </div>
                    <div class="flex items-center space-x-4">
                        <label class="text-white font-bold">Custom Amount:</label>
                        <input type="number" id="custom_amount" min="10" max="5000" step="1" 
                               oninput="selectCustomAmount()"
                               placeholder="Enter amount"
                               class="px-4 py-2 rounded-lg bg-white bg-opacity-20 text-white placeholder-gray-300 border border-gray-300 border-opacity-30 focus:border-yellow-400 focus:outline-none">
                        <span class="text-gray-300">SAR (Min: 10, Max: 5000)</span>
                    </div>
                    <input type="hidden" id="amount" name="amount" required>
                </div>

                <!-- Recipient Information -->
                <div class="border-t border-gray-600 pt-8">
                    <h3 class="text-xl font-bold text-yellow-400 mb-4">
                        <i class="fas fa-user-friends mr-2"></i>Recipient Information
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-white font-bold mb-2" for="recipient_name">
                                Recipient Name (Optional)
                            </label>
                            <input type="text" id="recipient_name" name="recipient_name"
                                   placeholder="Leave blank if purchasing for yourself"
                                   class="w-full px-4 py-3 rounded-lg bg-white bg-opacity-20 text-white placeholder-gray-300 border border-gray-300 border-opacity-30 focus:border-yellow-400 focus:outline-none">
                        </div>
                        
                        <div>
                            <label class="block text-white font-bold mb-2" for="recipient_email">
                                Recipient Email (Optional)
                            </label>
                            <input type="email" id="recipient_email" name="recipient_email"
                                   placeholder="For digital card delivery"
                                   class="w-full px-4 py-3 rounded-lg bg-white bg-opacity-20 text-white placeholder-gray-300 border border-gray-300 border-opacity-30 focus:border-yellow-400 focus:outline-none">
                        </div>
                    </div>
                    
                    <div class="mt-6">
                        <label class="block text-white font-bold mb-2" for="message">
                            Personal Message (Optional)
                        </label>
                        <textarea id="message" name="message" rows="3"
                                  placeholder="Add a personal message for the recipient..."
                                  class="w-full px-4 py-3 rounded-lg bg-white bg-opacity-20 text-white placeholder-gray-300 border border-gray-300 border-opacity-30 focus:border-yellow-400 focus:outline-none"></textarea>
                    </div>
                </div>

                <!-- Purchaser Information -->
                <div class="border-t border-gray-600 pt-8">
                    <h3 class="text-xl font-bold text-yellow-400 mb-4">
                        <i class="fas fa-user mr-2"></i>Your Information
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-white font-bold mb-2" for="purchaser_name">
                                Your Name *
                            </label>
                            <input type="text" id="purchaser_name" name="purchaser_name" required
                                   class="w-full px-4 py-3 rounded-lg bg-white bg-opacity-20 text-white placeholder-gray-300 border border-gray-300 border-opacity-30 focus:border-yellow-400 focus:outline-none">
                        </div>
                        
                        <div>
                            <label class="block text-white font-bold mb-2" for="purchaser_email">
                                Your Email *
                            </label>
                            <input type="email" id="purchaser_email" name="purchaser_email" required
                                   class="w-full px-4 py-3 rounded-lg bg-white bg-opacity-20 text-white placeholder-gray-300 border border-gray-300 border-opacity-30 focus:border-yellow-400 focus:outline-none">
                        </div>
                        
                        <div>
                            <label class="block text-white font-bold mb-2" for="purchaser_phone">
                                Your Phone Number
                            </label>
                            <input type="tel" id="purchaser_phone" name="purchaser_phone"
                                   class="w-full px-4 py-3 rounded-lg bg-white bg-opacity-20 text-white placeholder-gray-300 border border-gray-300 border-opacity-30 focus:border-yellow-400 focus:outline-none">
                        </div>
                    </div>
                </div>

                <!-- Delivery Method -->
                <div class="border-t border-gray-600 pt-8">
                    <h3 class="text-xl font-bold text-yellow-400 mb-4">
                        <i class="fas fa-truck mr-2"></i>Delivery Method
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <label class="cursor-pointer">
                            <input type="radio" name="delivery_method" value="pickup" class="sr-only" required>
                            <div class="border-2 border-gray-600 rounded-lg p-4 text-center hover:border-yellow-400 transition-all duration-300">
                                <i class="fas fa-store text-2xl text-yellow-400 mb-2"></i>
                                <h4 class="text-white font-bold mb-1">Mall Pickup</h4>
                                <p class="text-gray-300 text-sm">Collect from customer service</p>
                            </div>
                        </label>
                        
                        <label class="cursor-pointer">
                            <input type="radio" name="delivery_method" value="delivery" class="sr-only" required>
                            <div class="border-2 border-gray-600 rounded-lg p-4 text-center hover:border-yellow-400 transition-all duration-300">
                                <i class="fas fa-shipping-fast text-2xl text-yellow-400 mb-2"></i>
                                <h4 class="text-white font-bold mb-1">Home Delivery</h4>
                                <p class="text-gray-300 text-sm">Free within Jeddah</p>
                            </div>
                        </label>
                        
                        <label class="cursor-pointer">
                            <input type="radio" name="delivery_method" value="email" class="sr-only" required>
                            <div class="border-2 border-gray-600 rounded-lg p-4 text-center hover:border-yellow-400 transition-all duration-300">
                                <i class="fas fa-envelope text-2xl text-yellow-400 mb-2"></i>
                                <h4 class="text-white font-bold mb-1">Email Delivery</h4>
                                <p class="text-gray-300 text-sm">Digital cards only</p>
                            </div>
                        </label>
                    </div>
                </div>
                
                <div class="text-center">
                    <button type="submit" 
                            class="bg-yellow-500 hover:bg-yellow-600 text-black font-bold py-4 px-12 rounded-lg transition-all duration-300 transform hover:scale-105 text-lg">
                        <i class="fas fa-credit-card mr-2"></i>
                        Request Gift Card
                    </button>
                    <p class="text-sm text-gray-300 mt-4">
                        We will contact you with payment instructions and delivery details within 24 hours.
                    </p>
                </div>
            </form>
        </div>

        <!-- Terms and FAQ -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="glass-effect rounded-xl p-8">
                <h3 class="text-2xl font-bold text-white mb-6">
                    <i class="fas fa-file-contract text-yellow-400 mr-3"></i>
                    Terms & Conditions
                </h3>
                <div class="space-y-3 text-gray-200 text-sm">
                    <p><i class="fas fa-check text-yellow-400 mr-2"></i>Gift cards have no expiry date</p>
                    <p><i class="fas fa-check text-yellow-400 mr-2"></i>Valid at all participating stores in <?php echo SITE_NAME; ?></p>
                    <p><i class="fas fa-check text-yellow-400 mr-2"></i>Lost or stolen cards cannot be replaced</p>
                    <p><i class="fas fa-check text-yellow-400 mr-2"></i>Cards cannot be redeemed for cash</p>
                    <p><i class="fas fa-check text-yellow-400 mr-2"></i>Minimum purchase amount: 10 SAR</p>
                    <p><i class="fas fa-check text-yellow-400 mr-2"></i>Maximum purchase amount: 5,000 SAR</p>
                    <p><i class="fas fa-check text-yellow-400 mr-2"></i>Cards can be combined for larger purchases</p>
                    <p><i class="fas fa-check text-yellow-400 mr-2"></i>Balance inquiries available at customer service</p>
                </div>
            </div>
            
            <div class="glass-effect rounded-xl p-8">
                <h3 class="text-2xl font-bold text-white mb-6">
                    <i class="fas fa-question-circle text-yellow-400 mr-3"></i>
                    Frequently Asked Questions
                </h3>
                <div class="space-y-4">
                    <div>
                        <h4 class="font-bold text-yellow-400 mb-1">How do I check my gift card balance?</h4>
                        <p class="text-gray-200 text-sm">Visit our customer service desk or call <?php echo SITE_PHONE; ?></p>
                    </div>
                    <div>
                        <h4 class="font-bold text-yellow-400 mb-1">Can I use multiple gift cards for one purchase?</h4>
                        <p class="text-gray-200 text-sm">Yes, you can combine multiple gift cards for a single transaction.</p>
                    </div>
                    <div>
                        <h4 class="font-bold text-yellow-400 mb-1">What if my purchase is less than the card value?</h4>
                        <p class="text-gray-200 text-sm">The remaining balance stays on your card for future use.</p>
                    </div>
                    <div>
                        <h4 class="font-bold text-yellow-400 mb-1">Are gift cards refundable?</h4>
                        <p class="text-gray-200 text-sm">Gift cards are non-refundable but have no expiry date.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>

</body>
</html>