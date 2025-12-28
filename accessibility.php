<?php 
session_start();
include 'config.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accessibility - <?php echo SITE_NAME; ?></title>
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
        .accessibility-icon {
            background: linear-gradient(135deg, #ffd700, #ffed4e);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-size: 3rem;
        }
        .feature-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #ffd700, #ffed4e);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #000;
            font-size: 24px;
            margin: 0 auto 1rem;
        }
    </style>
</head>
<body class="vintage-bg min-h-screen">

    <?php include 'includes/header.php'; ?>

    <!-- Page Header -->
    <div class="container mx-auto px-4 py-8">
        <div class="text-enhanced text-center mb-12">
            <h1 class="text-5xl font-bold text-white mb-4">
                <i class="fas fa-wheelchair text-yellow-400 mr-4"></i>
                Accessibility Services
            </h1>
            <p class="text-xl text-gray-200 max-w-3xl mx-auto">
                <?php echo SITE_NAME; ?> is committed to providing an inclusive and accessible shopping experience for all visitors, regardless of their abilities or needs.
            </p>
        </div>

        <!-- Accessibility Commitment -->
        <div class="glass-effect rounded-xl p-8 mb-12 text-center">
            <h2 class="text-3xl font-bold text-white mb-6">
                <i class="fas fa-heart text-yellow-400 mr-3"></i>
                Our Commitment to Accessibility
            </h2>
            <p class="text-gray-200 text-lg max-w-4xl mx-auto leading-relaxed">
                We believe that everyone should be able to enjoy a comfortable and dignified shopping experience. 
                Our mall is designed and continuously improved to meet international accessibility standards, 
                ensuring that all visitors can navigate our facilities with ease and independence.
            </p>
        </div>

        <!-- Physical Accessibility Features -->
        <div class="mb-12">
            <h2 class="text-3xl font-bold text-white mb-8 text-center">
                <i class="fas fa-building text-yellow-400 mr-3"></i>
                Physical Accessibility Features
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                
                <!-- Wheelchair Access -->
                <div class="service-card glass-effect rounded-xl p-6 text-center">
                    <div class="feature-icon">
                        <i class="fas fa-wheelchair"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-4">Wheelchair Accessibility</h3>
                    <ul class="text-gray-200 text-left space-y-2">
                        <li><i class="fas fa-check text-yellow-400 mr-2"></i>Wheelchair-accessible entrances</li>
                        <li><i class="fas fa-check text-yellow-400 mr-2"></i>Wide corridors and pathways</li>
                        <li><i class="fas fa-check text-yellow-400 mr-2"></i>Ramps at all level changes</li>
                        <li><i class="fas fa-check text-yellow-400 mr-2"></i>Accessible store entrances</li>
                    </ul>
                </div>

                <!-- Elevators -->
                <div class="service-card glass-effect rounded-xl p-6 text-center">
                    <div class="feature-icon">
                        <i class="fas fa-elevator"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-4">Accessible Elevators</h3>
                    <ul class="text-gray-200 text-left space-y-2">
                        <li><i class="fas fa-check text-yellow-400 mr-2"></i>Braille floor indicators</li>
                        <li><i class="fas fa-check text-yellow-400 mr-2"></i>Audio announcements</li>
                        <li><i class="fas fa-check text-yellow-400 mr-2"></i>Low-positioned buttons</li>
                        <li><i class="fas fa-check text-yellow-400 mr-2"></i>Extra-wide doors</li>
                    </ul>
                </div>

                <!-- Accessible Restrooms -->
                <div class="service-card glass-effect rounded-xl p-6 text-center">
                    <div class="feature-icon">
                        <i class="fas fa-restroom"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-4">Accessible Restrooms</h3>
                    <ul class="text-gray-200 text-left space-y-2">
                        <li><i class="fas fa-check text-yellow-400 mr-2"></i>Wheelchair-accessible stalls</li>
                        <li><i class="fas fa-check text-yellow-400 mr-2"></i>Grab bars and support rails</li>
                        <li><i class="fas fa-check text-yellow-400 mr-2"></i>Lower sinks and mirrors</li>
                        <li><i class="fas fa-check text-yellow-400 mr-2"></i>Family/caregiver facilities</li>
                    </ul>
                </div>

                <!-- Parking -->
                <div class="service-card glass-effect rounded-xl p-6 text-center">
                    <div class="feature-icon">
                        <i class="fas fa-parking"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-4">Accessible Parking</h3>
                    <ul class="text-gray-200 text-left space-y-2">
                        <li><i class="fas fa-check text-yellow-400 mr-2"></i>Reserved accessible spaces</li>
                        <li><i class="fas fa-check text-yellow-400 mr-2"></i>Close to main entrances</li>
                        <li><i class="fas fa-check text-yellow-400 mr-2"></i>Extra-wide parking spaces</li>
                        <li><i class="fas fa-check text-yellow-400 mr-2"></i>Clear pathway to entrances</li>
                    </ul>
                </div>

                <!-- Seating Areas -->
                <div class="service-card glass-effect rounded-xl p-6 text-center">
                    <div class="feature-icon">
                        <i class="fas fa-chair"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-4">Accessible Seating</h3>
                    <ul class="text-gray-200 text-left space-y-2">
                        <li><i class="fas fa-check text-yellow-400 mr-2"></i>Wheelchair-accessible seating</li>
                        <li><i class="fas fa-check text-yellow-400 mr-2"></i>Various height options</li>
                        <li><i class="fas fa-check text-yellow-400 mr-2"></i>Armrest and back support</li>
                        <li><i class="fas fa-check text-yellow-400 mr-2"></i>Rest areas throughout mall</li>
                    </ul>
                </div>

                <!-- Wayfinding -->
                <div class="service-card glass-effect rounded-xl p-6 text-center">
                    <div class="feature-icon">
                        <i class="fas fa-map-signs"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-4">Accessible Wayfinding</h3>
                    <ul class="text-gray-200 text-left space-y-2">
                        <li><i class="fas fa-check text-yellow-400 mr-2"></i>Large, high-contrast signage</li>
                        <li><i class="fas fa-check text-yellow-400 mr-2"></i>Braille and tactile maps</li>
                        <li><i class="fas fa-check text-yellow-400 mr-2"></i>Clear directional indicators</li>
                        <li><i class="fas fa-check text-yellow-400 mr-2"></i>Accessible information kiosks</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Specialized Services -->
        <div class="mb-12">
            <h2 class="text-3xl font-bold text-white mb-8 text-center">
                <i class="fas fa-hands-helping text-yellow-400 mr-3"></i>
                Specialized Services & Support
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                
                <!-- Visual Impairment Support -->
                <div class="glass-effect rounded-xl p-8">
                    <div class="flex items-center mb-6">
                        <div class="accessibility-icon mr-4">
                            <i class="fas fa-eye-slash"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-white">Visual Impairment Support</h3>
                    </div>
                    <div class="space-y-4">
                        <div class="flex items-start">
                            <i class="fas fa-audio-description text-yellow-400 mr-3 mt-1"></i>
                            <div>
                                <h4 class="font-bold text-white mb-1">Audio Assistance</h4>
                                <p class="text-gray-200 text-sm">Audio descriptions and announcements available throughout the mall</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start">
                            <i class="fas fa-braille text-yellow-400 mr-3 mt-1"></i>
                            <div>
                                <h4 class="font-bold text-white mb-1">Braille Signage</h4>
                                <p class="text-gray-200 text-sm">Braille signs and tactile maps at key locations</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start">
                            <i class="fas fa-user-friends text-yellow-400 mr-3 mt-1"></i>
                            <div>
                                <h4 class="font-bold text-white mb-1">Guide Assistance</h4>
                                <p class="text-gray-200 text-sm">Staff available to provide personal guidance and assistance</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start">
                            <i class="fas fa-paw text-yellow-400 mr-3 mt-1"></i>
                            <div>
                                <h4 class="font-bold text-white mb-1">Service Animals Welcome</h4>
                                <p class="text-gray-200 text-sm">Service animals are welcome throughout the mall</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Hearing Impairment Support -->
                <div class="glass-effect rounded-xl p-8">
                    <div class="flex items-center mb-6">
                        <div class="accessibility-icon mr-4">
                            <i class="fas fa-deaf"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-white">Hearing Impairment Support</h3>
                    </div>
                    <div class="space-y-4">
                        <div class="flex items-start">
                            <i class="fas fa-assistive-listening-systems text-yellow-400 mr-3 mt-1"></i>
                            <div>
                                <h4 class="font-bold text-white mb-1">Hearing Loop Systems</h4>
                                <p class="text-gray-200 text-sm">Assistive listening devices available at customer service</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start">
                            <i class="fas fa-sign-language text-yellow-400 mr-3 mt-1"></i>
                            <div>
                                <h4 class="font-bold text-white mb-1">Sign Language Support</h4>
                                <p class="text-gray-200 text-sm">Sign language interpreters available upon request</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start">
                            <i class="fas fa-bell text-yellow-400 mr-3 mt-1"></i>
                            <div>
                                <h4 class="font-bold text-white mb-1">Visual Alerts</h4>
                                <p class="text-gray-200 text-sm">Visual emergency alerts and information displays</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start">
                            <i class="fas fa-mobile-alt text-yellow-400 mr-3 mt-1"></i>
                            <div>
                                <h4 class="font-bold text-white mb-1">Text Communication</h4>
                                <p class="text-gray-200 text-sm">Text-based communication options available</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Mobility Assistance -->
                <div class="glass-effect rounded-xl p-8">
                    <div class="flex items-center mb-6">
                        <div class="accessibility-icon mr-4">
                            <i class="fas fa-walking"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-white">Mobility Assistance</h3>
                    </div>
                    <div class="space-y-4">
                        <div class="flex items-start">
                            <i class="fas fa-wheelchair text-yellow-400 mr-3 mt-1"></i>
                            <div>
                                <h4 class="font-bold text-white mb-1">Wheelchair Lending</h4>
                                <p class="text-gray-200 text-sm">Complimentary wheelchairs available at customer service</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start">
                            <i class="fas fa-route text-yellow-400 mr-3 mt-1"></i>
                            <div>
                                <h4 class="font-bold text-white mb-1">Accessible Routes</h4>
                                <p class="text-gray-200 text-sm">Clearly marked accessible pathways throughout the mall</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start">
                            <i class="fas fa-hands-helping text-yellow-400 mr-3 mt-1"></i>
                            <div>
                                <h4 class="font-bold text-white mb-1">Personal Assistance</h4>
                                <p class="text-gray-200 text-sm">Staff assistance for navigation and shopping support</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start">
                            <i class="fas fa-couch text-yellow-400 mr-3 mt-1"></i>
                            <div>
                                <h4 class="font-bold text-white mb-1">Rest Areas</h4>
                                <p class="text-gray-200 text-sm">Comfortable seating areas for rest and recovery</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Cognitive & Sensory Support -->
                <div class="glass-effect rounded-xl p-8">
                    <div class="flex items-center mb-6">
                        <div class="accessibility-icon mr-4">
                            <i class="fas fa-brain"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-white">Cognitive & Sensory Support</h3>
                    </div>
                    <div class="space-y-4">
                        <div class="flex items-start">
                            <i class="fas fa-volume-down text-yellow-400 mr-3 mt-1"></i>
                            <div>
                                <h4 class="font-bold text-white mb-1">Quiet Zones</h4>
                                <p class="text-gray-200 text-sm">Designated quiet areas for sensory-sensitive visitors</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start">
                            <i class="fas fa-lightbulb text-yellow-400 mr-3 mt-1"></i>
                            <div>
                                <h4 class="font-bold text-white mb-1">Lighting Control</h4>
                                <p class="text-gray-200 text-sm">Adjustable lighting in rest areas and quiet zones</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start">
                            <i class="fas fa-map text-yellow-400 mr-3 mt-1"></i>
                            <div>
                                <h4 class="font-bold text-white mb-1">Simple Navigation</h4>
                                <p class="text-gray-200 text-sm">Clear, easy-to-understand maps and directions</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start">
                            <i class="fas fa-clock text-yellow-400 mr-3 mt-1"></i>
                            <div>
                                <h4 class="font-bold text-white mb-1">Flexible Timing</h4>
                                <p class="text-gray-200 text-sm">Early shopping hours for visitors with special needs</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Emergency & Safety -->
        <div class="glass-effect rounded-xl p-8 mb-12">
            <h2 class="text-3xl font-bold text-white mb-8 text-center">
                <i class="fas fa-shield-alt text-yellow-400 mr-3"></i>
                Emergency & Safety Procedures
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center">
                    <div class="feature-icon">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-4">Emergency Alerts</h3>
                    <p class="text-gray-200">
                        Visual and audio emergency alerts ensure all visitors receive critical safety information regardless of their abilities.
                    </p>
                </div>
                
                <div class="text-center">
                    <div class="feature-icon">
                        <i class="fas fa-route"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-4">Accessible Evacuation</h3>
                    <p class="text-gray-200">
                        Clearly marked accessible evacuation routes and areas of refuge for visitors who need additional assistance.
                    </p>
                </div>
                
                <div class="text-center">
                    <div class="feature-icon">
                        <i class="fas fa-user-md"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-4">Trained Staff</h3>
                    <p class="text-gray-200">
                        All security and customer service staff are trained in accessibility awareness and emergency assistance procedures.
                    </p>
                </div>
            </div>
        </div>

        <!-- Contact & Request Assistance -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="glass-effect rounded-xl p-8">
                <h3 class="text-2xl font-bold text-white mb-6">
                    <i class="fas fa-phone text-yellow-400 mr-3"></i>
                    Request Assistance
                </h3>
                <div class="space-y-4">
                    <div class="bg-yellow-400 text-black rounded-lg p-4 font-bold text-center">
                        <i class="fas fa-phone mr-2"></i>
                        Customer Service: <?php echo SITE_PHONE; ?>
                    </div>
                    
                    <div class="text-gray-200 space-y-3">
                        <p><i class="fas fa-map-marker-alt text-yellow-400 mr-2"></i>Information Desk - Main Entrance</p>
                        <p><i class="fas fa-clock text-yellow-400 mr-2"></i>Available: <?php echo MALL_HOURS; ?></p>
                        <p><i class="fas fa-envelope text-yellow-400 mr-2"></i><?php echo SITE_EMAIL; ?></p>
                    </div>
                    
                    <div class="border-t border-gray-600 pt-4">
                        <h4 class="font-bold text-white mb-2">Services Available Upon Request:</h4>
                        <ul class="text-gray-200 text-sm space-y-1">
                            <li><i class="fas fa-check text-yellow-400 mr-2"></i>Personal shopping assistance</li>
                            <li><i class="fas fa-check text-yellow-400 mr-2"></i>Sign language interpretation</li>
                            <li><i class="fas fa-check text-yellow-400 mr-2"></i>Wheelchair or mobility aid</li>
                            <li><i class="fas fa-check text-yellow-400 mr-2"></i>Navigation assistance</li>
                            <li><i class="fas fa-check text-yellow-400 mr-2"></i>Reading assistance</li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="glass-effect rounded-xl p-8">
                <h3 class="text-2xl font-bold text-white mb-6">
                    <i class="fas fa-comment text-yellow-400 mr-3"></i>
                    Feedback & Suggestions
                </h3>
                <p class="text-gray-200 mb-4">
                    We continuously strive to improve our accessibility services. Your feedback helps us create a better experience for everyone.
                </p>
                
                <div class="space-y-4">
                    <div>
                        <h4 class="font-bold text-yellow-400 mb-2">How to Share Feedback:</h4>
                        <ul class="text-gray-200 text-sm space-y-2">
                            <li><i class="fas fa-phone text-yellow-400 mr-2"></i>Call our accessibility coordinator</li>
                            <li><i class="fas fa-envelope text-yellow-400 mr-2"></i>Email your suggestions to us</li>
                            <li><i class="fas fa-comment text-yellow-400 mr-2"></i>Speak with customer service</li>
                            <li><i class="fas fa-globe text-yellow-400 mr-2"></i>Use our online contact form</li>
                        </ul>
                    </div>
                    
                    <div class="bg-white bg-opacity-10 rounded-lg p-4">
                        <h4 class="font-bold text-yellow-400 mb-2">We Value Your Input On:</h4>
                        <ul class="text-gray-200 text-sm space-y-1">
                            <li>• Accessibility barrier reports</li>
                            <li>• Service improvement suggestions</li>
                            <li>• Staff assistance experiences</li>
                            <li>• Facility accessibility feedback</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Certification & Standards -->
        <div class="glass-effect rounded-xl p-8 mt-12 text-center">
            <h3 class="text-2xl font-bold text-white mb-6">
                <i class="fas fa-certificate text-yellow-400 mr-3"></i>
                Accessibility Standards & Certifications
            </h3>
            <p class="text-gray-200 mb-6 max-w-4xl mx-auto">
                <?php echo SITE_NAME; ?> is committed to meeting and exceeding international accessibility standards. 
                We regularly review and update our facilities and services to ensure compliance with:
            </p>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 max-w-4xl mx-auto">
                <div class="bg-white bg-opacity-10 rounded-lg p-4">
                    <h4 class="font-bold text-yellow-400 mb-2">Saudi Building Code</h4>
                    <p class="text-gray-200 text-sm">Compliance with Saudi accessibility standards for public buildings</p>
                </div>
                <div class="bg-white bg-opacity-10 rounded-lg p-4">
                    <h4 class="font-bold text-yellow-400 mb-2">Universal Design</h4>
                    <p class="text-gray-200 text-sm">Design principles that make our facility usable by all people</p>
                </div>
                <div class="bg-white bg-opacity-10 rounded-lg p-4">
                    <h4 class="font-bold text-yellow-400 mb-2">Best Practices</h4>
                    <p class="text-gray-200 text-sm">Following international accessibility guidelines and best practices</p>
                </div>
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>

</body>
</html>