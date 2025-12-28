<?php
include 'config.php';

try {
    // First, add status column if it doesn't exist
    try {
        $pdo->exec("ALTER TABLE categories ADD COLUMN status ENUM('active','inactive') DEFAULT 'active'");
        echo "✅ Added status column to categories table<br>";
    } catch(PDOException $e) {
        echo "⚠️ Status column already exists<br>";
    }
    
    // Update all existing categories to active
    $pdo->exec("UPDATE categories SET status='active' WHERE status IS NULL OR status=''");
    echo "✅ Updated all categories to 'active' status<br>";
    
    // Verify
    $active_count = $pdo->query("SELECT COUNT(*) FROM categories WHERE status='active'")->fetchColumn();
    echo "✅ Total active categories: " . $active_count . "<br>";
    
    echo "<br><a href='/' style='background: #ffd700; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Go to Homepage</a>";
    
} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>
