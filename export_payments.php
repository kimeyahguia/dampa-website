<?php
// ==============================
// SESSION & AUTHENTICATION
// ==============================
session_start();
if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    header('Location: landing_page.php');
    exit;
}

// ==============================
// DATABASE CONNECTION
// ==============================
 require_once  'db_connect.php';

// ==============================
// APPLY THE SAME FILTERS AS payment_reports.php
// ==============================
$where_conditions = [];
$params = [];
$types = '';

// Status filter
$status_filter = $_GET['payment_status'] ?? '';
if ($status_filter && $status_filter !== 'all') {
    $where_conditions[] = 'p.payment_status = ?';
    $params[] = $status_filter;
    $types .= 's';
}

// Payment method filter
$method_filter = $_GET['payment_method'] ?? '';
if ($method_filter && $method_filter !== 'all') {
    $where_conditions[] = 'p.payment_method = ?';
    $params[] = $method_filter;
    $types .= 's';
}

// Date range filter
$date_from = $_GET['date_from'] ?? '';
$date_to = $_GET['date_to'] ?? '';
if ($date_from) {
    $where_conditions[] = 'DATE(p.payment_date) >= ?';
    $params[] = $date_from;
    $types .= 's';
}
if ($date_to) {
    $where_conditions[] = 'DATE(p.payment_date) <= ?';
    $params[] = $date_to;
    $types .= 's';
}

// Search filter
$search = $_GET['search'] ?? '';
if ($search) {
    $where_conditions[] = '(c.first_name LIKE ? OR c.last_name LIKE ? OR p.payment_id LIKE ?)';
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $types .= 'sss';
}

// Build WHERE clause
$where_clause = '';
if (!empty($where_conditions)) {
    $where_clause = 'WHERE ' . implode(' AND ', $where_conditions);
}

// ==============================
// FETCH PAYMENT DATA FOR EXPORT
// ==============================
$query = "SELECT p.*, 
                 c.first_name, 
                 c.last_name,
                 c.contact_number,
                 c.email,
                 b.booking_date
          FROM payments p
          LEFT JOIN customer c ON p.customer_id = c.customer_id
          LEFT JOIN bookings b ON p.booking_id = b.booking_id
          $where_clause 
          ORDER BY p.payment_date DESC";

$stmt = $conn->prepare($query);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$payments_result = $stmt->get_result();
$payments = $payments_result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// ==============================
// CALCULATE TOTALS FOR SUMMARY
// ==============================
$total_query = "SELECT 
    COUNT(*) as total_payments,
    SUM(amount) as total_amount,
    SUM(CASE WHEN payment_status = 'Completed' THEN amount ELSE 0 END) as completed_amount,
    SUM(CASE WHEN payment_status = 'Pending' THEN amount ELSE 0 END) as pending_amount
    FROM payments p $where_clause";

$stmt = $conn->prepare($total_query);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$totals = $stmt->get_result()->fetch_assoc();
$stmt->close();

// ==============================
// GENERATE EXCEL FILE
// ==============================

// Set headers for Excel download
header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment; filename="payment_reports_' . date('Y-m-d_H-i-s') . '.xls"');
header('Pragma: no-cache');
header('Expires: 0');

// Start Excel content
echo "<!DOCTYPE html>
<html>
<head>
    <meta charset='UTF-8'>
    <style>
        body { font-family: Arial, sans-serif; }
        table { border-collapse: collapse; width: 100%; }
        th { background-color: #f2f2f2; font-weight: bold; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        .summary { background-color: #e8f4fd; padding: 10px; margin-bottom: 20px; }
        .total-row { background-color: #f0f0f0; font-weight: bold; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
    </style>
</head>
<body>";

// Company Header
echo "<h1 style='text-align: center; color: #3d1202;'>DAMPA RESORT</h1>
      <h2 style='text-align: center; color: #6e3821;'>Payment Reports</h2>
      <p style='text-align: center;'>Generated on: " . date('F j, Y g:i A') . '</p>';

// Summary Section
echo "<div class='summary'>
        <h3>Summary</h3>
        <table>
            <tr>
                <td><strong>Total Payments:</strong></td>
                <td>" . ($totals['total_payments'] ?? 0) . '</td>
                <td><strong>Total Revenue:</strong></td>
                <td>₱' . number_format($totals['total_amount'] ?? 0, 2) . '</td>
            </tr>
            <tr>
                <td><strong>Completed Amount:</strong></td>
                <td>₱' . number_format($totals['completed_amount'] ?? 0, 2) . '</td>
                <td><strong>Pending Amount:</strong></td>
                <td>₱' . number_format($totals['pending_amount'] ?? 0, 2) . '</td>
            </tr>
        </table>
      </div>';

// Filter Information
$filter_info = [];
if ($status_filter && $status_filter !== 'all')
    $filter_info[] = "Status: $status_filter";
if ($method_filter && $method_filter !== 'all')
    $filter_info[] = "Method: $method_filter";
if ($date_from)
    $filter_info[] = "From: $date_from";
if ($date_to)
    $filter_info[] = "To: $date_to";
if ($search)
    $filter_info[] = "Search: $search";

if (!empty($filter_info)) {
    echo '<p><strong>Filters Applied:</strong> ' . implode(' | ', $filter_info) . '</p>';
}

// Payments Table
echo '<table>
        <thead>
            <tr>
                <th>Payment ID</th>
                <th>Customer Name</th>
                <th>Email</th>
                <th>Contact</th>
                <th>Booking ID</th>
                <th>Amount</th>
                <th>Method</th>
                <th>Status</th>
                <th>Payment Date</th>
            </tr>
        </thead>
        <tbody>';

if (empty($payments)) {
    echo "<tr>
            <td colspan='9' class='text-center'>No payments found</td>
          </tr>";
} else {
    foreach ($payments as $payment) {
        echo '<tr>
                <td>#' . $payment['payment_id'] . '</td>
                <td>' . htmlspecialchars($payment['first_name'] . ' ' . $payment['last_name']) . '</td>
                <td>' . htmlspecialchars($payment['email']) . '</td>
                <td>' . htmlspecialchars($payment['contact_number']) . '</td>
                <td>#' . $payment['booking_id'] . "</td>
                <td class='text-right'>₱" . number_format($payment['amount'], 2) . '</td>
                <td>' . htmlspecialchars($payment['payment_method']) . '</td>
                <td>' . htmlspecialchars($payment['payment_status']) . '</td>
                <td>' . date('M j, Y g:i A', strtotime($payment['payment_date'])) . '</td>
              </tr>';
    }

    // Total row
    echo "<tr class='total-row'>
            <td colspan='5'><strong>Total</strong></td>
            <td class='text-right'><strong>₱" . number_format($totals['total_amount'] ?? 0, 2) . "</strong></td>
            <td colspan='3'></td>
          </tr>";
}

echo '</tbody>
    </table>';

// Footer
echo "<div style='margin-top: 30px; font-size: 12px; color: #666;'>
        <p>Generated by: " . ($_SESSION['admin_name'] ?? 'System Administrator') . '</p>
        <p>Dampa Resort Management System</p>
      </div>';

echo '</body></html>';

// Close database connection
$conn->close();
exit;
?>