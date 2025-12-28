<?php 
session_start();
include 'config.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Service - <?php echo SITE_NAME; ?></title>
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
        .contact-card {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }
        .contact-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 215, 0, 0.2), transparent);
            transition: left 0.5s;
        }
        .contact-card:hover::before {
            left: 100%;
        }
        .contact-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 25px 50px rgba(255, 215, 0, 0.3);
            border-color: rgba(255, 215, 0, 0.5);
        }
        .text-enhanced {
            text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.9);
            background: linear-gradient(135deg, rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.2));
            padding: 2rem;
            border-radius: 20px;
            border: 2px solid rgba(255, 215, 0, 0.3);
        }
        .service-icon {
            background: linear-gradient(135deg, #ffd700, #ffed4e, #ffd700);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-size: 3.5rem;
            display: inline-block;
            animation: pulse 2s ease-in-out infinite;
        }
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }
        .service-item {
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
        }
        .service-item:hover {
            border-left-color: #ffd700;
            background: rgba(255, 215, 0, 0.1);
            padding-left: 1.5rem;
        }
        .btn-submit {
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(255, 215, 0, 0.4);
        }
        .btn-submit:hover {
            box-shadow: 0 6px 25px rgba(255, 215, 0, 0.6);
            transform: translateY(-2px);
        }
        .input-field {
            transition: all 0.3s ease;
        }
        .input-field:focus {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(255, 215, 0, 0.3);
        }
        select.input-field option {
            background: #1a1a1a;
            color: white;
        }
    </style>
