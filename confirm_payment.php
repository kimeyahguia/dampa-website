<?php
session_start();

// --- Database Connection ---
 require_once  'db_connect.php';

if(!isset($_SESSION['customer_id'])) {
    die("Login required");
}

$booking_id = intval($_POST['booking_id']);
$amount = floatval($_POST['amount']);
$customer_id = $_SESSION['customer_id'];

// Insert payment
$payment_status = 'Completed';
$method = 'GCash';
$stmt = $conn->prepare("INSERT INTO payments (booking_id, customer_id, amount, payment_method, payment_status) VALUES (?,?,?,?,?)");
$stmt->bind_param("iidss", $booking_id, $customer_id, $amount, $method, $payment_status);

// Execute only once and check result
if($stmt->execute()) {
    // Update booking status
    $update = $conn->prepare("UPDATE bookings SET status='Confirmed' WHERE booking_id=?");
    $update->bind_param("i", $booking_id);
    $update->execute();

    // Show success alert and redirect
    echo "<script>
            alert('Payment successful! Booking confirmed.');
            window.location.href = 'user_Home.php';
          </script>";
} else {
    echo "<script>
            alert('Payment failed. Please try again.');
            window.history.back();
          </script>";
}

$stmt->close();
$conn->close();
?>