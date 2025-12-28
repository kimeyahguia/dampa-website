<?php
session_start();
header('Content-Type: application/json');

// Database connection
 require_once  'db_connect.php';

$customer_id = $_SESSION['customer_id'] ?? 0;

if ($customer_id > 0) {
    $stmt = $conn->prepare("UPDATE notifications SET is_read = 1 WHERE customer_id = ?");
    $stmt->bind_param("i", $customer_id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'All notifications marked as read']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update']);
    }
    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'User not logged in']);
}

$conn->close();
?>
