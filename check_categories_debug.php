<?php
include 'config.php';

echo "<h2>Categories Debug Information</h2>";

try {
    // Check if categories table exists
    $stmt = $pdo->query("SHOW TABLES LIKE 'categories'");
    $table_exists = $stmt->rowCount() > 0;
    
    echo "<p><strong>Categories table exists:</strong> " . ($table_exists ? "Yes" : "No") . "</p>";
    
    if ($table_exists) {
        // Get all categories
        $stmt = $pdo->query("SELECT * FROM categories");
        $all_categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo "<p><strong>Total categories in database:</strong> " . count($all_categories) . "</p>";
        
        if (count($all_categories) > 0) {
            echo "<h3>All Categories:</h3>";
            echo "<table border='1' cellpadding='5'>";
            echo "<tr><th>ID</th><th>Name</th><th>Description</th><th>Icon</th><th>Status</th></tr>";
            foreach ($all_categories as $cat) {
                echo "<tr>";
                echo "<td>" . $cat['id'] . "</td>";
                echo "<td>" . $cat['name'] . "</td>";
                echo "<td>" . ($cat['description'] ?? 'N/A') . "</td>";
                echo "<td>" . ($cat['icon'] ?? 'N/A') . "</td>";
                echo "<td>" . ($cat['status'] ?? 'N/A') . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        }
        
        // Get only active categories
        $stmt = $pdo->query("SELECT * FROM categories WHERE status='active'");
        $active_categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo "<p><strong>Active categories:</strong> " . count($active_categories) . "</p>";
        
        // Test the exact query from index.php
        echo "<h3>Testing Index.php Query:</h3>";
        $stmt = $pdo->query("SELECT * FROM categories WHERE status='active' ORDER BY name");
        $db_categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo "<p><strong>Result:</strong> " . count($db_categories) . " categories found</p>";
        
        if (count($db_categories) > 0) {
            foreach ($db_categories as $cat) {
                echo "<p>- " . $cat['name'] . " (Status: " . $cat['status'] . ")</p>";
            }
        }
    }
    
} catch (PDOException $e) {
    echo "<p style='color: red;'><strong>Error:</strong> " . $e->getMessage() . "</p>";
}
?>
