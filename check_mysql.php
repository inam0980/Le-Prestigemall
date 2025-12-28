<?php
include 'config.php';

try {
    // Check if stores table exists
    $result_stores = $pdo->query("SHOW TABLES LIKE 'stores'")->fetch();
    echo "✓ 'stores' table: " . ($result_stores ? "EXISTS" : "MISSING") . "\n";

    // Check if store_media table exists
    $result_media = $pdo->query("SHOW TABLES LIKE 'store_media'")->fetch();
    echo "✓ 'store_media' table: " . ($result_media ? "EXISTS" : "MISSING") . "\n";

    // If store_media doesn't exist, show the CREATE TABLE statement
    if (!$result_media) {
        echo "\n⚠️ Creating store_media table...\n";
        $pdo->exec("CREATE TABLE IF NOT EXISTS store_media (
            id INT AUTO_INCREMENT PRIMARY KEY,
            store_id INT NOT NULL,
            media_type ENUM('image','video') DEFAULT 'image',
            media_path VARCHAR(255) NOT NULL,
            uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (store_id) REFERENCES stores(id) ON DELETE CASCADE
        )");
        echo "✓ store_media table created successfully!\n";
    }

    // Show stores table structure
    echo "\n--- Stores Table Columns ---\n";
    $columns = $pdo->query("DESCRIBE stores")->fetchAll(PDO::FETCH_ASSOC);
    foreach ($columns as $col) {
        echo "  • " . $col['Field'] . " (" . $col['Type'] . ")\n";
    }

    // Show store_media table structure
    echo "\n--- Store_Media Table Columns ---\n";
    $columns_media = $pdo->query("DESCRIBE store_media")->fetchAll(PDO::FETCH_ASSOC);
    foreach ($columns_media as $col) {
        echo "  • " . $col['Field'] . " (" . $col['Type'] . ")\n";
    }

    echo "\n✅ Database setup is complete!\n";

} catch (PDOException $e) {
    echo "❌ Database Error: " . $e->getMessage() . "\n";
}
?>