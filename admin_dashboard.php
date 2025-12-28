<?php
// ==============================
// SESSION & AUTHENTICATION
// ==============================
session_start();
 require_once  'db_connect.php';

// Prevent caching of admin pages
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Cache-Control: post-check=0, pre-check=0', false);
header('Pragma: no-cache');

if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
  header('Location: landing_page.php');
  exit;
}

// ==============================
// DATABASE CONNECTION
// ==============================


$admin_id = $_SESSION['admin_id'] ?? null;
if (!$admin_id)
  header('Location: landing_page.php');

// ==============================
// FETCH ADMIN INFO
// ==============================
$stmt = $conn->prepare('SELECT * FROM admin WHERE admin_id = ?');
$stmt->bind_param('i', $admin_id);
$stmt->execute();
$admin = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$admin)
  die('Admin not found.');

// ==============================
// HANDLE PROFILE UPDATE
// ==============================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
  $fname = trim($_POST['first_name'] ?? $admin['first_name']);
  $mname = trim($_POST['middle_name'] ?? $admin['middle_name']);
  $lname = trim($_POST['last_name'] ?? $admin['last_name']);
  $contact = trim($_POST['contact_number'] ?? $admin['contact_number']);
  $email = trim($_POST['email'] ?? $admin['email']);
  $age = isset($_POST['age']) ? (int) $_POST['age'] : (int) $admin['age'];
  $gender = trim($_POST['gender'] ?? $admin['gender']);
  $dob = trim($_POST['dob'] ?? $admin['dob']);

  // Profile photo upload
  $fileName = $admin['profile_photo_path'] ?? null;
  if (isset($_FILES['profile_photo']) && $_FILES['profile_photo']['error'] === 0) {
    $fileTmp = $_FILES['profile_photo']['tmp_name'];
    $ext = pathinfo($_FILES['profile_photo']['name'], PATHINFO_EXTENSION);
    $allowed = ['jpg', 'jpeg', 'png', 'gif'];
    if (in_array(strtolower($ext), $allowed)) {
      $fileName = 'uploads/admins/' . uniqid('admin_') . '.' . $ext;
      if (!is_dir('uploads/admins'))
        mkdir('uploads/admins', 0755, true);
      move_uploaded_file($fileTmp, $fileName);
    }
  }

  $stmt = $conn->prepare(
    'UPDATE admin SET first_name=?, middle_name=?, last_name=?, contact_number=?, email=?, age=?, gender=?, dob=?, profile_photo_path=? WHERE admin_id=?'
  );
  $stmt->bind_param('sssisssssi', $fname, $mname, $lname, $contact, $email, $age, $gender, $dob, $fileName, $admin_id);
  $stmt->execute();
  $stmt->close();

  // Refresh admin data
  $stmt = $conn->prepare('SELECT * FROM admin WHERE admin_id=?');
  $stmt->bind_param('i', $admin_id);
  $stmt->execute();
  $admin = $stmt->get_result()->fetch_assoc();
  $stmt->close();
}

// ==============================
// HANDLE PASSWORD CHANGE
// ==============================
$pwd_message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
  $current_password = $_POST['current_password'] ?? '';
  $new_password = $_POST['new_password'] ?? '';

  $pwd_stmt = $conn->prepare('SELECT password FROM admin WHERE admin_id=?');
  $pwd_stmt->bind_param('i', $admin_id);
  $pwd_stmt->execute();
  $pwd_result = $pwd_stmt->get_result()->fetch_assoc();
  $pwd_stmt->close();

  if ($pwd_result && password_verify($current_password, $pwd_result['password'])) {
    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
    $update_pwd = $conn->prepare('UPDATE admin SET password=? WHERE admin_id=?');
    $update_pwd->bind_param('si', $hashed_password, $admin_id);
    $update_pwd->execute();
    $update_pwd->close();
    $pwd_message = 'Password updated successfully!';
  } else
    $pwd_message = 'Current password is incorrect.';
}

// ==============================
// REVENUE FILTERING
// ==============================
$revenue_filter = $_GET['revenue_filter'] ?? 'weekly';  // daily, weekly, monthly, yearly
$start_date = $_GET['start_date'] ?? null;
$end_date = $_GET['end_date'] ?? null;

// Set date range based on filter
$date_condition = '';
$chart_title = 'Revenue Trend';
switch ($revenue_filter) {
  case 'daily':
    $date_condition = ' AND booking_date >= CURDATE() ';
    $chart_title = "Today's Revenue";
    break;
  case 'weekly':
    $date_condition = ' AND booking_date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY) ';
    $chart_title = 'Revenue Trend (Last 7 Days)';
    break;
  case 'monthly':
    $date_condition = ' AND booking_date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY) ';
    $chart_title = 'Revenue Trend (Last 30 Days)';
    break;
  case 'yearly':
    $date_condition = ' AND YEAR(booking_date) = YEAR(CURDATE()) ';
    $chart_title = 'Revenue Trend (This Year)';
    break;
  case 'custom':
    if ($start_date && $end_date) {
      $date_condition = " AND booking_date BETWEEN '$start_date' AND '$end_date' ";
      $chart_title = 'Revenue Trend (Custom Range)';
    }
    break;
}

// ==============================
// DASHBOARD STATS
// ==============================
$total_customers = $conn->query('SELECT COUNT(*) AS total_customers FROM customer')->fetch_assoc()['total_customers'] ?? 0;
$total_bookings = $conn->query('SELECT COUNT(*) AS total_bookings FROM bookings')->fetch_assoc()['total_bookings'] ?? 0;
$pending_bookings = $conn->query("SELECT COUNT(*) AS pending_bookings FROM bookings WHERE status='Pending'")->fetch_assoc()['pending_bookings'] ?? 0;
$total_rooms = $conn->query('SELECT COUNT(*) AS total_rooms FROM rooms')->fetch_assoc()['total_rooms'] ?? 0;
$available_rooms = $conn->query("SELECT COUNT(*) AS available_rooms FROM rooms WHERE status='Available'")->fetch_assoc()['available_rooms'] ?? 0;

// Ratings stats
$total_ratings = $conn->query('SELECT COUNT(*) AS total_ratings FROM ratings')->fetch_assoc()['total_ratings'] ?? 0;
$avg_rating = $conn->query('SELECT AVG(rating) AS avg_rating FROM ratings')->fetch_assoc()['avg_rating'] ?? 0;
$avg_rating = round($avg_rating, 1);

// Revenue stats
$total_revenue = $conn->query("SELECT SUM(total_amount) AS total_revenue FROM bookings WHERE status='Completed'")->fetch_assoc()['total_revenue'] ?? 0;
$monthly_revenue = $conn->query("SELECT SUM(total_amount) AS monthly_revenue FROM bookings WHERE status='Completed' AND MONTH(booking_date) = MONTH(CURDATE()) AND YEAR(booking_date) = YEAR(CURDATE())")->fetch_assoc()['monthly_revenue'] ?? 0;

