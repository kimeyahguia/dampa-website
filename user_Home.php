<?php
session_start();

 require_once  'db_connect.php';

/* =======AUTHENTICATION CHECK (Customer Only)======= */
if (
    !isset($_SESSION['logged_in']) ||
    $_SESSION['logged_in'] !== true ||
    !isset($_SESSION['role']) ||
    $_SESSION['role'] !== 'Customer'
) {
    header('Location: login.php');
    exit;
}

if (!isset($_SESSION['customer_id'])) {
    echo '<div class="alert alert-danger text-center mt-4">Session expired. Please log in again.</div>';
    exit;
}

$customer_id = $_SESSION['customer_id'];


/* ==========FETCH CUSTOMER INFORMATION========= */
$stmt = $conn->prepare('SELECT * FROM customer WHERE customer_id = ?');
$stmt->bind_param('i', $customer_id);
$stmt->execute();
$user_result = $stmt->get_result();
$user = $user_result->fetch_assoc();
$stmt->close();

if (!$user) {
    echo '<div class="alert alert-danger text-center mt-4">User not found.</div>';
    exit;
}

$customerFullName = trim($user['first_name'] . ' ' . $user['last_name']);

/* ============FETCH BOOKING STATISTICS (Dashboard Aggregates)=================== */
$bookingStats = [
    'total_bookings'     => 0,
    'total_nights'       => 0,
    'total_spent'        => 0,
    'total_paid'         => 0,
    'upcoming_bookings'  => 0,
    'completed_bookings' => 0,
    'pending_bookings'   => 0,
    'cancelled_bookings' => 0,
    'total_pending'      => 0
];

$stats_query = "
    SELECT 
        -- Total Bookings = Completed + Cancelled
        SUM(CASE WHEN status IN ('Completed', 'Cancelled') THEN 1 ELSE 0 END) AS total_bookings,

        -- Other stats (optional)
        SUM(DATEDIFF(check_out, check_in)) AS total_nights,
        SUM(total_amount) AS total_spent,
        SUM(CASE WHEN payment_status = 'Paid' THEN total_amount ELSE 0 END) AS total_paid,
        SUM(CASE WHEN payment_status = 'Pending' THEN total_amount ELSE 0 END) AS total_pending,

        -- Upcoming = Confirmed only
        SUM(CASE WHEN status = 'Confirmed' THEN 1 ELSE 0 END) AS upcoming_bookings,

        -- Completed
        SUM(CASE WHEN status = 'Completed' THEN 1 ELSE 0 END) AS completed_bookings,

        -- Pending
        SUM(CASE WHEN status = 'Pending' THEN 1 ELSE 0 END) AS pending_bookings,

        -- Cancelled
        SUM(CASE WHEN status = 'Cancelled' THEN 1 ELSE 0 END) AS cancelled_bookings

    FROM bookings
    WHERE customer_id = ?
";

$stmt = $conn->prepare($stats_query);
$stmt->bind_param('i', $customer_id);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    $bookingStats = [
        'total_bookings'     => $row['total_bookings'] ?? 0,
        'total_nights'       => $row['total_nights'] ?? 0,
        'total_spent'        => $row['total_spent'] ?? 0,
        'total_paid'         => $row['total_paid'] ?? 0,
        'total_pending'      => $row['total_pending'] ?? 0,
        'upcoming_bookings'  => $row['upcoming_bookings'] ?? 0,
        'completed_bookings' => $row['completed_bookings'] ?? 0,
        'pending_bookings'   => $row['pending_bookings'] ?? 0,
        'cancelled_bookings' => $row['cancelled_bookings'] ?? 0
    ];
}

$stmt->close();



/* =======FETCH LATEST BOOKINGS (Most recent 5)======== */
$latestBookings = [];

$bookings_query = "
    SELECT * 
    FROM bookings 
    WHERE customer_id = ? 
    ORDER BY booking_date DESC 
    LIMIT 5
";

$stmt = $conn->prepare($bookings_query);
$stmt->bind_param('i', $customer_id);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    $latestBookings[] = $row;
}
$stmt->close();

/* ====== FETCH MONTHLY TRENDS ========= */
// Selected year from GET, default current
$selectedYear = intval($_GET['year'] ?? date('Y'));
$monthlyTrends = [];

// Generate all 12 months (YYYY-MM)
$months = [];
for ($m = 1; $m <= 12; $m++) {
    $months[] = sprintf("%04d-%02d", $selectedYear, $m);
}

// Fetch counts by month
$monthly_query = "
    SELECT DATE_FORMAT(check_in, '%Y-%m') AS month, COUNT(*) AS booking_count
    FROM bookings
    WHERE customer_id = ? AND YEAR(check_in) = ?
    GROUP BY month
";

$stmt = $conn->prepare($monthly_query);
$stmt->bind_param('ii', $customer_id, $selectedYear);
$stmt->execute();
$result = $stmt->get_result();

// Initialize all months with 0
$bookingCounts = array_fill_keys($months, 0);

// Fill actual booking counts
while ($row = $result->fetch_assoc()) {
    $bookingCounts[$row['month']] = intval($row['booking_count']);
}
$stmt->close();

// Build monthlyTrends array
foreach ($months as $m) {
    $monthlyTrends[] = [
        'month' => $m,
        'booking_count' => $bookingCounts[$m]
    ];
}


/* ==========FETCH ROOM PREFERENCES (Most frequently booked rooms)========== */
$selected_month = $_GET['month'] ?? ''; // example: "2025-11"

$roomPreferences = [];
$roomCounts = [];

$room_query = "SELECT rooms, booking_date FROM bookings WHERE customer_id = ?";

if ($selected_month) {
    // Filter by exact year and month
    $room_query .= " AND DATE_FORMAT(booking_date, '%Y-%m') = ?";
    $stmt = $conn->prepare($room_query);
    $stmt->bind_param('is', $customer_id, $selected_month);
} else {
    $stmt = $conn->prepare($room_query);
    $stmt->bind_param('i', $customer_id);
}

$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    $rooms = json_decode($row['rooms'], true);
    if (is_array($rooms)) {
        foreach ($rooms as $room) {
            $name = $room['name'];
            $roomCounts[$name] = ($roomCounts[$name] ?? 0) + 1;
        }
    }
}
$stmt->close();

foreach ($roomCounts as $name => $count) {
    $roomPreferences[] = ['name' => $name, 'count' => $count];
}

usort($roomPreferences, fn($a, $b) => $b['count'] - $a['count']);


/* =======FETCH PAYMENT HISTORY (Last 10 payments)=========== */
$paymentHistory = [];

$payment_query = "
    SELECT p.*, b.rooms, b.check_in, b.check_out 
    FROM payments p 
    JOIN bookings b ON p.booking_id = b.booking_id 
    WHERE b.customer_id = ? 
    ORDER BY p.payment_date DESC 
    LIMIT 10
";

$stmt = $conn->prepare($payment_query);
$stmt->bind_param('i', $customer_id);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    $paymentHistory[] = $row;
}
$stmt->close();


/* ========FETCH NOTIFICATIONS (Last 10 notifications)========== */
$notifications = [];

$notif_query = "
    SELECT * 
    FROM notifications 
    WHERE customer_id = ? 
    ORDER BY created_at DESC 
    LIMIT 10
";

$stmt = $conn->prepare($notif_query);
$stmt->bind_param('i', $customer_id);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    $notifications[] = $row;
}
$stmt->close();

$notificationCount = count(array_filter($notifications, function($n) {
    return !$n['is_read'];
}));


/* ======= HELPER — "Time Ago" Format============ */
function timeAgo($datetime) {
    $timestamp = strtotime($datetime);
    $diff = time() - $timestamp;

    if ($diff < 60) return "Just now";
    if ($diff < 3600) return floor($diff / 60) . " min ago";
    if ($diff < 86400) return floor($diff / 3600) . " hours ago";
    if ($diff < 604800) return floor($diff / 86400) . " days ago";

    return date('M d, Y', $timestamp);
}

/* ========CLOSE DATABASE CONNECTION======= */
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard - DAMPA Resort</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<style>
:root {
    --primary: #3d1202;
    --secondary: #6e3821;
    --accent: #e68524;
    --light-bg: #f5f0eb;
    --card-bg: #ffffff;
    --text-dark: #2c1810;
    --text-muted: #8b7665;
    --danger: #e74c3c;
    --info: #f4d35e;
}

body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    min-height: 100vh;
    background: var(--light-bg);
    padding-bottom: 70px; /* space for fixed bottom nav */
}

/* ========================================
   RESPONSIVE BREAKPOINTS & IMPROVEMENTS
======================================== */

/* Mobile First: Base styles are already mobile-friendly */

