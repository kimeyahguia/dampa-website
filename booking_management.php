<?php
// ==============================
// SESSION & AUTHENTICATION
// ==============================
session_start();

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
 require_once  'db_connect.php';

$admin_id = $_SESSION['admin_id'] ?? null;
if (!$admin_id)
    header('Location: landing_page.php');

// ==============================
// AUDIT LOG FUNCTION
// ==============================
function insert_audit_log($conn, $user_type, $user_id, $action_type, $description)
{
    $stmt = $conn->prepare('INSERT INTO audit_logs (user_type, user_id, action_type, description, ip_address, user_agent) VALUES (?, ?, ?, ?, ?, ?)');

    $ip_address = $_SERVER['REMOTE_ADDR'];
    $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';

    $user_id = $user_id ?? 0;

    $stmt->bind_param('sissss', $user_type, $user_id, $action_type, $description, $ip_address, $user_agent);

    $stmt->execute();
    $stmt->close();
}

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
// BOOKING MANAGEMENT FUNCTIONALITY
// ==============================

// Handle status updates
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'], $_POST['booking_id'])) {
    $booking_id = intval($_POST['booking_id']);
    $new_status = $_POST['update_status'];

    if (!empty($booking_id) && !empty($new_status)) {
        // Get booking details for audit log
        $booking_stmt = $conn->prepare('SELECT * FROM bookings WHERE booking_id = ?');
        $booking_stmt->bind_param('i', $booking_id);
        $booking_stmt->execute();
        $booking_details = $booking_stmt->get_result()->fetch_assoc();
        $booking_stmt->close();

        $update_stmt = $conn->prepare('UPDATE bookings SET status = ?, updated_at = CURRENT_TIMESTAMP WHERE booking_id = ?');
        $update_stmt->bind_param('si', $new_status, $booking_id);

        if ($update_stmt->execute()) {
            // AUDIT LOG: Booking status updated
            insert_audit_log(
                $conn,
                'ADMIN',
                $admin_id,
                'BOOKING_STATUS_UPDATE',
                "Admin {$admin['first_name']} {$admin['last_name']} updated booking #{$booking_id} status from '{$booking_details['status']}' to '{$new_status}'"
            );

            header('Location: booking_management.php?updated=1');
            exit;
        } else {
            error_log('Failed to update booking status: ' . $conn->error);
        }
        $update_stmt->close();
    }
}

// Fetch all bookings
$stmt = $conn->prepare('
    SELECT b.*, c.first_name, c.last_name, c.contact_number, c.email 
    FROM bookings b 
    LEFT JOIN customer c ON b.customer_id = c.customer_id 
    ORDER BY b.booking_date DESC
');
$stmt->execute();
$result = $stmt->get_result();

$bookings = [];
while ($row = $result->fetch_assoc()) {
    $bookings[] = $row;
}
$stmt->close();

// Calculate stats
$total_bookings = count($bookings);
$pending_bookings = count(array_filter($bookings, fn($b) => $b['status'] === 'Pending'));
$confirmed_bookings = count(array_filter($bookings, fn($b) => $b['status'] === 'Confirmed'));
$completed_bookings = count(array_filter($bookings, fn($b) => $b['status'] === 'Completed'));

// --- FUNCTIONS ---
function parseRoomDetails($rooms_json)
{
    $rooms = json_decode($rooms_json, true);
    if (!$rooms)
        return 'No room details';

    $room_list = [];
    foreach ($rooms as $room) {
        $name = htmlspecialchars($room['name']);
        $price = number_format($room['price'], 2);
        $qty = intval($room['qty']);
        $room_list[] = "{$name} (₱{$price} × {$qty})";
    }
    return implode(', ', $room_list);
}

function checkBookingConflicts($conn, $check_in, $check_out, $exclude_booking_id = null)
{
    $sql = '
        SELECT booking_id, guest_name, check_in, check_out 
        FROM bookings 
        WHERE status IN ("Pending", "Confirmed") 
        AND (
            (check_in BETWEEN ? AND ?) 
            OR (check_out BETWEEN ? AND ?) 
            OR (? BETWEEN check_in AND check_out) 
            OR (? BETWEEN check_in AND check_out)
        )
    ';

    if ($exclude_booking_id) {
        $sql .= ' AND booking_id != ?';
    }

    $stmt = $conn->prepare($sql);

    if ($exclude_booking_id) {
        $stmt->bind_param('ssssssi', $check_in, $check_out, $check_in, $check_out, $check_in, $check_out, $exclude_booking_id);
    } else {
        $stmt->bind_param('ssssss', $check_in, $check_out, $check_in, $check_out, $check_in, $check_out);
    }

    $stmt->execute();
    $result = $stmt->get_result();

    $conflicts = [];
    while ($row = $result->fetch_assoc()) {
        $conflicts[] = $row;
    }

    $stmt->close();
    return $conflicts;
}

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

    if ($stmt->execute()) {
        // AUDIT LOG: Profile updated
        insert_audit_log(
            $conn,
            'ADMIN',
            $admin_id,
            'PROFILE_UPDATE',
            "Admin {$admin['first_name']} {$admin['last_name']} updated their profile information"
        );
    }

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

        if ($update_pwd->execute()) {
            // AUDIT LOG: Password changed
            insert_audit_log(
                $conn,
                'ADMIN',
                $admin_id,
                'PASSWORD_CHANGE',
                "Admin {$admin['first_name']} {$admin['last_name']} changed their password"
            );
            $pwd_message = 'Password updated successfully!';
        }

        $update_pwd->close();
    } else {
        $pwd_message = 'Current password is incorrect.';
    }
}

