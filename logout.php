<?php
session_start();

// Include database connection
 require_once  'db_connect.php';

// Function to insert audit log (same as login)
function insert_audit_log($conn, $user_type, $user_id, $action_type, $description)
{
    $stmt = $conn->prepare('INSERT INTO audit_logs (user_type, user_id, action_type, description, ip_address, user_agent) VALUES (?, ?, ?, ?, ?, ?)');

    $ip_address = $_SERVER['REMOTE_ADDR'];
    $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';

    // Convert NULL to 0 for user_id
    $user_id = $user_id ?? 0;

    $stmt->bind_param('sissss', $user_type, $user_id, $action_type, $description, $ip_address, $user_agent);

    $stmt->execute();
    $stmt->close();
}

// Get admin info before destroying session for audit log
$admin_id = $_SESSION['admin_id'] ?? null;
$admin_name = $_SESSION['admin_name'] ?? 'Unknown Admin';

// Insert logout audit log if admin was logged in
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    insert_audit_log(
        $conn,
        'ADMIN',
        $admin_id,
        'LOGOUT',
        "Admin {$admin_name} logged out successfully"
    );
}

// Completely destroy the session
$_SESSION = [];
session_unset();
session_destroy();

// Prevent back button caching - more comprehensive headers
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Cache-Control: post-check=0, pre-check=0', false);
header('Pragma: no-cache');
header('Expires: Thu, 01 Jan 1970 00:00:00 GMT');

// Close database connection
$conn->close();

// Redirect to landing page
header('Location: landing_page.php');
exit;
?>