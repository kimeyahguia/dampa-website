<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['customer_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit;
}

 require_once  'db_connect.php';

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['notification_id'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

$stmt = $conn->prepare('UPDATE notifications SET is_read = 1 WHERE notification_id = ? AND customer_id = ?');
$stmt->bind_param('ii', $data['notification_id'], $_SESSION['customer_id']);
$success = $stmt->execute();

echo json_encode(['success' => $success]);

$stmt->close();
$conn->close();
?>
