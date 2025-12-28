<?php
session_start();
include '../config.php';

// Check if user is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Initialize variables
$success_message = '';
$error_message = '';
$edit_event = null;

// Create and update events table structure
try {
    // Create base table
    $pdo->exec("CREATE TABLE IF NOT EXISTS events (
        id INT PRIMARY KEY AUTO_INCREMENT,
        title VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    
    // Create event_media table
    $pdo->exec("CREATE TABLE IF NOT EXISTS event_media (
        id INT PRIMARY KEY AUTO_INCREMENT,
        event_id INT NOT NULL,
        media_type ENUM('image', 'video') DEFAULT 'image',
        file_path VARCHAR(500) NOT NULL,
        file_name VARCHAR(255),
        uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE
    )");
    
    // Get existing columns
    $result = $pdo->query("SHOW COLUMNS FROM events");
    $existing_columns = [];
    while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
        $existing_columns[] = $row['Field'];
    }
    
    // Add missing columns one by one
    $required_columns = [
        'description' => 'TEXT',
        'event_date' => 'DATE',
        'start_time' => 'TIME',
        'end_time' => 'TIME',
        'location' => 'VARCHAR(255)',
        'category' => "ENUM('sale', 'promotion', 'entertainment', 'seasonal', 'special', 'workshop') DEFAULT 'promotion'",
        'status' => "ENUM('upcoming', 'ongoing', 'completed', 'cancelled') DEFAULT 'upcoming'",
        'max_participants' => 'INT DEFAULT NULL',
        'registration_required' => 'BOOLEAN DEFAULT FALSE',
        'image_url' => 'VARCHAR(500)'
    ];
    
    foreach ($required_columns as $column => $type) {
        if (!in_array($column, $existing_columns)) {
            try {
                $pdo->exec("ALTER TABLE events ADD COLUMN {$column} {$type}");
                echo "<script>console.log('Added events column: {$column}');</script>";
            } catch(PDOException $e) {
                echo "<script>console.log('Error adding events {$column}: " . $e->getMessage() . "');</script>";
            }
        }
    }
    
    // Add sample events if table is empty
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM events");
    $count = $stmt->fetch()['count'];
    
    if ($count == 0) {
        $sample_events = [
            ['Fashion Week Sale', 'Exclusive discounts on all fashion brands throughout the mall', '2025-11-15', '10:00:00', '22:00:00', 'All Fashion Stores', 'sale', 'upcoming'],
            ['Kids Play Zone Opening', 'Grand opening of our new interactive kids play zone with special activities', '2025-11-20', '14:00:00', '18:00:00', 'Level 2, Kids Zone', 'special', 'upcoming'],
            ['Holiday Light Festival', 'Spectacular light display and festive decorations throughout the mall', '2025-12-01', '18:00:00', '22:00:00', 'Main Atrium', 'seasonal', 'upcoming'],
            ['Cooking Workshop', 'Learn to cook traditional Saudi dishes with professional chefs', '2025-11-25', '16:00:00', '19:00:00', 'Food Court Area', 'workshop', 'upcoming'],
            ['Black Friday Mega Sale', 'Biggest discounts of the year across all stores', '2025-11-29', '08:00:00', '23:00:00', 'Mall Wide', 'promotion', 'upcoming'],
            // Past Events
            ['Summer Festival 2025', 'Amazing summer festival with live entertainment and shopping deals', '2025-08-15', '10:00:00', '22:00:00', 'Main Atrium', 'special', 'completed'],
            ['National Day Celebration', 'Patriotic celebration with fireworks and traditional performances', '2025-09-23', '18:00:00', '23:00:00', 'Outdoor Plaza', 'seasonal', 'completed'],
            ['Back to School Sale', 'Huge discounts on school supplies and uniforms for all ages', '2025-09-01', '08:00:00', '20:00:00', 'Mall Wide', 'sale', 'completed'],
            ['Tech Gadget Exhibition', 'Latest technology and innovation showcase', '2025-10-10', '10:00:00', '18:00:00', 'Exhibition Hall', 'entertainment', 'completed']
        ];
        
        $stmt = $pdo->prepare("INSERT INTO events (title, description, event_date, start_time, end_time, location, category, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        foreach ($sample_events as $event) {
            $stmt->execute($event);
        }
    }
} catch(PDOException $e) {
    // Continue anyway
}

# Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    error_log("Events form submitted: " . print_r($_POST, true));
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add':
                // Validate input
                if (empty(trim($_POST['title']))) {
                    $error_message = "Event title cannot be empty!";
                } elseif (empty($_POST['event_date']) || $_POST['event_date'] === '0000-00-00' || $_POST['event_date'] === '' || strlen($_POST['event_date']) < 8) {
                    $error_message = "Please select a valid event date!";
                } else {
                    try {
                        // Validate date format
                        $event_date = trim($_POST['event_date']);
                        if (!DateTime::createFromFormat('Y-m-d', $event_date)) {
                            throw new Exception("Invalid date format");
                        }
                        
                        // Handle image upload
                        $image_path = '';
                        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                            $upload_dir = '../uploads/events/';
                            if (!file_exists($upload_dir)) {
                                mkdir($upload_dir, 0777, true);
                            }
                            
                            $file_extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                            $file_name = uniqid() . '.' . $file_extension;
                            $target_path = $upload_dir . $file_name;
                            
                            if (move_uploaded_file($_FILES['image']['tmp_name'], $target_path)) {
                                $image_path = 'uploads/events/' . $file_name;
                            }
                        }
                        
                        $stmt = $pdo->prepare("INSERT INTO events (title, description, event_date, start_time, end_time, location, category, status, max_participants, registration_required, image_url) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                        $last_event_id = null;
                        if ($stmt->execute([
                            trim($_POST['title']),
                            trim($_POST['description']),
                            $event_date,
                            $_POST['start_time'] ?? null,
                            $_POST['end_time'] ?? null,
                            trim($_POST['location']),
                            $_POST['category'],
                            $_POST['status'],
                            !empty($_POST['max_participants']) ? $_POST['max_participants'] : null,
                            isset($_POST['registration_required']) ? 1 : 0,
                            $image_path
                        ])) {
                            $last_event_id = $pdo->lastInsertId();
                        }
                        
                        // Handle event images and videos upload
                        if ($last_event_id) {
                            $upload_dir = '../uploads/events/media/';
                            if (!file_exists($upload_dir)) {
                                mkdir($upload_dir, 0777, true);
                            }
                            
                            // Upload images
                            if (isset($_FILES['event_images'])) {
                                foreach ($_FILES['event_images']['tmp_name'] as $key => $tmp_name) {
                                    if ($_FILES['event_images']['error'][$key] === UPLOAD_ERR_OK) {
                                        $file_extension = pathinfo($_FILES['event_images']['name'][$key], PATHINFO_EXTENSION);
                                        $file_name = uniqid() . '.' . $file_extension;
                                        $target_path = $upload_dir . $file_name;
                                        
                                        if (move_uploaded_file($tmp_name, $target_path)) {
                                            $media_path = 'uploads/events/media/' . $file_name;
                                            $stmt = $pdo->prepare("INSERT INTO event_media (event_id, media_type, file_path, file_name) VALUES (?, ?, ?, ?)");
                                            $stmt->execute([$last_event_id, 'image', $media_path, $_FILES['event_images']['name'][$key]]);
                                        }
                                    }
                                }
                            }
                            
                            // Upload videos
                            if (isset($_FILES['event_videos'])) {
                                foreach ($_FILES['event_videos']['tmp_name'] as $key => $tmp_name) {
                                    if ($_FILES['event_videos']['error'][$key] === UPLOAD_ERR_OK) {
                                        $file_extension = pathinfo($_FILES['event_videos']['name'][$key], PATHINFO_EXTENSION);
                                        $file_name = uniqid() . '.' . $file_extension;
                                        $target_path = $upload_dir . $file_name;
                                        
                                        if (move_uploaded_file($tmp_name, $target_path)) {
                                            $media_path = 'uploads/events/media/' . $file_name;
                                            $stmt = $pdo->prepare("INSERT INTO event_media (event_id, media_type, file_path, file_name) VALUES (?, ?, ?, ?)");
                                            $stmt->execute([$last_event_id, 'video', $media_path, $_FILES['event_videos']['name'][$key]]);
                                        }
                                    }
                                }
                            }
                        }
                        
                        $success_message = "Event added successfully!";
                    } catch(PDOException $e) {
                        $error_message = "Error adding event: " . $e->getMessage();
                    } catch(Exception $e) {
                        $error_message = "Invalid data: " . $e->getMessage();
                    }
                }
                break;
                
            case 'edit':
                // Validate input
                if (empty(trim($_POST['title']))) {
                    $error_message = "Event title cannot be empty!";
                } elseif (empty($_POST['event_date']) || $_POST['event_date'] === '0000-00-00' || $_POST['event_date'] === '' || strlen($_POST['event_date']) < 8) {
                    $error_message = "Please select a valid event date!";
                } else {
                    try {
                        // Validate date format
                        $event_date = trim($_POST['event_date']);
                        if (!DateTime::createFromFormat('Y-m-d', $event_date)) {
                            throw new Exception("Invalid date format");
                        }
                        
                        // Handle image upload
                        $image_path = $_POST['current_image'] ?? ''; // Keep current image by default
                        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                            $upload_dir = '../uploads/events/';
                            if (!file_exists($upload_dir)) {
                                mkdir($upload_dir, 0777, true);
                            }
                            
                            $file_extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                            $file_name = uniqid() . '.' . $file_extension;
                            $target_path = $upload_dir . $file_name;
                            
                            if (move_uploaded_file($_FILES['image']['tmp_name'], $target_path)) {
                                // Delete old image if exists
                                if (!empty($_POST['current_image']) && file_exists('../' . $_POST['current_image'])) {
                                    unlink('../' . $_POST['current_image']);
                                }
                                $image_path = 'uploads/events/' . $file_name;
                            }
                        }
                        
                        $stmt = $pdo->prepare("UPDATE events SET title=?, description=?, event_date=?, start_time=?, end_time=?, location=?, category=?, status=?, max_participants=?, registration_required=?, image_url=? WHERE id=?");
                        $event_id = $_POST['id'];
                        if ($stmt->execute([
                            trim($_POST['title']),
                            trim($_POST['description']),
                            $event_date,
                            $_POST['start_time'] ?? null,
                            $_POST['end_time'] ?? null,
                            trim($_POST['location']),
                            $_POST['category'],
                            $_POST['status'],
                            !empty($_POST['max_participants']) ? $_POST['max_participants'] : null,
                            isset($_POST['registration_required']) ? 1 : 0,
                            $image_path,
                            $event_id
                        ])) {
                            // Handle new media uploads for edit
                            $upload_dir = '../uploads/events/media/';
                            if (!file_exists($upload_dir)) {
                                mkdir($upload_dir, 0777, true);
                            }
                            
                            // Upload new images
                            if (isset($_FILES['event_images'])) {
                                foreach ($_FILES['event_images']['tmp_name'] as $key => $tmp_name) {
                                    if ($_FILES['event_images']['error'][$key] === UPLOAD_ERR_OK) {
                                        $file_extension = pathinfo($_FILES['event_images']['name'][$key], PATHINFO_EXTENSION);
                                        $file_name = uniqid() . '.' . $file_extension;
                                        $target_path = $upload_dir . $file_name;
                                        
                                        if (move_uploaded_file($tmp_name, $target_path)) {
                                            $media_path = 'uploads/events/media/' . $file_name;
                                            $stmt = $pdo->prepare("INSERT INTO event_media (event_id, media_type, file_path, file_name) VALUES (?, ?, ?, ?)");
                                            $stmt->execute([$event_id, 'image', $media_path, $_FILES['event_images']['name'][$key]]);
                                        }
                                    }
                                }
                            }
                            
                            // Upload new videos
                            if (isset($_FILES['event_videos'])) {
                                foreach ($_FILES['event_videos']['tmp_name'] as $key => $tmp_name) {
                                    if ($_FILES['event_videos']['error'][$key] === UPLOAD_ERR_OK) {
                                        $file_extension = pathinfo($_FILES['event_videos']['name'][$key], PATHINFO_EXTENSION);
                                        $file_name = uniqid() . '.' . $file_extension;
                                        $target_path = $upload_dir . $file_name;
                                        
                                        if (move_uploaded_file($tmp_name, $target_path)) {
                                            $media_path = 'uploads/events/media/' . $file_name;
                                            $stmt = $pdo->prepare("INSERT INTO event_media (event_id, media_type, file_path, file_name) VALUES (?, ?, ?, ?)");
                                            $stmt->execute([$event_id, 'video', $media_path, $_FILES['event_videos']['name'][$key]]);
                                        }
                                    }
                                }
                            }
                        }
                        $success_message = "Event updated successfully!";
                    } catch(PDOException $e) {
                        $error_message = "Error updating event: " . $e->getMessage();
                    } catch(Exception $e) {
                        $error_message = "Invalid data: " . $e->getMessage();
                    }
                }
                break;
                
            case 'delete':
                try {
                    $stmt = $pdo->prepare("DELETE FROM events WHERE id=?");
                    $stmt->execute([$_POST['id']]);
                    $success_message = "Event deleted successfully!";
                } catch(PDOException $e) {
                    $error_message = "Error deleting event: " . $e->getMessage();
                }
                break;
        }
    }
}