</head>
<body class="vintage-bg min-h-screen">

    <?php include 'includes/header.php'; ?>

    <!-- Page Header -->
    <div class="container mx-auto px-4 py-12">
        <div class="text-enhanced text-center mb-16 max-w-5xl mx-auto">
            <div class="inline-block mb-6">
                <i class="fas fa-headset service-icon"></i>
            </div>
            <h1 class="text-6xl font-extrabold text-white mb-6 leading-tight">
                Customer Service Center
            </h1>
            <p class="text-2xl text-gray-100 leading-relaxed">
                We're here to help! Contact our friendly customer service team for any assistance you need during your visit to <span class="text-yellow-400 font-bold"><?php echo SITE_NAME; ?></span>
            </p>
            <div class="mt-6 flex justify-center gap-6 text-yellow-400">
                <div class="flex items-center">
                    <i class="fas fa-check-circle mr-2"></i>
                    <span class="text-white">24/7 Support</span>
                </div>
                <div class="flex items-center">
                    <i class="fas fa-language mr-2"></i>
                    <span class="text-white">Multilingual</span>
                </div>
                <div class="flex items-center">
                    <i class="fas fa-bolt mr-2"></i>
                    <span class="text-white">Quick Response</span>
                </div>
            </div>
        </div>

        <!-- Contact Methods Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-16">
            
            <!-- Phone Support -->
            <div class="contact-card glass-effect rounded-2xl p-8 text-center">
                <div class="service-icon mb-6">
                    <i class="fas fa-phone-volume"></i>
                </div>
                <h3 class="text-2xl font-bold text-white mb-4">Phone Support</h3>
                <p class="text-gray-200 mb-6 text-base leading-relaxed">
                    Speak directly with our customer service representatives for immediate assistance.
                </p>
                <div class="space-y-3 mb-6">
                    <a href="tel:<?php echo SITE_PHONE; ?>" class="block bg-gradient-to-r from-yellow-400 to-yellow-500 hover:from-yellow-500 hover:to-yellow-600 text-black rounded-lg p-4 font-bold transition-all transform hover:scale-105 shadow-lg">
                        <i class="fas fa-phone mr-2"></i>
                        <?php echo SITE_PHONE; ?>
                    </a>
                    <a href="tel:<?php echo SITE_PHONE_2; ?>" class="block bg-gradient-to-r from-yellow-400 to-yellow-500 hover:from-yellow-500 hover:to-yellow-600 text-black rounded-lg p-4 font-bold transition-all transform hover:scale-105 shadow-lg">
                        <i class="fas fa-phone mr-2"></i>
                        <?php echo SITE_PHONE_2; ?>
                    </a>
                </div>
                <div class="bg-black bg-opacity-30 rounded-lg p-3">
                    <p class="text-sm text-yellow-400 font-semibold">
                        <i class="fas fa-clock mr-2"></i><?php echo defined('WORKING_HOURS') ? WORKING_HOURS : 'Saturday - Thursday: 8:30 AM to 5:30 PM'; ?>
                    </p>
                </div>
            </div>

            <!-- Email Support -->
            <div class="contact-card glass-effect rounded-2xl p-8 text-center">
                <div class="service-icon mb-6">
                    <i class="fas fa-envelope-open-text"></i>
                </div>
                <h3 class="text-2xl font-bold text-white mb-4">Email Support</h3>
                <p class="text-gray-200 mb-6 text-base leading-relaxed">
                    Send us an email and we'll respond within 24 hours during business days.
                </p>
                <a href="mailto:<?php echo SITE_EMAIL; ?>" class="block bg-gradient-to-r from-yellow-400 to-yellow-500 hover:from-yellow-500 hover:to-yellow-600 text-black rounded-lg p-4 font-bold mb-6 transition-all transform hover:scale-105 shadow-lg">
                    <i class="fas fa-envelope mr-2"></i>
                    <?php echo SITE_EMAIL; ?>
                </a>
                <div class="space-y-3">
                    <div class="bg-black bg-opacity-30 rounded-lg p-3">
                        <p class="text-yellow-400 font-semibold">
                            <i class="fas fa-clock mr-2"></i>Response within 24 hours
                        </p>
                    </div>
                    <div class="bg-black bg-opacity-30 rounded-lg p-3">
                        <p class="text-yellow-400 font-semibold">
                            <i class="fas fa-language mr-2"></i>Arabic & English supported
                        </p>
                    </div>
                </div>
            </div>

            <!-- Information Desk -->
            <div class="contact-card glass-effect rounded-2xl p-8 text-center">
                <div class="service-icon mb-6">
                    <i class="fas fa-info-circle"></i>
                </div>
                <h3 class="text-2xl font-bold text-white mb-4">Information Desk</h3>
                <p class="text-gray-200 mb-6 text-base leading-relaxed">
                    Visit our information desk located at the main entrance for in-person assistance.
                </p>
                <div class="space-y-4">
                    <div class="bg-black bg-opacity-30 rounded-lg p-4 text-left">
                        <div class="flex items-start">
                            <i class="fas fa-map-marker-alt text-yellow-400 mr-3 mt-1"></i>
                            <div>
                                <p class="text-yellow-400 font-semibold mb-1">Location</p>
                                <p class="text-white text-sm">Main Entrance Lobby</p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-black bg-opacity-30 rounded-lg p-4 text-left">
                        <div class="flex items-start">
                            <i class="fas fa-clock text-yellow-400 mr-3 mt-1"></i>
                            <div>
                                <p class="text-yellow-400 font-semibold mb-1">Hours</p>
                                <p class="text-white text-sm"><?php echo defined('MALL_HOURS') ? MALL_HOURS : 'Mon - Sun: 10:00 AM - 10:00 PM'; ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-black bg-opacity-30 rounded-lg p-4 text-left">
                        <div class="flex items-start">
                            <i class="fas fa-users text-yellow-400 mr-3 mt-1"></i>
                            <div>
                                <p class="text-yellow-400 font-semibold mb-1">Staff</p>
                                <p class="text-white text-sm">Multilingual Experts</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Services We Can Help With -->
        <div class="glass-effect rounded-2xl p-10 mb-16">
            <div class="text-center mb-10">
                <div class="inline-block mb-4">
                    <i class="fas fa-question-circle text-yellow-400 text-5xl"></i>
                </div>
                <h2 class="text-4xl font-bold text-white mb-3">
                    How Can We Help You?
                </h2>
                <p class="text-gray-300 text-lg">Choose from our comprehensive range of services</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="bg-gradient-to-br from-white/5 to-white/10 backdrop-blur rounded-xl p-6 border border-yellow-400/20 hover:border-yellow-400/50 transition-all">
                    <div class="flex items-center mb-4">
                        <div class="bg-yellow-400 rounded-full p-3 mr-3">
                            <i class="fas fa-map text-black text-xl"></i>
                        </div>
                        <h4 class="text-xl font-bold text-white">Directions & Navigation</h4>
                    </div>
                    <ul class="text-gray-200 space-y-3">
                        <li class="service-item pl-4 py-1"><i class="fas fa-chevron-right text-yellow-400 mr-3 text-xs"></i>Store locations</li>
                        <li class="service-item pl-4 py-1"><i class="fas fa-chevron-right text-yellow-400 mr-3 text-xs"></i>Facility directions</li>
                        <li class="service-item pl-4 py-1"><i class="fas fa-chevron-right text-yellow-400 mr-3 text-xs"></i>Parking information</li>
                        <li class="service-item pl-4 py-1"><i class="fas fa-chevron-right text-yellow-400 mr-3 text-xs"></i>Exit locations</li>
                    </ul>
                </div>
                
                <div class="bg-gradient-to-br from-white/5 to-white/10 backdrop-blur rounded-xl p-6 border border-yellow-400/20 hover:border-yellow-400/50 transition-all">
                    <div class="flex items-center mb-4">
                        <div class="bg-yellow-400 rounded-full p-3 mr-3">
                            <i class="fas fa-calendar text-black text-xl"></i>
                        </div>
                        <h4 class="text-xl font-bold text-white">Events & Promotions</h4>
                    </div>
                    <ul class="text-gray-200 space-y-3">
                        <li class="service-item pl-4 py-1"><i class="fas fa-chevron-right text-yellow-400 mr-3 text-xs"></i>Current events</li>
                        <li class="service-item pl-4 py-1"><i class="fas fa-chevron-right text-yellow-400 mr-3 text-xs"></i>Special offers</li>
                        <li class="service-item pl-4 py-1"><i class="fas fa-chevron-right text-yellow-400 mr-3 text-xs"></i>Seasonal promotions</li>
                        <li class="service-item pl-4 py-1"><i class="fas fa-chevron-right text-yellow-400 mr-3 text-xs"></i>Store sales</li>
                    </ul>
                </div>
                
                <div class="bg-gradient-to-br from-white/5 to-white/10 backdrop-blur rounded-xl p-6 border border-yellow-400/20 hover:border-yellow-400/50 transition-all">
                    <div class="flex items-center mb-4">
                        <div class="bg-yellow-400 rounded-full p-3 mr-3">
                            <i class="fas fa-tools text-black text-xl"></i>
                        </div>
                        <h4 class="text-xl font-bold text-white">Services & Amenities</h4>
                    </div>
                    <ul class="text-gray-200 space-y-3">
                        <li class="service-item pl-4 py-1"><i class="fas fa-chevron-right text-yellow-400 mr-3 text-xs"></i>Mall services</li>
                        <li class="service-item pl-4 py-1"><i class="fas fa-chevron-right text-yellow-400 mr-3 text-xs"></i>Accessibility features</li>
                        <li class="service-item pl-4 py-1"><i class="fas fa-chevron-right text-yellow-400 mr-3 text-xs"></i>Dining options</li>
                        <li class="service-item pl-4 py-1"><i class="fas fa-chevron-right text-yellow-400 mr-3 text-xs"></i>Entertainment areas</li>
                    </ul>
                </div>
                
                <div class="bg-gradient-to-br from-white/5 to-white/10 backdrop-blur rounded-xl p-6 border border-yellow-400/20 hover:border-yellow-400/50 transition-all">
                    <div class="flex items-center mb-4">
                        <div class="bg-yellow-400 rounded-full p-3 mr-3">
                            <i class="fas fa-search text-black text-xl"></i>
                        </div>
                        <h4 class="text-xl font-bold text-white">Lost & Found</h4>
                    </div>
                    <ul class="text-gray-200 space-y-3">
                        <li class="service-item pl-4 py-1"><i class="fas fa-chevron-right text-yellow-400 mr-3 text-xs"></i>Report lost items</li>
                        <li class="service-item pl-4 py-1"><i class="fas fa-chevron-right text-yellow-400 mr-3 text-xs"></i>Claim found items</li>
                        <li class="service-item pl-4 py-1"><i class="fas fa-chevron-right text-yellow-400 mr-3 text-xs"></i>Lost children assistance</li>
                        <li class="service-item pl-4 py-1"><i class="fas fa-chevron-right text-yellow-400 mr-3 text-xs"></i>Security support</li>
                    </ul>
                </div>
                
                <div class="bg-gradient-to-br from-white/5 to-white/10 backdrop-blur rounded-xl p-6 border border-yellow-400/20 hover:border-yellow-400/50 transition-all">
                    <div class="flex items-center mb-4">
                        <div class="bg-yellow-400 rounded-full p-3 mr-3">
                            <i class="fas fa-comments text-black text-xl"></i>
                        </div>
                        <h4 class="text-xl font-bold text-white">Complaints & Feedback</h4>
                    </div>
                    <ul class="text-gray-200 space-y-3">
                        <li class="service-item pl-4 py-1"><i class="fas fa-chevron-right text-yellow-400 mr-3 text-xs"></i>Service complaints</li>
                        <li class="service-item pl-4 py-1"><i class="fas fa-chevron-right text-yellow-400 mr-3 text-xs"></i>Suggestions</li>
                        <li class="service-item pl-4 py-1"><i class="fas fa-chevron-right text-yellow-400 mr-3 text-xs"></i>Compliments</li>
                        <li class="service-item pl-4 py-1"><i class="fas fa-chevron-right text-yellow-400 mr-3 text-xs"></i>Improvement ideas</li>
                    </ul>
                </div>
                
                <div class="bg-gradient-to-br from-white/5 to-white/10 backdrop-blur rounded-xl p-6 border border-yellow-400/20 hover:border-yellow-400/50 transition-all">
                    <div class="flex items-center mb-4">
                        <div class="bg-yellow-400 rounded-full p-3 mr-3">
                            <i class="fas fa-wheelchair text-black text-xl"></i>
                        </div>
                        <h4 class="text-xl font-bold text-white">Special Assistance</h4>
                    </div>
                    <ul class="text-gray-200 space-y-3">
                        <li class="service-item pl-4 py-1"><i class="fas fa-chevron-right text-yellow-400 mr-3 text-xs"></i>Wheelchair assistance</li>
                        <li class="service-item pl-4 py-1"><i class="fas fa-chevron-right text-yellow-400 mr-3 text-xs"></i>Elderly support</li>
                        <li class="service-item pl-4 py-1"><i class="fas fa-chevron-right text-yellow-400 mr-3 text-xs"></i>Family services</li>
                        <li class="service-item pl-4 py-1"><i class="fas fa-chevron-right text-yellow-400 mr-3 text-xs"></i>Language support</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Quick Contact Form -->
        <div class="glass-effect rounded-2xl p-10 mb-16">
            <div class="text-center mb-8">
                <div class="inline-block mb-4">
                    <i class="fas fa-paper-plane text-yellow-400 text-5xl"></i>
                </div>
                <h2 class="text-4xl font-bold text-white mb-3">
                    Quick Contact Form
                </h2>
                <p class="text-gray-300 text-lg">Fill out the form below and we'll get back to you soon</p>
            </div>
            <form class="max-w-3xl mx-auto space-y-6" method="POST" action="contact.php">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-yellow-400 font-bold mb-2" for="name">
                            <i class="fas fa-user mr-2"></i>Your Name
                        </label>
                        <input type="text" id="name" name="name" required placeholder="Enter your full name"
                               class="input-field w-full px-4 py-3 rounded-lg bg-white bg-opacity-20 text-white placeholder-gray-400 border border-gray-300 border-opacity-30 focus:border-yellow-400 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-yellow-400 font-bold mb-2" for="phone">
                            <i class="fas fa-phone mr-2"></i>Phone Number
                        </label>
                        <input type="tel" id="phone" name="phone" placeholder="Your phone number"
                               class="input-field w-full px-4 py-3 rounded-lg bg-white bg-opacity-20 text-white placeholder-gray-400 border border-gray-300 border-opacity-30 focus:border-yellow-400 focus:outline-none">
                    </div>
                </div>
                
                <div>
                    <label class="block text-yellow-400 font-bold mb-2" for="email">
                        <i class="fas fa-envelope mr-2"></i>Email Address
                    </label>
                    <input type="email" id="email" name="email" required placeholder="your.email@example.com"
                           class="input-field w-full px-4 py-3 rounded-lg bg-white bg-opacity-20 text-white placeholder-gray-400 border border-gray-300 border-opacity-30 focus:border-yellow-400 focus:outline-none">
                </div>
                
                <div>
                    <label class="block text-yellow-400 font-bold mb-2" for="subject">
                        <i class="fas fa-tag mr-2"></i>Subject
                    </label>
                    <select id="subject" name="subject" required
                            class="input-field w-full px-4 py-3 rounded-lg bg-white bg-opacity-20 text-white border border-gray-300 border-opacity-30 focus:border-yellow-400 focus:outline-none">
                        <option value="">Select a topic...</option>
                        <option value="general">General Inquiry</option>
                        <option value="complaint">Complaint</option>
                        <option value="suggestion">Suggestion</option>
                        <option value="lost_found">Lost & Found</option>
                        <option value="accessibility">Accessibility Assistance</option>
                        <option value="store_info">Store Information</option>
                        <option value="events">Events & Promotions</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-yellow-400 font-bold mb-2" for="message">
                        <i class="fas fa-comment mr-2"></i>Message
                    </label>
                    <textarea id="message" name="message" rows="6" required
                              placeholder="Please describe how we can help you..."
                              class="input-field w-full px-4 py-3 rounded-lg bg-white bg-opacity-20 text-white placeholder-gray-400 border border-gray-300 border-opacity-30 focus:border-yellow-400 focus:outline-none resize-none"></textarea>
                </div>
                
                <div class="text-center pt-4">
                    <button type="submit" 
                            class="btn-submit bg-gradient-to-r from-yellow-400 to-yellow-500 hover:from-yellow-500 hover:to-yellow-600 text-black font-bold py-4 px-12 rounded-xl transition-all duration-300">
                        <i class="fas fa-paper-plane mr-2"></i>
                        Send Message
                    </button>
                    <p class="text-gray-400 text-sm mt-4">We typically respond within 24-48 hours</p>
                </div>
            </form>
        </div>

        <!-- Location & Hours -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="glass-effect rounded-2xl p-8">
                <div class="flex items-center mb-6">
                    <div class="bg-yellow-400 rounded-full p-3 mr-4">
                        <i class="fas fa-map-marker-alt text-black text-2xl"></i>
                    </div>
                    <h3 class="text-3xl font-bold text-white">Visit Us</h3>
                </div>
                <div class="space-y-5">
                    <div class="bg-white bg-opacity-5 rounded-lg p-4 border-l-4 border-yellow-400">
                        <h4 class="text-yellow-400 font-bold mb-3 text-lg flex items-center">
                            <i class="fas fa-building mr-2"></i>Address
                        </h4>
                        <p class="text-white leading-relaxed"><?php echo SITE_ADDRESS; ?></p>
                        <p class="text-gray-300 mt-1"><?php echo SITE_PO_BOX; ?></p>
                    </div>
                    <div class="bg-white bg-opacity-5 rounded-lg p-4 border-l-4 border-yellow-400">
                        <h4 class="text-yellow-400 font-bold mb-3 text-lg flex items-center">
                            <i class="fas fa-store mr-2"></i>Mall Hours
                        </h4>
                        <p class="text-white"><?php echo defined('MALL_HOURS') ? MALL_HOURS : 'Mon - Sun: 10:00 AM - 10:00 PM'; ?></p>
                    </div>
                    <div class="bg-white bg-opacity-5 rounded-lg p-4 border-l-4 border-yellow-400">
                        <h4 class="text-yellow-400 font-bold mb-3 text-lg flex items-center">
                            <i class="fas fa-headset mr-2"></i>Customer Service Hours
                        </h4>
                        <p class="text-white"><?php echo defined('WORKING_HOURS') ? WORKING_HOURS : 'Saturday - Thursday: 8:30 AM to 5:30 PM'; ?></p>
                    </div>
                </div>
            </div>
            
            <div class="glass-effect rounded-2xl p-8">
                <div class="flex items-center mb-6">
                    <div class="bg-yellow-400 rounded-full p-3 mr-4">
                        <i class="fas fa-clock text-black text-2xl"></i>
                    </div>
                    <h3 class="text-3xl font-bold text-white">Response Times</h3>
                </div>
                <div class="space-y-4">
                    <div class="bg-gradient-to-r from-green-500/20 to-transparent rounded-lg p-5 border border-green-500/30 hover:border-green-500/60 transition-all">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="bg-green-500 rounded-full p-2 mr-3">
                                    <i class="fas fa-phone text-white text-sm"></i>
                                </div>
                                <span class="text-white font-semibold text-lg">Phone Calls</span>
                            </div>
                            <span class="text-green-400 font-bold text-lg">Immediate</span>
                        </div>
                    </div>
                    <div class="bg-gradient-to-r from-green-500/20 to-transparent rounded-lg p-5 border border-green-500/30 hover:border-green-500/60 transition-all">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="bg-green-500 rounded-full p-2 mr-3">
                                    <i class="fas fa-info-circle text-white text-sm"></i>
                                </div>
                                <span class="text-white font-semibold text-lg">Information Desk</span>
                            </div>
                            <span class="text-green-400 font-bold text-lg">Immediate</span>
                        </div>
                    </div>
                    <div class="bg-gradient-to-r from-blue-500/20 to-transparent rounded-lg p-5 border border-blue-500/30 hover:border-blue-500/60 transition-all">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="bg-blue-500 rounded-full p-2 mr-3">
                                    <i class="fas fa-envelope text-white text-sm"></i>
                                </div>
                                <span class="text-white font-semibold text-lg">Email</span>
                            </div>
                            <span class="text-blue-400 font-bold text-lg">24 hours</span>
                        </div>
                    </div>
                    <div class="bg-gradient-to-r from-yellow-500/20 to-transparent rounded-lg p-5 border border-yellow-500/30 hover:border-yellow-500/60 transition-all">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="bg-yellow-500 rounded-full p-2 mr-3">
                                    <i class="fas fa-paper-plane text-black text-sm"></i>
                                </div>
                                <span class="text-white font-semibold text-lg">Contact Form</span>
                            </div>
                            <span class="text-yellow-400 font-bold text-lg">48 hours</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>

</body>
</html>