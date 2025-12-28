<?php
session_start();
header('Content-Type: application/json');

// Database connection
 require_once  'db_connect.php';

$customer_id = $_SESSION['customer_id'] ?? 0;

if ($customer_id > 0) {
    $stmt = $conn->prepare("SELECT booking_id, pax, check_in, check_out, rooms, total_amount, status, booking_date 
                            FROM bookings 
                            WHERE customer_id = ? 
                            ORDER BY booking_date DESC");
    $stmt->bind_param("i", $customer_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $bookings = [];
    while ($row = $result->fetch_assoc()) {
        $bookings[] = $row;
    }
    
    echo json_encode($bookings);
    $stmt->close();
} else {
    echo json_encode([]);
}

$conn->close();
?>
