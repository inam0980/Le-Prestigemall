<?php
session_start();
include 'config.php';

header('Content-Type: application/json');

if (!isset($_GET['id'])) {
    echo json_encode(['error' => 'Store ID not provided']);
    exit;
}

try {
    $store_id = $_GET['id'];

    // Fetch store details
    $stmt = $pdo->prepare("SELECT id, name, description, category, floor, phone, website, image FROM stores WHERE id = ?");
    $stmt->execute([$store_id]);
    $store = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$store) {
        echo json_encode(['error' => 'Store not found']);
        exit;
    }

    // Fetch gallery images
    $stmt_gallery = $pdo->prepare("SELECT media_path FROM store_media WHERE store_id = ? AND media_type = 'image' ORDER BY uploaded_at");
    $stmt_gallery->execute([$store_id]);
    $gallery = $stmt_gallery->fetchAll(PDO::FETCH_COLUMN);

    // Fetch gallery videos
    $stmt_videos = $pdo->prepare("SELECT media_path FROM store_media WHERE store_id = ? AND media_type = 'video' ORDER BY uploaded_at");
    $stmt_videos->execute([$store_id]);
    $videos = $stmt_videos->fetchAll(PDO::FETCH_COLUMN);

    // Return JSON response
    echo json_encode([
        'id' => $store['id'],
        'name' => $store['name'],
        'description' => $store['description'],
        'category' => $store['category'],
        'floor' => $store['floor'],
        'phone' => $store['phone'],
        'website' => $store['website'],
        'image' => $store['image'],
        'gallery' => $gallery,
        'videos' => $videos
    ]);

} catch (PDOException $e) {
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
?>