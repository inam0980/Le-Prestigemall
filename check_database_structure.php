<?php
include 'config.php';

echo "<h2>Database Structure Analysis</h2>";

try {
    // Get all tables
    $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    
    echo "<h3>📊 Current Tables in Database:</h3>";
    echo "<ul>";
    foreach ($tables as $table) {
        echo "<li><strong>$table</strong></li>";
    }
    echo "</ul>";
    
    // Check each table structure
    echo "<h3>📋 Table Structures:</h3>";
    
    foreach ($tables as $table) {
        echo "<h4>Table: <code>$table</code></h4>";
        $columns = $pdo->query("DESCRIBE $table")->fetchAll(PDO::FETCH_ASSOC);
        echo "<table border='1' cellpadding='5' style='margin-bottom: 20px; width: 100%;'>";
        echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th></tr>";
        foreach ($columns as $col) {
            echo "<tr>";
            echo "<td><code>" . $col['Field'] . "</code></td>";
            echo "<td>" . $col['Type'] . "</td>";
            echo "<td>" . $col['Null'] . "</td>";
            echo "<td>" . ($col['Key'] ?: '-') . "</td>";
            echo "<td>" . ($col['Default'] ?: '-') . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
    echo "<h3>✅ Database Status: Connected Successfully!</h3>";
    
} catch (PDOException $e) {
    echo "<h3 style='color: red;'>❌ Database Error: " . $e->getMessage() . "</h3>";
}
?>