// Recent bookings
$recent_bookings = $conn->query('SELECT booking_id, guest_name, check_in, check_out, status, rooms 
                                FROM bookings 
                                ORDER BY booking_date DESC LIMIT 5');

// Recent ratings
$recent_ratings = $conn->query('SELECT r.rating_id, r.rating, r.review_text, r.review_date, 
                                       c.first_name, c.last_name, b.booking_id
                                FROM ratings r
                                JOIN customer c ON r.customer_id = c.customer_id
                                JOIN bookings b ON r.booking_id = b.booking_id
                                ORDER BY r.review_date DESC LIMIT 5');

// Audit logs
$audit_logs = $conn->query('SELECT * FROM audit_logs ORDER BY created_at DESC LIMIT 10');

function parse_user_agent($user_agent)
{
  if (empty($user_agent) || $user_agent === 'Unknown') {
    return 'Unknown Device';
  }

  // Simple parsing for common browsers
  if (strpos($user_agent, 'Chrome') !== false)
    return 'Chrome';
  if (strpos($user_agent, 'Firefox') !== false)
    return 'Firefox';
  if (strpos($user_agent, 'Safari') !== false && strpos($user_agent, 'Chrome') === false)
    return 'Safari';
  if (strpos($user_agent, 'Edge') !== false)
    return 'Edge';
  if (strpos($user_agent, 'Opera') !== false)
    return 'Opera';

  // Check for mobile devices
  if (strpos($user_agent, 'Mobile') !== false || strpos($user_agent, 'Android') !== false) {
    return 'Mobile Device';
  }

  return 'Desktop';
}

// ==============================
// REVENUE & ROOM STATS
// ==============================
$revenue_per_day = [];
$sql = "SELECT DATE(check_in) AS day, SUM(total_amount) AS total
        FROM bookings
        WHERE status='Completed' $date_condition
        GROUP BY day
        ORDER BY day ASC";

$result = $conn->query($sql);
while ($row = $result->fetch_assoc())
  $revenue_per_day[$row['day']] = (float) $row['total'];

// Most booked rooms
$room_stats = [];
$bookings = $conn->query("SELECT rooms FROM bookings WHERE status='Completed'");
while ($row = $bookings->fetch_assoc()) {
  $rooms = json_decode($row['rooms'], true);
  if (is_array($rooms))
    foreach ($rooms as $r) {
      $room_name = $r['name'] ?? null;
      if ($room_name)
        $room_stats[$room_name] = ($room_stats[$room_name] ?? 0) + 1;
    }
}
arsort($room_stats);
$room_stats = array_slice($room_stats, 0, 5, true);

// Rating distribution
$rating_distribution = [];
for ($i = 1; $i <= 5; $i++) {
  $count = $conn->query("SELECT COUNT(*) as count FROM ratings WHERE rating = $i")->fetch_assoc()['count'];
  $rating_distribution[$i] = $count;
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin Dashboard | Dampa Resort</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>:root {
  --brown-dark: #3d1202;
  --brown-medium: #6e3821;
  --brown-light: #e7d7c7;
  --card-background: #f8f4ef;
  --icon-color: #e68524;
  --font: "Poppins", sans-serif;
}

* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

body {
  background-color: var(--brown-light);
  font-family: var(--font);
  min-height: 100vh;
  overflow-x: hidden; /* Prevent horizontal scroll */
}

.hidden {
  display: none !important;
}

/* Sidebar */
.sidebar {
  width: 260px;
  background: linear-gradient(
    180deg,
    var(--brown-dark) 0%,
    var(--brown-medium) 100%
  );
  min-height: 100vh;
  color: white;
  position: fixed;
  box-shadow: 4px 0 15px rgba(0, 0, 0, 0.2);
  z-index: 1000;
  transition: all 0.3s ease;
}

.sidebar-logo {
  text-align: center;
  padding: 25px 15px;
  border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.sidebar-logo img {
  width: 80px;
  height: 80px;
  object-fit: contain;
  margin-bottom: 10px;
  filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.3));
}

.sidebar-logo h4 {
  font-size: 1.3rem;
  font-weight: 600;
  margin: 0;
  color: var(--icon-color);
}

.sidebar .nav-link {
  color: rgba(255, 255, 255, 0.85);
  padding: 12px 20px;
  margin: 8px 15px;
  border-radius: 8px;
  transition: all 0.3s ease;
  display: flex;
  align-items: center;
  gap: 12px;
  font-weight: 500;
  text-decoration: none;
}

.sidebar .nav-link i {
  width: 20px;
  text-align: center;
  color: var(--icon-color);
}

.sidebar .nav-link:hover {
  background: rgba(230, 133, 36, 0.2);
  color: white;
  transform: translateX(5px);
}

.sidebar .nav-link.active {
  background: var(--icon-color);
  color: white;
}

.sidebar-footer {
  position: absolute;
  bottom: 20px;
  left: 0;
  right: 0;
  padding: 0 15px;
  text-align: center;
}

.admin-info {
  background: rgba(255, 255, 255, 0.1);
  padding: 15px;
  border-radius: 10px;
  margin-bottom: 15px;
}

.admin-info small {
  display: block;
  color: rgba(255, 255, 255, 0.7);
  font-size: 0.85rem;
}

.btn-logout {
  background: rgba(255, 255, 255, 0.2);
  color: white;
  border: 2px solid white;
  width: 100%;
  padding: 10px;
  border-radius: 8px;
  font-weight: 500;
  transition: all 0.3s ease;
  text-decoration: none;
  display: block;
}

.btn-logout:hover {
  background: white;
  color: var(--brown-dark);
}

/* Main Content */
.main-content {
  margin-left: 260px;
  padding: 30px;
  min-height: 100vh;
  transition: all 0.3s ease;
  width: calc(100% - 260px);
}

.page-header {
  margin-bottom: 30px;
  animation: fadeInDown 0.5s ease;
}

.page-header h2 {
  color: var(--brown-dark);
  font-weight: 700;
  font-size: 2rem;
  margin-bottom: 5px;
}

.page-header p {
  color: var(--brown-medium);
  font-size: 0.95rem;
}

/* Stats Cards */
.stats-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 20px;
  margin-bottom: 30px;
}

.stats-card {
  background: var(--card-background);
  border-radius: 15px;
  padding: 25px;
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
  transition: all 0.3s ease;
  border: none;
  animation: fadeInUp 0.5s ease;
  animation-fill-mode: both;
  text-align: center;
}

.stats-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
}