// AUDIT LOG: Page accessed
insert_audit_log(
    $conn,
    'ADMIN',
    $admin_id,
    'PAGE_ACCESS',
    "Admin {$admin['first_name']} {$admin['last_name']} accessed Booking Management page"
);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Booking Management | Dampa Resort</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
      :root {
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

    /* Additional styles specific to booking management */
.conflict-alert {
    background: #f8d7da;
    color: #721c24;
    padding: 0.25rem 0.5rem;
    border-radius: 4px;
    font-size: 0.75rem;
    margin-top: 0.25rem;
    border-left: 3px solid #dc3545;
}

.guest-info {
    line-height: 1.4;
}

.guest-info strong {
    display: block;
    margin-bottom: 0.25rem;
}

.contact-email, .contact-phone {
    font-size: 0.8rem;
    color: #666;
}

.action-buttons {
    display: flex;
    flex-direction: column;
    gap: 0.5rem; /* Increased gap between buttons */
    min-width: 180px; /* Ensure actions column has enough space */
}

.action-buttons form {
    margin: 0;
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
}

.btn-sm {
    padding: 0.4rem 0.75rem; /* Slightly larger buttons */
    font-size: 0.8rem;
    width: 100%;
    justify-content: center;
    white-space: nowrap;
}

/* Status badges */
.status-badge {
    padding: 0.4rem 0.8rem;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.status-pending { 
    background: #fff3cd; 
    color: #856404; 
    border: 1px solid #ffeaa7;
}

.status-confirmed { 
    background: #d1ecf1; 
    color: #0c5460; 
    border: 1px solid #bee5eb;
}

.status-checked-in { 
    background: #d4edda; 
    color: #155724; 
    border: 1px solid #c3e6cb;
}

.status-completed { 
    background: #e2e3e5; 
    color: #383d41; 
    border: 1px solid #d6d8db;
}

.status-cancelled { 
    background: #f8d7da; 
    color: #721c24; 
    border: 1px solid #f5c6cb;
}

/* ==================== */
/* HORIZONTAL SCROLLING */
/* ==================== */
.table-scroll-container {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
    border-radius: 10px;
    background: var(--card-background);
    margin-bottom: 0;
    width: 100%;
}

/* Force table to be wider than container - INCREASED WIDTH */
.custom-table {
    min-width: 1400px !important; /* Increased from 1200px to 1400px */
    width: 100%;
    margin: 0;
}

/* Ensure table-responsive doesn't interfere */
.table-responsive {
    width: 100%;
    margin: 0;
    overflow: visible !important;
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

/* Column widths to ensure proper spacing - ADJUSTED WIDTHS */
.custom-table th,
.custom-table td {
    white-space: nowrap;
    padding: 15px 20px; /* Increased padding for more breathing room */
    vertical-align: middle;
    border-bottom: 1px solid #e9ecef;
}

/* ID Column */
.custom-table th:nth-child(1),
.custom-table td:nth-child(1) { 
    min-width: 80px;
    max-width: 80px;
}

/* Guest Column - WIDER */
.custom-table th:nth-child(2),
.custom-table td:nth-child(2) { 
    min-width: 250px; /* Increased from 200px */
    max-width: 250px;
}

/* Dates Column - WIDER */
.custom-table th:nth-child(3),
.custom-table td:nth-child(3) { 
    min-width: 300px; /* Increased from 250px */
    max-width: 300px;
}

/* Room Column */
.custom-table th:nth-child(4),
.custom-table td:nth-child(4) { 
    min-width: 350px; /* Increased from 300px */
    max-width: 350px;
    white-space: normal; /* Allow room details to wrap */
    word-wrap: break-word;
}

/* Guests Column */
.custom-table th:nth-child(5),
.custom-table td:nth-child(5) { 
    min-width: 100px;
    max-width: 100px;
    text-align: center;
}

/* Amount Column */
.custom-table th:nth-child(6),
.custom-table td:nth-child(6) { 
    min-width: 130px; /* Slightly wider */
    max-width: 130px;
    text-align: right;
}

/* Status Column */
.custom-table th:nth-child(7),
.custom-table td:nth-child(7) { 
    min-width: 130px; /* Slightly wider */
    max-width: 130px;
    text-align: center;
}

/* Actions Column - MUCH WIDER */
.custom-table th:nth-child(8),
.custom-table td:nth-child(8) { 
    min-width: 200px; /* Increased from 150px */
    max-width: 200px;
}

/* Improve table header appearance */
.custom-table thead th {
    background: var(--brown-medium);
    color: white;
    font-weight: 600;
    border: none;
    position: sticky;
    top: 0;
    z-index: 10;
}

/* Improve table row hover */
.custom-table tbody tr:hover {
    background-color: rgba(230, 133, 36, 0.05);
}

/* Scroll hint for mobile */
.scroll-hint {
    text-align: center;
    padding: 0.75rem;
    background: #f8f9fa;
    border-top: 1px solid #dee2e6;
    font-size: 0.85rem;
    color: #6c757d;
    font-weight: 500;
}

.scroll-hint i {
    margin-right: 0.5rem;
}

/* Better button styling in actions column */
.action-buttons .btn {
    margin: 0;
    flex-shrink: 0;
}

/* Make finalized text look better */
.text-muted.small {
    padding: 0.5rem 0;
    text-align: center;
    font-style: italic;
}

/* Improve guest info display */
.guest-info {
    min-width: 100%;
}

.guest-info strong {
    font-size: 0.95rem;
    color: var(--brown-dark);
}

/* Improve dates display */
.custom-table td:nth-child(3) div {
    margin-bottom: 0.25rem;
    line-height: 1.4;
}

.custom-table td:nth-child(3) div:last-child {
    margin-bottom: 0;
}
/* Booking Details Modal Styles */
.booking-details {
    padding: 0;
}

.detail-section {
    background: #f8f9fa;
    padding: 1.5rem;
    border-radius: 8px;
    margin-bottom: 1.5rem;
    border: 1px solid #e9ecef;
}

.detail-section h5 {
    color: var(--brown-dark);
    margin-bottom: 1rem;
    font-size: 1.1rem;
    border-bottom: 2px solid var(--brown-light);
    padding-bottom: 0.5rem;
}

.detail-section .form-label {
    color: var(--brown-medium);
    font-weight: 600;
    margin-bottom: 0.25rem;
}

.detail-section .list-group-item {
    background: white;
    border: 1px solid #dee2e6;
    margin-bottom: 0.5rem;
    border-radius: 6px;
    padding: 0.75rem 1rem;
}

/* Status badges for modal */
.badge.status-pending { 
    background: #fff3cd; 
    color: #856404; 
    border: 1px solid #ffeaa7;
}

.badge.status-confirmed { 
    background: #d1ecf1; 
    color: #0c5460; 
    border: 1px solid #bee5eb;
}

.badge.status-checked-in { 
    background: #d4edda; 
    color: #155724; 
    border: 1px solid #c3e6cb;
}

.badge.status-completed { 
    background: #e2e3e5; 
    color: #383d41; 
    border: 1px solid #d6d8db;
}

.badge.status-cancelled { 
    background: #f8d7da; 
    color: #721c24; 
    border: 1px solid #f5c6cb;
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
      <img src="../images/Dampa Logo.png" alt="Dampa Resort" onerror="this.src='https://via.placeholder.com/80/3d1202/e68524?text=DAMPA'">
      <h4>DAMPA RESORT</h4>
      <small class="text-light">Admin Panel</small>
    </div>
    
    <nav class="py-3">
      <a href="admin_dashboard.php" class="nav-link"><i class="fas fa-chart-line"></i> Dashboard</a>
      <a href="booking_management.php" class="nav-link active"><i class="fas fa-calendar-check"></i> Bookings</a>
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
      <h2><i class="fas fa-calendar-check"></i> Booking Management</h2>
      <p>Manage all resort bookings, check-ins, and check-outs</p>
    </div>

    <!-- STATS CARDS -->
    <div class="stats-grid">
      <div class="stats-card">
        <div class="stats-icon">
          <i class="fas fa-calendar"></i>
        </div>
        <h6>Total Bookings</h6>
        <h3><?= $total_bookings ?></h3>
      </div>
      <div class="stats-card">
        <div class="stats-icon">
          <i class="fas fa-clock"></i>
        </div>
        <h6>Pending</h6>
        <h3><?= $pending_bookings ?></h3>
      </div>
      <div class="stats-card">
        <div class="stats-icon">
          <i class="fas fa-check-circle"></i>
        </div>
        <h6>Confirmed</h6>
        <h3><?= $confirmed_bookings ?></h3>
      </div>
      <div class="stats-card">
        <div class="stats-icon">
          <i class="fas fa-flag-checkered"></i>
        </div>
        <h6>Completed</h6>
        <h3><?= $completed_bookings ?></h3>
      </div>
    </div>

    <!-- FILTER SECTION -->
    <div class="filter-section">
      <form method="GET" class="row g-3">
        <div class="col-md-3">
          <label class="form-label">Status</label>
          <select name="status" class="form-control" id="statusFilter">
            <option value="all">All Status</option>
            <option value="Pending">Pending</option>
            <option value="Confirmed">Confirmed</option>
            <option value="Checked-in">Checked-in</option>
            <option value="Completed">Completed</option>
            <option value="Cancelled">Cancelled</option>
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label">Date From</label>
          <input type="date" name="date_from" class="form-control" id="fromDate">
        </div>
        <div class="col-md-3">
          <label class="form-label">Date To</label>
          <input type="date" name="date_to" class="form-control" id="toDate">
        </div>
        <div class="col-md-3 d-flex align-items-end">
          <button type="button" class="btn btn-admin me-2" onclick="applyFilters()">
            <i class="fas fa-filter"></i> Apply Filters
          </button>
          <button type="button" class="btn btn-secondary" onclick="clearFilters()">
            <i class="fas fa-sync"></i> Reset
          </button>
        </div>
      </form>
    </div>

    <!-- BOOKINGS TABLE -->
    <div class="table-container">
      <div class="section-header">
        <h4><i class="fas fa-list"></i> Bookings List</h4>
        <div class="d-flex gap-2 align-items-center">
          <span class="badge bg-primary">Total: <?= $total_bookings ?> bookings</span>
        </div>
      </div>
      
      <!-- SCROLLABLE TABLE CONTAINER -->
      <div class="table-scroll-container">
        <div class="table-responsive">
          <table class="table custom-table">
            <thead>
              <tr>
                <th>ID</th>
                <th>Guest</th>
                <th>Dates</th>
                <th>Room</th>
                <th>Guests</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($bookings)): ?>
                <tr>
                  <td colspan="8" class="text-center py-4">
                    <i class="fas fa-calendar-times fa-2x text-muted mb-2"></i>
                    <p class="text-muted">No bookings found</p>
                  </td>
                </tr>
              <?php else: ?>
                <?php foreach ($bookings as $booking): ?>
                  <?php $conflicts = checkBookingConflicts($conn, $booking['check_in'], $booking['check_out'], $booking['booking_id']); ?>
                  <tr data-status="<?= $booking['status'] ?>" data-date="<?= date('Y-m-d', strtotime($booking['booking_date'])) ?>">
                    <td><strong>#<?= $booking['booking_id'] ?></strong></td>
                    <td>
                      <div class="guest-info">
                        <strong><?= htmlspecialchars($booking['guest_name']) ?></strong>
                        <div class="contact-email"><?= htmlspecialchars($booking['email']) ?></div>
                        <div class="contact-phone"><?= htmlspecialchars($booking['contact_number']) ?></div>
                      </div>
                    </td>
                    <td>
                      <div><strong>Check-in:</strong> <?= date('M j, Y g:i A', strtotime($booking['check_in'])) ?></div>
                      <div><strong>Check-out:</strong> <?= date('M j, Y g:i A', strtotime($booking['check_out'])) ?></div>
                      <?php if (!empty($conflicts)): ?>
                        <div class="conflict-alert">
                          ⚠️ Conflict detected
                        </div>
                      <?php endif; ?>
                    </td>
                    <td><?= parseRoomDetails($booking['rooms']) ?></td>
                    <td><?= $booking['pax'] ?> pax</td>
                    <td><strong class="text-success">₱<?= number_format($booking['total_amount'], 2) ?></strong></td>
                    <td>
                      <span class="status-badge status-<?= strtolower($booking['status']) ?>">
                        <?= $booking['status'] ?>
                      </span>
                    </td>
                    <td>
                      <div class="action-buttons">
                        <form method="POST" class="d-flex gap-1">
                          <input type="hidden" name="booking_id" value="<?= $booking['booking_id'] ?>">
                          
                          <?php if ($booking['status'] === 'Pending'): ?>
                            <button type="submit" name="update_status" value="Confirmed" class="btn btn-sm btn-success" title="Confirm Booking">
                              <i class="fas fa-check"></i> Confirm
                            </button>
                            <button type="submit" name="update_status" value="Cancelled" class="btn btn-sm btn-danger" title="Cancel Booking">
                              <i class="fas fa-times"></i> Cancel
                            </button>
                            
                          <?php elseif ($booking['status'] === 'Confirmed'): ?>
                            <button type="submit" name="update_status" value="Checked-in" class="btn btn-sm btn-info" title="Check-in Guest">
                              <i class="fas fa-sign-in-alt"></i> Check-in
                            </button>
                            <button type="submit" name="update_status" value="Cancelled" class="btn btn-sm btn-danger" title="Cancel Booking">
                              <i class="fas fa-times"></i> Cancel
                            </button>
                            
                          <?php elseif ($booking['status'] === 'Checked-in'): ?>
                            <button type="submit" name="update_status" value="Completed" class="btn btn-sm btn-success" title="Check-out Guest">
                              <i class="fas fa-sign-out-alt"></i> Check-out
                            </button>
                            
                          <?php elseif (in_array($booking['status'], ['Completed', 'Cancelled'])): ?>
                            <span class="text-muted small">Finalized</span>
                          <?php endif; ?>
                        </form>
                        
                        <button class="btn btn-sm btn-warning" onclick="viewBookingDetails(<?= $booking['booking_id'] ?>)" title="View Details">
                          <i class="fas fa-eye"></i> View
                        </button>
                      </div>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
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

    <!-- BOOKING DETAILS MODAL -->
    <div class="modal fade" id="bookingDetailsModal" tabindex="-1" aria-labelledby="bookingDetailsModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title"><i class="fas fa-eye"></i> Booking Details</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <div id="bookingDetailsContent">
              <!-- Content will be loaded here by JavaScript -->
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          </div>
        </div>
      </div>
    </div>


<?php
// CLOSE THE DATABASE CONNECTION HERE - after all database operations are complete
$conn->close();
?>
  
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Mobile menu functionality
const mobileMenuToggle = document.getElementById('mobileMenuToggle');
const sidebar = document.querySelector('.sidebar');

if (mobileMenuToggle && sidebar) {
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

function closeAlert(element) {
    const alert = element.closest('.alert');
    if (alert) {
        alert.classList.add('fade-out');
        setTimeout(() => {
            alert.remove();
        }, 300);
    }
}


function showCustomAlert(message, type = 'success') {
    const alertContainer = document.getElementById('alert-container');
    if (!alertContainer) {
        console.error('Alert container not found');
        return;
    }
    
    const alert = document.createElement('div');
    alert.className = `alert alert-${type}`;
    alert.innerHTML = `
        <i class="fas fa-${type === 'success' ? 'check' : type === 'error' ? 'exclamation' : 'info'}-circle"></i>
        <span>${message}</span>
        <button class="alert-close" onclick="closeAlert(this)">&times;</button>
    `;
    
    alertContainer.appendChild(alert);

    setTimeout(() => {
        closeAlert(alert);
    }, 5000);
}

// Add scroll indicator for mobile
function addScrollIndicator() {
    const scrollContainer = document.querySelector('.table-scroll-container');
    if (scrollContainer && window.innerWidth <= 768) {
        // Create scroll hint
        const scrollHint = document.createElement('div');
        scrollHint.className = 'scroll-hint';
        scrollHint.innerHTML = '<small class="text-muted"><i class="fas fa-arrows-left-right"></i> Scroll horizontally to see all columns</small>';
        scrollHint.style.cssText = 'text-align: center; padding: 0.5rem; background: #f8f9fa; border-top: 1px solid #dee2e6;';
        
        // Insert after the table container
        scrollContainer.parentNode.insertBefore(scrollHint, scrollContainer.nextSibling);
    }
}




// Initialize table scrolling
document.addEventListener('DOMContentLoaded', function() {
    updateTableContainers();
    addScrollIndicator();
    
    if (window.location.search.includes('updated=1')) {
        setTimeout(() => {
            if (window.history.replaceState) {
                const cleanUrl = window.location.pathname;
                window.history.replaceState(null, null, cleanUrl);
            }
        }, 100);
    }

    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            closeAlert(alert.querySelector('.alert-close') || alert);
        }, 5000);
    });

    const modal = document.getElementById('bookingDetailsModal');
    if (modal) {
        modal.addEventListener('hidden.bs.modal', function () {
            document.getElementById('bookingDetailsContent').innerHTML = '';
        });
    }

});


   
        function applyFilters() {
            const statusFilter = document.getElementById('statusFilter').value;
            const fromDate = document.getElementById('fromDate').value;
            const toDate = document.getElementById('toDate').value;
            
            const rows = document.querySelectorAll('.booking-row');
            
            rows.forEach(row => {
                let show = true;
                
        
                if (statusFilter && row.dataset.status !== statusFilter) {
                    show = false;
                }
          
                if (fromDate && row.dataset.date < fromDate) {
                    show = false;
                }
                if (toDate && row.dataset.date > toDate) {
                    show = false;
                }
                
                row.style.display = show ? 'grid' : 'none';
            });
        }
        
        function clearFilters() {
            document.getElementById('statusFilter').value = '';
            document.getElementById('fromDate').value = '';
            document.getElementById('toDate').value = '';
            
            const rows = document.querySelectorAll('.booking-row');
            rows.forEach(row => row.style.display = 'grid');
        }
        
   
       function openModal(modalId) {
    const modalElement = document.getElementById(modalId);
    if (modalElement) {
        const modal = new bootstrap.Modal(modalElement);
        modal.show();
    }
}