// Handle edit request
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM events WHERE id = ?");
        $stmt->execute([$_GET['edit']]);
        $edit_event = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch(PDOException $e) {
        $error_message = "Event not found.";
    }
}

// Get events
$events = [];
$upcoming_events = 0;
$ongoing_events = 0;
$completed_events = 0;

try {
    $stmt = $pdo->query("SELECT * FROM events ORDER BY event_date DESC, start_time DESC");
    $events = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Count events by status
    foreach ($events as $event) {
        switch ($event['status']) {
            case 'upcoming': $upcoming_events++; break;
            case 'ongoing': $ongoing_events++; break;
            case 'completed': $completed_events++; break;
        }
    }
} catch(PDOException $e) {
    $events = [];
}

$page_title = "Manage Events";
include 'includes/admin_header.php';
?>

        <div class="mb-8">
            <h1 class="text-3xl font-bold text-white mb-2">Events Management</h1>
            <p class="text-white opacity-80">Manage mall events, promotions, and activities</p>
        </div>

        <!-- Success/Error Messages -->
        <?php if ($success_message): ?>
            <div class="mb-6 bg-green-500 bg-opacity-20 border border-green-500 text-green-100 px-4 py-3 rounded-lg">
                <?php echo htmlspecialchars($success_message); ?>
            </div>
        <?php endif; ?>
        
        <?php if ($error_message): ?>
            <div class="mb-6 bg-red-500 bg-opacity-20 border border-red-500 text-red-100 px-4 py-3 rounded-lg">
                <?php echo htmlspecialchars($error_message); ?>
            </div>
        <?php endif; ?>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="glass-effect rounded-xl p-6 text-center">
                <i class="fas fa-calendar-check text-blue-400 text-3xl mb-3"></i>
                <h3 class="text-2xl font-bold text-white"><?php echo $upcoming_events; ?></h3>
                <p class="text-white opacity-70">Upcoming Events</p>
            </div>
            <div class="glass-effect rounded-xl p-6 text-center">
                <i class="fas fa-calendar-day text-green-400 text-3xl mb-3"></i>
                <h3 class="text-2xl font-bold text-white"><?php echo $ongoing_events; ?></h3>
                <p class="text-white opacity-70">Ongoing Events</p>
            </div>
            <div class="glass-effect rounded-xl p-6 text-center">
                <i class="fas fa-calendar-times text-gray-400 text-3xl mb-3"></i>
                <h3 class="text-2xl font-bold text-white"><?php echo $completed_events; ?></h3>
                <p class="text-white opacity-70">Completed Events</p>
            </div>
            <div class="glass-effect rounded-xl p-6 text-center">
                <i class="fas fa-calendar text-yellow-400 text-3xl mb-3"></i>
                <h3 class="text-2xl font-bold text-white"><?php echo count($events); ?></h3>
                <p class="text-white opacity-70">Total Events</p>
            </div>
        </div>

        <!-- Add/Edit Event Form -->
        <div class="glass-effect rounded-2xl p-6 mb-8">
            <h3 class="text-xl font-bold text-white mb-6">
                <?php echo $edit_event ? 'Edit Event' : 'Add New Event'; ?>
            </h3>
            
            <form method="POST" enctype="multipart/form-data" class="space-y-4">
                <input type="hidden" name="action" value="<?php echo $edit_event ? 'edit' : 'add'; ?>">
                <?php if ($edit_event): ?>
                    <input type="hidden" name="id" value="<?php echo $edit_event['id']; ?>">
                <?php endif; ?>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-white text-sm font-medium mb-2">Event Title *</label>
                        <input type="text" name="title" required 
                               value="<?php echo $edit_event ? htmlspecialchars($edit_event['title']) : ''; ?>"
                               class="w-full px-4 py-3 bg-white bg-opacity-10 border border-white border-opacity-20 rounded-lg text-white placeholder-white placeholder-opacity-60 focus:outline-none focus:border-yellow-400"
                               placeholder="Enter event title">
                    </div>
                    
                    <div>
                        <label class="block text-white text-sm font-medium mb-2">Category *</label>
                        <select name="category" required class="w-full px-4 py-3 bg-white bg-opacity-10 border border-white border-opacity-20 rounded-lg text-white focus:outline-none focus:border-yellow-400">
                            <option value="sale" <?php echo ($edit_event && $edit_event['category'] == 'sale') ? 'selected' : ''; ?>>Sale</option>
                            <option value="promotion" <?php echo ($edit_event && $edit_event['category'] == 'promotion') ? 'selected' : ''; ?>>Promotion</option>
                            <option value="entertainment" <?php echo ($edit_event && $edit_event['category'] == 'entertainment') ? 'selected' : ''; ?>>Entertainment</option>
                            <option value="seasonal" <?php echo ($edit_event && $edit_event['category'] == 'seasonal') ? 'selected' : ''; ?>>Seasonal</option>
                            <option value="special" <?php echo ($edit_event && $edit_event['category'] == 'special') ? 'selected' : ''; ?>>Special Event</option>
                            <option value="workshop" <?php echo ($edit_event && $edit_event['category'] == 'workshop') ? 'selected' : ''; ?>>Workshop</option>
                        </select>
                    </div>
                </div>
                
                <div>
                    <label class="block text-white text-sm font-medium mb-2">Description</label>
                    <textarea name="description" rows="3"
                              class="w-full px-4 py-3 bg-white bg-opacity-10 border border-white border-opacity-20 rounded-lg text-white placeholder-white placeholder-opacity-60 focus:outline-none focus:border-yellow-400"
                              placeholder="Enter event description"><?php echo $edit_event ? htmlspecialchars($edit_event['description']) : ''; ?></textarea>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-white text-sm font-medium mb-2">Event Date * (YYYY-MM-DD)</label>
                        <input type="text" name="event_date" required placeholder="e.g. 2010-01-15"
                               value="<?php echo $edit_event ? $edit_event['event_date'] : date('Y-m-d'); ?>"
                               pattern="\d{4}-\d{2}-\d{2}"
                               class="w-full px-4 py-3 bg-white bg-opacity-10 border border-white border-opacity-20 rounded-lg text-white placeholder-white placeholder-opacity-60 focus:outline-none focus:border-yellow-400">
                    </div>
                    
                    <div>
                        <label class="block text-white text-sm font-medium mb-2">Start Time *</label>
                        <input type="time" name="start_time" required 
                               value="<?php echo $edit_event ? $edit_event['start_time'] : ''; ?>"
                               class="w-full px-4 py-3 bg-white bg-opacity-10 border border-white border-opacity-20 rounded-lg text-white focus:outline-none focus:border-yellow-400">
                    </div>
                    
                    <div>
                        <label class="block text-white text-sm font-medium mb-2">End Time *</label>
                        <input type="time" name="end_time" required 
                               value="<?php echo $edit_event ? $edit_event['end_time'] : ''; ?>"
                               class="w-full px-4 py-3 bg-white bg-opacity-10 border border-white border-opacity-20 rounded-lg text-white focus:outline-none focus:border-yellow-400">
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-white text-sm font-medium mb-2">Location</label>
                        <input type="text" name="location" 
                               value="<?php echo $edit_event ? htmlspecialchars($edit_event['location']) : ''; ?>"
                               class="w-full px-4 py-3 bg-white bg-opacity-10 border border-white border-opacity-20 rounded-lg text-white placeholder-white placeholder-opacity-60 focus:outline-none focus:border-yellow-400"
                               placeholder="Enter event location">
                    </div>
                    
                    <div>
                        <label class="block text-white text-sm font-medium mb-2">Status</label>
                        <select name="status" class="w-full px-4 py-3 bg-white bg-opacity-10 border border-white border-opacity-20 rounded-lg text-white focus:outline-none focus:border-yellow-400">
                            <option value="upcoming" <?php echo ($edit_event && $edit_event['status'] == 'upcoming') ? 'selected' : ''; ?>>Upcoming</option>
                            <option value="ongoing" <?php echo ($edit_event && $edit_event['status'] == 'ongoing') ? 'selected' : ''; ?>>Ongoing</option>
                            <option value="completed" <?php echo ($edit_event && $edit_event['status'] == 'completed') ? 'selected' : ''; ?>>Completed</option>
                            <option value="cancelled" <?php echo ($edit_event && $edit_event['status'] == 'cancelled') ? 'selected' : ''; ?>>Cancelled</option>
                        </select>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-white text-sm font-medium mb-2">Max Participants</label>
                        <input type="number" name="max_participants" min="1"
                               value="<?php echo $edit_event ? $edit_event['max_participants'] : ''; ?>"
                               class="w-full px-4 py-3 bg-white bg-opacity-10 border border-white border-opacity-20 rounded-lg text-white placeholder-white placeholder-opacity-60 focus:outline-none focus:border-yellow-400"
                               placeholder="Leave empty for unlimited">
                    </div>
                    
                    <div>
                        <label class="block text-white text-sm font-medium mb-2">Event Image</label>
                        <?php if ($edit_event && !empty($edit_event['image_url'])): ?>
                            <div class="mb-3">
                                <img src="../<?php echo htmlspecialchars($edit_event['image_url']); ?>" alt="Current Image" class="w-32 h-24 object-cover rounded-lg border border-white border-opacity-20" onerror="this.style.display='none'">
                                <p class="text-white text-xs mt-1">Current image</p>
                            </div>
                        <?php endif; ?>
                        <input type="file" name="image" accept="image/*"
                               class="w-full px-4 py-3 bg-white bg-opacity-10 border border-white border-opacity-20 rounded-lg text-white file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-yellow-500 file:text-black hover:file:bg-yellow-600 focus:outline-none focus:border-yellow-400">
                        <p class="text-white text-xs mt-1 opacity-70">Upload JPG, PNG, or GIF (max 5MB)</p>
                        <?php if ($edit_event): ?>
                            <input type="hidden" name="current_image" value="<?php echo htmlspecialchars($edit_event['image_url'] ?? ''); ?>">
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Event Media Gallery Upload -->
                <div class="border-t border-white border-opacity-20 pt-6 mt-6">
                    <h4 class="text-white font-bold mb-4">Event Gallery (Images & Videos)</h4>
                    
                    <!-- Images Upload -->
                    <div class="mb-6">
                        <label class="block text-white text-sm font-medium mb-2">Upload Event Images (Multiple)</label>
                        <input type="file" name="event_images[]" accept="image/*" multiple
                               class="w-full px-4 py-3 bg-white bg-opacity-10 border border-white border-opacity-20 rounded-lg text-white file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-500 file:text-black hover:file:bg-blue-600 focus:outline-none focus:border-yellow-400">
                        <p class="text-white text-xs mt-1 opacity-70"><i class="fas fa-image mr-1"></i>Select multiple images (JPG, PNG, GIF - max 5MB each)</p>
                    </div>

                    <!-- Videos Upload -->
                    <div class="mb-6">
                        <label class="block text-white text-sm font-medium mb-2">Upload Event Videos (Multiple)</label>
                        <input type="file" name="event_videos[]" accept="video/*" multiple
                               class="w-full px-4 py-3 bg-white bg-opacity-10 border border-white border-opacity-20 rounded-lg text-white file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-purple-500 file:text-black hover:file:bg-purple-600 focus:outline-none focus:border-yellow-400">
                        <p class="text-white text-xs mt-1 opacity-70"><i class="fas fa-video mr-1"></i>Select multiple videos (MP4, WebM, OGG - max 50MB each)</p>
                    </div>

                    <!-- Current Media Gallery (if editing) -->
                    <?php if ($edit_event): ?>
                    <div class="mb-6">
                        <label class="block text-white text-sm font-medium mb-4">Current Event Gallery</label>
                        <div id="currentMediaGallery" class="grid grid-cols-2 md:grid-cols-4 gap-4">
                            <p class="text-white opacity-70 text-sm">Loading gallery...</p>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
                
                <div>
                    <label class="flex items-center text-white">
                        <input type="checkbox" name="registration_required" value="1" 
                               <?php echo ($edit_event && $edit_event['registration_required']) ? 'checked' : ''; ?>
                               class="mr-2 rounded bg-white bg-opacity-10 border-white border-opacity-20 text-yellow-400 focus:ring-yellow-400">
                        Registration Required
                    </label>
                </div>
                
                <div class="flex gap-4">
                    <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-black font-semibold py-3 px-6 rounded-lg transition">
                        <i class="fas fa-save mr-2"></i><?php echo $edit_event ? 'Update Event' : 'Add Event'; ?>
                    </button>
                    <?php if ($edit_event): ?>
                        <a href="events.php" class="bg-gray-500 hover:bg-gray-600 text-white font-semibold py-3 px-6 rounded-lg transition">
                            <i class="fas fa-times mr-2"></i>Cancel
                        </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- Events List -->
        <div class="glass-effect rounded-2xl p-6">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-bold text-white">Events List</h3>
                <p class="text-white opacity-70 text-sm"><?php echo count($events); ?> events found</p>
            </div>
            
            <!-- Event Status Filters -->
            <div class="mb-6 flex flex-wrap gap-2">
                <button class="filter-btn bg-yellow-500 hover:bg-yellow-600 text-black font-semibold px-4 py-2 rounded-lg transition" data-filter="all">
                    All Events
                </button>
                <button class="filter-btn bg-blue-500 hover:bg-blue-600 text-white font-semibold px-4 py-2 rounded-lg transition" data-filter="upcoming">
                    <i class="fas fa-calendar-plus mr-1"></i>Upcoming
                </button>
                <button class="filter-btn bg-green-500 hover:bg-green-600 text-white font-semibold px-4 py-2 rounded-lg transition" data-filter="ongoing">
                    <i class="fas fa-calendar-day mr-1"></i>Ongoing
                </button>
                <button class="filter-btn bg-gray-600 hover:bg-gray-700 text-white font-semibold px-4 py-2 rounded-lg transition" data-filter="completed">
                    <i class="fas fa-check-circle mr-1"></i>Past Events
                </button>
                <button class="filter-btn bg-red-600 hover:bg-red-700 text-white font-semibold px-4 py-2 rounded-lg transition" data-filter="cancelled">
                    <i class="fas fa-ban mr-1"></i>Cancelled
                </button>
            </div>
            
            <?php if (empty($events)): ?>
                <div class="text-center py-12">
                    <i class="fas fa-calendar-plus text-white opacity-30 text-6xl mb-4"></i>
                    <p class="text-white opacity-70">No events found. Add your first event above.</p>
                </div>
            <?php else: ?>
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6" id="eventsList">
                    <?php foreach ($events as $event): ?>
                        <div class="bg-white bg-opacity-10 rounded-lg p-6 hover:bg-opacity-20 transition event-card" data-status="<?php echo $event['status']; ?>" data-category="<?php echo $event['category']; ?>">
                            <!-- Event Image -->
                            <?php if (!empty($event['image_url'])): ?>
                                <div class="mb-4">
                                    <img src="../<?php echo htmlspecialchars($event['image_url']); ?>" 
                                         alt="<?php echo htmlspecialchars($event['title']); ?>" 
                                         class="w-full h-32 object-cover rounded-lg"
                                         onerror="this.style.display='none'">
                                </div>
                            <?php endif; ?>
                            
                            <div class="flex justify-between items-start mb-4">
                                <div class="flex-1">
                                    <h4 class="text-white font-semibold text-lg mb-2"><?php echo htmlspecialchars($event['title']); ?></h4>
                                    <?php
                                    $status_colors = [
                                        'upcoming' => 'bg-blue-500',
                                        'ongoing' => 'bg-green-500',
                                        'completed' => 'bg-gray-500',
                                        'cancelled' => 'bg-red-500'
                                    ];
                                    $category_icons = [
                                        'sale' => 'fas fa-percentage',
                                        'promotion' => 'fas fa-bullhorn',
                                        'entertainment' => 'fas fa-music',
                                        'seasonal' => 'fas fa-snowflake',
                                        'special' => 'fas fa-star',
                                        'workshop' => 'fas fa-chalkboard-teacher'
                                    ];
                                    ?>
                                    <div class="flex gap-2 mb-3">
                                        <span class="<?php echo isset($status_colors[$event['status']]) ? $status_colors[$event['status']] : 'bg-gray-500'; ?> bg-opacity-20 text-white px-2 py-1 rounded-full text-xs">
                                            <?php echo ucfirst($event['status']); ?>
                                        </span>
                                        <span class="bg-yellow-500 bg-opacity-20 text-yellow-200 px-2 py-1 rounded-full text-xs">
                                            <i class="<?php echo isset($category_icons[$event['category']]) ? $category_icons[$event['category']] : 'fas fa-tag'; ?> mr-1"></i><?php echo ucfirst($event['category']); ?>
                                        </span>
                                    </div>
                                    <p class="text-white opacity-70 text-sm mb-3"><?php echo htmlspecialchars(substr($event['description'], 0, 100)); ?>...</p>
                                </div>
                            </div>
                            
                            <div class="text-sm text-white opacity-80 space-y-2 mb-4">
                                <div><i class="fas fa-calendar mr-2"></i><?php 
                                    $event_date = $event['event_date'];
                                    if ($event_date && $event_date !== '0000-00-00' && strtotime($event_date)) {
                                        echo date('M j, Y', strtotime($event_date));
                                    } else {
                                        echo 'Date not set';
                                    }
                                ?></div>
                                <div><i class="fas fa-clock mr-2"></i><?php 
                                    $start_time = $event['start_time'];
                                    $end_time = $event['end_time'];
                                    if ($start_time && strtotime($start_time)) {
                                        echo date('g:i A', strtotime($start_time));
                                    } else {
                                        echo 'TBA';
                                    }
                                    echo ' - ';
                                    if ($end_time && strtotime($end_time)) {
                                        echo date('g:i A', strtotime($end_time));
                                    } else {
                                        echo 'TBA';
                                    }
                                ?></div>
                                <?php if ($event['location']): ?>
                                    <div><i class="fas fa-map-marker-alt mr-2"></i><?php echo htmlspecialchars($event['location']); ?></div>
                                <?php endif; ?>
                                <?php if ($event['max_participants']): ?>
                                    <div><i class="fas fa-users mr-2"></i>Max: <?php echo $event['max_participants']; ?> participants</div>
                                <?php endif; ?>
                                <?php if ($event['registration_required']): ?>
                                    <div><i class="fas fa-clipboard-check mr-2 text-yellow-400"></i>Registration Required</div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="flex gap-2">
                                <a href="?edit=<?php echo $event['id']; ?>" 
                                   class="flex-1 bg-blue-500 bg-opacity-20 hover:bg-opacity-30 text-blue-200 text-center py-2 px-3 rounded-lg transition text-sm">
                                    <i class="fas fa-edit mr-1"></i>Edit
                                </a>
                                <form method="POST" class="flex-1" onsubmit="return confirm('Are you sure you want to delete this event?')">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?php echo $event['id']; ?>">
                                    <button type="submit" class="w-full bg-red-500 bg-opacity-20 hover:bg-opacity-30 text-red-200 py-2 px-3 rounded-lg transition text-sm">
                                        <i class="fas fa-trash mr-1"></i>Delete
                                    </button>
                                </form>
                            </div>
                            
                            <div class="mt-3 text-xs text-white opacity-50 text-center">
                                Created: <?php 
                                    if ($event['created_at'] && strtotime($event['created_at'])) {
                                        echo date('M j, Y', strtotime($event['created_at']));
                                    } else {
                                        echo 'Unknown';
                                    }
                                ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Set minimum date to today
    const dateInput = document.querySelector('input[name="event_date"]');
    if (dateInput) {
        const today = new Date().toISOString().split('T')[0];
        dateInput.setAttribute('min', today);
        
        // Set default value if empty
        if (!dateInput.value || dateInput.value === '0000-00-00') {
            dateInput.value = today;
        }
    }
    
    // Form validation
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            console.log('Form submission started');
            const dateInput = form.querySelector('input[name="event_date"]');
            const titleInput = form.querySelector('input[name="title"]');
            
            if (dateInput) {
                const dateValue = dateInput.value;
                
                // Check if date is empty or invalid
                if (!dateValue || dateValue === '0000-00-00' || dateValue === '') {
                    e.preventDefault();
                    alert('Please select a valid event date!');
                    dateInput.focus();
                    return false;
                }
            }
            
            if (titleInput && !titleInput.value.trim()) {
                e.preventDefault();
                alert('Please enter an event title!');
                titleInput.focus();
                return false;
            }
        });
    });

    // ✅ Event Filter Functionality
    const filterButtons = document.querySelectorAll('.filter-btn');
    filterButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            const filter = this.getAttribute('data-filter');
            const eventCards = document.querySelectorAll('.event-card');
            
            // Update active button
            filterButtons.forEach(b => {
                b.classList.remove('bg-yellow-500', 'hover:bg-yellow-600');
                b.classList.add('bg-blue-500', 'hover:bg-blue-600');
                b.classList.add('bg-opacity-60');
            });
            
            if (filter === 'all') {
                this.classList.remove('bg-blue-500', 'hover:bg-blue-600', 'bg-opacity-60');
                this.classList.add('bg-yellow-500', 'hover:bg-yellow-600');
            } else {
                this.classList.remove('bg-blue-500', 'hover:bg-blue-600', 'bg-opacity-60');
                this.classList.add('bg-yellow-500', 'hover:bg-yellow-600');
            }
            
            // Filter events
            eventCards.forEach(card => {
                const status = card.getAttribute('data-status');
                if (filter === 'all' || status === filter) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    });

    // ✅ Load Current Media Gallery when editing event
    const editEventId = <?php echo json_encode($edit_event ? $edit_event['id'] : null); ?>;
    if (editEventId) {
        setTimeout(() => {
            loadCurrentEventMedia(editEventId);
        }, 500);
    }

    function loadCurrentEventMedia(eventId) {
        fetch('get_event_media.php?id=' + eventId)
            .then(response => response.json())
            .then(data => {
                const gallery = document.getElementById('currentMediaGallery');
                if (!gallery) return;

                gallery.innerHTML = '';

                if (!data.success || ((!data.images || data.images.length === 0) && (!data.videos || data.videos.length === 0))) {
                    gallery.innerHTML = '<p class="text-white opacity-70 col-span-full text-sm">No media files uploaded yet.</p>';
                    return;
                }

                // Show images
                if (data.images && data.images.length > 0) {
                    data.images.forEach(image => {
                        const item = document.createElement('div');
                        item.className = 'relative group bg-white bg-opacity-10 rounded-lg overflow-hidden';
                        item.innerHTML = `
                            <img src="../${image.file_path}" alt="Event Image" class="w-full h-24 object-cover group-hover:scale-110 transition">
                            <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-50 transition flex items-center justify-center">
                                <button onclick="deleteEventMedia(${image.id}, this)" class="bg-red-500 hover:bg-red-600 text-white px-2 py-1 rounded text-xs opacity-0 group-hover:opacity-100 transition">
                                    Delete
                                </button>
                            </div>
                            <span class="absolute top-1 left-1 bg-blue-500 text-white px-2 py-1 rounded-full text-xs">Image</span>
                        `;
                        gallery.appendChild(item);
                    });
                }

                // Show videos
                if (data.videos && data.videos.length > 0) {
                    data.videos.forEach(video => {
                        const item = document.createElement('div');
                        item.className = 'relative group bg-white bg-opacity-10 rounded-lg overflow-hidden';
                        item.innerHTML = `
                            <video class="w-full h-24 object-cover bg-black" controls>
                                <source src="../${video.file_path}" type="video/mp4">
                            </video>
                            <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-50 transition flex items-center justify-center pointer-events-none group-hover:pointer-events-auto">
                                <button onclick="deleteEventMedia(${video.id}, this)" class="bg-red-500 hover:bg-red-600 text-white px-2 py-1 rounded text-xs opacity-0 group-hover:opacity-100 transition">
                                    Delete
                                </button>
                            </div>
                            <span class="absolute top-1 left-1 bg-purple-500 text-white px-2 py-1 rounded-full text-xs">Video</span>
                        `;
                        gallery.appendChild(item);
                    });
                }
            })
            .catch(err => console.error('Error loading media:', err));
    }

    function deleteEventMedia(mediaId, btn) {
        if (!confirm('Delete this media file?')) return;

        fetch('delete_event_media.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: 'id=' + mediaId
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                btn.closest('div').remove();
            } else {
                alert('Error deleting media: ' + data.error);
            }
        })
        .catch(err => console.error('Error:', err));
    }
});
</script>

<?php include 'includes/admin_footer.php'; ?>