.stats-icon {
  width: 60px;
  height: 60px;
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.8rem;
  margin: 0 auto 15px;
  background: linear-gradient(135deg, var(--icon-color) 0%, #d67520 100%);
  color: white;
}

.stats-card h6 {
  font-size: 0.9rem;
  color: var(--brown-medium);
  font-weight: 500;
  margin-bottom: 8px;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.stats-card h3 {
  font-size: 2.2rem;
  color: var(--brown-dark);
  font-weight: 700;
  margin: 0;
}

/* Chart Cards */
.chart-card {
  background: var(--card-background);
  border-radius: 15px;
  padding: 25px;
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
  margin-bottom: 25px;
  animation: fadeInUp 0.5s ease;
  animation-fill-mode: both;
  height: 400px;
  display: flex;
  flex-direction: column;
}

.chart-card h5 {
  color: var(--brown-dark);
  font-weight: 600;
  margin-bottom: 20px;
  display: flex;
  align-items: center;
  gap: 10px;
  flex-shrink: 0;
}

.chart-card h5 i {
  color: var(--icon-color);
}

.chart-container-wrapper {
  flex: 1;
  position: relative;
  min-height: 0;
}

/* Filter Section */
.filter-section {
  background: var(--card-background);
  border-radius: 15px;
  padding: 20px;
  margin-bottom: 25px;
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

/* Table Containers */
.table-container {
  background: var(--card-background);
  border-radius: 15px;
  padding: 25px;
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
  margin-bottom: 25px;
  overflow: hidden;
}

.section-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 20px;
  flex-wrap: wrap;
  gap: 15px;
}

.section-header h4 {
  color: var(--brown-dark);
  font-weight: 600;
  display: flex;
  align-items: center;
  gap: 10px;
  margin: 0;
}

/* Tables */
.table-responsive {
  border-radius: 10px;
  overflow: hidden;
  width: 100%;
}

.custom-table {
  margin: 0;
  width: 100%;
  min-width: 600px; /* Ensure table doesn't get too narrow */
}

.custom-table thead {
  background: var(--brown-medium);
  color: white;
}

.custom-table thead th {
  font-weight: 600;
  padding: 15px;
  border: none;
  text-transform: uppercase;
  font-size: 0.85rem;
  letter-spacing: 0.5px;
  white-space: nowrap;
}

.custom-table tbody td {
  padding: 12px 15px;
  vertical-align: middle;
  border-bottom: 1px solid var(--brown-light);
  white-space: nowrap;
}

.custom-table tbody tr {
  transition: all 0.3s ease;
}

.custom-table tbody tr:hover {
  background: rgba(230, 133, 36, 0.05);
}

/* Badges */
.badge {
  padding: 6px 12px;
  border-radius: 20px;
  font-weight: 500;
  font-size: 0.8rem;
  white-space: nowrap;
}

.star-rating {
  color: var(--icon-color);
}

/* Buttons */
.btn-admin {
  background: var(--icon-color);
  color: white;
  border: none;
  padding: 12px 30px;
  border-radius: 10px;
  font-weight: 600;
  transition: all 0.3s ease;
  display: inline-flex;
  align-items: center;
  gap: 10px;
  text-decoration: none;
  white-space: nowrap;
}

.btn-admin:hover {
  background: #d67520;
  transform: translateY(-2px);
  box-shadow: 0 5px 15px rgba(230, 133, 36, 0.3);
  color: white;
}

.btn-primary {
  background: var(--brown-medium);
  border: none;
  padding: 8px 20px;
  border-radius: 8px;
  font-weight: 500;
  white-space: nowrap;
}

.btn-primary:hover {
  background: var(--brown-dark);
}

/* Modal */
.modal-content {
  border-radius: 15px;
  border: none;
}

.modal-header {
  background: var(--brown-medium);
  color: white;
  border-radius: 15px 15px 0 0;
}

.modal-header .btn-close {
  filter: brightness(0) invert(1);
}

/* Animations */
@keyframes fadeInDown {
  from {
    opacity: 0;
    transform: translateY(-20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

@keyframes fadeInUp {
  from {
    opacity: 0;
    transform: translateY(20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}
/* Mobile Menu Toggle */
.mobile-menu-toggle {
  display: none;
  position: fixed;
  top: 20px;
  left: 20px;
  z-index: 1001;
  background: var(--icon-color);
  border: 2px solid var(--icon-color);
  border-radius: 8px;
  width: 45px;
  height: 45px;
  color: white;
  font-size: 1.2rem;
  cursor: pointer;
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
  transition: all 0.3s ease;
}

/* Transparent/inactive state */
.mobile-menu-toggle.inactive {
  background: rgba(230, 133, 36, 0.1);
  border-color: var(--icon-color);
  color: var(--icon-color);
}

.mobile-menu-toggle:hover {
  transform: scale(1.05);
  box-shadow: 0 6px 20px rgba(230, 133, 36, 0.3);
}

.mobile-menu-toggle.inactive:hover {
  background: rgba(230, 133, 36, 0.2);
}

/* ==================== */
/* RESPONSIVE DESIGN */
/* ==================== */

/* Large Desktop */
@media (max-width: 1440px) {
  .main-content {
    padding: 25px;
  }

  .stats-grid {
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 15px;
  }
}

/* Tablet and Small Desktop */
@media (max-width: 1024px) {
  .sidebar {
    width: 220px;
  }

  .main-content {
    margin-left: 220px;
    width: calc(100% - 220px);
    padding: 20px;
  }

  .stats-grid {
    grid-template-columns: repeat(3, 1fr);
  }

  .chart-card {
    height: 350px;
  }
}

/* Tablet */
@media (max-width: 768px) {
  .mobile-menu-toggle {
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .sidebar {
    transform: translateX(-100%);
    width: 280px;
  }

  .sidebar.active {
    transform: translateX(0);
  }

  .main-content {
    margin-left: 0;
    width: 100%;
    padding: 15px;
  }

  .page-header h2 {
    font-size: 1.8rem;
    margin-top: 20px;
  }

  .stats-grid {
    grid-template-columns: repeat(2, 1fr);
    gap: 15px;
  }

  .stats-card {
    padding: 20px;
  }

  .stats-icon {
    width: 50px;
    height: 50px;
    font-size: 1.5rem;
  }

  .stats-card h3 {
    font-size: 1.8rem;
  }

  .chart-card {
    height: 300px;
    padding: 20px;
  }

  .filter-section {
    padding: 15px;
  }

  .table-container {
    padding: 20px;
  }

  .section-header {
    flex-direction: column;
    align-items: flex-start;
    gap: 10px;
  }

  .custom-table thead th,
  .custom-table tbody td {
    padding: 10px 12px;
    font-size: 0.8rem;
  }
}

/* Mobile */
@media (max-width: 576px) {
  .main-content {
    padding: 15px 10px;
  }

  .page-header h2 {
    font-size: 1.6rem;
  }

  .stats-grid {
    grid-template-columns: 1fr;
    gap: 12px;
  }

  .stats-card {
    padding: 15px;
  }

  .stats-card h3 {
    font-size: 1.6rem;
  }

  .chart-card {
    height: 250px;
    padding: 15px;
    margin-bottom: 15px;
  }

  .chart-card h5 {
    font-size: 1rem;
    margin-bottom: 15px;
  }

  .filter-section {
    padding: 12px;
  }

  .table-container {
    padding: 15px;
    margin-bottom: 15px;
  }

  .custom-table {
    min-width: 800px; /* Allow horizontal scroll on mobile */
  }

  .section-header h4 {
    font-size: 1.1rem;
  }

  .btn-admin {
    padding: 10px 20px;
    font-size: 0.9rem;
  }

  /* Mobile table scroll container */
  .table-scroll-container {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
    margin: 0 -10px;
    padding: 0 10px;
  }

  .table-responsive {
    border-radius: 8px;
  }
}

/* Small Mobile */
@media (max-width: 375px) {
  .main-content {
    padding: 10px 8px;
  }

  .page-header h2 {
    font-size: 1.4rem;
  }

  .stats-card {
    padding: 12px;
  }

  .stats-icon {
    width: 45px;
    height: 45px;
    font-size: 1.3rem;
    margin-bottom: 10px;
  }

  .stats-card h3 {
    font-size: 1.4rem;
  }

  .stats-card h6 {
    font-size: 0.8rem;
  }

  .chart-card {
    height: 220px;
    padding: 12px;
  }

  .table-container {
    padding: 12px;
  }

  .section-header {
    margin-bottom: 15px;
  }
}

/* Print Styles */
@media print {
  .sidebar,
  .mobile-menu-toggle,
  .btn-admin {
    display: none !important;
  }

  .main-content {
    margin-left: 0 !important;
    width: 100% !important;
    padding: 0 !important;
  }

  .stats-card,
  .chart-card,
  .table-container {
    box-shadow: none !important;
    border: 1px solid #ddd !important;
  }
}
/* Admin Profile Link */
.admin-profile-link {
  cursor: pointer;
  transition: all 0.3s ease;
  display: inline-flex;
  align-items: center;
  gap: 5px;
  color: white;
}

.admin-profile-link:hover {
  color: var(--icon-color) !important;
  transform: translateX(3px);
}
/* Table Scroll Container */
.table-scroll-container {
  overflow-x: auto;
  -webkit-overflow-scrolling: touch;
  border-radius: 10px;
  background: var(--card-background);
  margin-bottom: 0;
}

/* Ensure table has minimum width */
.custom-table {
  min-width: 1000px; /* Force horizontal scroll on smaller screens */
  margin: 0;
  width: 100%;
}

/* Table responsive improvements */
.table-responsive {
  width: 100%;
  margin: 0;
}

/* Better scrollbar styling */
.table-scroll-container::-webkit-scrollbar {
  height: 8px;
}

.table-scroll-container::-webkit-scrollbar-track {
  background: var(--brown-light);
  border-radius: 4px;
}

.table-scroll-container::-webkit-scrollbar-thumb {
  background: var(--brown-medium);
  border-radius: 4px;
}

.table-scroll-container::-webkit-scrollbar-thumb:hover {
  background: var(--brown-dark);
}
/* Add to your existing CSS */
.bg-pink {
  background-color: #e83e8c !important;
  color: white;
}

/* Custom scrollbar */
.table-scroll-container::-webkit-scrollbar {
  height: 8px;
}

.table-scroll-container::-webkit-scrollbar-track {
  background: var(--brown-light);
  border-radius: 4px;
}

.table-scroll-container::-webkit-scrollbar-thumb {
  background: var(--brown-medium);
  border-radius: 4px;
}

.table-scroll-container::-webkit-scrollbar-thumb:hover {
  background: var(--brown-dark);
}

/* Improve table row hover */
.custom-table tbody tr:hover {
  background-color: rgba(230, 133, 36, 0.05);
}

/* Status badges for payments */
.badge.bg-success {
  background: #d4edda !important;
  color: #155724 !important;
  border: 1px solid #c3e6cb;
}

.badge.bg-warning {
  background: #fff3cd !important;
  color: #856404 !important;
  border: 1px solid #ffeaa7;
}

.badge.bg-danger {
  background: #f8d7da !important;
  color: #721c24 !important;
  border: 1px solid #f5c6cb;
}

.badge.bg-info {
  background: #d1ecf1 !important;
  color: #0c5460 !important;
  border: 1px solid #bee5eb;
}

/* Table footer improvements */
.table-footer {
  background: #f8f9fa !important;
  border-radius: 8px;
  border: 1px solid #e9ecef;
}

.table-footer .col-md-3 {
  padding: 0.5rem;
}
.sidebar-logo {
    padding: 5px 0 !important; /* Reduced from default padding */
}

.sidebar-logo img {
    width: 200px !important;
    height: 200px !important;
    margin: 0 !important; /* Remove any margin around the image */
}

.sidebar-logo small {
    font-size: 1.1rem !important;
    font-weight: 500 !important;
    margin-top: 5px !important; /* Reduced spacing */
}
</style>
</head>
<body>
<button class="mobile-menu-toggle" id="mobileMenuToggle">
    <i class="fas fa-bars"></i>
</button>

<div class="d-flex">
  <!-- SIDEBAR -->
  <div class="sidebar">
    <div class="sidebar-logo">
      <img src="images/Dampa Logo.png" alt="Dampa Resort" onerror="this.src='https://via.placeholder.com/80/3d1202/e68524?text=DAMPA'">
      <h4>DAMPA RESORT</h4>
      <small class="text-light">Admin Panel</small>
    </div>
    
    <nav class="py-3">
      <a href="admin_dashboard.php" class="nav-link active"><i class="fas fa-chart-line"></i> Dashboard</a>
      <a href="booking_management.php" class="nav-link"><i class="fas fa-calendar-check"></i> Bookings</a>
      <a href="manage_room.php" class="nav-link"><i class="fas fa-bed"></i> Rooms</a>
      <a href="payment_reports.php" class="nav-link"><i class="fas fa-file-invoice-dollar"></i> Payments</a>
      <a href="customer_management.php" class="nav-link"><i class="fas fa-users"></i> Customers</a>
    </nav>

   



  <div class="sidebar-footer">
  <div class="admin-info">
    <small>Logged in as</small>
    <strong class="admin-profile-link" data-bs-toggle="modal" data-bs-target="#adminModal">
      <i class="fas fa-user-edit me-1"></i>
      <?= htmlspecialchars($admin['first_name'] . ' ' . $admin['last_name']) ?>
    </strong>
  </div>
  <a href="logout.php" class="btn btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
</div>
</div>

  <!-- MAIN CONTENT -->
  <div class="main-content">
    <!-- Page Header -->
    <div class="page-header">
    
      <h2><i class="fas fa-chart-pie"></i> Dashboard Overview</h2>
      <p>Welcome back! Here's what's happening with your resort today.</p>
    </div>

    <!-- Stats Cards -->
<div class="stats-grid">
    <!-- Total Customers - Links to Customer Management -->
    <a href="customer_management.php" class="stats-card-link">
        <div class="stats-card">
            <div class="stats-icon"><i class="fas fa-users"></i></div>
            <h6>Total Customers</h6>
            <h3><?= number_format($total_customers) ?></h3>
        </div>
    </a>
    
    <!-- Total Bookings - Links to Booking Management -->
    <a href="booking_management.php" class="stats-card-link">
        <div class="stats-card">
            <div class="stats-icon"><i class="fas fa-calendar-alt"></i></div>
            <h6>Total Bookings</h6>
            <h3><?= number_format($total_bookings) ?></h3>
        </div>
    </a>
    
    <!-- Pending Bookings - Links to Booking Management -->
    <a href="booking_management.php" class="stats-card-link">
        <div class="stats-card">
            <div class="stats-icon"><i class="fas fa-clock"></i></div>
            <h6>Pending Bookings</h6>
            <h3><?= number_format($pending_bookings) ?></h3>
        </div>
    </a>
    
    <!-- Available Rooms - Links to Room Management -->
    <a href="manage_room.php" class="stats-card-link">
        <div class="stats-card">
            <div class="stats-icon"><i class="fas fa-bed"></i></div>
            <h6>Available Rooms</h6>
            <h3><?= $available_rooms ?>/<?= $total_rooms ?></h3>
        </div>
    </a>
    
    <!-- Total Revenue - No link needed or link to payment reports -->
    <div class="stats-card">
        <div class="stats-icon"><i class="fas fa-money-bill-wave"></i></div>
        <h6>Total Revenue</h6>
        <h3>₱<?= number_format($total_revenue, 0) ?></h3>
    </div>
</div>

    <!-- REVENUE FILTER -->
    <div class="filter-section">
      <form method="GET" class="row g-3 align-items-end">
        <div class="col-md-3">
          <label class="form-label">Revenue Period</label>
          <select name="revenue_filter" class="form-select" onchange="this.form.submit()">
            <option value="daily" <?= $revenue_filter == 'daily' ? 'selected' : '' ?>>Today</option>
            <option value="weekly" <?= $revenue_filter == 'weekly' ? 'selected' : '' ?>>Last 7 Days</option>
            <option value="monthly" <?= $revenue_filter == 'monthly' ? 'selected' : '' ?>>Last 30 Days</option>
            <option value="yearly" <?= $revenue_filter == 'yearly' ? 'selected' : '' ?>>This Year</option>
            <option value="custom" <?= $revenue_filter == 'custom' ? 'selected' : '' ?>>Custom Range</option>
          </select>
        </div>
        <?php if ($revenue_filter == 'custom'): ?>
        <div class="col-md-3">
          <label class="form-label">Start Date</label>
          <input type="date" name="start_date" class="form-control" value="<?= $start_date ?>">
        </div>
        <div class="col-md-3">
          <label class="form-label">End Date</label>
          <input type="date" name="end_date" class="form-control" value="<?= $end_date ?>">
        </div>
        <div class="col-md-3">
          <button type="submit" class="btn btn-primary w-100">Apply Filter</button>
        </div>
        <?php endif; ?>
      </form>
    </div>

    <!-- REVENUE & ANALYTICS SECTION -->
    <div class="row g-4">
      <!-- REVENUE CHART -->
      <div class="col-lg-8">
        <div class="chart-card">
          <h5><i class="fas fa-chart-area"></i> <?= $chart_title ?></h5>
          <div class="chart-container-wrapper">
            <canvas id="revenueChart"></canvas>
          </div>
        </div>
      </div>
      
      <!-- ROOM STATS -->
      <div class="col-lg-4">
        <div class="chart-card">
          <h5><i class="fas fa-chart-bar"></i> Most Booked Rooms</h5>
          <div class="chart-container-wrapper">
            <canvas id="roomsChart"></canvas>
          </div>
        </div>
      </div>
    </div>

    <!-- RATINGS & REVIEWS SECTION -->
    <div class="row g-4 mt-2">
      <!-- RATING DISTRIBUTION -->
      <div class="col-lg-4">
        <div class="chart-card">
          <h5><i class="fas fa-chart-pie"></i> Rating Distribution</h5>
          <div class="chart-container-wrapper">
            <canvas id="ratingChart"></canvas>
          </div>
        </div>
      </div>

      <!-- RATING STATS -->
<div class="col-lg-4">
  <div class="stats-card">
    <div class="stats-icon" style="background: linear-gradient(135deg, var(--icon-color) 0%, var(--brown-medium) 100%);">
      <i class="fas fa-star"></i>
    </div>
    <h6>Average Rating</h6>
    <h3><?= $avg_rating ?>/5</h3>
    <p class="mt-2 mb-0 text-muted">Based on <?= $total_ratings ?> reviews</p>
  </div>
  
  <!-- Rating Breakdown -->
  <div class="table-container mt-3">
    <h6 class="mb-3"><i class="fas fa-chart-bar me-2" style="color: var(--icon-color);"></i>Rating Breakdown</h6>
    <div class="rating-breakdown">
      <?php
      for ($i = 5; $i >= 1; $i--):
        $count = $rating_distribution[$i] ?? 0;
        $percentage = $total_ratings > 0 ? ($count / $total_ratings) * 100 : 0;
        ?>
      <div class="rating-item d-flex align-items-center mb-2">
        <div class="star-rating me-2">
          <?php for ($j = 1; $j <= 5; $j++): ?>
            <i class="fas fa-star<?= $j <= $i ? '' : '-o' ?>" style="font-size: 0.8rem; color: var(--icon-color);"></i>
          <?php endfor; ?>
        </div>
        <div class="progress flex-grow-1 me-2" style="height: 8px; background-color: var(--brown-light);">
          <div class="progress-bar" style="width: <?= $percentage ?>%; background-color: var(--icon-color);"></div>
        </div>
        <small class="text-muted" style="min-width: 40px;"><?= $count ?> (<?= round($percentage, 1) ?>%)</small>
      </div>
      <?php endfor; ?>
    </div>
  </div>
</div><!-- RECENT RATINGS -->
<div class="col-lg-4">
  <div class="table-container h-100">
    <div class="section-header">
      <h6><i class="fas fa-star" style="color: var(--icon-color);"></i> Recent Ratings</h6>
    </div>
    <div class="table-responsive" style="max-height: 300px; overflow-y: auto;">
      <table class="table custom-table" style="table-layout: fixed;">
        <thead>
          <tr>
            <th style="width: 30%; padding: 8px 4px;">Customer</th>
            <th style="width: 45%; padding: 8px 4px;">Rating</th>
            <th style="width: 25%; padding: 8px 4px;">Date</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($recent_ratings->num_rows > 0): ?>
            <?php while ($rating = $recent_ratings->fetch_assoc()): ?>
              <tr>
                <td style="padding: 8px 4px;">
                  <div class="d-flex align-items-center">
                    <i class="fas fa-user-circle me-1" style="color: var(--brown-medium); font-size: 0.9rem;"></i>
                    <small class="fw-bold text-truncate" style="color: var(--brown-dark); font-size: 0.85rem;"><?= htmlspecialchars($rating['first_name'] . ' ' . $rating['last_name']) ?></small>
                  </div>
                </td>
                <td style="padding: 8px 4px;">
                  <div class="d-flex align-items-center justify-content-start">
                    <div class="star-rating me-1">
                      <?php for ($i = 1; $i <= 5; $i++): ?>
                        <i class="fas fa-star<?= $i <= $rating['rating'] ? '' : '-o' ?>" style="font-size: 0.75rem; color: var(--icon-color);"></i>
                      <?php endfor; ?>
                    </div>
                    <small class="text-muted" style="font-size: 0.8rem;">(<?= $rating['rating'] ?>)</small>
                  </div>
                </td>
                <td style="padding: 8px 4px;">
                  <small class="text-muted" style="font-size: 0.8rem;"><?= date('M j', strtotime($rating['review_date'])) ?></small>
                </td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr>
              <td colspan="3" class="text-center py-4" style="padding: 8px 4px;">
                <i class="fas fa-star fa-2x mb-2" style="color: var(--brown-light);"></i>
                <div class="text-muted">No ratings found</div>
              </td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- RECENT BOOKINGS - FULL WIDTH -->
<div class="table-container mt-4">
  <div class="section-header">
    <h4><i class="fas fa-calendar-check" style="color: var(--icon-color);"></i> Recent Bookings</h4>
    <div class="d-flex gap-2 align-items-center flex-wrap">
      <span class="badge" style="background-color: var(--brown-medium);"><?= $total_bookings ?> Total Bookings</span>
      <a href="booking_management.php" class="btn btn-admin"><i class="fas fa-eye me-2"></i>View All</a>
    </div>
  </div>
  <div class="table-responsive">
    <table class="table custom-table">
      <thead>
        <tr>
          <th style="width: 10%">Booking ID</th>
          <th style="width: 15%">Guest Name</th>
          <th style="width: 20%">Room</th>
          <th style="width: 15%">Check-In</th>
          <th style="width: 15%">Check-Out</th>
          <th style="width: 10%">Nights</th>
          <th style="width: 10%">Status</th>
       
        </tr>
      </thead>
      <tbody>
        <?php if ($recent_bookings->num_rows > 0): ?>
          <?php
          while ($booking = $recent_bookings->fetch_assoc()):
            $check_in = new DateTime($booking['check_in']);
            $check_out = new DateTime($booking['check_out']);
            $nights = $check_in->diff($check_out)->days;
            ?>
            <tr>
              <td>
                <strong style="color: var(--brown-dark);">#<?= $booking['booking_id'] ?></strong>
              </td>
              <td>
                <div class="d-flex align-items-center">
                  <i class="fas fa-user-circle me-2" style="color: var(--brown-medium);"></i>
                  <span class="text-truncate" style="color: var(--brown-dark);"><?= htmlspecialchars($booking['guest_name']) ?></span>
                </div>
              </td>
              <td>
                <div class="d-flex align-items-center">
                  <i class="fas fa-door-open me-2" style="color: var(--brown-medium);"></i>
                  <span class="text-truncate" style="color: var(--brown-dark);">
                    <?php
                    $rooms_data = json_decode($booking['rooms'], true);
                    $room_names = [];
                    if (is_array($rooms_data)) {
                      foreach ($rooms_data as $room) {
                        $room_names[] = $room['name'] ?? 'Room';
                      }
                    }
                    echo htmlspecialchars(implode(', ', $room_names) ?: 'Multiple');
                    ?>
                  </span>
                </div>
              </td>
              <td>
                <div class="d-flex align-items-center">
                  <i class="fas fa-calendar-alt me-2" style="color: var(--icon-color);"></i>
                  <span style="color: var(--brown-dark);"><?= date('M d, Y', strtotime($booking['check_in'])) ?></span>
                </div>
              </td>
              <td>
                <div class="d-flex align-items-center">
                  <i class="fas fa-calendar-alt me-2" style="color: var(--brown-medium);"></i>
                  <span style="color: var(--brown-dark);"><?= date('M d, Y', strtotime($booking['check_out'])) ?></span>
                </div>
              </td>
              <td>
                <span class="badge" style="background-color: var(--brown-light); color: var(--brown-dark);"><?= $nights ?> nights</span>
              </td>
              <td>
                <?php
                $status_class = '';
                $status_color = '';
                switch ($booking['status']) {
                  case 'Completed':
                    $status_class = 'bg-success';
                    $status_color = 'var(--icon-color)';
                    break;
                  case 'Pending':
                    $status_class = 'bg-warning';
                    $status_color = 'var(--brown-medium)';
                    break;
                  case 'Cancelled':
                    $status_class = 'bg-danger';
                    $status_color = '#8B4513';
                    break;
                  default:
                    $status_class = 'bg-secondary';
                    $status_color = 'var(--brown-light)';
                }
                ?>
                <span class="badge <?= $status_class ?>" style="background-color: <?= $status_color ?>;"><?= $booking['status'] ?></span>
              </td>
    
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr>
            <td colspan="8" class="text-center py-4">
              <i class="fas fa-calendar-times fa-3x mb-3" style="color: var(--brown-light);"></i>
              <div class="text-muted">No recent bookings found.</div>
            </td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<!-- ACTIVITY LOGS - FULL WIDTH -->
<div class="table-container mt-4">
  <div class="section-header">
    <h4><i class="fas fa-clipboard-list" style="color: var(--icon-color);"></i> Recent Activity Logs</h4>
    <span class="badge" style="background-color: var(--brown-medium);"><i class="fas fa-history me-2"></i><?= $audit_logs->num_rows ?> Activities</span>
  </div>
  <div class="table-responsive">
    <table class="table custom-table">
      <thead>
        <tr>
          <th style="width: 12%">User</th>
          <th style="width: 13%">Action</th>
          <th style="width: 40%">Description</th>
          <th style="width: 20%">Device & Location</th>
          <th style="width: 15%">Timestamp</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($audit_logs && $audit_logs->num_rows > 0): ?>
          <?php while ($log = $audit_logs->fetch_assoc()): ?>
            <tr>
              <td>
                <div class="d-flex align-items-center gap-2">
                  <i class="fas 
                    <?= $log['user_type'] === 'ADMIN'
                      ? 'fa-user-shield'
                      : ($log['user_type'] === 'CUSTOMER' ? 'fa-user' : 'fa-user-secret') ?>
                    " style="color: var(--icon-color);"></i>
                  <div class="min-w-0">
                    <div class="fw-bold text-truncate" style="color: var(--brown-dark); max-width: 120px;"><?= $log['user_type'] ?></div>
                    <small class="text-muted text-truncate d-block" style="max-width: 120px;">
                      <?= $log['user_id'] && $log['user_id'] != 0 ? 'ID: ' . $log['user_id'] : 'Unknown' ?>
                    </small>
                  </div>
                </div>
              </td>
              <td>
                <?php
                $badge_color = '';
                switch (true) {
                  case strpos(strtolower($log['action_type']), 'login') !== false:
                    $badge_color = 'var(--icon-color)';
                    break;
                  case strpos(strtolower($log['action_type']), 'update') !== false:
                    $badge_color = 'var(--brown-medium)';
                    break;
                  case strpos(strtolower($log['action_type']), 'create') !== false:
                    $badge_color = 'var(--brown-dark)';
                    break;
                  case strpos(strtolower($log['action_type']), 'delete') !== false:
                    $badge_color = '#8B4513';
                    break;
                  default:
                    $badge_color = 'var(--brown-light)';
                }
                ?>
                <span class="badge" style="background-color: <?= $badge_color ?>; color: white; white-space: normal; line-height: 1.3; word-wrap: break-word; max-width: 150px;"><?= $log['action_type'] ?></span>
              </td>
              <td>
                <div class="activity-description" title="<?= htmlspecialchars($log['description'] ?? 'No description') ?>" style="color: var(--brown-dark); max-width: 400px; word-wrap: break-word; line-height: 1.4;">
                  <?= htmlspecialchars($log['description'] ?? 'No description') ?>
                </div>
              </td>
              <td>
                <div class="min-w-0" style="max-width: 200px;">
                  <div class="d-flex align-items-center gap-2 mb-1">
                    <?php
                    $device_info = parse_user_agent($log['user_agent']);
                    $device_icon = 'fa-desktop';  // default icon

                    if (strpos($device_info, 'Mobile') !== false) {
                      $device_icon = 'fa-mobile-alt';
                    } elseif (strpos($device_info, 'Chrome') !== false) {
                      $device_icon = 'fa-window-maximize';  // Generic browser icon
                    } elseif (strpos($device_info, 'Firefox') !== false) {
                      $device_icon = 'fa-window-maximize';  // Generic browser icon
                    } elseif (strpos($device_info, 'Safari') !== false) {
                      $device_icon = 'fa-window-maximize';  // Generic browser icon
                    } elseif (strpos($device_info, 'Edge') !== false) {
                      $device_icon = 'fa-window-maximize';  // Generic browser icon
                    } elseif (strpos($device_info, 'Opera') !== false) {
                      $device_icon = 'fa-window-maximize';  // Generic browser icon
                    }
                    ?>
                    <i class="fas <?= $device_icon ?>" style="color: var(--brown-medium);"></i>
                    <small class="text-truncate" style="color: var(--brown-dark); max-width: 150px;"><?= $device_info ?></small>
                  </div>
                  <small class="text-muted text-truncate d-block" style="max-width: 150px;">
                    <i class="fas fa-globe me-1"></i>
                    <?= $log['ip_address'] === '::1' ? 'Localhost' : $log['ip_address'] ?>
                  </small>
                </div>
              </td>
              <td>
                <div class="min-w-0" style="max-width: 120px;">
                  <div class="fw-bold text-truncate" style="color: var(--brown-dark);"><?= date('M j, Y', strtotime($log['created_at'])) ?></div>
                  <small class="text-muted text-truncate d-block"><?= date('H:i:s', strtotime($log['created_at'])) ?></small>
                </div>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr>
            <td colspan="5" class="text-center py-4">
              <i class="fas fa-clipboard-list fa-3x mb-3" style="color: var(--brown-light);"></i>
              <div class="text-muted">No audit logs found</div>
            </td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- ADMIN MODAL -->
<div class="modal fade" id="adminModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"><i class="fas fa-user-edit"></i> Admin Profile</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form method="POST" enctype="multipart/form-data">
        <div class="modal-body">
          <div class="text-center mb-4">
            <img src="<?= (!empty($admin['profile_photo_path']) && file_exists($admin['profile_photo_path'])) ? $admin['profile_photo_path'] : 'https://ui-avatars.com/api/?name=' . urlencode($admin['first_name'] . ' ' . $admin['last_name']) . '&background=random' ?>" 
                 class="rounded-circle border" width="150" height="150" style="object-fit: cover; border: 4px solid var(--brown-light);">
            <div class="mt-3">
              <input type="file" name="profile_photo" class="form-control w-75 mx-auto" accept="image/*">
            </div>
          </div>
          
          <div class="row g-3">
            <div class="col-md-4">
              <label class="form-label">First Name</label>
              <input type="text" name="first_name" class="form-control" value="<?= htmlspecialchars($admin['first_name']) ?>">
            </div>
            <div class="col-md-4">
              <label class="form-label">Middle Name</label>
              <input type="text" name="middle_name" class="form-control" value="<?= htmlspecialchars($admin['middle_name']) ?>">
            </div>
            <div class="col-md-4">
              <label class="form-label">Last Name</label>
              <input type="text" name="last_name" class="form-control" value="<?= htmlspecialchars($admin['last_name']) ?>">
            </div>
            <div class="col-md-6">
              <label class="form-label">Contact Number</label>
              <input type="text" name="contact_number" class="form-control" value="<?= htmlspecialchars($admin['contact_number']) ?>">
            </div>
            <div class="col-md-6">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($admin['email']) ?>">
            </div>
            <div class="col-md-3">
              <label class="form-label">Age</label>
              <input type="number" name="age" class="form-control" value="<?= htmlspecialchars($admin['age']) ?>">
            </div>
            <div class="col-md-3">
              <label class="form-label">Gender</label>
              <select name="gender" class="form-control">
                <option value="Male" <?= $admin['gender'] == 'Male' ? 'selected' : '' ?>>Male</option>
                <option value="Female" <?= $admin['gender'] == 'Female' ? 'selected' : '' ?>>Female</option>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label">Date of Birth</label>
              <input type="date" name="dob" class="form-control" value="<?= htmlspecialchars($admin['dob']) ?>">
            </div>
          </div>

          <hr class="my-4">
          <h5><i class="fas fa-lock"></i> Change Password</h5>
          <?php if ($pwd_message): ?>
            <div class="alert alert-<?= strpos($pwd_message, 'successfully') !== false ? 'success' : 'danger' ?>"><?= $pwd_message ?></div>
          <?php endif; ?>
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Current Password</label>
              <input type="password" name="current_password" class="form-control" placeholder="Enter current password">
            </div>
            <div class="col-md-6">
              <label class="form-label">New Password</label>
              <input type="password" name="new_password" class="form-control" placeholder="Enter new password">
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" name="change_password" class="btn btn-warning"><i class="fas fa-key"></i> Change Password</button>
          <button type="submit" name="update_profile" class="btn btn-admin"><i class="fas fa-save"></i> Update Profile</button>
        </div>
      </form>
    </div>
  </div>
</div>



<script>
// Initialize tooltips
var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
  return new bootstrap.Tooltip(tooltipTriggerEl)
});

// Revenue Chart
const revenueData = <?= json_encode($revenue_per_day) ?>;
const revenueCtx = document.getElementById('revenueChart').getContext('2d');

new Chart(revenueCtx, {
  type: 'line',
  data: {
    labels: Object.keys(revenueData),
    datasets: [{
      label: 'Revenue (₱)',
      data: Object.values(revenueData),
      borderColor: '#e68524',
      backgroundColor: 'rgba(230, 133, 36, 0.1)',
      borderWidth: 3,
      fill: true,
      tension: 0.4,
      pointRadius: 5,
      pointBackgroundColor: '#e68524',
      pointBorderColor: '#fff',
      pointBorderWidth: 2
    }]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
      legend: {
        display: true,
        position: 'top'
      }
    },
    scales: {
      y: {
        beginAtZero: true,
        grid: {
          color: 'rgba(110, 56, 33, 0.1)'
        },
        ticks: {
          callback: function(value) {
            return '₱' + value.toLocaleString();
          }
        }
      },
      x: {
        grid: {
          display: false
        }
      }
    }
  }
});

// Room Stats Chart
const roomStats = <?= json_encode($room_stats) ?>;
const roomsCtx = document.getElementById('roomsChart').getContext('2d');

new Chart(roomsCtx, {
  type: 'bar',
  data: {
    labels: Object.keys(roomStats),
    datasets: [{
      label: 'Times Booked',
      data: Object.values(roomStats),
      backgroundColor: '#e68524',
      borderWidth: 0,
      borderRadius: 8
    }]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
      legend: {
        display: false
      }
    },
    scales: {
      y: {
        beginAtZero: true,
        grid: {
          color: 'rgba(110, 56, 33, 0.1)'
        },
        ticks: {
          stepSize: 1
        }
      },
      x: {
        grid: {
          display: false
        }
      }
    }
  }
});

// Rating Distribution Chart - Orange/Gray/Red Theme
const ratingDistribution = <?= json_encode($rating_distribution) ?>;
const ratingCtx = document.getElementById('ratingChart').getContext('2d');

new Chart(ratingCtx, {
  type: 'pie',
  data: {
    labels: ['1 Star', '2 Stars', '3 Stars', '4 Stars', '5 Stars'],
    datasets: [{
      data: Object.values(ratingDistribution),
      backgroundColor: [
        '#E74C3C', // Red for 1 star
        '#F39C12', // Orange for 2 stars
        '#F1C40F', // Yellow for 3 stars
        '#E67E22', // Dark orange for 4 stars
        '#D35400'  // Darker orange/brown for 5 stars
      ],
      borderWidth: 0
    }]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
      legend: {
        position: 'bottom'
      }
    }
  }
});

// Add counter animation to stats
document.addEventListener('DOMContentLoaded', function() {
  const counters = document.querySelectorAll('.stats-card h3');
  
  counters.forEach(counter => {
    const target = parseInt(counter.innerText.replace(/[₱,]/g, ''));
    const duration = 2000;
    const increment = target / (duration / 16);
    let current = 0;
    
    const updateCounter = () => {
      current += increment;
      if (current < target) {
        if (counter.innerText.includes('₱')) {
          counter.innerText = '₱' + Math.floor(current).toLocaleString();
        } else {
          counter.innerText = Math.floor(current).toLocaleString();
        }
        requestAnimationFrame(updateCounter);
      } else {
        counter.innerText = target.toLocaleString();
        if (counter.innerText.includes('₱')) {
          counter.innerText = '₱' + target.toLocaleString();
        }
      }
    };
    
    updateCounter();
  });
  const mobileMenuToggle = document.getElementById('mobileMenuToggle');
    const sidebar = document.querySelector('.sidebar');
    const mainContent = document.querySelector('.main-content');
    
    if (mobileMenuToggle && sidebar) {
        // Set initial state
        updateMenuToggleState();
        
        mobileMenuToggle.addEventListener('click', function() {
            sidebar.classList.toggle('active');
            updateMenuToggleState();
        });
    }
    
    function updateMenuToggleState() {
        if (sidebar.classList.contains('active')) {
            mobileMenuToggle.classList.remove('inactive');
            mobileMenuToggle.innerHTML = '<i class="fas fa-times"></i>';
        } else {
            mobileMenuToggle.classList.add('inactive');
            mobileMenuToggle.innerHTML = '<i class="fas fa-bars"></i>';
        }
    }
    
    // Close sidebar when clicking on a link (mobile)
    const navLinks = document.querySelectorAll('.sidebar .nav-link');
    navLinks.forEach(link => {
        link.addEventListener('click', function() {
            if (window.innerWidth <= 768) {
                sidebar.classList.remove('active');
                updateMenuToggleState();
            }
        });
    });
    
    // Close sidebar when clicking outside (mobile)
    document.addEventListener('click', function(event) {
        if (window.innerWidth <= 768 && 
            sidebar.classList.contains('active') && 
            !sidebar.contains(event.target) && 
            !mobileMenuToggle.contains(event.target)) {
            sidebar.classList.remove('active');
            updateMenuToggleState();
        }
    });
    
    // Handle window resize
    window.addEventListener('resize', function() {
        if (window.innerWidth > 768) {
            sidebar.classList.remove('active');
            mobileMenuToggle.style.display = 'none';
        } else {
            mobileMenuToggle.style.display = 'flex';
            updateMenuToggleState();
        }
    });
    
    // Initial display state
    if (window.innerWidth <= 768) {
        mobileMenuToggle.style.display = 'flex';
        updateMenuToggleState();
    }
    
    // Update table scroll containers on mobile
    function updateTableContainers() {
        const tableContainers = document.querySelectorAll('.table-container');
        tableContainers.forEach(container => {
            const tableResponsive = container.querySelector('.table-responsive');
            if (window.innerWidth <= 576 && tableResponsive) {
                if (!container.querySelector('.table-scroll-container')) {
                    const scrollContainer = document.createElement('div');
                    scrollContainer.className = 'table-scroll-container';
                    tableResponsive.parentNode.insertBefore(scrollContainer, tableResponsive);
                    scrollContainer.appendChild(tableResponsive);
                }
            } else {
                const scrollContainer = container.querySelector('.table-scroll-container');
                if (scrollContainer) {
                    scrollContainer.parentNode.insertBefore(tableResponsive, scrollContainer);
                    scrollContainer.remove();
                }
            }
        });
    }
    
    // Initial update
    updateTableContainers();
    
    // Update on resize
    window.addEventListener('resize', updateTableContainers);
});
</script>
</body>
</html>