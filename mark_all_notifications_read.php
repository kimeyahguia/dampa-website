<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['customer_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit;
}

 require_once  'db_connect.php';

$stmt = $conn->prepare('UPDATE notifications SET is_read = 1 WHERE customer_id = ?');
$stmt->bind_param('i', $_SESSION['customer_id']);
$success = $stmt->execute();

echo json_encode(['success' => $success]);
$stmt->close();
$conn->close();
?>