/* Small devices (phones, less than 576px) */
@media (max-width: 575.98px) {
    .main-content {
        padding: 20px 1rem;
    }

    /* Welcome Banner - Stack on mobile */
    .welcome-banner {
        flex-direction: column;
        padding: 30px 20px;
        text-align: center;
    }

    .welcome-content h2 {
        font-size: 1.4rem;
        flex-direction: column;
    }

    .welcome-content p {
        font-size: 0.9rem;
    }

    .quick-book-btn {
        font-size: 0.9rem;
        padding: 10px 20px;
        margin-top: 15px;
    }

    .notification-icon {
        margin-top: 15px;
    }

    /* KPI Cards - 2 columns on mobile */
    .stat-card {
        min-height: 130px;
        padding: 15px 10px;
    }

    .stat-icon {
        font-size: 1.5rem;
    }

    .stat-number {
        font-size: 1.3rem;
    }

    .stat-label {
        font-size: 0.85rem;
    }

    /* Charts - Full width stack */
    .analytics-grid {
        grid-template-columns: 1fr !important;
    }

    .chart-card {
        padding: 15px;
    }

    .chart-card h3, .chart-card h2 {
        font-size: 1rem;
    }

    .chart-card canvas {
        height: 250px !important;
    }

    /* Dashboard two columns - stack on mobile */
    .dashboard-two-columns {
        grid-template-columns: 1fr !important;
    }

    .left-column {
        flex-direction: column !important;
    }

    /* Notification Panel */
    .notification-panel {
        width: calc(100% - 20px);
        right: 10px;
        left: 10px;
        top: 70px;
        max-height: 350px;
    }

    /* Modal adjustments */
    .modal-dialog {
        margin: 0.5rem;
    }

    .booking-meta-grid {
        grid-template-columns: 1fr !important;
    }

    /* Tables in modals - make scrollable */
    .table-responsive {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .modal table {
        font-size: 0.8rem;
    }

    .modal table th,
    .modal table td {
        padding: 0.5rem 0.5rem;
        white-space: nowrap;
    }

    /* Booking actions - stack buttons */
    .booking-actions {
        flex-direction: column;
        gap: 0.5rem;
    }

    .booking-actions .btn {
        width: 100%;
    }

    /* Receipt modal */
    .receipt-modal-dialog {
        max-width: calc(100% - 20px);
        margin: 10px;
    }

    .receipt-actions {
        flex-direction: column;
    }

    .receipt-btn {
        width: 100%;
    }

    /* Bottom Nav */
    .nav-item {
        font-size: 0.7rem;
        padding: 0.4rem 0.6rem;
    }

    .nav-item i {
        font-size: 1.1rem;
    }
}

/* Medium devices (tablets, 576px and up) */
@media (min-width: 576px) and (max-width: 767.98px) {
    .main-content {
        padding: 25px 1.5rem;
    }

    /* KPI Cards - 2 per row */
    .stat-card {
        min-height: 140px;
    }

    /* Analytics Grid */
    .analytics-grid {
        grid-template-columns: 1fr;
        gap: 20px;
    }

    .dashboard-two-columns {
        grid-template-columns: 1fr;
    }

    .left-column {
        flex-direction: column;
    }

    .chart-card canvas {
        height: 300px !important;
    }

    /* Notification Panel */
    .notification-panel {
        width: 320px;
    }

    /* Booking meta grid - 2 columns */
    .booking-meta-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

/* Large devices (desktops, 768px and up) */
@media (min-width: 768px) and (max-width: 991.98px) {
    .main-content {
        padding: 30px 2rem;
        max-width: 100%;
    }

    /* Welcome Banner */
    .welcome-banner {
        padding: 35px 25px;
    }

    /* KPI Cards - 4 per row */
    .stat-card {
        min-height: 145px;
    }

    /* Analytics Grid - 2 columns */
    .analytics-grid {
        grid-template-columns: 1fr 1fr;
    }

    /* Dashboard columns */
    .dashboard-two-columns {
        grid-template-columns: 1fr 1fr;
    }

    .left-column {
        flex-direction: row;
    }

    .chart-card canvas {
        height: 320px !important;
    }

    /* Modals */
    .modal-xl {
        max-width: 90%;
    }
}

/* Extra large devices (large desktops, 992px and up) */
@media (min-width: 992px) and (max-width: 1199.98px) {
    .main-content {
        max-width: 960px;
        margin: 0 auto;
    }

    .analytics-grid {
        grid-template-columns: 1fr 1fr;
    }

    .dashboard-two-columns {
        grid-template-columns: 1fr 1fr;
    }

    .chart-card canvas {
        height: 350px !important;
    }

    .modal-xl {
        max-width: 1000px;
    }
}

/* XXL devices (extra large desktops, 1200px and up) */
@media (min-width: 1200px) {
    .main-content {
        max-width: 1140px;
        margin: 0 auto;
    }

    .analytics-grid {
        grid-template-columns: 1fr 1fr;
    }

    .dashboard-two-columns {
        grid-template-columns: 1fr 1fr;
    }

    .chart-card canvas {
        height: 380px !important;
    }

    .modal-xl {
        max-width: 1200px;
    }
}

/* ========================================
   CONTAINER & UTILITIES
======================================== */

/* Add container classes for better responsiveness */
.container-fluid {
    padding-left: 15px;
    padding-right: 15px;
}

/* Ensure images are responsive */
img {
    max-width: 100%;
    height: auto;
}

/* Responsive table wrapper */
.table-responsive {
    display: block;
    width: 100%;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}

@media (max-width: 767.98px) {
    .table-responsive {
        border: 0;
    }

    .table-responsive .table {
        min-width: 600px;
    }
}

/* ========================================
   MODAL RESPONSIVE IMPROVEMENTS
======================================== */

@media (max-width: 767.98px) {
    .modal-dialog {
        max-width: 100%;
        margin: 0;
        min-height: 100vh;
    }

    .modal-content {
        min-height: 100vh;
        border-radius: 0;
    }

    .modal-body {
        max-height: calc(100vh - 180px);
    }

    /* Stack booking details */
    .status-summary {
        flex-direction: column;
        gap: 1rem;
    }

    .room-item {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.5rem;
    }

    /* Receipt adjustments */
    .receipt-info-row {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.3rem;
    }

    .receipt-total-row {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.3rem;
    }
}

/* ========================================
   CHART RESPONSIVENESS
======================================== */

canvas {
    max-width: 100% !important;
    height: auto !important;
}

/* Ensure chart containers maintain aspect ratio */
.chart-card {
    position: relative;
    width: 100%;
}

/* ========================================
   PRINT STYLES
======================================== */

@media print {
    .nav-bar,
    .notification-icon,
    .quick-book-btn,
    .btn,
    .modal-header .btn-close {
        display: none !important;
    }

    .main-content {
        padding: 0;
    }

    .chart-card,
    .stat-card {
        break-inside: avoid;
        page-break-inside: avoid;
    }

    body {
        padding-bottom: 0;
    }
}

/* ========================================
   ACCESSIBILITY IMPROVEMENTS
======================================== */

/* Focus states for keyboard navigation */
.nav-item:focus,
.btn:focus,
button:focus {
    outline: 2px solid var(--accent);
    outline-offset: 2px;
}

/* Ensure sufficient touch target sizes */
@media (max-width: 767.98px) {
    .btn,
    .nav-item,
    button {
        min-height: 44px;
        min-width: 44px;
    }
}

/* ========================================
   GRID SYSTEM ENHANCEMENTS
======================================== */

/* Bootstrap grid overrides for better control */
.row {
    margin-left: -15px;
    margin-right: -15px;
}

.row > [class*='col-'] {
    padding-left: 15px;
    padding-right: 15px;
}

@media (max-width: 575.98px) {
    .row {
        margin-left: -10px;
        margin-right: -10px;
    }

    .row > [class*='col-'] {
        padding-left: 10px;
        padding-right: 10px;
    }
}

/* ========================================
   SMOOTH SCROLLING
======================================== */

html {
    scroll-behavior: smooth;
}

/* ========================================
   OVERFLOW HANDLING
======================================== */

.modal-body,
.notification-panel {
    overflow-y: auto;
    -webkit-overflow-scrolling: touch;
}

/* Custom scrollbar for better UX */
.modal-body::-webkit-scrollbar,
.notification-panel::-webkit-scrollbar {
    width: 6px;
}

.modal-body::-webkit-scrollbar-track,
.notification-panel::-webkit-scrollbar-track {
    background: #f1f1f1;
}

.modal-body::-webkit-scrollbar-thumb,
.notification-panel::-webkit-scrollbar-thumb {
    background: #888;
    border-radius: 3px;
}

.modal-body::-webkit-scrollbar-thumb:hover,
.notification-panel::-webkit-scrollbar-thumb:hover {
    background: #555;
}

/* ---------- BOTTOM NAVBAR ---------- */
.nav-bar {
    position: fixed;
    bottom: 0;
    left: 0;
    right: 0;
    background: #fff;
    padding: 0.8rem 0;
    box-shadow: 0 -4px 20px rgba(0, 0, 0, 0.1);
    z-index: 999;
    border-top-left-radius: 12px;
    border-top-right-radius: 12px;
}

.nav-container {
    display: flex;
    justify-content: space-around;
    max-width: 800px;
    margin: 0 auto;
}

.nav-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-decoration: none;
    color: #888;
    font-size: 0.8rem;
    font-weight: 500;
    padding: 0.5rem 1rem;
    transition: all 0.3s;
    border-radius: 10px;
}

.nav-item i {
    font-size: 1.3rem;
    margin-bottom: 0.3rem;
    transition: all 0.3s;
}

.nav-item.active {
    color: var(--text-dark);
}

.nav-item.active i {
    color: var(--accent);
    transform: scale(1.1);
}

.nav-item:hover {
    color: var(--text-dark);
    background: rgba(230, 133, 36, 0.1);
}

/* ---------- MAIN CONTENT ---------- */
.main-content {
    padding: 30px 2rem;
}

/* ---------- WELCOME BANNER ---------- */
.welcome-banner {
    background: linear-gradient(135deg, var(--primary), var(--secondary), var(--accent));
    padding: 40px 30px;
    border-radius: 24px;
    color: var(--card-bg);
    box-shadow: 0 12px 28px rgba(0,0,0,0.25);
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 30px;
}

.welcome-banner::before {
    content: "";
    position: absolute;
    top: -20%;
    left: -20%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, transparent 70%);
    transform: rotate(30deg);
    pointer-events: none;
}

.welcome-content h2 {
    font-size: 1.8rem;
    font-weight: 700;
    margin-bottom: 12px;
    display: flex;
    align-items: center;
    gap: 12px;
}

