<?php
include 'config.php';

try {
    // Check categories table structure
    $columns = $pdo->query("DESCRIBE categories")->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<h3>Current Categories Table Structure:</h3>";
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th></tr>";
    foreach ($columns as $col) {
        echo "<tr>";
        echo "<td>" . $col['Field'] . "</td>";
        echo "<td>" . $col['Type'] . "</td>";
        echo "<td>" . $col['Null'] . "</td>";
        echo "<td>" . ($col['Key'] ?: '-') . "</td>";
        echo "<td>" . ($col['Default'] ?: '-') . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    // Check all categories
    echo "<h3>All Categories in Database:</h3>";
    $categories = $pdo->query("SELECT * FROM categories")->fetchAll(PDO::FETCH_ASSOC);
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>ID</th><th>Name</th><th>Icon</th><th>Status</th><th>Created</th></tr>";
    foreach ($categories as $cat) {
        echo "<tr>";
        echo "<td>" . $cat['id'] . "</td>";
        echo "<td>" . $cat['name'] . "</td>";
        echo "<td>" . ($cat['icon'] ?? '-') . "</td>";
        echo "<td>" . ($cat['status'] ?? 'N/A') . "</td>";
        echo "<td>" . ($cat['created_at'] ?? '-') . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    // Check if status column exists
    $has_status = false;
    foreach ($columns as $col) {
        if ($col['Field'] === 'status') {
            $has_status = true;
            break;
        }
    }
    
    if (!$has_status) {
        echo "<h3 style='color: red;'>⚠️ Status column missing! Adding it now...</h3>";
        $pdo->exec("ALTER TABLE categories ADD COLUMN status ENUM('active','inactive') DEFAULT 'active'");
        echo "<p style='color: green;'>✅ Status column added! All categories set to 'active'</p>";
    }
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
