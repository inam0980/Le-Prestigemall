<?php
session_start();
include '../config.php';

// Check if user is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: login.php');
    exit;
}

// Create tables if they don't exist
try {
    // Stores table
    $pdo->exec("CREATE TABLE IF NOT EXISTS stores (
        id INT PRIMARY KEY AUTO_INCREMENT,
        name VARCHAR(255) NOT NULL,
        description TEXT,
        category VARCHAR(100),
        floor VARCHAR(50),
        image VARCHAR(255),
        phone VARCHAR(50),
        website VARCHAR(255),
        status ENUM('active', 'inactive') DEFAULT 'active',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    // Categories table
    $pdo->exec("CREATE TABLE IF NOT EXISTS categories (
        id INT PRIMARY KEY AUTO_INCREMENT,
        name VARCHAR(255) NOT NULL,
        description TEXT,
        icon VARCHAR(100),
        store_count INT DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    // Events table (updated schema to match events.php)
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

    // Offers table
    $pdo->exec("CREATE TABLE IF NOT EXISTS offers (
        id INT PRIMARY KEY AUTO_INCREMENT,
        title VARCHAR(255) NOT NULL,
        description TEXT,
        discount_percentage INT,
        valid_from DATE,
        valid_until DATE,
        store_id INT,
        image VARCHAR(255),
        status ENUM('active', 'inactive') DEFAULT 'active',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (store_id) REFERENCES stores(id)
    )");

    // Gallery table
    $pdo->exec("CREATE TABLE IF NOT EXISTS gallery (
        id INT PRIMARY KEY AUTO_INCREMENT,
        title VARCHAR(255) NOT NULL,
        description TEXT,
        image VARCHAR(255) NOT NULL,
        category VARCHAR(100),
        sort_order INT DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

} catch(PDOException $e) {
    // Tables creation failed - continue anyway
}

// Get statistics
$stats = [];
try {
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM stores WHERE status = 'active'");
    $stats['stores'] = $stmt->fetch()['count'] ?? 0;
} catch(PDOException $e) {
    $stats['stores'] = 0;
}

try {
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM categories");
    $stats['categories'] = $stmt->fetch()['count'] ?? 0;
} catch(PDOException $e) {
    $stats['categories'] = 0;
}

try {
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM events WHERE status IN ('upcoming', 'ongoing')");
    $stats['events'] = $stmt->fetch()['count'] ?? 0;
} catch(PDOException $e) {
    $stats['events'] = 0;
}

try {
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM offers WHERE status = 'active' AND valid_until >= CURDATE()");
    $stats['offers'] = $stmt->fetch()['count'] ?? 0;
} catch(PDOException $e) {
    $stats['offers'] = 0;
}

// Fetch latest contact messages
$latest_messages = [];
try {
    $stmt = $pdo->query("SELECT * FROM admin_messages ORDER BY created_at DESC LIMIT 5");
    $latest_messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $latest_messages = [];
}

$page_title = "Admin Dashboard";
include 'includes/admin_header.php';
?>

        <div class="mb-8">
            <h1 class="text-3xl font-bold text-white mb-2">Admin Dashboard</h1>
            <p class="text-white opacity-80">Welcome to <?php echo SITE_NAME; ?> Management System</p>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="glass-effect rounded-2xl p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-blue-500 bg-opacity-20 rounded-lg">
                        <i class="fas fa-store text-blue-400 text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-white opacity-70 text-sm">Active Stores</p>
                        <p class="text-white text-2xl font-bold"><?php echo $stats['stores']; ?></p>
                    </div>
                </div>
            </div>

            <div class="glass-effect rounded-2xl p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-green-500 bg-opacity-20 rounded-lg">
                        <i class="fas fa-tags text-green-400 text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-white opacity-70 text-sm">Categories</p>
                        <p class="text-white text-2xl font-bold"><?php echo $stats['categories']; ?></p>
                    </div>
                </div>
            </div>

            <div class="glass-effect rounded-2xl p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-purple-500 bg-opacity-20 rounded-lg">
                        <i class="fas fa-calendar text-purple-400 text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-white opacity-70 text-sm">Active Events</p>
                        <p class="text-white text-2xl font-bold"><?php echo $stats['events']; ?></p>
                    </div>
                </div>
            </div>

            <div class="glass-effect rounded-2xl p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-yellow-500 bg-opacity-20 rounded-lg">
                        <i class="fas fa-percent text-yellow-400 text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-white opacity-70 text-sm">Active Offers</p>
                        <p class="text-white text-2xl font-bold"><?php echo $stats['offers']; ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
            <div class="glass-effect rounded-2xl p-6">
                <h3 class="text-xl font-bold text-white mb-6">Quick Actions</h3>
                <div class="grid grid-cols-2 gap-4">
                    <a href="stores.php?action=add" class="bg-blue-500 hover:bg-blue-600 text-white p-4 rounded-lg text-center transition transform hover:scale-105">
                        <i class="fas fa-plus-circle text-2xl mb-2"></i>
                        <p class="text-sm font-semibold">Add New Store</p>
                    </a>
                    <a href="events.php?action=add" class="bg-green-500 hover:bg-green-600 text-white p-4 rounded-lg text-center transition transform hover:scale-105">
                        <i class="fas fa-calendar-plus text-2xl mb-2"></i>
                        <p class="text-sm font-semibold">Create Event</p>
                    </a>
                    <a href="offers.php?action=add" class="bg-purple-500 hover:bg-purple-600 text-white p-4 rounded-lg text-center transition transform hover:scale-105">
                        <i class="fas fa-tag text-2xl mb-2"></i>
                        <p class="text-sm font-semibold">Add Offer</p>
                    </a>
                    <a href="gallery.php?action=add" class="bg-orange-500 hover:bg-orange-600 text-white p-4 rounded-lg text-center transition transform hover:scale-105">
                        <i class="fas fa-image text-2xl mb-2"></i>
                        <p class="text-sm font-semibold">Upload Image</p>
                    </a>
                </div>
            </div>

            <div class="glass-effect rounded-2xl p-6">
                <h3 class="text-xl font-bold text-white mb-6">System Information</h3>
                <div class="space-y-4 text-white">
                    <div class="flex justify-between items-center">
                        <span class="opacity-70">PHP Version:</span>
                        <span class="font-semibold"><?php echo PHP_VERSION; ?></span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="opacity-70">Database:</span>
                        <span class="font-semibold">MySQL</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="opacity-70">Server:</span>
                        <span class="font-semibold"><?php echo $_SERVER['SERVER_SOFTWARE'] ?? 'Apache'; ?></span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="opacity-70">Last Login:</span>
                        <span class="font-semibold"><?php echo date('M j, Y g:i A'); ?></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activity (Placeholder) -->
        <div class="glass-effect rounded-2xl p-6">
            <h3 class="text-xl font-bold text-white mb-6">Recent Activity</h3>
            <div class="space-y-4">
                <div class="flex items-center p-4 bg-white bg-opacity-5 rounded-lg">
                    <i class="fas fa-info-circle text-blue-400 mr-4"></i>
                    <div>
                        <p class="text-white font-semibold">Admin panel initialized</p>
                        <p class="text-white opacity-70 text-sm"><?php echo date('M j, Y g:i A'); ?></p>
                    </div>
                </div>
                <div class="flex items-center p-4 bg-white bg-opacity-5 rounded-lg">
                    <i class="fas fa-database text-green-400 mr-4"></i>
                    <div>
                        <p class="text-white font-semibold">Database tables created</p>
                        <p class="text-white opacity-70 text-sm">System ready for content management</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contact Messages -->
        <div class="glass-effect rounded-2xl p-6">
            <h3 class="text-xl font-bold text-white mb-6">Contact Messages</h3>
            <div class="space-y-4">
                <?php if (empty($latest_messages)): ?>
                    <p class="text-white opacity-70 text-sm">No new messages</p>
                <?php else: ?>
                    <?php foreach ($latest_messages as $message): ?>
                        <div class="p-4 bg-white bg-opacity-5 rounded-lg">
                            <p class="text-white font-semibold"><?php echo htmlspecialchars($message['name']); ?></p>
                            <p class="text-white opacity-80 text-sm"><?php echo htmlspecialchars($message['email']); ?></p>
                            <p class="text-white opacity-70 text-sm"><?php echo date('M j, Y g:i A', strtotime($message['created_at'])); ?></p>
                            <p class="text-white mt-2"><?php echo nl2br(htmlspecialchars($message['message'])); ?></p>
                        </div>
                    <?php endforeach; ?>
                    <div class="text-right mt-4">
                        <a href="messages.php" class="text-blue-400 hover:underline">View all messages</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="mt-10">
            <h2 class="text-2xl font-bold mb-4 text-gray-800 flex items-center">
                <i class="fas fa-envelope text-yellow-500 mr-2"></i> Latest Contact Messages
            </h2>
            <div class="bg-white rounded-lg shadow p-6">
                <?php if (empty($latest_messages)): ?>
                    <p class="text-gray-600">No contact messages found.</p>
                <?php else: ?>
                    <table class="min-w-full table-auto border-collapse">
                        <thead>
                            <tr class="bg-yellow-100">
                                <th class="px-4 py-2 border">Name</th>
                                <th class="px-4 py-2 border">Email</th>
                                <th class="px-4 py-2 border">Subject</th>
                                <th class="px-4 py-2 border">Message</th>
                                <th class="px-4 py-2 border">Received</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($latest_messages as $msg): ?>
                            <tr class="border-b">
                                <td class="px-4 py-2 border"><?php echo htmlspecialchars($msg['name']); ?></td>
                                <td class="px-4 py-2 border"><?php echo htmlspecialchars($msg['email']); ?></td>
                                <td class="px-4 py-2 border"><?php echo htmlspecialchars($msg['subject']); ?></td>
                                <td class="px-4 py-2 border"><?php echo nl2br(htmlspecialchars($msg['message'])); ?></td>
                                <td class="px-4 py-2 border text-sm text-gray-500"><?php echo $msg['created_at']; ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <div class="mt-4 text-right">
                        <a href="messages.php" class="inline-block bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-6 rounded-lg transition">
                            <i class="fas fa-envelope mr-2"></i>View All Messages
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>

<?php include 'includes/admin_footer.php'; ?>