.welcome-content h2 i {
    color: var(--light-bg);
    font-size: 1.5rem;
    animation: sparkle 2.5s infinite;
}

.welcome-content p {
    font-size: 1rem;
    color: var(--light-bg);
    opacity: 0.95;
    margin-bottom: 20px;
}


/* ---------- NOTIFICATION ICON (ENLARGED) ---------- */
/* Notification Icon */
.notification-icon i {
    font-size: 1.9rem; /* bigger bell icon */
    color: var(--card-bg);
    cursor: pointer;
    transition: 0.3s;
}

.notification-icon {
    position: relative;
}

.notification-badge {
    position: absolute;
    top: -5px;
    right: -5px;
    background: var(--accent);
    color: white;
    font-size: 0.7rem;
    padding: 4px 6px;
    border-radius: 50%;
    font-weight: bold;
}

/* Background overlay */
.notification-overlay {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.35);
    z-index: 9998;
}

/* Notification Panel */
.notification-panel {
    display: none;
    flex-direction: column;
    position: fixed;
    top: 90px;
    right: 20px;
    width: 300px;
    background: white;
    border-radius: 12px;
    padding: 1rem;
    box-shadow: 0 8px 25px rgba(0,0,0,0.25);
    z-index: 9999;
    max-height: 420px;
    overflow-y: auto;
}

/* Notification items */
.notif-title {
    margin: 0 0 10px 0;
    font-size: 1.1rem;
    font-weight: 600;
}

.notif-item {
    padding: 0.8rem;
    border-bottom: 1px solid #eee;
}

.notif-item p {
    margin: 0 0 4px 0;
}

.empty-notif {
    text-align: center;
    padding: 1rem;
    color: #777;
}




.quick-book-btn {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    background: var(--card-bg);
    color: var(--secondary);
    padding: 12px 24px;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 600;
    font-size: 1rem;
    box-shadow: 0 6px 18px rgba(0,0,0,0.2);
    transition: 0.25s ease;
}

.quick-book-btn i {
    color: var(--accent);
    transition: 0.25s;
}

.quick-book-btn:hover {
    transform: translateY(-3px);
    background: var(--accent);
    color: var(--card-bg);
}

.quick-book-btn:hover i {
    color: var(--card-bg);
}

@keyframes sparkle {
    0%, 100% { transform: scale(1) rotate(0deg); opacity: 1; }
    50% { transform: scale(1.2) rotate(15deg); opacity: 0.7; }
}

/* ---------- KPI CARDS ---------- */
.stat-card {
    background: linear-gradient(145deg, var(--secondary) 0%, var(--accent) 100%);
    border-radius: 18px;
    padding: 20px 15px;
    text-align: center;
    color: #fff;
    min-height: 150px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
    position: relative;
    cursor: pointer;
    overflow: hidden;
}

.stat-card::before {
    content: "";
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: rgba(255,255,255,0.08);
    transform: rotate(35deg);
    pointer-events: none;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.25);
}

.stat-icon {
    font-size: 2rem;
    margin-bottom: 10px;
}

.stat-number {
    font-size: 1.6rem;
    font-weight: 700;
}

.stat-label {
    font-size: 0.95rem;
    opacity: 0.9;
    margin-top: 4px;
}

/* ---------- CHARTS ---------- */
.analytics-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 20px;
    margin-top: 30px;
}

@media (min-width: 768px) {
    .analytics-grid {
        grid-template-columns: 1fr 1fr;
    }
}

.chart-card {
    background: var(--card-bg);
    border-radius: 20px;
    padding: 20px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.15);
    display: flex;
    flex-direction: column;
}

.chart-card h3 {
    font-size: 1.15rem;
    font-weight: 600;
    margin-bottom: 15px;
    display: flex;
    align-items: center;
    gap: 10px;
    color: var(--text-dark);
}

.chart-card canvas {
    width: 100% !important;
    height: 350px !important; /* increased height for better visibility */
}

@media (min-width: 768px) {
    .chart-card canvas {
        height: 400px !important;
    }
}


/* ========================================
   DOUGHNUT CHART FIX - PREVENT STRETCHING
======================================== */

/* Container for doughnut charts */
.chart-card canvas#statusChart,
.chart-card canvas#paymentChart {
    max-width: 350px !important;
    max-height: 350px !important;
    margin: 0 auto;
    display: block;
}

/* Responsive doughnut sizes */
@media (max-width: 575.98px) {
    .chart-card canvas#statusChart,
    .chart-card canvas#paymentChart {
        max-width: 250px !important;
        max-height: 250px !important;
    }
}

@media (min-width: 576px) and (max-width: 767.98px) {
    .chart-card canvas#statusChart,
    .chart-card canvas#paymentChart {
        max-width: 280px !important;
        max-height: 280px !important;
    }
}

@media (min-width: 768px) and (max-width: 991.98px) {
    .chart-card canvas#statusChart,
    .chart-card canvas#paymentChart {
        max-width: 300px !important;
        max-height: 300px !important;
    }
}

/* Ensure doughnut chart cards have proper padding */
.chart-card:has(canvas#statusChart),
.chart-card:has(canvas#paymentChart) {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 1.5rem;
}

/* Center the chart title */
.chart-card:has(canvas#statusChart) h3,
.chart-card:has(canvas#paymentChart) h3 {
    text-align: center;
    width: 100%;
}


/* =======================
   TWO-COLUMN WRAPPER
======================= */
/* =======================
   DASHBOARD CARDS & WRAPPERS
======================= */
.dashboard-two-columns {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    margin-top: 2rem;
}

.left-column, .right-column {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

/* Flex row for side-by-side charts */
.left-column {
    flex-direction: row;
}

.left-column .chart-card {
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

/* Right column stacked cards */
.right-column .chart-card {
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

/* =======================
   CHART CARDS
======================= */
.chart-card {
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.08);
    padding: 2rem;
    transition: transform 0.3s, box-shadow 0.3s;
}

.chart-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 28px rgba(0,0,0,0.12);
}

/* Card Titles */
.chart-card h2, .chart-card h3 {
    font-weight: 600;
    margin-bottom: 1rem;
    color: #333;
}

.chart-card h3 i, .chart-card h2 i {
    color: #ff7e1b;
    margin-right: 0.5rem;
}

/* Card Paragraphs */
.chart-card p {
    font-size: 0.95rem;
    color: #666;
    margin-bottom: 1rem;
}

/* =======================
   EMPTY STATE STYLING
======================= */
.chart-card .empty-state {
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    text-align: center;
    gap: 1rem;
}

.chart-card .empty-state i {
    font-size: 4rem;
    color: #ddd;
}

.chart-card .empty-state p {
    font-size: 1.1rem;
    color: #999;
}

.chart-card .empty-state a.quick-book-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    background-color: #ff7e1b;
    color: #fff;
    padding: 0.6rem 1rem;
    border-radius: 8px;
    font-weight: 500;
    text-decoration: none;
    transition: background 0.3s;
}

.chart-card .empty-state a.quick-book-btn:hover {
    background-color: #e76b00;
}

/* =======================
   PIE CHART STYLING
======================= */
canvas {
    max-width: 100%;
    height: 250px;
}

/* =======================
   RESPONSIVE
======================= */
@media (max-width: 992px) {
    .dashboard-two-columns {
        grid-template-columns: 1fr;
    }
    .left-column {
        flex-direction: column;
    }
}


/* Booking Cards - list style */
.booking-card {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    padding: 1.5rem;
    margin-bottom: 1.5rem;
    transition: transform 0.3s, box-shadow 0.3s;
}

.booking-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.12);
}

/* Booking Header */
.booking-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1rem;
}

.booking-id i {
    margin-right: 0.3rem;
    color: var(--accent);
}

/* Status badges */
.status-badge {
    padding: 0.2rem 0.6rem;
    border-radius: 8px;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: capitalize;
    color: #fff;
}

