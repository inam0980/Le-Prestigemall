<?php
include 'config.php';

echo "<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial; background: #f5f5f5; padding: 20px; }
        .container { max-width: 1200px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        h1 { color: #333; border-bottom: 3px solid #ffd700; padding-bottom: 10px; }
        h2 { color: #666; margin-top: 30px; }
        table { width: 100%; border-collapse: collapse; margin: 15px 0; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #ffd700; font-weight: bold; }
        tr:hover { background: #f5f5f5; }
        .success { color: green; font-weight: bold; }
        .warning { color: orange; font-weight: bold; }
        .error { color: red; font-weight: bold; }
        .table-exists { background: #e8f5e9; }
        .table-missing { background: #ffebee; }
        .sql-code { background: #f4f4f4; padding: 10px; border-radius: 4px; font-family: monospace; overflow-x: auto; margin: 10px 0; }
        .button { display: inline-block; padding: 10px 20px; background: #ffd700; color: black; text-decoration: none; border-radius: 4px; margin: 5px; }
    </style>
</head>
<body>
<div class='container'>
<h1>🗄️ Database Structure Check & Setup</h1>";

try {
    // Get existing tables
    $existing_tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    
    // Define required tables
    $required_tables = [
        'stores' => "CREATE TABLE IF NOT EXISTS stores (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            description TEXT,
            category VARCHAR(100),
            floor VARCHAR(50),
            phone VARCHAR(50),
            website VARCHAR(255),
            image VARCHAR(255),
            status ENUM('active','inactive') DEFAULT 'active',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )",
        
        'store_media' => "CREATE TABLE IF NOT EXISTS store_media (
            id INT AUTO_INCREMENT PRIMARY KEY,
            store_id INT NOT NULL,
            media_type ENUM('image','video') DEFAULT 'image',
            media_path VARCHAR(255) NOT NULL,
            uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (store_id) REFERENCES stores(id) ON DELETE CASCADE
        )",
        
        'events' => "CREATE TABLE IF NOT EXISTS events (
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
        )",
        
        'offers' => "CREATE TABLE IF NOT EXISTS offers (
            id INT AUTO_INCREMENT PRIMARY KEY,
            store_id INT,
            title VARCHAR(255) NOT NULL,
            description TEXT,
            discount_percentage INT,
            start_date DATE NOT NULL,
            end_date DATE NOT NULL,
            image VARCHAR(255),
            status ENUM('active','inactive') DEFAULT 'active',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (store_id) REFERENCES stores(id) ON DELETE CASCADE
        )",
        
        'admin_users' => "CREATE TABLE IF NOT EXISTS admin_users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(255) NOT NULL UNIQUE,
            email VARCHAR(255) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            role ENUM('super_admin', 'admin', 'moderator') DEFAULT 'admin',
            status ENUM('active', 'inactive') DEFAULT 'active',
            last_login TIMESTAMP NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )",
        
        'admin_messages' => "CREATE TABLE IF NOT EXISTS admin_messages (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            email VARCHAR(255) NOT NULL,
            subject VARCHAR(255) NOT NULL,
            message TEXT NOT NULL,
            is_read BOOLEAN DEFAULT FALSE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )",
        
        'categories' => "CREATE TABLE IF NOT EXISTS categories (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL UNIQUE,
            description TEXT,
            icon VARCHAR(255),
            status ENUM('active','inactive') DEFAULT 'active',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )",
        
        'gallery' => "CREATE TABLE IF NOT EXISTS gallery (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(255) NOT NULL,
            description TEXT,
            image_path VARCHAR(255) NOT NULL,
            category VARCHAR(100),
            sort_order INT DEFAULT 0,
            status ENUM('active','inactive') DEFAULT 'active',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )"
    ];
    
    // Check which tables exist
    echo "<h2>📊 Current Database Status</h2>";
    echo "<table>";
    echo "<tr><th>Table Name</th><th>Status</th><th>Action</th></tr>";
    
    foreach ($required_tables as $table_name => $create_sql) {
        if (in_array($table_name, $existing_tables)) {
            echo "<tr class='table-exists'>";
            echo "<td><strong>$table_name</strong></td>";
            echo "<td><span class='success'>✅ EXISTS</span></td>";
            echo "<td>No action needed</td>";
            echo "</tr>";
        } else {
            echo "<tr class='table-missing'>";
            echo "<td><strong>$table_name</strong></td>";
            echo "<td><span class='error'>❌ MISSING</span></td>";
            echo "<td><span class='warning'>Needs to be created</span></td>";
            echo "</tr>";
        }
    }
    echo "</table>";
    
    // Show SQL to create missing tables
    echo "<h2>🛠️ SQL Queries to Execute</h2>";
    
    $tables_to_create = [];
    foreach ($required_tables as $table_name => $create_sql) {
        if (!in_array($table_name, $existing_tables)) {
            $tables_to_create[$table_name] = $create_sql;
        }
    }
    
    if (!empty($tables_to_create)) {
        echo "<p class='error'>The following tables need to be created:</p>";
        foreach ($tables_to_create as $table_name => $sql) {
            echo "<h3>Creating: <code>$table_name</code></h3>";
            echo "<div class='sql-code'>$sql;</div>";
        }
        
        // Offer to create tables automatically
        echo "<h3>🚀 Auto-Create Missing Tables</h3>";
        echo "<p>Click the button below to automatically create all missing tables:</p>";
        echo "<form method='POST'>";
        echo "<button type='submit' name='create_tables' class='button' style='background: #4CAF50; color: white;'>Create Missing Tables</button>";
        echo "</form>";
        
        // Handle table creation
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_tables'])) {
            echo "<h3>Creating tables...</h3>";
            foreach ($tables_to_create as $table_name => $sql) {
                try {
                    $pdo->exec($sql);
                    echo "<p class='success'>✅ Created table: <strong>$table_name</strong></p>";
                } catch (PDOException $e) {
                    echo "<p class='error'>❌ Error creating $table_name: " . $e->getMessage() . "</p>";
                }
            }
            echo "<p style='margin-top: 20px;'><a href='check_database_structure.php' class='button'>Refresh</a></p>";
        }
    } else {
        echo "<p class='success'>✅ All required tables exist!</p>";
    }
    
    // Show detailed table structures
    echo "<h2>📋 Detailed Table Structures</h2>";
    foreach ($existing_tables as $table) {
        echo "<h3>Table: <code>$table</code></h3>";
        $columns = $pdo->query("DESCRIBE $table")->fetchAll(PDO::FETCH_ASSOC);
        echo "<table>";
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
    
} catch (PDOException $e) {
    echo "<p class='error'>❌ Database Error: " . $e->getMessage() . "</p>";
}

echo "</div>
</body>
</html>";
?>
