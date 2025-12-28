<?php
session_start();
include 'config.php';

header('Content-Type: application/json');

try {
    if (!isset($_GET['id']) || empty($_GET['id'])) {
        throw new Exception('Event ID required');
    }
    
    $event_id = intval($_GET['id']);
    
    // Get all media for this event
    $stmt = $pdo->prepare("SELECT * FROM event_media WHERE event_id = ? ORDER BY media_type DESC, uploaded_at ASC");
    $stmt->execute([$event_id]);
    $media = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Separate images and videos
    $images = [];
    $videos = [];
    
    foreach ($media as $item) {
        if ($item['media_type'] === 'image') {
            $images[] = $item;
        } else {
            $videos[] = $item;
        }
    }
    
    echo json_encode([
        'success' => true,
        'images' => $images,
        'videos' => $videos,
        'total' => count($media)
    ]);
    
} catch(Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>
