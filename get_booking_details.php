<?php
session_start();
header('Content-Type: application/json');

// --- Database Connection ---
 require_once  'db_connect.php';

// --- Check if admin is logged in ---
if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit;
}

// --- Make sure booking_id was provided ---
if (!isset($_GET['booking_id'])) {
    echo json_encode(['success' => false, 'message' => 'No booking ID provided']);
    exit;
}

$booking_id = intval($_GET['booking_id']);

// --- Fetch booking with customer details ---
$stmt = $conn->prepare("
    SELECT 
        b.*, 
        c.first_name, 
        c.last_name, 
        c.email, 
        c.contact_number
    FROM bookings b
    LEFT JOIN customer c ON b.customer_id = c.customer_id
    WHERE b.booking_id = ?
");
$stmt->bind_param("i", $booking_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'Booking not found']);
    exit;
}

$booking = $result->fetch_assoc();

// --- Format guest name ---
$guest_name = $booking["first_name"] . " " . $booking["last_name"];

// --- Calculate duration ---
$check_in = new DateTime($booking['check_in']);
$check_out = new DateTime($booking['check_out']);
$duration = $check_in->diff($check_out)->days;

// --- Decode rooms JSON ---
$rooms = json_decode($booking['rooms'], true);

if (!is_array($rooms)) {
    $room_details = "No room details available";
} else {
    $room_list = [];
    foreach ($rooms as $room) {
        $name = htmlspecialchars($room['name']);
        $price = number_format($room['price'], 2);
        $qty = intval($room['qty']);
        $room_list[] = "{$name} (₱{$price} × {$qty})";
    }
    $room_details = implode(", ", $room_list);
}

// --- Output JSON response ---
echo json_encode([
    "success" => true,
    "booking" => [
        "booking_id" => $booking["booking_id"],
        "guest_name" => $guest_name,
        "email" => $booking["email"],
        "contact_number" => $booking["contact_number"],
        "pax" => $booking["pax"],
        "total_amount" => $booking["total_amount"],
        "status" => $booking["status"]
    ],
    "formatted_check_in" => date('M j, Y g:i A', strtotime($booking["check_in"])),
    "formatted_check_out" => date('M j, Y g:i A', strtotime($booking["check_out"])),
    "duration" => $duration,
    "room_details" => $room_details
]);

$stmt->close();
$conn->close();
?>
