<?php
session_start();
include 'config.php';

header('Content-Type: application/json');

if (!isset($_GET['id'])) {
    echo json_encode(['error' => 'Event ID not provided']);
    exit;
}

try {
    $event_id = $_GET['id'];

    // Fetch event details
    $stmt = $pdo->prepare("SELECT id, title, description, event_date, start_time, end_time, location, category, max_participants, registration_required FROM events WHERE id = ?");
    $stmt->execute([$event_id]);
    $event = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$event) {
        echo json_encode(['error' => 'Event not found']);
        exit;
    }

    // Return JSON response
    echo json_encode([
        'id' => $event['id'],
        'title' => $event['title'],
        'description' => $event['description'],
        'event_date' => $event['event_date'],
        'start_time' => substr($event['start_time'], 0, 5), // Format as HH:MM
        'end_time' => substr($event['end_time'], 0, 5), // Format as HH:MM
        'location' => $event['location'],
        'category' => $event['category'],
        'max_participants' => $event['max_participants'],
        'registration_required' => $event['registration_required']
    ]);

} catch (PDOException $e) {
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
?>