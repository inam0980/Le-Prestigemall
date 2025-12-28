<?php
session_start();
include 'config.php';

header('Content-Type: application/json');

try {
    if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
        throw new Exception('Not authorized');
    }

    if (!isset($_POST['id']) || empty($_POST['id'])) {
        throw new Exception('Media ID required');
    }

    $media_id = intval($_POST['id']);

    // Get media file info
    $stmt = $pdo->prepare("SELECT * FROM event_media WHERE id = ?");
    $stmt->execute([$media_id]);
    $media = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$media) {
        throw new Exception('Media not found');
    }

    // Delete file from server
    $file_path = '../' . $media['file_path'];
    if (file_exists($file_path)) {
        unlink($file_path);
    }

    // Delete from database
    $stmt = $pdo->prepare("DELETE FROM event_media WHERE id = ?");
    $stmt->execute([$media_id]);

    echo json_encode([
        'success' => true,
        'message' => 'Media deleted successfully'
    ]);

} catch(Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>
