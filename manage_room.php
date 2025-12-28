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
function insert_audit_log($conn, $user_type, $user_id, $action_type, $description) {
    $stmt = $conn->prepare("INSERT INTO audit_logs (user_type, user_id, action_type, description, ip_address, user_agent) VALUES (?, ?, ?, ?, ?, ?)");
    
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';
    
    $user_id = $user_id ?? 0;
    
    $stmt->bind_param("sissss", $user_type, $user_id, $action_type, $description, $ip_address, $user_agent);
    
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
// ROOM MANAGEMENT FUNCTIONALITY
// ==============================
$message = '';

// Handle Add Room Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_room'])) {
    $room_name = trim($_POST['room_name']);
    $capacity = (int) $_POST['capacity'];
    $rate = (float) $_POST['rate'];
    $amenities = trim($_POST['amenities']);
    $status = $_POST['status'] ?? 'Available';
    $room_image = null;

    // Handle Image Upload
    if (!empty($_FILES['room_image']['name'])) {
        $target_dir = 'images/';  // Standardize to images folder
        if (!is_dir($target_dir))
            mkdir($target_dir, 0777, true);

        $file_name = basename($_FILES['room_image']['name']);
        $target_file = $target_dir . $file_name;  // Remove timestamp prefix for consistency

        $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
        $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        if (in_array($file_type, $allowed_types)) {
            if (move_uploaded_file($_FILES['room_image']['tmp_name'], $target_file)) {
                $room_image = basename($target_file);  // Store just filename without timestamp
            } else {
                $message = "<div class='alert alert-danger'>❌ Failed to upload image.</div>";
            }
        } else {
            $message = "<div class='alert alert-danger'>❌ Invalid image format. Only JPG, PNG, or GIF allowed.</div>";
        }
    }
    // Insert into Database
    if (empty($message)) {
        $stmt = $conn->prepare('
            INSERT INTO rooms (room_name, capacity, rate, amenities, status, room_image)
            VALUES (?, ?, ?, ?, ?, ?)
        ');
        $stmt->bind_param('sidsss', $room_name, $capacity, $rate, $amenities, $status, $room_image);

        if ($stmt->execute()) {
            $new_room_id = $stmt->insert_id;
            
            // AUDIT LOG: Room added
            insert_audit_log(
                $conn, 
                'ADMIN', 
                $admin_id, 
                'ROOM_ADDED', 
                "Admin {$admin['first_name']} {$admin['last_name']} added new room: {$room_name} (ID: {$new_room_id}) - Capacity: {$capacity}, Rate: ₱{$rate}, Status: {$status}"
            );
            
            $message = "<div class='alert alert-success'>✅ Room added successfully!</div>";
        } else {
            $message = "<div class='alert alert-danger'>❌ Database error: " . htmlspecialchars($stmt->error) . '</div>';
        }
        $stmt->close();
    }
}

// Handle Edit Room Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_room'])) {
    $room_id = (int) $_POST['room_id'];
    $room_name = trim($_POST['room_name']);
    $capacity = (int) $_POST['capacity'];
    $rate = (float) $_POST['rate'];
    $amenities = trim($_POST['amenities']);
    $status = $_POST['status'] ?? 'Available';

    // Get current room data to preserve image if not changed and for audit log
    $current_room = $conn->query("SELECT * FROM rooms WHERE id = $room_id")->fetch_assoc();
    $room_image = $current_room['room_image'];

    // Handle Image Upload if new file provided
    if (!empty($_FILES['room_image']['name'])) {
        $target_dir = 'images/';
        if (!is_dir($target_dir))
            mkdir($target_dir, 0777, true);

        $file_name = basename($_FILES['room_image']['name']);
        $target_file = $target_dir . $file_name;

        $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
        $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        if (in_array($file_type, $allowed_types)) {
            if (move_uploaded_file($_FILES['room_image']['tmp_name'], $target_file)) {
                // Delete old image if it exists and is different from new one
                if (!empty($room_image) && $room_image !== $file_name) {
                    $old_upload_path = 'uploads/' . $room_image;
                    $old_images_path = 'images/' . $room_image;

                    if (file_exists($old_upload_path))
                        unlink($old_upload_path);
                    if (file_exists($old_images_path))
                        unlink($old_images_path);
                }
                $room_image = $file_name;
            } else {
                $message = "<div class='alert alert-danger'>❌ Failed to upload image.</div>";
            }
        } else {
            $message = "<div class='alert alert-danger'>❌ Invalid image format. Only JPG, PNG, or GIF allowed.</div>";
        }
    }

    // Update database
    if (empty($message)) {
        $stmt = $conn->prepare('
            UPDATE rooms SET room_name=?, capacity=?, rate=?, amenities=?, status=?, room_image=?
            WHERE id=?
        ');
        $stmt->bind_param('sidsssi', $room_name, $capacity, $rate, $amenities, $status, $room_image, $room_id);

        if ($stmt->execute()) {
            // AUDIT LOG: Room updated
            $changes = [];
            if ($current_room['room_name'] !== $room_name) $changes[] = "name: '{$current_room['room_name']}' → '{$room_name}'";
            if ($current_room['capacity'] != $capacity) $changes[] = "capacity: {$current_room['capacity']} → {$capacity}";
            if ($current_room['rate'] != $rate) $changes[] = "rate: ₱{$current_room['rate']} → ₱{$rate}";
            if ($current_room['amenities'] !== $amenities) $changes[] = "amenities updated";
            if ($current_room['status'] !== $status) $changes[] = "status: '{$current_room['status']}' → '{$status}'";
            if (!empty($_FILES['room_image']['name'])) $changes[] = "image updated";
            
            $change_description = !empty($changes) ? "Changes: " . implode(', ', $changes) : "No changes detected";
            
            insert_audit_log(
                $conn, 
                'ADMIN', 
                $admin_id, 
                'ROOM_UPDATED', 
                "Admin {$admin['first_name']} {$admin['last_name']} updated room #{$room_id} ({$room_name}). {$change_description}"
            );
            
            $message = "<div class='alert alert-success'>✅ Room updated successfully!</div>";
        } else {
            $message = "<div class='alert alert-danger'>❌ Database error: " . htmlspecialchars($stmt->error) . '</div>';
        }
        $stmt->close();

        // Refresh the page to show updated data
        echo "<script>setTimeout(() => window.location.href = 'manage_room.php', 1000);</script>";
    }
}

// Handle AJAX request for room data (for the edit modal)
if (isset($_GET['get_room_data']) && isset($_GET['room_id'])) {
    $room_id = (int) $_GET['room_id'];
    $room_data = $conn->query("SELECT * FROM rooms WHERE id = $room_id")->fetch_assoc();
    header('Content-Type: application/json');
    echo json_encode($room_data);
    exit;
}

// Handle Delete Room
if (isset($_GET['delete_id'])) {
    $delete_id = (int) $_GET['delete_id'];

    // Get room details for audit log before deletion
    $room_to_delete = $conn->query("SELECT * FROM rooms WHERE id = $delete_id")->fetch_assoc();
    
    $imgResult = $conn->query("SELECT room_image FROM rooms WHERE id = $delete_id");
    if ($imgRow = $imgResult->fetch_assoc()) {
        if (!empty($imgRow['room_image'])) {
            $image_filename = $imgRow['room_image'];
            $has_timestamp = preg_match('/^\d+_/', $image_filename);

            // Delete from both possible locations
            $locations = ['uploads/', 'images/'];
            foreach ($locations as $location) {
                $file_path = $location . $image_filename;
                if (file_exists($file_path)) {
                    unlink($file_path);
                }
            }
        }
    }

    $conn->query("DELETE FROM rooms WHERE id = $delete_id");
    
    // AUDIT LOG: Room deleted
    if ($room_to_delete) {
        insert_audit_log(
            $conn, 
            'ADMIN', 
            $admin_id, 
            'ROOM_DELETED', 
            "Admin {$admin['first_name']} {$admin['last_name']} deleted room #{$delete_id} ({$room_to_delete['room_name']}) - Capacity: {$room_to_delete['capacity']}, Rate: ₱{$room_to_delete['rate']}"
        );
    }
    
    header('Location: manage_room.php');
    exit;
}

// Handle Toggle Status
if (isset($_GET['toggle_id'])) {
    $toggle_id = (int) $_GET['toggle_id'];
    $result = $conn->query("SELECT * FROM rooms WHERE id = $toggle_id");
    if ($row = $result->fetch_assoc()) {
        $old_status = $row['status'];
        $new_status = ($row['status'] === 'Available') ? 'Not Available' : 'Available';
        $stmt = $conn->prepare('UPDATE rooms SET status = ? WHERE id = ?');
        $stmt->bind_param('si', $new_status, $toggle_id);
        $stmt->execute();
        $stmt->close();
        
        // AUDIT LOG: Room status toggled
        insert_audit_log(
            $conn, 
            'ADMIN', 
            $admin_id, 
            'ROOM_STATUS_CHANGE', 
            "Admin {$admin['first_name']} {$admin['last_name']} changed room #{$toggle_id} ({$row['room_name']}) status from '{$old_status}' to '{$new_status}'"
        );
    }
    header('Location: manage_room.php');
    exit;
}

// Fetch all rooms
$rooms = $conn->query('SELECT * FROM rooms ORDER BY id DESC');

// Calculate totals for stats
$total_rooms = $conn->query('SELECT COUNT(*) as total FROM rooms')->fetch_assoc()['total'];
$available_rooms = $conn->query("SELECT COUNT(*) as available FROM rooms WHERE status = 'Available'")->fetch_assoc()['available'];
$occupied_rooms = $conn->query("SELECT COUNT(*) as occupied FROM rooms WHERE status = 'Not Available'")->fetch_assoc()['occupied'];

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
    "Admin {$admin['first_name']} {$admin['last_name']} accessed Room Management page"
);

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Room Management | Dampa Resort</title>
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

        .room-img { 
            width: 80px; 
            height: 60px; 
            object-fit: cover; 
            border-radius: 6px; 
            border: 2px solid var(--brown-light);
        }
        .amenities-cell {
            max-width: 200px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .amenities-cell:hover {
            white-space: normal;
            overflow: visible;
        }
   /* ==================== */
/* MOBILE RESPONSIVE TABLES */
/* ==================== */
@media (max-width: 768px) {
    /* Recent Bookings table mobile styles */
    .table-responsive {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }
    
    /* ROOMS TABLE SPECIFIC STYLES */
    .table-container .custom-table {
        min-width: 800px !important;
    }
    
    /* Rooms table column widths */
    .custom-table th:nth-child(1),
    .custom-table td:nth-child(1) { min-width: 80px; } /* ID */
    .custom-table th:nth-child(2),
    .custom-table td:nth-child(2) { min-width: 100px; } /* Room Image */
    .custom-table th:nth-child(3),
    .custom-table td:nth-child(3) { min-width: 150px; } /* Room Name */
    .custom-table th:nth-child(4),
    .custom-table td:nth-child(4) { min-width: 120px; } /* Capacity */
    .custom-table th:nth-child(5),
    .custom-table td:nth-child(5) { min-width: 130px; } /* Rate */
    .custom-table th:nth-child(6),
    .custom-table td:nth-child(6) { min-width: 200px; } /* Amenities */
    .custom-table th:nth-child(7),
    .custom-table td:nth-child(7) { min-width: 140px; } /* Status */
    .custom-table th:nth-child(8),
    .custom-table td:nth-child(8) { min-width: 120px; } /* Actions */
    
    /* Compact room image display on mobile */
    .room-img {
        width: 60px !important;
        height: 45px !important;
        object-fit: cover;
    }
    
    /* Compact amenities display */
    .amenities-cell {
        font-size: 0.85rem;
        line-height: 1.3;
        max-width: 200px;
        word-wrap: break-word;
    }
    
    /* Compact buttons for mobile */
    .btn-sm {
        padding: 0.25rem 0.4rem !important;
        font-size: 0.75rem !important;
    }
    
    /* Compact table cells */
    .custom-table tbody td {
        padding: 8px 6px !important;
        font-size: 0.85rem !important;
    }
    
    /* Compact table header */
    .custom-table thead th {
        padding: 10px 6px !important;
        font-size: 0.8rem !important;
    }
    
    /* Your existing styles for other tables... */
    .custom-table {
        min-width: 800px !important;
    }
    
    /* Column widths for bookings table on mobile */
    .custom-table th:nth-child(1),
    .custom-table td:nth-child(1) { min-width: 100px; } /* Booking ID */
    .custom-table th:nth-child(2),
    .custom-table td:nth-child(2) { min-width: 150px; } /* Guest Name */
    .custom-table th:nth-child(3),
    .custom-table td:nth-child(3) { min-width: 200px; } /* Room */
    .custom-table th:nth-child(4),
    .custom-table td:nth-child(4) { min-width: 150px; } /* Check-In */
    .custom-table th:nth-child(5),
    .custom-table td:nth-child(5) { min-width: 150px; } /* Check-Out */
    .custom-table th:nth-child(6),
    .custom-table td:nth-child(6) { min-width: 100px; } /* Nights */
    .custom-table th:nth-child(7),
    .custom-table td:nth-child(7) { min-width: 120px; } /* Status */
    
    /* Scroll hints for mobile */
    .table-container::after {
        content: "← Scroll horizontally →";
        display: block;
        text-align: center;
        padding: 0.5rem;
        background: #f8f9fa;
        color: #6c757d;
        font-size: 0.8rem;
        border-top: 1px solid #dee2e6;
        margin-top: 0.5rem;
    }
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
      <a href="booking_management.php" class="nav-link"><i class="fas fa-calendar-check"></i> Bookings</a>
      <a href="manage_room.php" class="nav-link active"><i class="fas fa-bed"></i> Rooms</a>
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
      <h2><i class="fas fa-bed"></i> Room Management</h2>
      <p>Manage all resort rooms, availability, and pricing</p>
    </div>

    <!-- STATS CARDS -->
    <div class="stats-grid">
      <div class="stats-card">
        <div class="stats-icon">
          <i class="fas fa-door-open"></i>
        </div>
        <h6>Total Rooms</h6>
        <h3><?= $total_rooms ?></h3>
      </div>
      <div class="stats-card">
        <div class="stats-icon">
          <i class="fas fa-check-circle"></i>
        </div>
        <h6>Available</h6>
        <h3><?= $available_rooms ?></h3>
      </div>
      <div class="stats-card">
        <div class="stats-icon">
          <i class="fas fa-times-circle"></i>
        </div>
        <h6>Not Available</h6>
        <h3><?= $occupied_rooms ?></h3>
      </div>
      <div class="stats-card">
        <div class="stats-icon">
          <i class="fas fa-plus-circle"></i>
        </div>
        <h6>Add New</h6>
        <h3><button class="btn btn-admin btn-sm" data-bs-toggle="modal" data-bs-target="#addRoomModal">Add Room</button></h3>
      </div>
    </div>

   <!-- ROOMS TABLE -->
<div class="table-container">
  <div class="section-header">
    <h4><i class="fas fa-list"></i> Rooms List</h4>
    <div class="d-flex gap-2">
      <button class="btn btn-admin" data-bs-toggle="modal" data-bs-target="#addRoomModal">
        <i class="fas fa-plus"></i> Add New Room
      </button>
    </div>
  </div>
  
  <?php if ($message) echo $message; ?>
  
  <!-- USE BOOTSTRAP TABLE-RESPONSIVE LIKE YOUR WORKING EXAMPLE -->
  <div class="table-responsive">
    <table class="table custom-table">
      <thead>
        <tr>
          <th>ID</th>
          <th>Room Image</th>
          <th>Room Name</th>
          <th>Capacity</th>
          <th>Rate</th>
          <th>Amenities</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($rooms->num_rows > 0): ?>
          <?php while ($room = $rooms->fetch_assoc()): ?>
            <tr>
              <td><strong>#<?= $room['id'] ?></strong></td>
              <td>
                <?php if (!empty($room['room_image'])): ?>
                  <?php
                  $image_filename = $room['room_image'];
                  $has_timestamp = preg_match('/^\d+_/', $image_filename);
                  
                  if ($has_timestamp) {
                      $image_path = 'uploads/' . $image_filename;
                  } else {
                      $image_path = 'images/' . $image_filename;
                  }
                  
                  if (!file_exists($image_path)) {
                      if ($has_timestamp) {
                          $image_path = 'images/' . $image_filename;
                      } else {
                          $image_path = 'uploads/' . $image_filename;
                      }
                  }
                  ?>
                  
                  <?php if (file_exists($image_path)): ?>
                    <img src="<?= $image_path ?>" class="room-img" alt="Room Image">
                  <?php else: ?>
                    <div class="text-center text-muted">
                      <i class="fas fa-image fa-2x"></i>
                      <br><small>Image not found</small>
                    </div>
                  <?php endif; ?>
                <?php else: ?>
                  <div class="text-center text-muted">
                    <i class="fas fa-image fa-2x"></i>
                    <br><small>No Image</small>
                  </div>
                <?php endif; ?>
              </td>
              <td>
                <strong><?= htmlspecialchars($room['room_name']) ?></strong>
              </td>
              <td>
                <span class="badge bg-info">
                  <i class="fas fa-users"></i> <?= $room['capacity'] ?> pax
                </span>
              </td>
              <td>
                <strong class="text-success">₱<?= number_format($room['rate'], 2) ?></strong>
                <br><small class="text-muted">per night</small>
              </td>
              <td class="amenities-cell" title="<?= htmlspecialchars($room['amenities']) ?>">
                <?= htmlspecialchars($room['amenities']) ?>
              </td>
              <td>
                <a href="?toggle_id=<?= $room['id'] ?>" class="btn btn-sm <?= $room['status'] == 'Available' ? 'btn-success' : 'btn-warning' ?>">
                  <i class="fas fa-<?= $room['status'] == 'Available' ? 'check' : 'times' ?>"></i>
                  <?= $room['status'] ?>
                </a>
              </td>
              <td>
                <button class="btn btn-sm btn-outline-primary" onclick="editRoom(<?= $room['id'] ?>, event)">
                  <i class="fas fa-edit"></i>
                </button>
                <a href="?delete_id=<?= $room['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this room?');">
                  <i class="fas fa-trash"></i>
                </a>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr>
            <td colspan="8" class="text-center py-4">
              <i class="fas fa-bed fa-2x text-muted mb-2"></i>
              <p class="text-muted">No rooms found. Add your first room!</p>
              <button class="btn btn-admin" data-bs-toggle="modal" data-bs-target="#addRoomModal">
                <i class="fas fa-plus"></i> Add First Room
              </button>
            </td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
    <!-- ADD ROOM MODAL -->
    <div class="modal fade" id="addRoomModal" tabindex="-1" aria-labelledby="addRoomModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="add_room" value="1">
            <div class="modal-header">
              <h5 class="modal-title"><i class="fas fa-plus-circle"></i> Add New Room</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label">Room Name</label>
                  <input type="text" name="room_name" class="form-control" placeholder="e.g., Deluxe Room, Family Suite" required>
                </div>
                <div class="col-md-3">
                  <label class="form-label">Capacity (pax)</label>
                  <input type="number" name="capacity" class="form-control" min="1" max="20" required>
                </div>
                <div class="col-md-3">
                  <label class="form-label">Rate (₱)</label>
                  <input type="number" name="rate" class="form-control" step="0.01" min="0" placeholder="0.00" required>
                </div>
                <div class="col-12">
                  <label class="form-label">Amenities & Description</label>
                  <textarea name="amenities" class="form-control" rows="3" placeholder="Aircon, Private Bathroom, Free WiFi, TV, etc."></textarea>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Status</label>
                  <select name="status" class="form-control">
                    <option value="Available" selected>Available</option>
                    <option value="Not Available">Not Available</option>
                  </select>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Room Image</label>
                  <input type="file" name="room_image" class="form-control" accept="image/*">
                  <small class="text-muted">Optional: JPG, PNG, or GIF</small>
                </div>
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="btn btn-admin"><i class="fas fa-save"></i> Save Room</button>
            </div>
          </form>
        </div>
      </div>
    </div>

        <!-- EDIT ROOM MODAL -->
        <div class="modal fade" id="editRoomModal" tabindex="-1" aria-labelledby="editRoomModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <form method="POST" enctype="multipart/form-data" id="editRoomForm">
            <input type="hidden" name="edit_room" value="1">
            <input type="hidden" name="room_id" id="edit_room_id">
            <div class="modal-header">
              <h5 class="modal-title"><i class="fas fa-edit"></i> Edit Room</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label">Room Name</label>
                  <input type="text" name="room_name" id="edit_room_name" class="form-control" required>
                </div>
                <div class="col-md-3">
                  <label class="form-label">Capacity (pax)</label>
                  <input type="number" name="capacity" id="edit_capacity" class="form-control" min="1" max="20" required>
                </div>
                <div class="col-md-3">
                  <label class="form-label">Rate (₱)</label>
                  <input type="number" name="rate" id="edit_rate" class="form-control" step="0.01" min="0" required>
                </div>
                <div class="col-12">
                  <label class="form-label">Amenities & Description</label>
                  <textarea name="amenities" id="edit_amenities" class="form-control" rows="3"></textarea>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Status</label>
                  <select name="status" id="edit_status" class="form-control">
                    <option value="Available">Available</option>
                    <option value="Not Available">Not Available</option>
                  </select>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Room Image</label>
                  <input type="file" name="room_image" class="form-control" accept="image/*">
                  <small class="text-muted">Leave empty to keep current image</small>
                  <div id="current_image" class="mt-2 text-center"></div>
                </div>
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="btn btn-admin"><i class="fas fa-save"></i> Update Room</button>
            </div>
          </form>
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

// Room functions
async function editRoom(roomId) {
    try {
        // Show loading state
        const editBtn = event.target;
        const originalHtml = editBtn.innerHTML;
        editBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
        editBtn.disabled = true;
        
        // Fetch room data
        const response = await fetch(`manage_room.php?get_room_data=1&room_id=${roomId}`);
        const room = await response.json();
        
        // Populate the edit form
        document.getElementById('edit_room_id').value = room.id;
        document.getElementById('edit_room_name').value = room.room_name;
        document.getElementById('edit_capacity').value = room.capacity;
        document.getElementById('edit_rate').value = room.rate;
        document.getElementById('edit_amenities').value = room.amenities;
        document.getElementById('edit_status').value = room.status;
        
        // Show current image preview
        const currentImageDiv = document.getElementById('current_image');
        if (room.room_image) {
            // Determine correct image path
            const hasTimestamp = /^\d+_/.test(room.room_image);
            const imagePath = hasTimestamp ? `uploads/${room.room_image}` : `images/${room.room_image}`;
            
            currentImageDiv.innerHTML = `
                <small class="text-muted">Current Image:</small><br>
                <img src="${imagePath}" class="room-img mt-1" alt="Current Room Image" 
                     onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                <div style="display: none;" class="text-muted">
                    <i class="fas fa-image"></i> Image not found
                </div>
            `;
        } else {
            currentImageDiv.innerHTML = '<small class="text-muted">No current image</small>';
        }
        
        // Show the modal
        const editModal = new bootstrap.Modal(document.getElementById('editRoomModal'));
        editModal.show();
        
    } catch (error) {
        console.error('Error fetching room data:', error);
        alert('Error loading room data. Please try again.');
    } finally {
        // Reset button state
        setTimeout(() => {
            editBtn.innerHTML = originalHtml;
            editBtn.disabled = false;
        }, 500);
    }
}

document.addEventListener('DOMContentLoaded', function() {
    updateTableContainers();
    const editForm = document.getElementById('editRoomForm');
    if (editForm) {
        editForm.addEventListener('submit', function(e) {
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Updating...';
            submitBtn.disabled = true;
            
            // Form will submit normally, button will reset on page reload
        });
    }
});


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

window.addEventListener('resize', updateTableContainers);
</script>
</body>
</html>