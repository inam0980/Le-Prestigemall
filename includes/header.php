<!-- Navigation Header -->
<nav class="glass-effect sticky top-0 z-50">
    <div class="w-full">
        <div class="flex justify-between items-center h-16 px-4 sm:px-6 lg:px-8">
            <div class="flex items-center">
                <a href="index.php" class="flex items-center hover:opacity-90 transition-all duration-300 group">
                    <img src="image/logo_icon100.png" alt="<?php echo SITE_NAME; ?>" class="h-12 w-auto mr-3 opacity-100 transform group-hover:scale-110 transition-all duration-300 group-hover:rotate-3" style="filter: brightness(1.5) contrast(1.3) saturate(1.2) drop-shadow(0 0 10px rgba(255, 215, 0, 0.3));">
                    <div class="flex flex-col">
                        <img src="image/LES PRESTIGES.jpg" alt="<?php echo SITE_NAME; ?>" class="h-12 w-auto transform group-hover:scale-105 transition-all duration-300" style="filter: brightness(1.2) drop-shadow(0 0 8px rgba(255, 215, 0, 0.2)) contrast(1.1);">
                    </div>
                </a>
            </div>
            <div class="hidden md:block">
                <div class="ml-10 flex items-baseline space-x-4">
                    <?php
                    // Get current page name
                    $current_page = basename($_SERVER['PHP_SELF']);
                    
                    // Navigation items
                    $nav_items = [
                        'index.php' => 'Home',
                        'about.php' => 'About', 
                        'stores.php' => 'Stores',
                        'events.php' => 'Events',
                        'gallery.php' => 'Gallery',
                        'map.php' => 'Map',
                        'offers.php' => 'Offers',
                        'contact.php' => 'Contact'
                    ];
                    
                    foreach ($nav_items as $page => $label):
                        $active_class = ($current_page === $page) ? 'bg-yellow-500 text-black' : 'text-white hover:text-yellow-300';
                    ?>
                    <a href="<?php echo $page; ?>" class="<?php echo $active_class; ?> px-3 py-2 rounded-md text-sm font-medium transition"><?php echo $label; ?></a>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="flex items-center space-x-4">
                <!-- Logo Icons -->
                <div class="hidden md:flex items-center space-x-3 mr-4">
                    <div class="relative">
                        <img src="image/music.png" alt="Music Player" class="h-8 w-auto hover:opacity-80 transition cursor-pointer" id="musicToggle">
                        <div id="musicStatus" class="absolute -bottom-1 -right-1 w-3 h-3 bg-red-500 rounded-full opacity-0 transition-opacity"></div>
                    </div>
                    <div class="relative">
                        <img src="image/printer.png" alt="Print Page" class="h-8 w-auto hover:opacity-80 transition cursor-pointer" id="printButton" title="Print this page">
                        <div id="printStatus" class="absolute -bottom-1 -right-1 w-3 h-3 bg-blue-500 rounded-full opacity-0 transition-opacity"></div>
                    </div>
                </div>
                
                <!-- User Menu -->
                <?php if (isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in']): ?>
                    <div class="relative user-menu-container">
                        <button class="text-white hover:text-yellow-300 flex items-center space-x-2" onclick="toggleUserMenu()">
                            <i class="fas fa-user text-lg"></i>
                            <span class="hidden md:inline text-sm"><?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                            <i class="fas fa-chevron-down text-xs"></i>
                        </button>
                        <div id="user-dropdown" class="hidden absolute right-0 mt-2 w-48 bg-black bg-opacity-90 rounded-lg shadow-lg border border-white border-opacity-20 z-50">
                            <div class="py-2">
                                <div class="px-4 py-2 border-b border-white border-opacity-20">
                                    <p class="text-white font-semibold text-sm"><?php echo htmlspecialchars($_SESSION['user_name']); ?></p>
                                    <p class="text-gray-300 text-xs"><?php echo htmlspecialchars($_SESSION['user_email']); ?></p>
                                </div>
                                <a href="profile.php" class="block px-4 py-2 text-white hover:bg-yellow-500 hover:text-black transition text-sm">
                                    <i class="fas fa-user-circle mr-2"></i>My Profile
                                </a>
                                <div class="border-t border-white border-opacity-20 mt-2 pt-2">
                                    <a href="logout.php" class="block px-4 py-2 text-red-300 hover:bg-red-500 hover:text-white transition text-sm">
                                        <i class="fas fa-sign-out-alt mr-2"></i>Logout
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="login.php" class="text-white hover:text-yellow-300 flex items-center space-x-1">
                        <i class="fas fa-user text-lg"></i>
                        <span class="hidden md:inline text-sm">Login</span>
                    </a>
                <?php endif; ?>
                <!-- Mobile menu button -->
                <button class="md:hidden text-white" onclick="toggleMobileMenu()">
                    <i class="fas fa-bars text-lg"></i>
                </button>
            </div>
        </div>
        
        <!-- Mobile menu -->
        <div id="mobile-menu" class="md:hidden hidden">
            <div class="px-4 pt-2 pb-3 space-y-1">
                <?php foreach ($nav_items as $page => $label):
                    $active_class = ($current_page === $page) ? 'bg-yellow-500 text-black' : 'text-white hover:text-yellow-300';
                ?>
                <a href="<?php echo $page; ?>" class="<?php echo $active_class; ?> block px-3 py-2 rounded-md text-base font-medium"><?php echo $label; ?></a>
                <?php endforeach; ?>
                
                <!-- Mobile User Menu -->
                <div class="border-t border-white border-opacity-20 mt-4 pt-4">
                    <?php if (isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in']): ?>
                        <div class="px-3 py-2 mb-2">
                            <p class="text-white font-semibold text-sm">Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?></p>
                            <p class="text-gray-300 text-xs"><?php echo htmlspecialchars($_SESSION['user_email']); ?></p>
                        </div>
                        <a href="profile.php" class="text-white hover:text-yellow-300 block px-3 py-2 rounded-md text-base font-medium">
                            <i class="fas fa-user-circle mr-2"></i>My Profile
                        </a>
                        <a href="logout.php" class="text-red-300 hover:text-red-100 block px-3 py-2 rounded-md text-base font-medium">
                            <i class="fas fa-sign-out-alt mr-2"></i>Logout
                        </a>
                    <?php else: ?>
                        <a href="login.php" class="bg-yellow-500 text-black hover:bg-yellow-600 block px-3 py-2 rounded-md text-base font-medium text-center">
                            <i class="fas fa-user mr-2"></i>Login / Register
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</nav>

<script>
function toggleMobileMenu() {
    const menu = document.getElementById('mobile-menu');
    menu.classList.toggle('hidden');
}

function toggleUserMenu() {
    const dropdown = document.getElementById('user-dropdown');
    dropdown.classList.toggle('hidden');
}

// Close user menu when clicking outside
document.addEventListener('click', function(event) {
    const userMenuContainer = document.querySelector('.user-menu-container');
    const userDropdown = document.getElementById('user-dropdown');
    
    if (userMenuContainer && !userMenuContainer.contains(event.target)) {
        if (userDropdown && !userDropdown.classList.contains('hidden')) {
            userDropdown.classList.add('hidden');
        }
    }
});

// Background Music Functionality
let backgroundMusic = null;
let isPlaying = false;

function initializeMusic() {
    if (!backgroundMusic) {
        backgroundMusic = new Audio('image/bgmusic.mp3');
        backgroundMusic.loop = true;
        backgroundMusic.volume = 0.3; // Set volume to 30%
        
        // Save current time periodically
        backgroundMusic.addEventListener('timeupdate', function() {
            if (isPlaying) {
                localStorage.setItem('musicCurrentTime', backgroundMusic.currentTime);
            }
        });
    }
}

function loadMusicState() {
    const musicState = localStorage.getItem('musicPlaying');
    const savedTime = localStorage.getItem('musicCurrentTime');
    
    if (musicState === 'true') {
        initializeMusic();
        if (savedTime) {
            backgroundMusic.currentTime = parseFloat(savedTime);
        }
        
        // Auto-resume music
        backgroundMusic.play().then(() => {
            isPlaying = true;
            updateMusicUI(true);
        }).catch((error) => {
            console.log('Auto-resume failed:', error);
            // Reset state if auto-resume fails
            localStorage.setItem('musicPlaying', 'false');
        });
    }
}

function updateMusicUI(playing) {
    const musicStatus = document.getElementById('musicStatus');
    const musicToggle = document.getElementById('musicToggle');
    
    if (!musicStatus || !musicToggle) return;
    
    if (playing) {
        musicStatus.classList.remove('opacity-0');
        musicStatus.classList.add('opacity-100');
        musicStatus.classList.remove('bg-red-500');
        musicStatus.classList.add('bg-green-500');
        musicToggle.style.transform = 'scale(1.1)';
    } else {
        musicStatus.classList.remove('opacity-100');
        musicStatus.classList.add('opacity-0');
        musicStatus.classList.remove('bg-green-500');
        musicStatus.classList.add('bg-red-500');
        musicToggle.style.transform = 'scale(1)';
    }
}

function toggleMusic() {
    initializeMusic();
    
    if (isPlaying) {
        // Stop music
        backgroundMusic.pause();
        backgroundMusic.currentTime = 0;
        isPlaying = false;
        localStorage.setItem('musicPlaying', 'false');
        localStorage.removeItem('musicCurrentTime');
        updateMusicUI(false);
    } else {
        // Play music
        backgroundMusic.play().then(() => {
            isPlaying = true;
            localStorage.setItem('musicPlaying', 'true');
            updateMusicUI(true);
        }).catch((error) => {
            console.log('Music playback failed:', error);
            alert('Music playback failed. Please try again.');
        });
    }
}

// Print Page Functionality
function printPage() {
    const printStatus = document.getElementById('printStatus');
    const printButton = document.getElementById('printButton');
    
    // Show printing status
    printStatus.classList.remove('opacity-0');
    printStatus.classList.add('opacity-100');
    printButton.style.transform = 'scale(1.1)';
    
    // Hide background music temporarily during print
    if (backgroundMusic && isPlaying) {
        backgroundMusic.volume = 0;
    }
    
    // Delay print dialog to show visual feedback
    setTimeout(() => {
        try {
            window.print();
        } catch (error) {
            console.log('Print failed:', error);
            alert('Print function not available. Please use Ctrl+P to print.');
        }
        
        // Reset visual status
        setTimeout(() => {
            printStatus.classList.remove('opacity-100');
            printStatus.classList.add('opacity-0');
            printButton.style.transform = 'scale(1)';
            
            // Restore music volume
            if (backgroundMusic && isPlaying) {
                backgroundMusic.volume = 0.3;
            }
        }, 1000);
    }, 200);
}

// Add click events to both logos
document.addEventListener('DOMContentLoaded', function() {
    const musicToggle = document.getElementById('musicToggle');
    const printButton = document.getElementById('printButton');
    
    if (musicToggle) {
        musicToggle.addEventListener('click', toggleMusic);
    }
    
    if (printButton) {
        printButton.addEventListener('click', printPage);
    }
    
    // Load and restore music state when page loads
    setTimeout(loadMusicState, 500); // Small delay to ensure audio can load
});
</script>