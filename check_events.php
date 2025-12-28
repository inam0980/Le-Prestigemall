<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require 'config.php';

echo "<h2>Event Database Debug</h2>";

try {
    // Check if events table exists
    $stmt = $pdo->query("SHOW TABLES LIKE 'events'");
    $tableExists = $stmt->fetch();
    
    if (!$tableExists) {
        echo "<p style='color:red;'>❌ Events table does NOT exist!</p>";
    } else {
        echo "<p style='color:green;'>✅ Events table exists</p>";
        
        // Count total events
        $stmt = $pdo->query("SELECT COUNT(*) as total FROM events");
        $total = $stmt->fetch()['total'];
        echo "<p><strong>Total events in database:</strong> $total</p>";
        
        if ($total > 0) {
            // Show all events with their status
            echo "<h3>All Events:</h3>";
            echo "<table border='1' cellpadding='10' style='border-collapse:collapse;'>";
            echo "<tr><th>ID</th><th>Title</th><th>Event Date</th><th>Status</th><th>Today's Date</th></tr>";
            
            $stmt = $pdo->query("SELECT id, title, event_date, status, CURDATE() as today FROM events ORDER BY event_date DESC");
            while ($event = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "<tr>";
                echo "<td>" . $event['id'] . "</td>";
                echo "<td>" . $event['title'] . "</td>";
                echo "<td>" . $event['event_date'] . "</td>";
                echo "<td><strong>" . $event['status'] . "</strong></td>";
                echo "<td>" . $event['today'] . "</td>";
                echo "</tr>";
            }
            echo "</table>";
            
            // Check upcoming events query
            echo "<h3>Upcoming Events Query Test:</h3>";
            $stmt = $pdo->query("SELECT COUNT(*) as count FROM events WHERE status = 'upcoming' AND event_date >= CURDATE()");
            $upcomingCount = $stmt->fetch()['count'];
            echo "<p><strong>Upcoming events found:</strong> $upcomingCount</p>";
            
            // Check ongoing events
            echo "<h3>Ongoing Events Query Test:</h3>";
            $stmt = $pdo->query("SELECT COUNT(*) as count FROM events WHERE status = 'ongoing'");
            $ongoingCount = $stmt->fetch()['count'];
            echo "<p><strong>Ongoing events found:</strong> $ongoingCount</p>";
            
        } else {
            echo "<p style='color:orange;'>⚠️ No events found in database. Add events from admin panel.</p>";
        }
    }
    
} catch(PDOException $e) {
    echo "<p style='color:red;'>Database Error: " . $e->getMessage() . "</p>";
}
?>