.status-pending { background-color: #f39c12; }
.status-completed { background-color: #27ae60; }
.status-cancelled { background-color: #e74c3c; }

.payment-pending { background-color: #f39c12; }
.payment-paid { background-color: #27ae60; }

/* Booking Details */
.booking-details {
    display: flex;
    flex-wrap: wrap;
    gap: 1rem;
    margin-bottom: 1rem;
}

.booking-detail-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.9rem;
    color: var(--text-dark);
    min-width: 120px;
}

/* Booking Actions */
.booking-actions {
    display: flex;
    gap: 1rem;
    margin-top: 1rem;
}

.btn {
    border: none;
    border-radius: 8px;
    padding: 0.5rem 1rem;
    cursor: pointer;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 0.3rem;
    transition: all 0.3s;
}

.btn i { font-size: 0.9rem; }

.btn-view {
    background-color: var(--accent);
    color: #fff;
}

.btn-view:hover {
    background-color: #e67e22;
}

.btn-receipt {
    background-color: #f1f1f1;
    color: #333;
}

.btn-receipt:hover {
    background-color: #e0e0e0;
}

/* Payment Table Card */
.chart-card.payment-history {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    padding: 1.5rem;
    margin-bottom: 1.5rem;
    overflow-x: auto;
}

/* Table Styling */
.payment-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.9rem;
}

.payment-table thead {
    background-color: #f9f9f9;
}

.payment-table th, 
.payment-table td {
    padding: 0.75rem 1rem;
    text-align: left;
    border-bottom: 1px solid #eee;
}

.payment-table tbody tr:hover {
    background-color: rgba(230, 133, 36, 0.05);
}

/* Status Badges */
.status-badge.payment-pending { background-color: #f39c12; color: #fff; }
.status-badge.payment-paid { background-color: #27ae60; color: #fff; }
.status-badge.payment-cancelled { background-color: #e74c3c; color: #fff; }

/* Action Buttons */
.payment-table .btn-receipt {
    padding: 0.4rem 0.8rem;
    font-size: 0.85rem;
    border-radius: 8px;
    background-color: #f1f1f1;
    color: #333;
    transition: all 0.3s;
}

.payment-table .btn-receipt:hover {
    background-color: #e0e0e0;
}

/* Optional: make table scrollable on smaller screens */
.chart-card.payment-history::-webkit-scrollbar {
    height: 6px;
}

.chart-card.payment-history::-webkit-scrollbar-thumb {
    background: rgba(0,0,0,0.2);
    border-radius: 3px;
}

.modal .modal-content {
    border-radius: 12px;
    padding: 1.5rem;
    background: #fff;
}

/* Table styling inside modals */
.modal table {
    width: 100%;
    border-collapse: collapse;
}

.modal table th, 
.modal table td {
    padding: 0.75rem 1rem;
    text-align: left;
    vertical-align: middle;
}

.modal table th {
    background-color: #f8f8f8;
}

.modal table tr:nth-child(even) {
    background-color: #fafafa;
}

.modal table tr:hover {
    background-color: #f1f1f1;
}

/* Buttons in modals */
.modal .btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 0.5rem 0.75rem;
    font-size: 0.9rem;
    border-radius: 6px;
    border: none;
    cursor: pointer;
    transition: 0.2s;
}

/* Regular buttons */
/* =======================
   UPDATED MODAL BUTTON COLORS
======================= */

/* View Button - Teal */
.modal .btn-view {
    background-color: #20c997; /* teal */
    color: #fff;
}

.modal .btn-view:hover {
    background-color: #1aa179; /* darker teal on hover */
}

/* Receipt Button - Amber */
.modal .btn-receipt {
    background-color: #ff9f43; /* amber/orange */
    color: #fff;
}

.modal .btn-receipt:hover {
    background-color: #e68a1f; /* darker amber on hover */
}


/* Action buttons (grey & white) */
.modal .btn-action {
    background-color: #6c757d; /* grey */
    color: #fff; /* white text */
    margin-right: 0.5rem;
}

.modal .btn-action:hover {
    background-color: #5a6268; /* darker grey */
}

/* Status badges */
.status-badge {
    padding: 0.25rem 0.5rem;
    border-radius: 8px;
    font-size: 0.85rem;
    font-weight: 500;
    color: #fff;
}

.status-confirmed { background-color: #198754; }
.status-pending { background-color: #ffc107; }
.status-cancelled { background-color: #dc3545; }

.payment-paid { background-color: #198754; }
.payment-pending { background-color: #ffc107; }
.payment-failed { background-color: #dc3545; }

/* Scrollable modal body */
.modal-body {
    max-height: 550px;
    overflow-y: auto;
}

/* Responsive modal table for smaller screens */
@media (max-width: 768px) {
    .modal table th, .modal table td {
        padding: 0.5rem 0.75rem;
        font-size: 0.85rem;
    }
    .modal .btn {
        padding: 0.4rem 0.6rem;
        font-size: 0.8rem;
    }
}

.modal-content {
    padding: 1.5rem;
    border-radius: 12px;
    background: #fff;
}

.booking-meta-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 1rem;
    margin-bottom: 1.5rem;
}

.meta-item {
    background: rgba(230, 133, 36, 0.05);
    padding: 1rem;
    border-radius: 12px;
    font-size: 0.95rem;
    color: var(--text-dark);
}

.room-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: rgba(230, 133, 36, 0.05);
    padding: 1rem;
    border-radius: 12px;
    margin-bottom: 0.8rem;
}

.room-info { display: flex; flex-direction: column; gap: 0.2rem; }
.room-qty { color: var(--text-muted); font-size: 0.9rem; }
.room-price { color: var(--accent); font-weight: 600; }

.special-requests {
    background: rgba(52, 152, 219, 0.1);
    padding: 1.5rem;
    border-radius: 12px;
    border-left: 4px solid #3498db;
    margin-top: 1.5rem;
}

.status-summary {
    display: flex;
    justify-content: space-between;
    margin-top: 1.5rem;
    gap: 2rem;
}

.receipt-total {
    text-align: right;
    font-weight: 700;
    font-size: 1.2rem;
    margin-top: 1.5rem;
    color: var(--accent);
}

.receipt-item {
    display: flex;
    justify-content: space-between;
    padding: 0.8rem 1rem;
    border-bottom: 1px solid #eee;
    font-size: 0.95rem;
}

.btn-close-modal {
    background: #e76b00;
    color: #fff;
    border: none;
    padding: 0.5rem 1rem;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 500;
}
.btn-close-modal:hover { background: #ff7e1b; }


/*receipt*/
 .receipt-modal-dialog {
    width: 100%;
    max-width: 360px;
    margin: 0;
    border-radius: 12px;
    overflow: hidden;
}

.receipt-modal-content {
    border: none;
    box-shadow: 0 20px 60px rgba(0,0,0,0.15);
    max-height: fit-content;
    background: #ffffff;
    overflow: hidden;
}

/* Modal Header */
.receipt-modal-header {
    background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
    border: none;
    padding: 1.4rem;
    border-bottom: 2px solid #f0f0f0;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.receipt-modal-header .modal-title {
    font-weight: 600;
    font-size: 1.1rem;
    color: #1a1a1a;
    margin: 0;
    display: flex;
    align-items: center;
}

.receipt-modal-header .modal-title i {
    color: #d4a574;
    margin-right: 0.6rem;
    font-size: 1.2rem;
}

.receipt-modal-header .btn-close {
    opacity: 0.5;
    transition: all 0.3s;
    padding: 0.25rem;
}

.receipt-modal-header .btn-close:hover {
    opacity: 1;
}

/* Modal Body */
.receipt-modal-body {
    padding: 1.6rem;
    background: #ffffff;
    max-height: none;
    overflow: visible;
}

/* ===== RECEIPT SECTIONS ===== */

.receipt-section {
    margin-bottom: 1.4rem;
}

.receipt-section:last-of-type {
    margin-bottom: 0;
}

.receipt-section-title {
    font-size: 0.65rem;
    text-transform: uppercase;
    color: #999;
    font-weight: 800;
    letter-spacing: 1.2px;
    margin-bottom: 0.8rem;
}

/* Info Rows */
.receipt-info-row {
    display: flex;
    justify-content: space-between;
    margin-bottom: 0.85rem;
    font-size: 0.9rem;
    align-items: center;
    transition: all 0.2s;
    padding: 0.4rem 0.6rem;
    border-radius: 4px;
}

.receipt-info-row:hover {
    background: #f8f9fa;
}

.receipt-info-row:last-child {
    margin-bottom: 0;
}

.receipt-info-label {
    color: #666;
    font-weight: 500;
}

.receipt-info-value {
    color: #1a1a1a;
    font-weight: 600;
    text-align: right;
}

/* Divider */
.receipt-divider {
    height: 1px;
    background: linear-gradient(90deg, transparent 0%, #e8e8e8 50%, transparent 100%);
    margin: 1.2rem 0;
}

/* ===== ROOM ITEMS ===== */

.receipt-item {
    background: linear-gradient(135deg, #f9fafb 0%, #fafbfc 100%);
    border-left: 3px solid #d4a574;
    padding: 0.9rem;
    margin-bottom: 0.7rem;
    border-radius: 6px;
    transition: all 0.2s;
    cursor: pointer;
}

.receipt-item:hover {
    background: linear-gradient(135deg, #f5f6f7 0%, #f6f7f8 100%);
    transform: translateX(2px);
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}

.receipt-item-name {
    font-size: 0.95rem;
    font-weight: 700;
    color: #1a1a1a;
    margin-bottom: 0.4rem;
}

.receipt-item-detail {
    display: flex;
    justify-content: space-between;
    font-size: 0.8rem;
}

.receipt-item-detail-label {
    color: #888;
    font-weight: 500;
}

.receipt-item-detail-value {
    color: #d4a574;
    font-weight: 700;
}

/* ===== TOTAL SECTION ===== */

.receipt-total {
    background: linear-gradient(135deg, #f9fafb 0%, #f5f6f7 100%);
    border: 1px solid #e8e8e8;
    border-radius: 8px;
    padding: 1.1rem;
    margin: 1.2rem 0;
}

.receipt-total-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.receipt-total-label {
    font-size: 0.8rem;
    font-weight: 700;
    color: #666;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.receipt-total-value {
    font-size: 1.6rem;
    font-weight: 900;
    color: #1a1a1a;
}

/* ===== BADGES ===== */

.status-badge {
    display: inline-block;
    padding: 0.35rem 0.7rem;
    border-radius: 5px;
    font-weight: 700;
    font-size: 0.7rem;
    text-transform: capitalize;
    background: #f0f0f0;
    color: #666;
    transition: all 0.2s;
}

.status-badge:hover {
    background: #e8e8e8;
}

.status-badge.confirmed {
    background: #f0f7f0;
    color: #2e7d32;
}

.status-badge.pending {
    background: #fdf9f0;
    color: #8b7a4e;
}

.status-badge.cancelled {
    background: #faf0f0;
    color: #8b4a4a;
}

.payment-badge {
    display: inline-block;
    padding: 0.35rem 0.7rem;
    border-radius: 5px;
    font-weight: 700;
    font-size: 0.7rem;
    text-transform: capitalize;
    background: #f0f0f0;
    color: #666;
    transition: all 0.2s;
}

.payment-badge:hover {
    background: #e8e8e8;
}

.payment-badge.paid {
    background: #f0f7f0;
    color: #2e7d32;
}

.payment-badge.pending {
    background: #fdf9f0;
    color: #8b7a4e;
}

.payment-badge.unpaid {
    background: #faf0f0;
    color: #8b4a4a;
}

/* ===== ACTION BUTTONS ===== */

.receipt-actions {
    display: flex;
    gap: 0.8rem;
    margin-top: 1.4rem;
}

.receipt-btn {
    flex: 1;
    padding: 0.8rem;
    border: none;
    border-radius: 7px;
    font-weight: 700;
    font-size: 0.85rem;
    cursor: pointer;
    transition: all 0.3s;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.4rem;
}

.receipt-btn i {
    font-size: 0.9rem;
}

.receipt-btn-primary {
    background: linear-gradient(135deg, #d4a574 0%, #c89560 100%);
    color: white;
    border: none;
}

.receipt-btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(212, 165, 116, 0.3);
}

.receipt-btn-secondary {
    background: #f5f5f5;
    color: #1a1a1a;
    border: 2px solid #e8e8e8;
}

.receipt-btn-secondary:hover {
    background: #efefef;
    border-color: #d4a574;
}

/* ===== DETAILS MODAL STYLES ===== */

.details-modal-header {
    background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
    border: none;
    padding: 1.4rem;
    border-bottom: 2px solid #f0f0f0;
}

.details-modal-header h3 {
    font-weight: 600;
    font-size: 1.15rem;
    color: #1a1a1a;
    margin: 0;
    display: flex;
    align-items: center;
}

.details-modal-header h3 i {
    color: #d4a574;
    margin-right: 0.6rem;
    font-size: 1.2rem;
}

/* Booking Meta Grid */
.booking-meta-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 1rem;
    margin-bottom: 1.8rem;
}

.meta-item {
    background: linear-gradient(135deg, #fafbfc 0%, #f5f6f7 100%);
    padding: 1.1rem;
    border-radius: 8px;
    border: 1px solid #e8e8e8;
    font-size: 0.9rem;
    color: #1a1a1a;
    transition: all 0.2s;
}

.meta-item:hover {
    border-color: #d4a574;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}

.meta-item small {
    display: block;
    color: #888;
    font-weight: 600;
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 0.4rem;
}

.meta-item div {
    font-weight: 600;
    color: #1a1a1a;
}

.meta-item i {
    color: #d4a574;
    margin-right: 0.4rem;
}

/* Room Item */
.room-item {
    background: linear-gradient(135deg, #f9fafb 0%, #fafbfc 100%);
    border-left: 3px solid #d4a574;
    padding: 1rem;
    margin-bottom: 0.8rem;
    border-radius: 6px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    transition: all 0.2s;
}

.room-item:hover {
    transform: translateX(2px);
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}

.room-item strong:last-child {
    color: #d4a574;
    font-weight: 700;
}

/* Special Requests */
.special-requests {
    background: linear-gradient(135deg, #f0f6fb 0%, #f5fafe 100%);
    padding: 1.3rem;
    border-radius: 8px;
    border-left: 4px solid #3498db;
    margin-top: 1.5rem;
    border: 1px solid #e0eff9;
}

.special-requests h5 {
    color: #2980b9;
    font-weight: 700;
    margin-bottom: 0.6rem;
    font-size: 0.95rem;
}

.special-requests h5 i {
    margin-right: 0.4rem;
}

.special-requests p {
    color: #555;
    font-size: 0.9rem;
    margin: 0;
}

/* Status Summary */
.status-summary {
    display: flex;
    justify-content: space-between;
    gap: 1rem;
    margin-top: 1.5rem;
    padding: 1.2rem;
    background: linear-gradient(135deg, #fafbfc 0%, #f5f6f7 100%);
    border-radius: 8px;
    border: 1px solid #e8e8e8;
}

.status-summary div {
    flex: 1;
}

.status-summary small {
    display: block;
    color: #888;
    font-weight: 600;
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 0.4rem;
}

/* Close Button */
.btn-close-modal {
    background: linear-gradient(135deg, #d4a574 0%, #c89560 100%);
    color: #fff;
    border: none;
    padding: 0.8rem 1.6rem;
    border-radius: 7px;
    cursor: pointer;
    font-weight: 700;
    transition: all 0.3s;
    margin-top: 1.4rem;
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.4rem;
}

.btn-close-modal:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(212, 165, 116, 0.3);
}

/* ===== RECEIPT MODAL STYLES ===== */
/* ===== RECEIPT MODAL CONTAINER ===== */
#receiptContent {
    max-width: 420px !important;
    background: var(--card-bg);
    border-radius: 12px;
}

.receipt-header {
    background: linear-gradient(135deg, var(--primary), var(--secondary));
    color: white;
    padding: 16px 20px;
    text-align: center;
    border-radius: 12px 12px 0 0;
}

.receipt-title {
    font-size: 18px;
    font-weight: 600;
    margin: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}

.receipt-title i {
    font-size: 20px;
}

.receipt-body {
    padding: 14px 18px;
    overflow: visible;
}

.receipt-section {
    margin-bottom: 14px;
}

.receipt-section:last-child {
    margin-bottom: 0;
}

.receipt-section-title {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    color: var(--accent);
    margin-bottom: 10px;
    letter-spacing: 0.5px;
}

.receipt-divider {
    height: 1px;
    background: linear-gradient(90deg, transparent, #ddd, transparent);
    margin: 12px 0;
}

/* Status & Payment Badges */
.status-badge, .payment-badge {
    display: inline-block;
    padding: 4px 10px;
    border-radius: 16px;
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.3px;
}

.status-badge.status-confirmed,
.payment-badge.payment-paid {
    background: #d4edda;
    color: #155724;
}

.status-badge.status-pending,
.payment-badge.payment-pending {
    background: #fff3cd;
    color: #856404;
}

.status-badge.status-cancelled,
.payment-badge.payment-unpaid {
    background: #f8d7da;
    color: #721c24;
}

/* Room Items */
.receipt-item {
    background: var(--light-bg);
    border-left: 3px solid var(--accent);
    padding: 10px;
    margin-bottom: 8px;
    border-radius: 6px;
}

.receipt-item:last-child {
    margin-bottom: 0;
}

.receipt-item-name {
    font-size: 13px;
    font-weight: 600;
    color: var(--text-dark);
    margin-bottom: 4px;
}

.receipt-item-detail {
    display: flex;
    justify-content: space-between;
    font-size: 12px;
}

/* Total Section */
.receipt-total-section {
    background: var(--light-bg);
    padding: 12px;
    border-radius: 8px;
    margin: 12px 0;
}

.receipt-total-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 6px;
    font-size: 13px;
}

.receipt-total-row:last-child {
    margin-bottom: 0;
}

.receipt-total-label {
    color: var(--text-muted);
    font-weight: 500;
}

.receipt-total-value {
    color: var(--text-dark);
    font-weight: 600;
}

.receipt-total-row.final {
    border-top: 1px solid #ccc;
    padding-top: 8px;
    margin-top: 8px;
    font-size: 14px;
    font-weight: 700;
}

.receipt-total-row.final .receipt-total-label {
    color: var(--text-dark);
}

.receipt-total-row.final .receipt-total-value {
    color: var(--accent);
    font-size: 16px;
}

/* Actions */
.receipt-actions {
    display: flex;
    gap: 10px;
    padding: 14px 20px;
    background: var(--light-bg);
    border-top: 1px solid #ddd;
    border-radius: 0 0 12px 12px;
    justify-content: flex-end;
}

.receipt-btn {
    padding: 8px 14px;
    border: none;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    text-transform: uppercase;
}

.receipt-btn i {
    font-size: 13px;
}

.receipt-btn-primary {
    background: var(--accent);
    color: white;
}

.receipt-btn-primary:hover {
    background: #d67a1f;
    transform: translateY(-1px);
}

.receipt-btn-secondary {
    background: white;
    color: var(--accent);
    border: 1.5px solid var(--accent);
}

.receipt-btn-secondary:hover {
    background: var(--accent);
    color: white;
}

/* Print Styles */
@media print {
    body * {
        visibility: hidden; /* hide everything first */
    }

    #receiptModal, 
    #receiptModal * {
        visibility: visible; /* show only the modal */
    }

    #receiptModal {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
    }

    .modal-backdrop {
        display: none !important;
    }

    .receipt-actions {
        display: none !important; /* hide buttons during print */
    }
}

    .receipt-section {
        margin-bottom: 10px !important;
    }

    .receipt-section-title {
        font-size: 10px !important;
        margin-bottom: 6px !important;
    }

    .receipt-info-row {
        margin-bottom: 6px !important;
        font-size: 12px !important;
        padding: 2px 0 !important;
    }

    .receipt-item {
        padding: 8px !important;
        margin-bottom: 6px !important;
    }

    .receipt-item-name {
        font-size: 12px !important;
        margin-bottom: 3px !important;
    }

    .receipt-item-detail {
        font-size: 11px !important;
    }

    .receipt-divider {
        margin: 8px 0 !important;
    }

    .receipt-total-section {
        padding: 10px !important;
        margin: 10px 0 !important;
    }

    .receipt-total-row {
        margin-bottom: 4px !important;
        font-size: 12px !important;
    }

    .receipt-total-row.final {
        font-size: 13px !important;
        padding-top: 6px !important;
        margin-top: 6px !important;
    }

    page-break-inside: avoid;
}

/* Modal Dialog Override */
.modal-dialog.receipt-modal-dialog {
    max-width: 420px;
}

.modal-dialog.receipt-modal-dialog .modal-content {
    border: none;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
}

</style>
</head>
<body>

<div class="main-content">

    <!-- Welcome Banner -->
    <div class="welcome-banner">
        <div class="welcome-content">
            <h2>
                <i class="fas fa-hand-sparkles"></i>
                <span id="greeting">Welcome back</span>, <?= htmlspecialchars($customerFullName) ?>!
            </h2>
            <p>Ready for your next seaside escape? Manage your bookings and explore our beautiful rooms.</p>
            <a href="book_rooms.php?id=<?= $customer_id ?>" class="quick-book-btn">
                <i class="fas fa-calendar-plus"></i> Book Your Paradise
            </a>
        </div>
        <div class="notification-icon" onclick="toggleNotifications()">
            <i class="fas fa-bell"></i>
            <?php if ($notificationCount > 0): ?>
                <span class="notification-badge"><?= $notificationCount ?></span>
            <?php endif; ?>
        </div>
    </div>

    <!-- Notification Overlay (background dimmer) -->
<div id="notificationOverlay" class="notification-overlay" onclick="toggleNotifications()"></div>

<!-- Notification Panel -->
<div id="notificationPanel" class="notification-panel">
    <h3 class="notif-title">Notifications</h3>

    <?php if ($notificationCount > 0): ?>
        <?php foreach ($notifications as $notif): ?>
            <div class="notif-item">
                <p><?= htmlspecialchars($notif['message']) ?></p>
                <small><?= htmlspecialchars($notif['created_at']) ?></small>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p class="empty-notif">No new notifications</p>
    <?php endif; ?>
</div>


<!-- KPI Cards -->
<div class="row g-4 mt-4">
    <!-- TOTAL BOOKINGS -->
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <i class="fas fa-book stat-icon"></i>
            <div class="stat-number"><?= $bookingStats['total_bookings'] ?></div>
            <div class="stat-label">Total Bookings</div>
        </div>
    </div>

    <!-- COMPLETED BOOKINGS -->
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <i class="fas fa-check-double stat-icon"></i>
            <div class="stat-number"><?= $bookingStats['completed_bookings'] ?></div>
            <div class="stat-label">Completed Bookings</div>
        </div>
    </div>

    <!-- UPCOMING (Confirmed) BOOKINGS -->
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <i class="fas fa-calendar-check stat-icon"></i>
            <div class="stat-number"><?= $bookingStats['upcoming_bookings'] ?></div>
            <div class="stat-label">Upcoming Bookings</div>
        </div>
    </div>

    <!-- CANCELLED BOOKINGS -->
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <i class="fas fa-times-circle stat-icon"></i>
            <div class="stat-number"><?= $bookingStats['cancelled_bookings'] ?></div>
            <div class="stat-label">Cancelled Bookings</div>
        </div>
    </div>
</div>

<!-- =======================
     Top Analytics Charts
======================= -->
<div class="analytics-grid mt-4" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">

<div class="chart-card">
    <h3><i class="fas fa-chart-line"></i> Monthly Booking Trends</h3>

    <!-- Year filter dropdown -->
    <div style="margin-bottom:12px;">
        <label for="yearSelect" style="font-weight:600;">Select Year:</label>
        <select id="yearSelect" class="form-select" style="max-width:120px; display:inline-block; margin-left:8px;">
            <?php
            $currentYear = date('Y');
            for ($y = $currentYear; $y >= $currentYear-5; $y--) {
                $selected = ($y == $selectedYear) ? 'selected' : '';
                echo "<option value='$y' $selected>$y</option>";
            }
            ?>
        </select>
    </div>

    <canvas id="monthlyTrendsChart"></canvas>
</div>


<!-- Room Preferences -->
<div class="chart-card">
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <h3 style="margin: 0;">
            <i class="fas fa-door-open"></i> Room Preferences
        </h3>

        <!-- Month Picker -->
        <input type="month" id="monthFilter" style="
            padding: 4px 8px;
            font-size: 13px;
            border-radius: 6px;
            border: 1px solid #ccc;
            cursor: pointer;
        ">
    </div>

    <canvas id="roomPreferencesChart" style="margin-top: 15px;"></canvas>
</div>


</div>

<!-- =======================
     Bottom Row: Pie Charts & Right Column
======================= -->
<div class="dashboard-two-columns" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 2rem;">

    <!-- LEFT COLUMN: Pie Charts side by side -->
    <div class="left-column" style="display: flex; gap: 20px;">
        <!-- Booking Status Chart -->
        <div class="chart-card" style="flex: 1; display: flex; flex-direction: column; justify-content: space-between;">
            <h3><i class="fas fa-chart-pie"></i> Booking Status</h3>
            <canvas id="statusChart"></canvas>
        </div>

        <!-- Payment Overview Chart -->
        <div class="chart-card" style="flex: 1; display: flex; flex-direction: column; justify-content: space-between;">
            <h3><i class="fas fa-money-bill-wave"></i> Payment Overview</h3>
            <canvas id="paymentChart"></canvas>
        </div>
    </div>

    <!-- RIGHT COLUMN: Latest Bookings & Payment History stacked with same height as pie charts -->
    <div class="right-column" style="display: flex; flex-direction: column; gap: 20px;">

            <!-- Latest Bookings -->
            <div class="chart-card" style="flex: 1; display: flex; flex-direction: column; justify-content: space-between;">
                <h2 class="section-title">
                    <i class="fas fa-calendar-alt"></i> Latest Bookings
                </h2>
                <p>Check your recent bookings quickly.</p>
                <?php if (!empty($latestBookings)): ?>
                    <button class="btn btn-view-all" data-bs-toggle="modal" data-bs-target="#latestBookingsModal">
                        View All
                    </button>
                <?php else: ?>
                    <div style="text-align: center; padding: 2rem; flex: 1; display: flex; flex-direction: column; justify-content: center;">
                        <i class="fas fa-inbox" style="font-size: 4rem; color: #ddd; margin-bottom: 1.5rem;"></i>
                        <p style="color: #999; font-size: 1.1rem;">No bookings yet. Start your beach adventure today!</p>
                        <a href="book_rooms.php?id=<?= $customer_id ?>" class="quick-book-btn" style="margin-top: 1.5rem;">
                            <i class="fas fa-plus"></i> Make Your First Booking
                        </a>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Payment History -->
            <div class="chart-card" style="flex: 1; display: flex; flex-direction: column; justify-content: space-between;">
                <h2 class="section-title">
                    <i class="fas fa-history"></i> Payment History
                </h2>
                <p>Review your previous payments.</p>
                <?php if (!empty($paymentHistory)): ?>
                    <button class="btn btn-view-all" data-bs-toggle="modal" data-bs-target="#paymentHistoryModal">
                        View All
                    </button>
                <?php else: ?>
                    <div style="text-align: center; padding: 2rem; flex: 1; display: flex; flex-direction: column; justify-content: center;">
                        <i class="fas fa-inbox" style="font-size: 4rem; color: #ddd; margin-bottom: 1.5rem;"></i>
                        <p style="color: #999; font-size: 1.1rem;">No payment history yet.</p>
                    </div>
                <?php endif; ?>
            </div>

        </div>
    </div>






</div>

<!-- Bottom Navbar -->
<div class="nav-bar">
    <div class="nav-container">
        <a href="user_Home.php?id=<?= $customer_id ?>" class="nav-item active">
            <i class="fas fa-home"></i>
            Home
        </a>
        <a href="explore_rooms.php?id=<?= $customer_id ?>" class="nav-item">
            <i class="fas fa-tree"></i>
            Explore
        </a>
        <a href="book_rooms.php?id=<?= $customer_id ?>" class="nav-item">
            <i class="fas fa-book-open"></i>
            Book
        </a>
        <a href="customer_dashboard.php?id=<?= $customer_id ?>" class="nav-item">
            <i class="fas fa-user"></i>
            Profile
        </a>
    </div>
</div>




<!-- =======================
     LATEST BOOKINGS MODAL
======================== -->
<div class="modal fade" id="latestBookingsModal" tabindex="-1" aria-labelledby="latestBookingsModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-scrollable" style="max-width: 1400px;">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="latestBookingsModalLabel">
            <i class="fas fa-calendar-alt"></i> Latest Bookings
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <table class="table table-striped booking-table">
          <thead class="table-light">
            <tr>
              <th>Booking ID</th>
              <th>Check-in</th>
              <th>Check-out</th>
              <th>Guests</th>
              <th>Rooms</th>
              <th>Status</th>
              <th>Payment</th>
              <th>Total Amount</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($latestBookings as $booking): 
                $roomsArray = json_decode($booking['rooms'], true);
                $roomsDisplay = is_array($roomsArray) ? implode(', ', array_map(fn($r)=>$r['name'].' (x'.$r['qty'].')', $roomsArray)) : '';
            ?>
            <tr>
              <td>#<?= $booking['booking_id'] ?></td>
              <td><?= date('M d, Y', strtotime($booking['check_in'])) ?></td>
              <td><?= date('M d, Y', strtotime($booking['check_out'])) ?></td>
              <td><?= $booking['pax'] ?> Guests</td>
              <td><?= htmlspecialchars($roomsDisplay) ?></td>
              <td><span class="status-badge status-<?= strtolower($booking['status']) ?>"><?= htmlspecialchars($booking['status']) ?></span></td>
              <td><span class="status-badge payment-<?= strtolower($booking['payment_status']) ?>"><?= htmlspecialchars($booking['payment_status']) ?></span></td>
              <td style="color: var(--accent);">₱<?= number_format($booking['total_amount'],2) ?></td>
              <td>
                <div class="d-flex gap-2">
                  <button class="btn btn-view" onclick='viewBookingDetails(<?= json_encode($booking, JSON_HEX_APOS|JSON_HEX_QUOT) ?>)'>
                      <i class="fas fa-eye"></i> View
                  </button>
                  <button class="btn btn-receipt" onclick='showReceipt(<?= json_encode($booking, JSON_HEX_APOS|JSON_HEX_QUOT) ?>)'>
                      <i class="fas fa-receipt"></i> Receipt
                  </button>
                </div>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- =======================
     PAYMENT HISTORY MODAL
======================== -->
<div class="modal fade" id="paymentHistoryModal" tabindex="-1" aria-labelledby="paymentHistoryModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-scrollable" style="max-width: 1400px;">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="paymentHistoryModalLabel">
            <i class="fas fa-history"></i> Payment History
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <table class="table table-striped payment-table">
          <thead class="table-light">
            <tr>
              <th>Payment ID</th>
              <th>Booking ID</th>
              <th>Amount</th>
              <th>Method</th>
              <th>Status</th>
              <th>Date</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($paymentHistory as $payment): ?>
            <tr>
              <td>#<?= $payment['payment_id'] ?></td>
              <td>#<?= $payment['booking_id'] ?></td>
              <td style="color: var(--accent);">₱<?= number_format($payment['amount'],2) ?></td>
              <td><?= htmlspecialchars($payment['payment_method']) ?></td>
              <td><span class="status-badge payment-<?= strtolower($payment['payment_status']) ?>"><?= htmlspecialchars($payment['payment_status']) ?></span></td>
              <td><?= date('M d, Y', strtotime($payment['payment_date'])) ?></td>
              <td>
                <div class="d-flex gap-2">
                  <button class="btn btn-receipt" onclick='showPaymentReceipt(<?= json_encode($payment, JSON_HEX_APOS|JSON_HEX_QUOT) ?>)'>
                      <i class="fas fa-receipt"></i> Receipt
                  </button>
                </div>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- =======================
     RECEIPT MODAL
======================== -->
<div class="modal fade" id="receiptModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl-centered modal-dialog-scrollable" style="max-width: 1200px;">
    <div class="modal-content p-4" id="receiptContent" style="border-radius: 12px; background: #fff;"></div>
  </div>
</div>

<!-- =======================
     VIEW DETAILS MODAL
======================== -->
<div class="modal fade" id="detailsModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-scrollable" style="max-width: 1200px;">
    <div class="modal-content p-4" id="detailsContent" style="border-radius: 12px; background: #fff;"></div>
  </div>
</div>



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
window.onload = function() {
    // Greeting
    const hour = new Date().getHours();
    const greeting = hour < 12 ? 'Good morning' : hour < 18 ? 'Good afternoon' : 'Good evening';
    document.getElementById('greeting').textContent = greeting;

    initCharts();
}

function initCharts() {
    // ----------------- Helpers -----------------
    function createGradient(ctx, color1, color2) {
        const gradient = ctx.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, color1);
        gradient.addColorStop(1, color2);
        return gradient;
    }

    const chartOptions = {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: {
                display: true,
                position: 'bottom',
                labels: {
                    padding: 20,
                    font: { size: 13, family: 'Poppins', weight: '500' },
                    usePointStyle: true,
                    pointStyle: 'circle',
                    boxWidth: 10,
                    boxHeight: 10
                }
            },
            tooltip: {
                backgroundColor: 'rgba(0, 0, 0, 0.8)',
                padding: 12,
                titleFont: { size: 14, weight: '600' },
                bodyFont: { size: 13 },
                borderColor: 'rgba(255, 255, 255, 0.1)',
                borderWidth: 1,
                cornerRadius: 8,
                displayColors: true,
                boxPadding: 6
            }
        }
    };

    // ----------------- Filters -----------------
    const monthInput = document.getElementById('monthFilter');
    if (monthInput) {
        monthInput.addEventListener('change', function() {
            const month = this.value; // YYYY-MM
            const url = new URL(window.location.href);
            url.searchParams.set("month", month);
            window.location.href = url.toString();
        });
    }

    const yearSelect = document.getElementById('yearSelect');
    if (yearSelect) {
        yearSelect.addEventListener('change', function() {
            const year = this.value;
            const url = new URL(window.location.href);
            url.searchParams.set('year', year);
            window.location.href = url.toString();
        });
    }

    // ----------------- Monthly Booking Trends (Line) -----------------
    const monthlyData = <?= json_encode($monthlyTrends ?? []) ?>;
    if (monthlyData.length > 0) {
        const ctx = document.getElementById('monthlyTrendsChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: monthlyData.map(d => new Date(d.month + '-01')
                    .toLocaleDateString('en-US', { month: 'short', year: 'numeric' })),
                datasets: [{
                    label: 'Bookings',
                    data: monthlyData.map(d => d.booking_count),
                    borderColor: '#e68524',
                    backgroundColor: createGradient(ctx, 'rgba(230, 133, 36, 0.3)', 'rgba(230, 133, 36, 0.05)'),
                    tension: 0.4,
                    fill: true,
                    borderWidth: 3,
                    pointBackgroundColor: '#e68524',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 3,
                    pointRadius: 6,
                    pointHoverRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: chartOptions.plugins.tooltip
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { font: { size: 12, family: 'Poppins' }, color: '#666', stepSize: 1 },
                        grid: { color: 'rgba(0,0,0,0.05)', drawBorder: false }
                    },
                    x: {
                        ticks: { font: { size: 12, family: 'Poppins' }, color: '#666' },
                        grid: { display: false }
                    }
                }
            }
        });
    }
// ----------------- Room Preferences (Bar) -----------------
const roomData = <?= json_encode($roomPreferences ?? []) ?>;
if (roomData.length > 0) {
    const ctx = document.getElementById('roomPreferencesChart').getContext('2d');
    
    // Lighter solid colors (no green, no purple)
    const colors = ['#8b5e3c', '#b07f5a', '#f1a663', '#f7c18a', '#e07b39']; // lighter brown/orange/red tones

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: roomData.slice(0,5).map(d => d.name),
            datasets: [{
                data: roomData.slice(0,5).map(d => d.count),
                backgroundColor: colors, // solid lighter colors
                borderRadius: 12,
                barThickness: 55
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: { display: false },
                tooltip: chartOptions.plugins.tooltip
            },
            scales: {
                y: { 
                    beginAtZero: true, 
                    ticks: { font: { size: 12, family: 'Poppins' }, color: '#666' }, 
                    grid: { color: 'rgba(0,0,0,0.05)' } 
                },
                x: { 
                    ticks: { font: { size: 12, family: 'Poppins' }, color: '#666' }, 
                    grid: { display: false } 
                }
            }
        }
    });
}


    // ----------------- Booking Status (Doughnut) -----------------
    const statusCtx = document.getElementById('statusChart').getContext('2d');
    new Chart(statusCtx, {
        type: 'doughnut',
        data: {
            labels: ['Completed', 'Pending', 'Cancelled'],
            datasets: [{
                data: [
                    <?= $bookingStats['completed_bookings'] ?? 0 ?>,
                    <?= $bookingStats['pending_bookings'] ?? 0 ?>,
                    <?= $bookingStats['cancelled_bookings'] ?? 0 ?>
                ],
                backgroundColor: [
                    'rgba(230, 133, 36, 0.8)',
                    'rgba(244, 162, 97, 0.8)',
                    'rgba(231, 76, 60, 0.8)'
                ],
                hoverBackgroundColor: [
                    'rgba(230, 133, 36, 1)',
                    'rgba(244, 162, 97, 1)',
                    'rgba(231, 76, 60, 1)'
                ],
                borderWidth: 4,
                borderColor: '#fff',
                hoverOffset: 20
            }]
        },
        options: {
            ...chartOptions,
            cutout: '65%',
            plugins: { ...chartOptions.plugins, legend: { ...chartOptions.plugins.legend, position: 'bottom' } }
        }
    });

    // ----------------- Payment Overview (Doughnut) -----------------
    const paymentCtx = document.getElementById('paymentChart').getContext('2d');
    new Chart(paymentCtx, {
        type: 'doughnut',
        data: {
            labels: ['Paid', 'Pending'],
            datasets: [{
                data: [
                    <?= $bookingStats['total_paid'] ?? 0 ?>,
                    <?= $bookingStats['total_pending'] ?? 0 ?>
                ],
                backgroundColor: [
                    'rgba(230, 133, 36, 0.8)',
                    'rgba(244, 162, 97, 0.8)'
                ],
                hoverBackgroundColor: [
                    'rgba(230, 133, 36, 1)',
                    'rgba(244, 162, 97, 1)'
                ],
                borderWidth: 4,
                borderColor: '#fff',
                hoverOffset: 20
            }]
        },
        options: {
            ...chartOptions,
            cutout: '65%',
            plugins: { ...chartOptions.plugins, legend: { ...chartOptions.plugins.legend, position: 'bottom' } }
        }
    });
}



function toggleNotifications() {
    const overlay = document.getElementById('notificationOverlay');
    const panel = document.getElementById('notificationPanel');

    const isVisible = panel.style.display === 'flex';

    panel.style.display = isVisible ? 'none' : 'flex';
    overlay.style.display = isVisible ? 'none' : 'block';
}



function viewBookingDetails(booking) {
    const rooms = JSON.parse(booking.rooms || '[]');
    let roomsHtml = rooms.map(room => `
        <div class="room-item d-flex justify-content-between align-items-center p-3 mb-2" style="background: rgba(230,133,36,0.05); border-radius:12px;">
            <div>
                <strong>${room.name}</strong>
                <div style="color: var(--text-muted); font-size:0.9rem;">Quantity: ${room.qty}</div>
            </div>
            <strong style="color: var(--accent);">₱${parseFloat(room.price).toLocaleString()}</strong>
        </div>
    `).join('');

    document.getElementById('detailsContent').innerHTML = `
        <div class="modal-header">
            <h3><i class="fas fa-info-circle"></i> Booking Details</h3>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="booking-meta-grid d-grid gap-3" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); margin-bottom: 1.5rem;">
            <div class="meta-item p-3" style="background: rgba(230,133,36,0.05); border-radius:12px;">
                <small>Check-in</small>
                <div>${new Date(booking.check_in).toLocaleDateString('en-US', { month:'long', day:'numeric', year:'numeric' })}</div>
            </div>
            <div class="meta-item p-3" style="background: rgba(230,133,36,0.05); border-radius:12px;">
                <small>Check-out</small>
                <div>${new Date(booking.check_out).toLocaleDateString('en-US', { month:'long', day:'numeric', year:'numeric' })}</div>
            </div>
            <div class="meta-item p-3" style="background: rgba(230,133,36,0.05); border-radius:12px;">
                <small>Guests</small>
                <div><i class="fas fa-users"></i> ${booking.pax} persons</div>
            </div>
            <div class="meta-item p-3" style="background: rgba(230,133,36,0.05); border-radius:12px;">
                <small>Booked on</small>
                <div>${new Date(booking.booking_date).toLocaleDateString()}</div>
            </div>
        </div>

        <h4>Room Details:</h4>
        ${roomsHtml}

        ${booking.special_requests ? `<div class="special-requests p-3 mt-3" style="background: rgba(52,152,219,0.1); border-radius:12px; border-left: 4px solid #3498db;">
            <h5 style="color:#3498db;"><i class="fas fa-comment-dots"></i> Special Requests</h5>
            <p style="color: var(--text-muted); margin:0;">${booking.special_requests}</p>
        </div>` : ''}

        <div class="status-summary d-flex justify-content-between mt-4 p-3" style="background: rgba(230,133,36,0.1); border-radius:12px;">
            <div><small>Booking Status</small><div><span class="status-badge status-${booking.status.toLowerCase()}">${booking.status}</span></div></div>
            <div><small>Payment Status</small><div><span class="status-badge payment-${booking.payment_status.toLowerCase()}">${booking.payment_status}</span></div></div>
        </div>

        <div class="receipt-total mt-3" style="font-weight:600; font-size:1.2rem;">Total: ₱${parseFloat(booking.total_amount).toLocaleString('en-US',{minimumFractionDigits:2})}</div>
    `;

    // Bootstrap modal
    const modal = new bootstrap.Modal(document.getElementById('detailsModal'));
    modal.show();
}



function showReceipt(booking) {
    const rooms = JSON.parse(booking.rooms || '[]');
    let roomsHtml = rooms.map(room => `
        <div class="receipt-item">
            <div class="receipt-item-name">${room.name}</div>
            <div class="receipt-item-detail">
                <span class="receipt-item-detail-label">Qty: ${room.qty}</span>
                <span class="receipt-item-detail-value">₱${parseFloat(room.price).toLocaleString()}</span>
            </div>
        </div>
    `).join('');

    document.getElementById('receiptContent').innerHTML = `
        <div class="receipt-header">
            <h3 class="receipt-title">
                <i class="fas fa-receipt"></i> Booking Receipt
            </h3>
        </div>

        <div class="receipt-body">
            <!-- Booking Info -->
            <div class="receipt-section">
                <div class="receipt-section-title">Booking Information</div>
                <div class="receipt-info-row">
                    <span class="receipt-info-label">Booking #</span>
                    <span class="receipt-info-value">${booking.booking_id}</span>
                </div>
                <div class="receipt-info-row">
                    <span class="receipt-info-label">Guest</span>
                    <span class="receipt-info-value"><?= htmlspecialchars($customerFullName) ?></span>
                </div>
                <div class="receipt-info-row">
                    <span class="receipt-info-label">Check-in</span>
                    <span class="receipt-info-value">${new Date(booking.check_in).toLocaleDateString('en-US', {month: 'short', day: 'numeric', year: 'numeric'})}</span>
                </div>
                <div class="receipt-info-row">
                    <span class="receipt-info-label">Check-out</span>
                    <span class="receipt-info-value">${new Date(booking.check_out).toLocaleDateString('en-US', {month: 'short', day: 'numeric', year: 'numeric'})}</span>
                </div>
                <div class="receipt-info-row">
                    <span class="receipt-info-label">Guests</span>
                    <span class="receipt-info-value">${booking.pax} person${booking.pax > 1 ? 's' : ''}</span>
                </div>
            </div>

            <div class="receipt-divider"></div>

            <!-- Status Info -->
            <div class="receipt-section">
                <div class="receipt-section-title">Status</div>
                <div class="receipt-info-row">
                    <span class="receipt-info-label">Booking</span>
                    <span class="status-badge status-${booking.status.toLowerCase()}">${booking.status}</span>
                </div>
                <div class="receipt-info-row">
                    <span class="receipt-info-label">Payment</span>
                    <span class="payment-badge payment-${booking.payment_status.toLowerCase()}">${booking.payment_status}</span>
                </div>
                ${booking.payment_method ? `<div class="receipt-info-row">
                    <span class="receipt-info-label">Method</span>
                    <span class="receipt-info-value">${booking.payment_method}</span>
                </div>` : ''}
            </div>

            <div class="receipt-divider"></div>

            <!-- Room Details -->
            <div class="receipt-section">
                <div class="receipt-section-title">Room Details</div>
                ${roomsHtml}
            </div>

            <!-- Total -->
            <div class="receipt-total-section">
                <div class="receipt-total-row">
                    <span class="receipt-total-label">Subtotal</span>
                    <span class="receipt-total-value">₱${parseFloat(booking.total_amount).toLocaleString('en-US',{minimumFractionDigits:2})}</span>
                </div>
                <div class="receipt-total-row final">
                    <span class="receipt-total-label">Total Amount</span>
                    <span class="receipt-total-value">₱${parseFloat(booking.total_amount).toLocaleString('en-US',{minimumFractionDigits:2})}</span>
                </div>
            </div>
        </div>

        <div class="receipt-actions">
            <button class="receipt-btn receipt-btn-secondary" onclick="window.print()">
                <i class="fas fa-print"></i> Print
            </button>
        </div>
    `;

    // Show the modal using Bootstrap API
    const modal = new bootstrap.Modal(document.getElementById('receiptModal'));
    modal.show();
}
function showPaymentReceipt(payment) {
    document.getElementById('receiptContent').innerHTML = `
        <style>
            #receiptContent {
                font-family: 'Arial', sans-serif;
                max-width: 500px;
                margin: auto;
                background: #fff;
                padding: 2rem;
                border-radius: 16px;
                box-shadow: 0 8px 30px rgba(0,0,0,0.3);
            }
            #receiptContent h3 {
                color: #e67e22;
                font-weight: 700;
                margin-bottom: 0.5rem;
                text-align:center;
            }
            .status-badge {
                padding:0.2rem 0.6rem;
                border-radius:4px;
                color:#fff;
                font-size:0.85rem;
            }
            .payment-paid { background:#27ae60; }
            .payment-pending { background:#f39c12; }
            .receipt-total {
                font-weight:700;
                font-size:1.25rem;
                text-align:right;
                margin-top:1rem;
                color:#e67e22;
            }
            .btn-modal {
                background:#e67e22;
                color:#fff;
                border:none;
                padding:0.5rem 1.5rem;
                border-radius:12px;
                font-weight:600;
                cursor:pointer;
                margin:0 0.3rem;
            }
            .btn-modal:hover { background:#d35400; }
            .receipt-footer {
                display:flex;
                justify-content:center;
                gap:0.5rem;
                margin-top:1.5rem;
                border-top:1px solid #ddd;
                padding-top:1rem;
                border-radius:0 0 12px 12px;
            }
        </style>

        <div>
            <div class="modal-header border-bottom-0" style="justify-content:center; text-align:center; padding-bottom:0;">
                <h3><i class="fas fa-receipt"></i> Payment Receipt</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div style="text-align:center; margin-bottom:1rem;">
                <h2 style="margin:0; font-size:1.5rem;">DAMPA Resort</h2>
                <small>Seaside Road, Beach City</small>
            </div>

            <div class="receipt-meta" style="margin-bottom:1rem; border-top:1px solid #ddd; border-bottom:1px solid #ddd; padding:0.5rem 0;">
                <div><strong>Payment #:</strong> ${payment.payment_id}</div>
                <div><strong>Booking #:</strong> ${payment.booking_id}</div>
                <div><strong>Customer:</strong> <?= htmlspecialchars($customerFullName) ?></div>
                <div><strong>Amount:</strong> ₱${parseFloat(payment.amount).toLocaleString('en-US',{minimumFractionDigits:2})}</div>
                <div><strong>Method:</strong> ${payment.payment_method}</div>
                <div><strong>Status:</strong> <span class="status-badge payment-${payment.payment_status.toLowerCase()}">${payment.payment_status}</span></div>
                <div><strong>Date:</strong> ${new Date(payment.payment_date).toLocaleDateString()}</div>
            </div>

            <div class="receipt-total">
                Total Paid: ₱${parseFloat(payment.amount).toLocaleString('en-US',{minimumFractionDigits:2})}
            </div>

            <div class="receipt-footer">
                <button type="button" class="btn-modal" onclick="printReceipt()"><i class="fas fa-print"></i> Print</button>
            </div>
        </div>
    `;

    const modal = new bootstrap.Modal(document.getElementById('receiptModal'));
    modal.show();
}

// Print function
function printReceipt() {
    const printContents = document.getElementById('receiptContent').innerHTML;
    const originalContents = document.body.innerHTML;
    document.body.innerHTML = printContents;
    window.print();
    document.body.innerHTML = originalContents;
    location.reload(); // reload to restore JS and modal functionality
}


</script>

</body>
</html>