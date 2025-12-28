<?php 
session_start();
include 'config.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mall Map - <?php echo SITE_NAME; ?></title>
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
        .store-marker {
            position: absolute;
            width: 20px;
            height: 20px;
            background: #f59e0b;
            border: 2px solid white;
            border-radius: 50%;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .store-marker:hover {
            transform: scale(1.3);
            z-index: 10;
        }
    </style>
</head>
<body class="vintage-bg min-h-screen">
    
    <?php include 'includes/header.php'; ?>

    <!-- Map Header -->
    <section class="py-4">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="glass-effect rounded-3xl p-8 mx-auto max-w-4xl">
                <h1 class="text-4xl lg:text-5xl font-bold text-white mb-2">Mall Map</h1>
                <p class="text-xl text-white opacity-90">Navigate Le Prestige Mall with ease</p>
                
                <!-- Map Navigation Panel -->
                <div class="mt-8 max-w-4xl mx-auto">
                    <div class="glass-effect rounded-xl p-4">
                        <div class="flex flex-wrap justify-center gap-3">
                            <button onclick="getDirections()" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-3 rounded-lg transition text-sm flex items-center">
                                <i class="fas fa-directions mr-2"></i>Directions
                            </button>
                            <button onclick="openInGoogleMaps()" class="bg-green-500 hover:bg-green-600 text-white px-4 py-3 rounded-lg transition text-sm flex items-center">
                                <i class="fab fa-google mr-2"></i>Google Maps
                            </button>
                            <button onclick="openInAppleMaps()" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-3 rounded-lg transition text-sm flex items-center">
                                <i class="fas fa-map mr-2"></i>Apple Maps
                            </button>
                            <button onclick="openInWaze()" class="bg-purple-500 hover:bg-purple-600 text-white px-4 py-3 rounded-lg transition text-sm flex items-center">
                                <i class="fas fa-route mr-2"></i>Waze
                            </button>
                            <button onclick="calculateDistance()" class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-3 rounded-lg transition text-sm flex items-center">
                                <i class="fas fa-ruler mr-2"></i>Distance
                            </button>
                            <button onclick="copyCoordinates()" class="bg-indigo-500 hover:bg-indigo-600 text-white px-4 py-3 rounded-lg transition text-sm flex items-center">
                                <i class="fas fa-copy mr-2"></i>Copy GPS
                            </button>
                            <button onclick="shareLocation()" class="bg-yellow-500 hover:bg-yellow-600 text-black px-4 py-3 rounded-lg transition text-sm flex items-center">
                                <i class="fas fa-share mr-2"></i>Share Location
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Real Location Map -->
    <section class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="glass-effect rounded-3xl p-8">
                <h3 class="text-2xl font-bold text-white text-center mb-6">Find Le Prestige Mall</h3>
                
                <!-- Google Maps Embed -->
                <div class="bg-white rounded-2xl p-4 mb-6 relative">
                    <iframe 
                        id="mapIframe"
                        src="https://maps.google.com/maps?q=21.5662231445313,39.125057220459&hl=en&z=16&output=embed"
                        width="100%" 
                        height="400" 
                        style="border:0; border-radius: 15px;" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                    
                    <!-- Overlay Directions Button -->
                    <div class="absolute top-6 right-6 z-10">
                        <button onclick="openInGoogleMaps()" class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-6 py-3 rounded-lg shadow-2xl transition-all transform hover:scale-105 flex items-center gap-2">
                            <i class="fas fa-directions text-xl"></i>
                            <div class="text-left">
                                <div class="text-xs opacity-90">Get</div>
                                <div class="text-sm font-bold">Directions</div>
                            </div>
                        </button>
                    </div>
                </div>
                
                <!-- Main Entrance Image -->
                <div class="bg-white rounded-2xl p-4 mb-6 relative">
                    <img src="map/ground_floor.jpg" alt="Le Prestige Mall Main Entrance" 
                         class="w-full h-auto object-contain rounded-xl" 
                         style="max-height: 400px;">
                    
                    <!-- Main Entrance Overlay -->
                    <div class="absolute bottom-6 left-1/2 transform -translate-x-1/2 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg animate-pulse">
                        <i class="fas fa-door-open mr-2"></i>MAIN ENTRANCE
                    </div>
                    
                    <!-- Mall Name Overlay -->
                    <div class="absolute top-4 left-1/2 transform -translate-x-1/2 bg-yellow-500 text-black px-4 py-2 rounded-lg shadow-lg">
                        <span class="font-bold text-sm">LE PRESTIGE MALL - MAIN ENTRANCE</span>
                    </div>
                </div>
                
                <!-- Coordinate Information -->
                <div class="bg-yellow-500 bg-opacity-20 rounded-xl p-4 mb-4 text-center">
                    <h4 class="text-white font-semibold mb-2">📍 Exact Coordinates</h4>
                    <p class="text-white opacity-90">
                        <span class="font-mono">Latitude: 21.5662231° N</span><br>
                        <span class="font-mono">Longitude: 39.1250572° E</span>
                    </p>
                </div>
                
                <!-- Direct Google Maps Link -->
                <div class="text-center mb-4">
                    <a href="<?php echo MALL_GOOGLE_MAPS_URL; ?>" 
                       target="_blank" 
                       class="inline-flex items-center bg-blue-500 hover:bg-blue-600 text-white px-6 py-3 rounded-lg transition-all duration-300 transform hover:scale-105">
                        <i class="fab fa-google mr-2"></i>
                        Open in Google Maps
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Location Information -->
    <section class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Address & Contact -->
                <div class="glass-effect rounded-2xl p-8">
                    <h3 class="text-2xl font-bold text-white mb-6">📍 Our Location</h3>
                    <div class="space-y-4 text-white">
                        <div class="flex items-start space-x-3">
                            <i class="fas fa-map-marker-alt text-yellow-400 mt-1"></i>
                            <div>
                                <p class="font-semibold">Address:</p>
                                <p class="opacity-90"><?php echo SITE_ADDRESS; ?></p>
                            </div>
                        </div>
                        <div class="flex items-start space-x-3">
                            <i class="fas fa-phone text-yellow-400 mt-1"></i>
                            <div>
                                <p class="font-semibold">Phone:</p>
                                <p class="opacity-90"><?php echo SITE_PHONE; ?></p>
                            </div>
                        </div>
                        <div class="flex items-start space-x-3">
                            <i class="fas fa-clock text-yellow-400 mt-1"></i>
                            <div>
                                <p class="font-semibold">Operating Hours:</p>
                                <p class="opacity-90">Saturday - Thursday: 10:00 AM - 12:00 AM</p>
                                <p class="opacity-90">Friday: 2:00 PM - 12:00 AM</p>
                            </div>
                        </div>
                        <div class="flex items-start space-x-3">
                            <i class="fas fa-car text-yellow-400 mt-1"></i>
                            <div>
                                <p class="font-semibold">Parking:</p>
                                <p class="opacity-90">Free premium parking for 3,000+ cars</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Directions & Transportation -->
                <div class="glass-effect rounded-2xl p-8">
                    <h3 class="text-2xl font-bold text-white mb-6">🚗 How to Get Here</h3>
                    <div class="space-y-4 text-white">
                        <div class="bg-white bg-opacity-10 rounded-lg p-4">
                            <h4 class="font-semibold mb-2 text-yellow-300">From King Abdulaziz International Airport:</h4>
                            <p class="text-sm opacity-90">Take Highway 5 towards Jeddah city center, then follow King Abdul Aziz Road. Le Prestige Mall will be on your right. (25 minutes drive)</p>
                        </div>
                        <div class="bg-white bg-opacity-10 rounded-lg p-4">
                            <h4 class="font-semibold mb-2 text-yellow-300">From Jeddah City Center:</h4>
                            <p class="text-sm opacity-90">Head north on King Abdul Aziz Road. Le Prestige Mall is located near the Red Sea coastline. (15 minutes drive)</p>
                        </div>
                        <div class="bg-white bg-opacity-10 rounded-lg p-4">
                            <h4 class="font-semibold mb-2 text-yellow-300">Public Transportation:</h4>
                            <p class="text-sm opacity-90">Bus routes 15, 22, and 34 stop directly at Le Prestige Mall. Metro Green Line - Al Andalus Station (5 minutes walk)</p>
                        </div>
                        <div class="bg-white bg-opacity-10 rounded-lg p-4">
                            <h4 class="font-semibold mb-2 text-yellow-300">Ride Services:</h4>
                            <p class="text-sm opacity-90">Uber, Careem, and local taxis available 24/7. Average cost from city center: 25-35 SAR</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Map Legend -->
    <section class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="glass-effect rounded-2xl p-8">
                <h2 class="text-2xl font-bold text-white text-center mb-8">Interactive Floor Plans</h2>
                
                <!-- Map Gallery -->
                <div class="bg-white bg-opacity-10 rounded-xl p-6 mb-8">
                    <h3 class="text-xl font-bold text-white text-center mb-6">📸 Map Gallery</h3>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <?php
                        $map_images = [
                            'map/ground_floor.jpg' => 'Ground Floor Plan',
                            'map/ground_floor (1).jpg' => 'Ground Floor (Alternative)',
                            'map/map1.gif' => 'First Floor Layout',
                            'map/map1_green_color.gif' => 'First Floor (Green Theme)',
                            'map/map1_plain_color (1).gif' => 'First Floor (Simple)',
                            'map/map01.gif' => 'Second Floor Plan',
                            'map/map01 (1).gif' => 'Second Floor (Style 1)',
                            'map/map01 (2).gif' => 'Second Floor (Style 2)'
                        ];
                        
                        foreach($map_images as $image_path => $image_title): 
                            if(file_exists($image_path)):
                        ?>
                        <div class="bg-white bg-opacity-20 rounded-lg p-2 hover:bg-opacity-30 transition cursor-pointer transform hover:scale-105"
                             onclick="alert('Opening: <?php echo $image_title; ?>\n\nImage: <?php echo $image_path; ?>')">
                            <img src="<?php echo $image_path; ?>" alt="<?php echo $image_title; ?>" 
                                 class="w-full h-20 object-cover rounded mb-2">
                            <p class="text-white text-xs text-center font-medium"><?php echo $image_title; ?></p>
                        </div>
                        <?php 
                            endif;
                        endforeach; 
                        ?>
                    </div>
                </div>
                
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-6">
                    <div class="flex items-center">
                        <div class="w-4 h-4 bg-yellow-500 rounded-full mr-3"></div>
                        <span class="text-white text-sm">Store Location</span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-door-open text-green-400 mr-3"></i>
                        <span class="text-white text-sm">Entrance</span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-restroom text-blue-400 mr-3"></i>
                        <span class="text-white text-sm">Restrooms</span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-elevator text-purple-400 mr-3"></i>
                        <span class="text-white text-sm">Elevators</span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-stairs text-orange-400 mr-3"></i>
                        <span class="text-white text-sm">Stairs</span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-info-circle text-cyan-400 mr-3"></i>
                        <span class="text-white text-sm">Information</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Quick Store Finder -->
    <section class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Store Directory -->
                <div class="glass-effect rounded-2xl p-8">
                    <h3 class="text-2xl font-bold text-white mb-6">Quick Store Finder</h3>
                    <div class="space-y-4">
                        <div class="flex items-center justify-between p-3 bg-white bg-opacity-10 rounded-lg">
                            <div>
                                <h4 class="text-white font-semibold">Luxury Fashion Boutique</h4>
                                <p class="text-white opacity-70 text-sm">Ground Floor - Main Wing</p>
                            </div>
                            <button class="text-yellow-400 hover:text-yellow-300" onclick="alert('Store location feature coming soon!')">
                                <i class="fas fa-map-marker-alt"></i>
                            </button>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-white bg-opacity-10 rounded-lg">
                            <div>
                                <h4 class="text-white font-semibold">Apple Premium Store</h4>
                                <p class="text-white opacity-70 text-sm">First Floor - Tech Wing</p>
                            </div>
                            <button class="text-yellow-400 hover:text-yellow-300" onclick="alert('Store location feature coming soon!')">
                                <i class="fas fa-map-marker-alt"></i>
                            </button>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-white bg-opacity-10 rounded-lg">
                            <div>
                                <h4 class="text-white font-semibold">Al Nakheel Lebanese</h4>
                                <p class="text-white opacity-70 text-sm">Second Floor - Fine Dining</p>
                            </div>
                            <button class="text-yellow-400 hover:text-yellow-300" onclick="alert('Store location feature coming soon!')">
                                <i class="fas fa-map-marker-alt"></i>
                            </button>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-white bg-opacity-10 rounded-lg">
                            <div>
                                <h4 class="text-white font-semibold">Starbucks Reserve</h4>
                                <p class="text-white opacity-70 text-sm">Second Floor - Premium Coffee</p>
                            </div>
                            <button class="text-yellow-400 hover:text-yellow-300" onclick="alert('Store location feature coming soon!')">
                                <i class="fas fa-map-marker-alt"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Mall Services -->
                <div class="glass-effect rounded-2xl p-8">
                    <h3 class="text-2xl font-bold text-white mb-6">Mall Services</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="text-center p-4 bg-white bg-opacity-10 rounded-lg">
                            <i class="fas fa-concierge-bell text-yellow-400 text-2xl mb-2"></i>
                            <p class="text-white text-sm">Concierge</p>
                        </div>
                        <div class="text-center p-4 bg-white bg-opacity-10 rounded-lg">
                            <i class="fas fa-wheelchair text-yellow-400 text-2xl mb-2"></i>
                            <p class="text-white text-sm">Accessibility</p>
                        </div>
                        <div class="text-center p-4 bg-white bg-opacity-10 rounded-lg">
                            <i class="fas fa-baby text-yellow-400 text-2xl mb-2"></i>
                            <p class="text-white text-sm">Baby Care</p>
                        </div>
                        <div class="text-center p-4 bg-white bg-opacity-10 rounded-lg">
                            <i class="fas fa-shield-alt text-yellow-400 text-2xl mb-2"></i>
                            <p class="text-white text-sm">Security</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

    <script>
        // Map Utility Functions
        const MALL_COORDINATES = {
            lat: 21.5662231445313,
            lng: 39.125057220459
        };

        function openInGoogleMaps() {
            // Try to get user's current location and show directions with distance
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function(position) {
                    const userLat = position.coords.latitude;
                    const userLng = position.coords.longitude;
                    
                    // Calculate distance
                    const distance = calculateDistanceInKm(userLat, userLng, MALL_COORDINATES.lat, MALL_COORDINATES.lng);
                    
                    // Open Google Maps with directions from user location
                    const url = `https://www.google.com/maps/dir/${userLat},${userLng}/${MALL_COORDINATES.lat},${MALL_COORDINATES.lng}`;
                    window.open(url, '_blank');
                    
                    // Show distance notification
                    setTimeout(() => {
                        alert(`📍 Distance to Le Prestige Mall: ${distance.toFixed(2)} km\n\nDirections opened in Google Maps!`);
                    }, 500);
                }, function(error) {
                    // If location denied, just open the mall location
                    const url = `https://www.google.com/maps/search/?api=1&query=${MALL_COORDINATES.lat},${MALL_COORDINATES.lng}`;
                    window.open(url, '_blank');
                    alert('⚠️ Location access denied.\n\nOpening mall location in Google Maps.\n\nTo see directions and distance, please enable location access.');
                });
            } else {
                // Browser doesn't support geolocation
                const url = `https://www.google.com/maps/search/?api=1&query=${MALL_COORDINATES.lat},${MALL_COORDINATES.lng}`;
                window.open(url, '_blank');
                alert('⚠️ Your browser doesn\'t support location services.\n\nOpening mall location in Google Maps.');
            }
        }

        function openInAppleMaps() {
            // Use exact coordinates for Apple Maps  
            const url = `https://maps.apple.com/?ll=${MALL_COORDINATES.lat},${MALL_COORDINATES.lng}&q=Le%20Prestige%20Mall`;
            window.open(url, '_blank');
        }

        function getDirections() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function(position) {
                    const userLat = position.coords.latitude;
                    const userLng = position.coords.longitude;
                    // Use exact coordinates for directions
                    const url = `https://www.google.com/maps/dir/${userLat},${userLng}/${MALL_COORDINATES.lat},${MALL_COORDINATES.lng}`;
                    window.open(url, '_blank');
                }, function() {
                    // Fallback if location access denied
                    const url = `https://www.google.com/maps/search/?api=1&query=${MALL_COORDINATES.lat},${MALL_COORDINATES.lng}`;
                    window.open(url, '_blank');
                });
            } else {
                // Fallback for browsers without geolocation
                const url = `https://www.google.com/maps/search/?api=1&query=${MALL_COORDINATES.lat},${MALL_COORDINATES.lng}`;
                window.open(url, '_blank');
            }
        }

        function copyCoordinates() {
            const coords = `${MALL_COORDINATES.lat}, ${MALL_COORDINATES.lng}`;
            navigator.clipboard.writeText(coords).then(() => {
                alert('Coordinates copied to clipboard!\n' + coords);
            }).catch(() => {
                prompt('Copy these coordinates:', coords);
            });
        }

        function shareLocation() {
            const locationText = `Le Prestige Mall - The eighth wonder of the Arabian world!\n\nAddress: <?php echo SITE_ADDRESS; ?>\nCoordinates: ${MALL_COORDINATES.lat}, ${MALL_COORDINATES.lng}\nGoogle Maps: https://www.google.com/maps/?q=${MALL_COORDINATES.lat},${MALL_COORDINATES.lng}`;
            
            if (navigator.share) {
                navigator.share({
                    title: 'Le Prestige Mall Location',
                    text: locationText,
                    url: `https://www.google.com/maps/?q=${MALL_COORDINATES.lat},${MALL_COORDINATES.lng}`
                });
            } else {
                // Fallback for browsers that don't support Web Share API
                navigator.clipboard.writeText(locationText).then(() => {
                    alert('Location details copied to clipboard!');
                }).catch(() => {
                    // Final fallback if clipboard API fails
                    prompt('Copy this location information:', locationText);
                });
            }
        }

        function openInWaze() {
            // Open in Waze navigation app
            const url = `https://waze.com/ul?ll=${MALL_COORDINATES.lat},${MALL_COORDINATES.lng}&navigate=yes`;
            window.open(url, '_blank');
        }

        // Helper function to calculate distance using Haversine formula
        function calculateDistanceInKm(lat1, lng1, lat2, lng2) {
            const R = 6371; // Earth's radius in kilometers
            const dLat = (lat2 - lat1) * Math.PI / 180;
            const dLng = (lng2 - lng1) * Math.PI / 180;
            const a = Math.sin(dLat/2) * Math.sin(dLat/2) +
                    Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                    Math.sin(dLng/2) * Math.sin(dLng/2);
            const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
            return R * c;
        }

        function calculateDistance() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function(position) {
                    const userLat = position.coords.latitude;
                    const userLng = position.coords.longitude;
                    
                    const distance = calculateDistanceInKm(userLat, userLng, MALL_COORDINATES.lat, MALL_COORDINATES.lng);
                    const distanceInMiles = (distance * 0.621371).toFixed(2);
                    
                    // Calculate estimated travel time (assuming average speed of 50 km/h)
                    const travelTimeMinutes = Math.round((distance / 50) * 60);
                    
                    alert(`📍 Distance to Le Prestige Mall:\n\n🚗 ${distance.toFixed(2)} km (${distanceInMiles} miles)\n⏱️ Estimated travel time: ~${travelTimeMinutes} minutes\n\n📍 Your location: ${userLat.toFixed(6)}, ${userLng.toFixed(6)}\n📍 Mall location: ${MALL_COORDINATES.lat}, ${MALL_COORDINATES.lng}`);
                }, function() {
                    alert('⚠️ Location access denied.\n\nPlease enable location services to calculate distance.');
                });
            } else {
                alert('⚠️ Geolocation not supported by your browser.');
            }
        }

        // Initialize map
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Mall Map with navigation tools initialized');
        });
    </script>

</body>
</html>