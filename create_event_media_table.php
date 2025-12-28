<?php
include 'config.php';

try {
    // Create event_media table
    $sql = "CREATE TABLE IF NOT EXISTS event_media (
        id INT PRIMARY KEY AUTO_INCREMENT,
        event_id INT NOT NULL,
        media_type ENUM('image', 'video') NOT NULL,
        file_path VARCHAR(500) NOT NULL,
        file_name VARCHAR(255) NOT NULL,
        uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE
    )";
    
    $pdo->exec($sql);
    echo "<h2 style='color: green;'>✅ event_media table created successfully!</h2>";
    echo "<p>Table structure:</p>";
    echo "<ul>";
    echo "<li>id - Primary Key (Auto Increment)</li>";
    echo "<li>event_id - Foreign Key to events table</li>";
    echo "<li>media_type - ENUM('image', 'video')</li>";
    echo "<li>file_path - Path to the file</li>";
    echo "<li>file_name - Original file name</li>";
    echo "<li>uploaded_at - Timestamp</li>";
    echo "</ul>";
    
    // Check if table exists
    $result = $pdo->query("SHOW TABLES LIKE 'event_media'");
    if ($result->rowCount() > 0) {
        echo "<p><strong>✅ Table verified!</strong></p>";
    }
    
} catch(Exception $e) {
    echo "<h2 style='color: red;'>❌ Error: " . $e->getMessage() . "</h2>";
}
?>