function closeModal(modalId) {
    const modalElement = document.getElementById(modalId);
    if (modalElement) {
        const modal = bootstrap.Modal.getInstance(modalElement);
        if (modal) {
            modal.hide();
        }
    }
}
function viewBookingDetails(bookingId) {
    // Show loading state
    const content = `
        <div class="text-center py-4">
            <i class="fas fa-spinner fa-spin fa-2x text-muted mb-3"></i>
            <p class="text-muted">Loading booking details...</p>
        </div>
    `;
    document.getElementById('bookingDetailsContent').innerHTML = content;
    
    // Open the modal
    openModal('bookingDetailsModal');
    
    // Fetch booking details
    fetch(`get_booking_details.php?booking_id=${bookingId}`)
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                document.getElementById('bookingDetailsContent').innerHTML = `
                    <div class="booking-details">
                        <div class="detail-section">
                            <h5><i class="fas fa-user"></i> Guest Information</h5>
                            <div class="row">
                                <div class="col-md-6 mb-2">
                                    <label class="form-label fw-semibold">Guest Name:</label>
                                    <div>${data.booking.guest_name || 'N/A'}</div>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <label class="form-label fw-semibold">Email:</label>
                                    <div>${data.booking.email || 'N/A'}</div>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <label class="form-label fw-semibold">Contact Number:</label>
                                    <div>${data.booking.contact_number || 'N/A'}</div>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <label class="form-label fw-semibold">Number of Guests:</label>
                                    <div>${data.booking.pax || '0'} pax</div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="detail-section">
                            <h5><i class="fas fa-calendar"></i> Booking Dates</h5>
                            <div class="row">
                                <div class="col-md-4 mb-2">
                                    <label class="form-label fw-semibold">Check-in:</label>
                                    <div>${data.formatted_check_in || 'N/A'}</div>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <label class="form-label fw-semibold">Check-out:</label>
                                    <div>${data.formatted_check_out || 'N/A'}</div>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <label class="form-label fw-semibold">Duration:</label>
                                    <div>${data.duration || '0'} night(s)</div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="detail-section">
                            <h5><i class="fas fa-bed"></i> Room Details</h5>
                            <div class="rooms-list">
                                ${data.room_details ? `
                                    <div class="list-group">
                                        ${data.room_details.split(', ').map(room => `
                                            <div class="list-group-item">${room}</div>
                                        `).join('')}
                                    </div>
                                ` : '<p class="text-muted">No room details available</p>'}
                            </div>
                        </div>
                        
                        <div class="detail-section">
                            <h5><i class="fas fa-money-bill"></i> Payment Information</h5>
                            <div class="row">
                                <div class="col-md-4 mb-2">
                                    <label class="form-label fw-semibold">Total Amount:</label>
                                    <div class="h5 text-success">₱${parseFloat(data.booking.total_amount || 0).toLocaleString()}</div>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <label class="form-label fw-semibold">Status:</label>
                                    <div>
                                        <span class="badge status-${(data.booking.status || '').toLowerCase()}">
                                            ${data.booking.status || 'Unknown'}
                                        </span>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <label class="form-label fw-semibold">Booking ID:</label>
                                    <div class="fw-bold">#${data.booking.booking_id || 'N/A'}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            } else {
                document.getElementById('bookingDetailsContent').innerHTML = `
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Error loading booking details:</strong> ${data.message || 'Unknown error occurred'}
                    </div>
                `;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            document.getElementById('bookingDetailsContent').innerHTML = `
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Error:</strong> Unable to load booking details. Please try again.
                </div>
            `;
        });
}

      
        window.onclick = function(event) {
            if (event.target.classList.contains('modal')) {
                event.target.style.display = 'none';
            }
        }
    </script>
</body>
</html>