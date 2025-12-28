<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

$customer_id = $_GET['id'] ?? $_SESSION['customer_id'] ?? null;


     require_once  'db_connect.php';
     
    // Verify if user exists
    $stmt = $conn->prepare("SELECT customer_id FROM customer WHERE customer_id = ?");
    $stmt->bind_param("i", $customer_id);
    $stmt->execute();
    $stmt->store_result();

    // If valid, auto-login the user
    if ($stmt->num_rows > 0) {
        $_SESSION['customer_id'] = $customer_id;
    }

    $stmt->close();
    $conn->close();


// Handle AJAX requests
if (isset($_GET['ajax'])) {
    header('Content-Type: application/json');
    
    $conn = new mysqli('localhost', 'root', '', 'dampa_booking');
    if ($conn->connect_error) {
        die(json_encode(['error' => 'Connection failed: ' . $conn->connect_error]));
    }
    
    $action = $_GET['action'] ?? '';
    
    switch($action) {
        case 'get_all':
            $query = "SELECT 
                        b.booking_id as id,
                        b.check_in as checkIn,
                        b.check_out as checkOut,
                        b.num_guests as guests,
                        b.total_amount,
                        b.status,
                        b.created_at,
                        CONCAT(c.first_name, ' ', c.last_name) as guest_name,
                        c.email as guest_email,
                        c.phone as guest_phone,
                        r.room_name,
                        r.price_per_night
                      FROM bookings b
                      JOIN customer c ON b.customer_id = c.customer_id
                      JOIN rooms r ON b.room_id = r.room_id
                      ORDER BY b.created_at DESC";
            
            $result = $conn->query($query);
            $bookings = [];
            
            if ($result) {
                while ($row = $result->fetch_assoc()) {
                    $bookings[] = [
                        'id' => $row['id'],
                        'guest' => [
                            'name' => $row['guest_name'],
                            'email' => $row['guest_email'],
                            'phone' => $row['guest_phone']
                        ],
                        'checkIn' => $row['checkIn'],
                        'checkOut' => $row['checkOut'],
                        'room' => [
                            'name' => $row['room_name'],
                            'price' => $row['price_per_night']
                        ],
                        'guests' => $row['guests'],
                        'status' => $row['status']
                    ];
                }
            }
            
            echo json_encode(['success' => true, 'data' => $bookings]);
            break;
            
        case 'get_stats':
            $query = "SELECT 
                        COUNT(*) as total,
                        SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
                        SUM(CASE WHEN status = 'confirmed' THEN 1 ELSE 0 END) as confirmed,
                        SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed,
                        SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled
                      FROM bookings";
            
            $result = $conn->query($query);
            if ($result) {
                $stats = $result->fetch_assoc();
                echo json_encode(['success' => true, 'data' => $stats]);
            }
            break;
            
        case 'update_status':
            $data = json_decode(file_get_contents('php://input'), true);
            $booking_id = $data['booking_id'] ?? 0;
            $new_status = $data['status'] ?? '';
            
            if ($booking_id && $new_status) {
                $stmt = $conn->prepare("UPDATE bookings SET status = ? WHERE booking_id = ?");
                $stmt->bind_param('si', $new_status, $booking_id);
                
                if ($stmt->execute()) {
                    echo json_encode(['success' => true, 'message' => 'Status updated']);
                } else {
                    echo json_encode(['error' => 'Failed to update']);
                }
                $stmt->close();
            }
            break;
    }
    
    $conn->close();
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking History - Admin Panel</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #2d1b4e 0%, #4a2c6f 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .header {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            padding: 20px 30px;
            border-radius: 10px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header h1 {
            color: white;
            font-size: 24px;
            font-weight: 600;
        }

        .logout-btn {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            transition: background 0.3s;
        }

        .logout-btn:hover {
            background: #c0392b;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: linear-gradient(135deg, #f4e4c1 0%, #e8d4a8 100%);
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            border-top: 4px solid #d4a574;
        }

        .stat-number {
            font-size: 36px;
            font-weight: bold;
            color: #4a2c2a;
            margin-bottom: 10px;
        }

        .stat-label {
            color: #6b4423;
            font-size: 14px;
            font-weight: 500;
        }

        .filters-section {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .filters-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            align-items: end;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .filter-group label {
            font-size: 13px;
            font-weight: 600;
            color: #4a2c2a;
        }

        .filter-group select,
        .filter-group input {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
            background: white;
        }

        .filter-buttons {
            display: flex;
            gap: 10px;
        }

        .apply-btn {
            background: #e67e22;
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            transition: background 0.3s;
        }

        .apply-btn:hover {
            background: #d35400;
        }

        .clear-btn {
            background: #95a5a6;
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            transition: background 0.3s;
        }

        .clear-btn:hover {
            background: #7f8c8d;
        }

        .table-container {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: #4a2c2a;
        }

        thead th {
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 600;
            font-size: 13px;
        }

        tbody tr {
            border-bottom: 1px solid #f0f0f0;
            transition: background 0.2s;
        }

        tbody tr:hover {
            background: #f8f8f8;
        }

        tbody tr.completed-row {
            background: #fef5e7;
        }

        tbody tr.cancelled-row {
            background: #fadbd8;
        }

        tbody tr.pending-row {
            background: #ebf5fb;
        }

        tbody td {
            padding: 15px;
            font-size: 13px;
            color: #333;
        }

        .guest-info {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .guest-name {
            font-weight: 600;
            color: #4a2c2a;
        }

        .guest-contact {
            color: #666;
            font-size: 12px;
        }

        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            display: inline-block;
        }

        .status-completed {
            background: #d4edda;
            color: #155724;
        }

        .status-pending {
            background: #cce5ff;
            color: #004085;
        }

        .status-confirmed {
            background: #d1ecf1;
            color: #0c5460;
        }

        .status-cancelled {
            background: #f8d7da;
            color: #721c24;
        }

        .action-btn {
            background: #3498db;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 12px;
            margin-right: 5px;
            transition: background 0.3s;
        }

        .action-btn:hover {
            background: #2980b9;
        }

        .loading {
            text-align: center;
            padding: 40px;
            color: #666;
            font-size: 16px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>📋 Booking History - Admin Panel</h1>
        <button class="logout-btn" onclick="logout()">🔓 Logout</button>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-number" id="totalBookings">0</div>
            <div class="stat-label">Total Bookings</div>
        </div>
        <div class="stat-card">
            <div class="stat-number" id="pendingCount">0</div>
            <div class="stat-label">Pending</div>
        </div>
        <div class="stat-card">
            <div class="stat-number" id="confirmedCount">0</div>
            <div class="stat-label">Confirmed</div>
        </div>
        <div class="stat-card">
            <div class="stat-number" id="completedCount">0</div>
            <div class="stat-label">Completed</div>
        </div>
        <div class="stat-card">
            <div class="stat-number" id="cancelledCount">0</div>
            <div class="stat-label">Cancelled</div>
        </div>
    </div>

    <div class="filters-section">
        <div class="filters-grid">
            <div class="filter-group">
                <label>Status</label>
                <select id="statusFilter">
                    <option value="">All Status</option>
                    <option value="pending">Pending</option>
                    <option value="confirmed">Confirmed</option>
                    <option value="completed">Completed</option>
                    <option value="cancelled">Cancelled</option>
                </select>
            </div>
            <div class="filter-group">
                <label>From Date</label>
                <input type="date" id="fromDate">
            </div>
            <div class="filter-group">
                <label>To Date</label>
                <input type="date" id="toDate">
            </div>
            <div class="filter-group">
                <label>Guest Name</label>
                <input type="text" id="guestSearch" placeholder="Search by name...">
            </div>
            <div class="filter-buttons">
                <button class="apply-btn" onclick="applyFilters()">Apply Filters</button>
                <button class="clear-btn" onclick="clearFilters()">Clear</button>
            </div>
        </div>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Guest</th>
                    <th>Check-in / Check-out</th>
                    <th>Room</th>
                    <th>Guests</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="bookingsTable">
                <tr>
                    <td colspan="8" class="loading">Loading bookings...</td>
                </tr>
            </tbody>
        </table>
    </div>

    <script>
        let allBookings = [];

        async function loadBookings() {
            try {
                const response = await fetch('?ajax=1&action=get_all');
                const result = await response.json();
                
                if (result.success) {
                    allBookings = result.data;
                    renderBookings(allBookings);
                    loadStats();
                }
            } catch (error) {
                console.error('Error loading bookings:', error);
                document.getElementById('bookingsTable').innerHTML = 
                    '<tr><td colspan="8" class="loading">Error loading bookings</td></tr>';
            }
        }

        async function loadStats() {
            try {
                const response = await fetch('?ajax=1&action=get_stats');
                const result = await response.json();
                
                if (result.success) {
                    const stats = result.data;
                    document.getElementById('totalBookings').textContent = stats.total || 0;
                    document.getElementById('pendingCount').textContent = stats.pending || 0;
                    document.getElementById('confirmedCount').textContent = stats.confirmed || 0;
                    document.getElementById('completedCount').textContent = stats.completed || 0;
                    document.getElementById('cancelledCount').textContent = stats.cancelled || 0;
                }
            } catch (error) {
                console.error('Error loading stats:', error);
            }
        }

        function formatDate(dateStr) {
            const date = new Date(dateStr);
            return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
        }

        function formatCurrency(amount) {
            return '₱' + parseFloat(amount).toLocaleString('en-PH', { minimumFractionDigits: 2 });
        }

        function renderBookings(bookings) {
            const tbody = document.getElementById('bookingsTable');
            
            if (bookings.length === 0) {
                tbody.innerHTML = '<tr><td colspan="8" class="loading">No bookings found</td></tr>';
                return;
            }

            tbody.innerHTML = bookings.map(booking => `
                <tr class="${booking.status}-row">
                    <td>#${booking.id}</td>
                    <td>
                        <div class="guest-info">
                            <span class="guest-name">${booking.guest.name}</span>
                            <span class="guest-contact">${booking.guest.email}</span>
                            <span class="guest-contact">${booking.guest.phone}</span>
                        </div>
                    </td>
                    <td>
                        <div><strong>In:</strong> ${formatDate(booking.checkIn)}</div>
                        <div><strong>Out:</strong> ${formatDate(booking.checkOut)}</div>
                    </td>
                    <td>${booking.room.name}<br><small>${formatCurrency(booking.room.price)}</small></td>
                    <td>${booking.guests} pax</td>
                    <td><strong>${formatCurrency(booking.room.price)}</strong></td>
                    <td><span class="status-badge status-${booking.status}">${booking.status}</span></td>
                    <td>
                        <button class="action-btn" onclick="viewDetails(${booking.id})">View</button>
                        ${booking.status === 'pending' ? '<button class="action-btn" onclick="confirmBooking(' + booking.id + ')">Confirm</button>' : ''}
                    </td>
                </tr>
            `).join('');
        }

        function applyFilters() {
            const status = document.getElementById('statusFilter').value;
            const fromDate = document.getElementById('fromDate').value;
            const toDate = document.getElementById('toDate').value;
            const guestSearch = document.getElementById('guestSearch').value.toLowerCase();

            let filtered = allBookings;

            if (status) {
                filtered = filtered.filter(b => b.status === status);
            }

            if (fromDate) {
                filtered = filtered.filter(b => b.checkIn >= fromDate);
            }

            if (toDate) {
                filtered = filtered.filter(b => b.checkOut <= toDate);
            }

            if (guestSearch) {
                filtered = filtered.filter(b => 
                    b.guest.name.toLowerCase().includes(guestSearch) ||
                    b.guest.email.toLowerCase().includes(guestSearch)
                );
            }

            renderBookings(filtered);
        }

        function clearFilters() {
            document.getElementById('statusFilter').value = '';
            document.getElementById('fromDate').value = '';
            document.getElementById('toDate').value = '';
            document.getElementById('guestSearch').value = '';
            renderBookings(allBookings);
        }

        function viewDetails(id) {
            const booking = allBookings.find(b => b.id === id);
            if (booking) {
                alert(`Booking Details:\n\nID: #${booking.id}\nGuest: ${booking.guest.name}\nRoom: ${booking.room.name}\nStatus: ${booking.status}`);
            }
        }

        async function confirmBooking(id) {
            if (!confirm('Confirm this booking?')) return;
            
            try {
                const response = await fetch('?ajax=1&action=update_status', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ booking_id: id, status: 'confirmed' })
                });
                
                const result = await response.json();
                if (result.success) {
                    alert('Booking confirmed successfully!');
                    loadBookings();
                }
            } catch (error) {
                console.error('Error confirming booking:', error);
                alert('Failed to confirm booking');
            }
        }

        function logout() {
            if (confirm('Are you sure you want to logout?')) {
                window.location.href = 'logout.php';
            }
        }

        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            loadBookings();
        });
    </script>
</body>
</html>