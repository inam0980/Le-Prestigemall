<?php 
session_start();
include 'config.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Events & Activities - <?php echo SITE_NAME; ?></title>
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
        .event-card {
            transition: all 0.3s ease;
        }
        .event-card:hover {
            transform: translateY(-5px);
        }
        .event-image-container {
            height: 220px;
            width: 100%;
            border-radius: 1.5rem;
            padding: 0.125rem;
            overflow: hidden;
        }
        .event-image-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 1.375rem;
        }
        .gradient-text {
            background: linear-gradient(135deg, #ffd700, #ffed4a, #f59e0b);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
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
    
    <?php include 'includes/header.php'; 

    // Initialize events arrays
    $upcoming_events = [];
    $ongoing_events = [];
    $past_events = [];
    
    // Create events table if it doesn't exist (same as admin)
    try {
        $pdo->exec("CREATE TABLE IF NOT EXISTS events (
            id INT PRIMARY KEY AUTO_INCREMENT,
            title VARCHAR(255) NOT NULL,
            description TEXT,
            event_date DATE NOT NULL,
            start_time TIME NOT NULL,
            end_time TIME NOT NULL,
            location VARCHAR(255),
            category ENUM('sale', 'promotion', 'entertainment', 'seasonal', 'special', 'workshop') DEFAULT 'promotion',
            status ENUM('upcoming', 'ongoing', 'completed', 'cancelled') DEFAULT 'upcoming',
            max_participants INT DEFAULT NULL,
            registration_required BOOLEAN DEFAULT FALSE,
            image_url VARCHAR(500),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");
        
        // Add sample events if table is empty
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM events");
        $count = $stmt->fetch()['count'];
        
        if ($count == 0) {
            $sample_events = [
                ['Fashion Week Sale', 'Exclusive discounts on all fashion brands throughout the mall', '2025-11-15', '10:00:00', '22:00:00', 'All Fashion Stores', 'sale', 'upcoming'],
                ['Kids Play Zone Opening', 'Grand opening of our new interactive kids play zone with special activities', '2025-11-20', '14:00:00', '18:00:00', 'Level 2, Kids Zone', 'special', 'upcoming'],
                ['Holiday Light Festival', 'Spectacular light display and festive decorations throughout the mall', '2025-12-01', '18:00:00', '22:00:00', 'Main Atrium', 'seasonal', 'upcoming'],
                ['Cooking Workshop', 'Learn to cook traditional Saudi dishes with professional chefs', '2025-11-25', '16:00:00', '19:00:00', 'Food Court Area', 'workshop', 'upcoming'],
                ['Black Friday Mega Sale', 'Biggest discounts of the year across all stores', '2025-11-29', '08:00:00', '23:00:00', 'Mall Wide', 'promotion', 'upcoming']
            ];
            
            $stmt = $pdo->prepare("INSERT INTO events (title, description, event_date, start_time, end_time, location, category, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            foreach ($sample_events as $event) {
                $stmt->execute($event);
            }
        }
    } catch(PDOException $e) {
        // Continue anyway
    }
    
    // Get events from database
    try {
        // Get upcoming events - show events marked as upcoming regardless of date
        $stmt = $pdo->query("SELECT * FROM events WHERE status = 'upcoming' ORDER BY event_date DESC, start_time ASC LIMIT 6");
        $upcoming_events = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Get ongoing events
        $stmt = $pdo->query("SELECT * FROM events WHERE status = 'ongoing' ORDER BY event_date DESC LIMIT 3");
        $ongoing_events = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Get past events (completed events)
        $stmt = $pdo->query("SELECT * FROM events WHERE status = 'completed' OR status = 'cancelled' ORDER BY event_date DESC LIMIT 6");
        $past_events = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
    } catch(PDOException $e) {
        // Continue with empty arrays if database error
    }
    
    // Category information
    $category_info = [
        'sale' => ['icon' => 'fas fa-percentage', 'color' => 'text-red-400', 'bg' => 'bg-red-500'],
        'promotion' => ['icon' => 'fas fa-bullhorn', 'color' => 'text-blue-400', 'bg' => 'bg-blue-500'],
        'entertainment' => ['icon' => 'fas fa-music', 'color' => 'text-purple-400', 'bg' => 'bg-purple-500'],
        'seasonal' => ['icon' => 'fas fa-snowflake', 'color' => 'text-cyan-400', 'bg' => 'bg-cyan-500'],
        'special' => ['icon' => 'fas fa-star', 'color' => 'text-yellow-400', 'bg' => 'bg-yellow-500'],
        'workshop' => ['icon' => 'fas fa-chalkboard-teacher', 'color' => 'text-green-400', 'bg' => 'bg-green-500']
    ];
    ?>

    <!-- Hero Section -->
    <section class="py-4">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="glass-effect rounded-3xl p-8 mx-auto max-w-4xl relative overflow-hidden">
                <!-- Arabic Pattern Background -->
                <div class="absolute inset-0 opacity-10">
                    <svg width="100%" height="100%" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <pattern id="arabicPattern" x="0" y="0" width="40" height="40" patternUnits="userSpaceOnUse">
                                <path d="M20,0 L30,10 L20,20 L10,10 Z" fill="gold" opacity="0.3"/>
                                <circle cx="20" cy="20" r="3" fill="gold" opacity="0.5"/>
                            </pattern>
                        </defs>
                        <rect width="100%" height="100%" fill="url(#arabicPattern)"/>
                    </svg>
                </div>
                
                <div class="text-center">
                    <h1 class="text-5xl font-bold text-white mb-2">Events & Activities</h1>
                    <p class="text-xl text-white opacity-90">Discover exciting events and activities at Le Prestige Mall</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Event Categories -->
    <section class="py-4">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-6">
                <h2 class="text-3xl font-bold text-white mb-4">Event Categories</h2>
                <p class="text-white opacity-80">Explore different types of events and activities</p>
            </div>
            
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
                <?php foreach ($category_info as $category => $info): ?>
                    <div class="glass-effect rounded-xl p-6 text-center hover:bg-opacity-20 transition cursor-pointer">
                        <div class="<?php echo $info['bg']; ?> bg-opacity-20 rounded-full w-12 h-12 flex items-center justify-center mx-auto mb-3">
                            <i class="<?php echo $info['icon']; ?> <?php echo $info['color']; ?> text-xl"></i>
                        </div>
                        <h4 class="text-white font-semibold text-sm"><?php echo ucfirst($category); ?></h4>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Ongoing Events -->
    <?php if (!empty($ongoing_events)): ?>
    <section class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-6">
                <h2 class="text-3xl font-bold text-white mb-4">Happening Now</h2>
                <p class="text-white opacity-80">Current events and activities you can join today</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <?php foreach ($ongoing_events as $event): ?>
                    <div class="glass-effect rounded-2xl p-6 event-card border-2 border-green-400 border-opacity-50">
                        <div class="flex justify-between items-start mb-4">
                            <span class="bg-green-500 bg-opacity-20 text-green-200 px-3 py-1 rounded-full text-sm font-medium">
                                <i class="fas fa-circle text-green-400 mr-2 animate-pulse"></i>Live Now
                            </span>
                            <?php $cat = $category_info[$event['category']]; ?>
                            <i class="<?php echo $cat['icon']; ?> <?php echo $cat['color']; ?> text-xl"></i>
                        </div>
                        
                        <h3 class="text-xl font-bold text-white mb-3"><?php echo htmlspecialchars($event['title']); ?></h3>
                        <p class="text-white opacity-80 text-sm mb-4"><?php echo htmlspecialchars(substr($event['description'], 0, 100)) . '...'; ?></p>
                        
                        <div class="space-y-2 text-white opacity-90 mb-4">
                            <div class="flex items-center text-sm">
                                <i class="fas fa-clock text-yellow-400 mr-2"></i>
                                <span>Until <?php echo date('g:i A', strtotime($event['end_time'])); ?></span>
                            </div>
                            <?php if ($event['location']): ?>
                            <div class="flex items-center text-sm">
                                <i class="fas fa-map-marker-alt text-yellow-400 mr-2"></i>
                                <span><?php echo htmlspecialchars($event['location']); ?></span>
                            </div>
                            <?php endif; ?>
                        </div>
                        
                        <button onclick="openEventModal(<?php echo $event['id']; ?>)" class="w-full bg-green-500 hover:bg-green-600 text-white font-semibold py-2 rounded-lg transition text-sm">
                            <i class="fas fa-arrow-right mr-2"></i>Join Now
                        </button>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Upcoming Events -->
    <section class="py-2">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-4">
                <h2 class="text-3xl font-bold text-white mb-2">Upcoming Events</h2>
                <p class="text-white opacity-80">Mark your calendar for these exciting upcoming events</p>
            </div>
            
            <?php if (empty($upcoming_events)): ?>
                <div class="glass-effect rounded-2xl p-12 text-center">
                    <i class="fas fa-calendar-plus text-white opacity-30 text-6xl mb-6"></i>
                    <h3 class="text-2xl font-bold text-white mb-4">No Upcoming Events</h3>
                    <p class="text-white opacity-70">Stay tuned! We're planning exciting new events and activities.</p>
                </div>
            <?php else: ?>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <?php 
                    // Define gradient backgrounds for events
                    $event_gradients = [
                        'bg-gradient-to-br from-violet-500 via-purple-500 to-blue-500',
                        'bg-gradient-to-br from-pink-400 via-red-400 to-orange-400',
                        'bg-gradient-to-br from-green-400 via-blue-500 to-purple-600',
                        'bg-gradient-to-br from-yellow-400 via-red-500 to-pink-500',
                        'bg-gradient-to-br from-blue-400 via-indigo-500 to-purple-600',
                        'bg-gradient-to-br from-teal-400 via-green-500 to-blue-500'
                    ];
                    
                    $event_index = 0;
                    foreach ($upcoming_events as $event): 
                        $gradient_class = $event_gradients[$event_index % count($event_gradients)];
                        $event_index++;
                    ?>
                        <div class="glass-effect rounded-2xl p-6 event-card">
                            <?php if (!empty($event['image_url'])): ?>
                                <div class="event-image-container <?php echo $gradient_class; ?> mb-4">
                                    <img src="<?php echo htmlspecialchars($event['image_url']); ?>" 
                                         alt="<?php echo htmlspecialchars($event['title']); ?>"> 
                                </div>
                            <?php else: ?>
                                <div class="event-image-container <?php echo $gradient_class; ?> mb-4 flex items-center justify-center">
                                    <i class="fas fa-calendar-alt text-white text-4xl opacity-70"></i>
                                </div>
                            <?php endif; ?>
                            
                            <div class="flex justify-between items-start mb-4">
                                <?php $cat = $category_info[$event['category']]; ?>
                                <span class="<?php echo $cat['bg']; ?> bg-opacity-20 <?php echo $cat['color']; ?> px-3 py-1 rounded-full text-sm">
                                    <i class="<?php echo $cat['icon']; ?> mr-1"></i><?php echo ucfirst($event['category']); ?>
                                </span>
                                <span class="bg-blue-500 bg-opacity-20 text-blue-200 px-2 py-1 rounded text-xs">
                                    <?php 
                                    $days_until = (strtotime($event['event_date']) - time()) / (60 * 60 * 24);
                                    if ($days_until < 1) {
                                        echo 'Today';
                                    } elseif ($days_until < 2) {
                                        echo 'Tomorrow';
                                    } else {
                                        echo 'In ' . floor($days_until) . ' days';
                                    }
                                    ?>
                                </span>
                            </div>
                            
                            <h3 class="text-lg font-bold text-white mb-3"><?php echo htmlspecialchars($event['title']); ?></h3>
                            <p class="text-white opacity-80 text-sm mb-4"><?php echo htmlspecialchars(substr($event['description'], 0, 80)) . '...'; ?></p>
                            
                            <div class="space-y-2 text-white opacity-90 mb-4">
                                <div class="flex items-center text-sm">
                                    <i class="fas fa-calendar text-yellow-400 mr-2"></i>
                                    <span><?php echo date('M j, Y', strtotime($event['event_date'])); ?></span>
                                </div>
                                <div class="flex items-center text-sm">
                                    <i class="fas fa-clock text-yellow-400 mr-2"></i>
                                    <span><?php echo date('g:i A', strtotime($event['start_time'])); ?></span>
                                </div>
                                <?php if ($event['location']): ?>
                                <div class="flex items-center text-sm">
                                    <i class="fas fa-map-marker-alt text-yellow-400 mr-2"></i>
                                    <span><?php echo htmlspecialchars($event['location']); ?></span>
                                </div>
                                <?php endif; ?>
                                <?php if ($event['max_participants']): ?>
                                <div class="flex items-center text-sm">
                                    <i class="fas fa-users text-yellow-400 mr-2"></i>
                                    <span>Max <?php echo $event['max_participants']; ?> participants</span>
                                </div>
                                <?php endif; ?>
                            </div>
                            
                            <?php if ($event['registration_required']): ?>
                            <div class="bg-yellow-500 bg-opacity-20 border border-yellow-400 rounded-lg p-2 mb-4">
                                <div class="flex items-center text-yellow-200 text-xs">
                                    <i class="fas fa-clipboard-check mr-1"></i>
                                    Registration Required
                                </div>
                            </div>
                            <?php endif; ?>
                            
                            <button onclick="openEventModal(<?php echo $event['id']; ?>)" class="w-full bg-yellow-500 hover:bg-yellow-600 text-black font-semibold py-2 rounded-lg transition text-sm">
                                <i class="fas fa-info-circle mr-2"></i>View Details
                            </button>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Past Events -->
    <?php if (!empty($past_events)): ?>
    <section class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-6">
                <h2 class="text-3xl font-bold text-white mb-4">Past Events</h2>
                <p class="text-white opacity-80">Check out our previous events and activities</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <?php 
                $past_event_index = 0;
                foreach ($past_events as $event): 
                    $gradient_class = $event_gradients[$past_event_index % count($event_gradients)];
                    $past_event_index++;
                ?>
                    <div class="glass-effect rounded-2xl p-6 event-card opacity-80 border border-gray-500 border-opacity-30">
                        <?php if (!empty($event['image_url'])): ?>
                            <div class="event-image-container <?php echo $gradient_class; ?> mb-4 relative">
                                <img src="<?php echo htmlspecialchars($event['image_url']); ?>" 
                                     alt="<?php echo htmlspecialchars($event['title']); ?>" 
                                     class="opacity-70">
                                <span class="absolute top-2 right-2 bg-gray-600 bg-opacity-80 text-white px-3 py-1 rounded-full text-xs font-semibold">
                                    <i class="fas fa-check-circle mr-1"></i>Completed
                                </span>
                            </div>
                        <?php else: ?>
                            <div class="event-image-container <?php echo $gradient_class; ?> mb-4 relative flex items-center justify-center">
                                <i class="fas fa-calendar-alt text-white text-4xl opacity-50"></i>
                                <span class="absolute top-2 right-2 bg-gray-600 bg-opacity-80 text-white px-3 py-1 rounded-full text-xs font-semibold">
                                    <i class="fas fa-check-circle mr-1"></i>Completed
                                </span>
                            </div>
                        <?php endif; ?>
                        
                        <div class="text-center mb-4">
                            <?php $cat = $category_info[$event['category']]; ?>
                            <div class="<?php echo $cat['bg']; ?> bg-opacity-15 rounded-full w-14 h-14 flex items-center justify-center mx-auto mb-3">
                                <i class="<?php echo $cat['icon']; ?> <?php echo $cat['color']; ?> text-xl opacity-70"></i>
                            </div>
                            <h3 class="text-lg font-bold text-white mb-2"><?php echo htmlspecialchars($event['title']); ?></h3>
                            <span class="inline-block bg-gray-700 bg-opacity-40 text-gray-200 px-3 py-1 rounded-full text-xs">
                                <?php echo ucfirst($event['category']); ?>
                            </span>
                        </div>
                        
                        <div class="space-y-2 text-white opacity-75 mb-4 text-sm">
                            <div class="flex items-center">
                                <i class="fas fa-calendar text-gray-400 mr-2"></i>
                                <span><?php echo date('M j, Y', strtotime($event['event_date'])); ?></span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-clock text-gray-400 mr-2"></i>
                                <span><?php echo date('g:i A', strtotime($event['start_time'])); ?></span>
                            </div>
                            <?php if ($event['location']): ?>
                            <div class="flex items-center">
                                <i class="fas fa-map-marker-alt text-gray-400 mr-2"></i>
                                <span><?php echo htmlspecialchars($event['location']); ?></span>
                            </div>
                            <?php endif; ?>
                        </div>
                        
                        <p class="text-white opacity-70 text-xs mb-4"><?php echo htmlspecialchars(substr($event['description'], 0, 100)) . '...'; ?></p>
                        
                        <button onclick="openEventModal(<?php echo $event['id']; ?>)" class="w-full bg-gray-600 hover:bg-gray-700 text-white font-semibold py-2 rounded-lg transition text-sm">
                            <i class="fas fa-history mr-2"></i>View Details
                        </button>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Newsletter Section -->
    <section class="py-6">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="glass-effect rounded-2xl p-8 text-center">
                <h2 class="text-3xl font-bold text-white mb-4">Stay Updated</h2>
                <p class="text-white opacity-80 mb-6">Subscribe to our newsletter to receive notifications about upcoming events and exclusive offers</p>
                
                <div class="flex flex-col sm:flex-row gap-4 max-w-md mx-auto">
                    <input type="email" placeholder="Enter your email" 
                           class="flex-1 px-4 py-3 rounded-lg bg-white bg-opacity-10 border border-white border-opacity-20 text-white placeholder-white placeholder-opacity-60 focus:outline-none focus:border-yellow-400">
                    <button class="bg-yellow-500 hover:bg-yellow-600 text-black font-semibold py-3 px-6 rounded-lg transition">
                        <i class="fas fa-envelope mr-2"></i>Subscribe
                    </button>
                </div>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

    <!-- ✅ Event Details Modal -->
    <div id="eventModal" class="fixed inset-0 bg-black bg-opacity-70 z-50 hidden flex items-center justify-center p-4">
        <div class="bg-white text-gray-900 rounded-3xl max-w-2xl w-full max-h-[90vh] overflow-y-auto shadow-2xl">
            <!-- Modal Header -->
            <div class="sticky top-0 bg-gradient-to-r from-yellow-500 to-yellow-600 p-6 flex justify-between items-center rounded-t-3xl">
                <h2 id="modalEventTitle" class="text-3xl font-bold text-white"></h2>
                <button onclick="closeEventModal()" class="text-white hover:bg-white hover:bg-opacity-20 rounded-full p-2 transition">
                    <i class="fas fa-times text-2xl"></i>
                </button>
            </div>

            <!-- Modal Body -->
            <div class="p-8">
                <!-- Event Date & Time -->
                <div class="mb-6 pb-6 border-b border-gray-200">
                    <div class="grid md:grid-cols-2 gap-4">
                        <div class="flex items-center">
                            <i class="fas fa-calendar-alt text-yellow-500 text-2xl mr-4"></i>
                            <div>
                                <p class="text-gray-600 text-sm">Event Date</p>
                                <p id="modalEventDate" class="text-lg font-bold"></p>
                            </div>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-clock text-yellow-500 text-2xl mr-4"></i>
                            <div>
                                <p class="text-gray-600 text-sm">Time</p>
                                <p id="modalEventTime" class="text-lg font-bold"></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Event Category & Location -->
                <div class="mb-6 pb-6 border-b border-gray-200">
                    <div class="flex items-center mb-3">
                        <i class="fas fa-tag text-yellow-500 mr-3"></i>
                        <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm font-semibold" id="modalEventCategory"></span>
                    </div>
                    <div class="flex items-start">
                        <i class="fas fa-map-marker-alt text-yellow-500 text-xl mr-3 mt-1"></i>
                        <div>
                            <p class="text-gray-600 text-sm">Location</p>
                            <p id="modalEventLocation" class="text-lg font-semibold"></p>
                        </div>
                    </div>
                </div>

                <!-- Event Description -->
                <div class="mb-6 pb-6 border-b border-gray-200">
                    <h3 class="text-xl font-bold text-gray-900 mb-3">About this Event</h3>
                    <p id="modalEventDescription" class="text-gray-700 leading-relaxed"></p>
                </div>

                <!-- Event Media Gallery -->
                <div id="mediaGallerySection" class="mb-6 pb-6 border-b border-gray-200" style="display: none;">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Event Gallery</h3>
                    
                    <!-- Images Gallery -->
                    <div id="imagesContainer" style="display: none;" class="mb-6">
                        <h4 class="text-lg font-semibold text-gray-800 mb-3">
                            <i class="fas fa-images text-blue-500 mr-2"></i>Photos
                        </h4>
                        <div id="eventImages" class="grid grid-cols-2 md:grid-cols-3 gap-4"></div>
                    </div>

                    <!-- Videos Gallery -->
                    <div id="videosContainer" style="display: none;">
                        <h4 class="text-lg font-semibold text-gray-800 mb-3">
                            <i class="fas fa-video text-purple-500 mr-2"></i>Videos
                        </h4>
                        <div id="eventVideos" class="grid grid-cols-1 md:grid-cols-2 gap-4"></div>
                    </div>
                </div>

                <!-- Event Details -->
                <div class="mb-6 pb-6 border-b border-gray-200 grid md:grid-cols-2 gap-4">
                    <div id="registrationSection" class="flex items-center" style="display: none;">
                        <i class="fas fa-clipboard-check text-yellow-500 text-xl mr-3"></i>
                        <div>
                            <p class="text-gray-600 text-sm">Registration</p>
                            <p class="font-semibold">Required</p>
                        </div>
                    </div>
                    <div id="capacitySection" style="display: none;">
                        <i class="fas fa-users text-yellow-500 text-xl mr-3"></i>
                        <div>
                            <p class="text-gray-600 text-sm">Max Participants</p>
                            <p id="modalEventCapacity" class="font-semibold"></p>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex gap-3">
                    <button onclick="closeEventModal()" class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-900 font-bold py-3 rounded-lg transition">
                        <i class="fas fa-times mr-2"></i>Close
                    </button>
                    <button class="flex-1 bg-yellow-500 hover:bg-yellow-600 text-black font-bold py-3 rounded-lg transition">
                        <i class="fas fa-share-alt mr-2"></i>Share Event
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
    function openEventModal(eventId) {
        // Fetch event data via AJAX
        fetch('get_event_data.php?id=' + eventId)
            .then(response => response.json())
            .then(data => {
                if (data.error) {
                    alert('Error loading event details');
                    return;
                }

                // Populate modal with event data
                document.getElementById('modalEventTitle').textContent = data.title;
                document.getElementById('modalEventDate').textContent = formatDate(data.event_date);
                document.getElementById('modalEventTime').textContent = data.start_time + ' - ' + data.end_time;
                document.getElementById('modalEventCategory').textContent = data.category.charAt(0).toUpperCase() + data.category.slice(1);
                document.getElementById('modalEventLocation').textContent = data.location;
                document.getElementById('modalEventDescription').textContent = data.description;

                // Show/hide registration
                if (data.registration_required) {
                    document.getElementById('registrationSection').style.display = 'flex';
                } else {
                    document.getElementById('registrationSection').style.display = 'none';
                }

                // Show/hide capacity
                if (data.max_participants) {
                    document.getElementById('modalEventCapacity').textContent = data.max_participants + ' people';
                    document.getElementById('capacitySection').style.display = 'block';
                } else {
                    document.getElementById('capacitySection').style.display = 'none';
                }

                // Load event media gallery
                loadEventMedia(eventId);

                // Show modal
                document.getElementById('eventModal').classList.remove('hidden');
            })
            .catch(err => {
                console.error('Error:', err);
                alert('Failed to load event details');
            });
    }

    function closeEventModal() {
        document.getElementById('eventModal').classList.add('hidden');
    }

    function formatDate(dateString) {
        const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
        return new Date(dateString).toLocaleDateString('en-US', options);
    }

    // ✅ Load Event Media Gallery
    function loadEventMedia(eventId) {
        fetch('get_event_media.php?id=' + eventId)
            .then(response => response.json())
            .then(data => {
                const gallerySection = document.getElementById('mediaGallerySection');
                const imagesContainer = document.getElementById('imagesContainer');
                const videosContainer = document.getElementById('videosContainer');
                const eventImages = document.getElementById('eventImages');
                const eventVideos = document.getElementById('eventVideos');

                // Clear previous content
                eventImages.innerHTML = '';
                eventVideos.innerHTML = '';
                imagesContainer.style.display = 'none';
                videosContainer.style.display = 'none';
                gallerySection.style.display = 'none';

                if (!data.success) {
                    return;
                }

                // Show images
                if (data.images && data.images.length > 0) {
                    gallerySection.style.display = 'block';
                    imagesContainer.style.display = 'block';
                    
                    data.images.forEach(image => {
                        const img = document.createElement('div');
                        img.className = 'relative group cursor-pointer overflow-hidden rounded-lg';
                        img.innerHTML = `
                            <img src="${image.file_path}" alt="Event Image" class="w-full h-40 object-cover group-hover:scale-110 transition transform duration-300 rounded-lg">
                            <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-30 transition rounded-lg flex items-center justify-center">
                                <i class="fas fa-search-plus text-white text-2xl opacity-0 group-hover:opacity-100 transition"></i>
                            </div>
                        `;
                        img.onclick = () => openLightbox(image.file_path);
                        eventImages.appendChild(img);
                    });
                }

                // Show videos
                if (data.videos && data.videos.length > 0) {
                    gallerySection.style.display = 'block';
                    videosContainer.style.display = 'block';
                    
                    data.videos.forEach(video => {
                        const vid = document.createElement('div');
                        vid.className = 'relative group overflow-hidden rounded-lg bg-black';
                        vid.innerHTML = `
                            <video class="w-full h-40 object-cover rounded-lg" controls>
                                <source src="${video.file_path}" type="video/mp4">
                                Your browser does not support the video tag.
                            </video>
                        `;
                        eventVideos.appendChild(vid);
                    });
                }
            })
            .catch(err => {
                console.error('Error loading media:', err);
            });
    }

    // Lightbox for images
    function openLightbox(imageSrc) {
        const modal = document.createElement('div');
        modal.className = 'fixed inset-0 bg-black bg-opacity-90 z-50 flex items-center justify-center p-4 cursor-pointer';
        modal.innerHTML = `
            <div class="relative max-w-4xl w-full" onclick="event.stopPropagation()">
                <img src="${imageSrc}" alt="Full size image" class="w-full h-auto rounded-lg">
                <button onclick="this.closest('.fixed').remove()" class="absolute top-4 right-4 bg-red-500 hover:bg-red-600 text-white w-12 h-12 rounded-full flex items-center justify-center transition">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
        `;
        modal.onclick = () => modal.remove();
        document.body.appendChild(modal);
    }

    // Close modal when clicking outside
    document.getElementById('eventModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeEventModal();
        }
    });

    // Keyboard shortcut to close modal
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeEventModal();
        }
    });
    </script>

</body>
</html>