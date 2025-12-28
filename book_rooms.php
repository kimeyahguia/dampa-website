<?php
session_start();

// --- DATABASE CONNECTION ---
 require_once  'db_connect.php';

// --- GET CUSTOMER ID ---
$customer_id = $_SESSION['customer_id'] ?? null;
if (!$customer_id) {
    header('Location: customer-login.php');
    exit;
}

// --- FETCH CUSTOMER NAME ---
$customerFullName = '';
if ($customer_id) {
    $stmt = $conn->prepare("SELECT first_name, last_name FROM customer WHERE customer_id = ?");
    $stmt->bind_param("i", $customer_id);
    $stmt->execute();
    $stmt->bind_result($first_name, $last_name);
    if ($stmt->fetch()) {
        $customerFullName = trim("$first_name $last_name");
    }
    $stmt->close();
}

// --- FETCH BOOKED ROOMS (Pending or Confirmed) ---
$bookedRooms = [];
$bookingQuery = "SELECT rooms, check_in, check_out FROM bookings WHERE status IN ('Pending', 'Confirmed')";
$bookingResult = $conn->query($bookingQuery);
if ($bookingResult && $bookingResult->num_rows > 0) {
    while ($row = $bookingResult->fetch_assoc()) {
        $rooms = json_decode($row['rooms'], true);
        if (is_array($rooms)) {
            foreach ($rooms as $r) {
                $bookedRooms[] = [
                    'name' => $r['name'],
                    'check_in' => $row['check_in'],
                    'check_out' => $row['check_out']
                ];
            }
        }
    }
}

// --- FETCH ALL ROOMS FROM ROOMS TABLE ---
$roomsData = [];
$roomsQuery = "SELECT id, room_name, capacity, rate, amenities, status, room_image FROM rooms ORDER BY id ASC";
$roomsResult = $conn->query($roomsQuery);
if ($roomsResult && $roomsResult->num_rows > 0) {
    while ($room = $roomsResult->fetch_assoc()) {
        $imageFile = $room['room_image'];
        $room['image_path'] = (!empty($imageFile) && file_exists("uploads/" . $imageFile))
                              ? "uploads/" . rawurlencode($imageFile)
                              : "uploads/default-room.jpg";
        $roomsData[] = $room;
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>DAMPA Resort - Book Rooms</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <style>
    :root {
        --primary: #3d1202;
        --secondary: #6e3821;
        --accent: #e68524;
        --light-bg: #f5f0eb;
        --card-bg: #ffffff;
        --text-dark: #2c1810;
        --text-muted: #8b7665;
    }

    * {
      box-sizing: border-box;
    }

    html, body {
      height: 100%;
      margin: 0;
    }

    body {
      font-family: "Poppins", Arial, sans-serif;
      background: var(--light-bg);
      color: var(--text-dark);
      -webkit-font-smoothing: antialiased;
      min-height: 100vh;
      padding-bottom: 80px;
    }

    header {
      background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
      border-radius: 0 0 14px 14px;
      position: relative;
      box-shadow: 0 4px 15px rgba(61, 18, 3, 0.2);
    }

    .header-inner {
      position: relative;
      z-index: 2;
      width: 100%;
      max-width: 1400px;
      display: flex;
      gap: 16px;
      align-items: center;
      justify-content: space-between;
      padding: 18px 24px;
      margin: 0 auto;
    }

    .brand {
      display: flex;
      gap: 12px;
      align-items: center;
      color: #fff;
    }

    .brand img {
      width: 55px;
      height: auto;
      border-radius: 10px;
      border: 2px solid var(--accent);
      box-shadow: 0 2px 8px rgba(230, 133, 36, 0.3);
    }

    .brand h3 {
      margin: 0;
      font-size: 1.2rem;
      font-weight: 700;
      color: #e7d7c7;
    }

    .brand small {
      opacity: 0.9;
      color: #e7d7c7;
      font-size: 0.85rem;
    }

    .filter-bar {
      display: flex;
      gap: 10px;
      align-items: center;
      background: rgba(255, 255, 255, 0.15);
      padding: 10px 14px;
      border-radius: 10px;
      border: 1px solid rgba(255, 255, 255, 0.2);
      backdrop-filter: blur(10px);
    }

    .filter-bar label {
      color: #e7d7c7;
      font-weight: 600;
      font-size: 0.9rem;
      margin: 0;
    }

    .filter-bar input {
      border: none;
      border-radius: 8px;
      padding: 8px 10px;
      outline: none;
      min-width: 140px;
      background: white;
      color: var(--text-dark);
      font-size: 0.9rem;
      font-weight: 500;
      border: 2px solid transparent;
      transition: all 0.3s;
    }

    .filter-bar input:focus {
      border-color: var(--accent);
      box-shadow: 0 0 0 3px rgba(230, 133, 36, 0.2);
    }

    .filter-bar button {
      background: var(--accent);
      color: white;
      border: none;
      border-radius: 8px;
      padding: 8px 16px;
      font-weight: 700;
      cursor: pointer;
      transition: all 0.3s;
      font-size: 0.9rem;
    }

    .filter-bar button:hover {
      background: #d67820;
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(230, 133, 36, 0.4);
    }

    .welcome-user {
      color: #e7d7c7;
      font-size: 0.95rem;
      padding: 8px 12px;
      background: rgba(255, 255, 255, 0.1);
      border-radius: 8px;
      border: 1px solid rgba(255, 255, 255, 0.15);
    }

    .welcome-user span {
      font-weight: 600;
      color: white;
    }

    main.container {
      max-width: 1400px;
      margin-top: 18px;
      margin-bottom: 18px;
      padding: 0 20px;
    }

    .booking-layout {
      display: grid;
      grid-template-columns: 1fr 400px;
      gap: 24px;
      align-items: start;
    }

    .rooms-container {
      /* Left column - scrollable rooms list */
      padding-right: 8px;
    }

    .cart-container {
      /* Right column - sticky cart */
      position: relative;
    }

    .room-row {
      display: flex;
      gap: 12px;
      align-items: center;
      background: var(--card-bg);
      padding: 12px;
      border-radius: 12px;
      margin-bottom: 12px;
      box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
      position: relative;
      transition: all 0.3s;
    }

    .room-row:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.12);
    }

    .room-image {
      flex: 0 0 160px;
      height: 100px;
      overflow: hidden;
      border-radius: 8px;
    }

    .room-image img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
    }

    .room-info {
      flex: 1;
      display: flex;
      flex-direction: column;
      gap: 6px;
      padding: 4px 6px;
    }

    .room-info h4 {
      margin: 0;
      color: var(--accent);
      font-size: 1.05rem;
      font-weight: 800;
    }

    .room-info p {
      margin: 0;
      color: var(--text-dark);
    }

    .room-actions {
      display: flex;
      flex-direction: column;
      gap: 8px;
      align-items: flex-end;
      min-width: 180px;
    }

    .add-btn {
      background-color: var(--accent);
      color: #fff;
      border: none;
      border-radius: 8px;
      padding: 8px 12px;
      font-weight: 700;
      cursor: pointer;
      transition: all 0.3s;
    }

    .add-btn:hover {
      background: var(--secondary);
      color: #fff;
      transform: translateY(-2px);
    }

    .add-btn:disabled {
      background: #ccc;
      cursor: not-allowed;
    }

    /* Sticky Selected Section */
    .selected-section {
      position: sticky;
      top: 20px;
      background: var(--card-bg);
      box-shadow: 0 3px 20px rgba(0, 0, 0, 0.12);
      border-radius: 12px;
      border: 2px solid var(--accent);
      overflow: hidden;
      max-height: calc(100vh - 120px);
      display: flex;
      flex-direction: column;
    }

    .selected-section-inner {
      padding: 20px;
      display: flex;
      flex-direction: column;
      height: 100%;
    }

    .selected-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 16px;
      padding-bottom: 14px;
      border-bottom: 2px solid var(--accent);
    }

    .selected-header h5 {
      margin: 0;
      font-weight: 800;
      color: var(--text-dark);
      font-size: 1.15rem;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .toggle-icon {
      display: none;
      font-size: 1.2rem;
      color: var(--accent);
      transition: transform 0.3s;
    }

    .selected-content {
      flex: 1;
      display: flex;
      flex-direction: column;
      overflow: hidden;
    }

    .room-list-wrapper {
      flex: 1;
      overflow-y: auto;
      border: 1px solid #e0d5cc;
      background: #fffaf5;
      border-radius: 8px;
      padding: 10px;
      margin-bottom: 16px;
      min-height: 250px;
      max-height: calc(100vh - 420px);
    }

    .cart-badge {
      background: var(--accent);
      color: white;
      border-radius: 50%;
      width: 26px;
      height: 26px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 0.85rem;
      font-weight: 700;
      margin-left: 8px;
    }

    #room-list {
      list-style: none;
      padding: 0;
      margin: 0;
    }

    #room-list li {
      display: flex;
      justify-content: space-between;
      align-items: center;
      background: #fff;
      margin: 8px 0;
      padding: 12px 14px;
      border-radius: 8px;
      box-shadow: 0 1px 4px rgba(0, 0, 0, 0.08);
      transition: all 0.2s;
    }

    #room-list li:hover {
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.12);
    }

    #room-list li .room-left strong {
      font-weight: 600;
      color: var(--text-dark);
      font-size: 0.95rem;
    }

    .remove-room {
      background: none;
      border: none;
      color: #ff4d4d;
      font-size: 22px;
      cursor: pointer;
      transition: all 0.3s;
      line-height: 1;
      padding: 0 4px;
    }

    .remove-room:hover {
      transform: scale(1.3);
      color: #ff0000;
    }

    .selected-footer {
      display: flex;
      flex-direction: column;
      gap: 14px;
      padding-top: 14px;
      border-top: 2px solid #e0d5cc;
    }

    .total-label {
      font-weight: 800;
      color: var(--text-dark);
      font-size: 1.3rem;
      text-align: center;
    }

    .book-btn {
      background: var(--accent);
      color: #fff;
      border: none;
      border-radius: 10px;
      padding: 14px 24px;
      font-weight: 700;
      cursor: pointer;
      transition: all 0.3s;
      font-size: 1.05rem;
      box-shadow: 0 3px 10px rgba(230, 133, 36, 0.3);
      width: 100%;
    }

    .book-btn:hover {
      background: var(--secondary);
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(230, 133, 36, 0.4);
    }

    .book-btn:active {
      transform: translateY(0);
    }

    .details-link {
      cursor: pointer;
      color: var(--accent);
      font-size: 0.9rem;
      font-weight: 600;
    }

    .details-link:hover {
      color: var(--secondary);
      text-decoration: underline;
    }

    
    .input-plain {
      width:100%;
      padding:10px 12px;
      border-radius:8px;
      border:1px solid rgba(61,18,3,0.12);
      background:#fffefb;
      color:var(--text-dark);
      box-sizing:border-box;
    }
    .input-plain:focus { outline:none; box-shadow:0 4px 14px rgba(230, 133, 36, 0.2); border-color:var(--accent); }

    .room-types-box {
      background:#fff;
      border-radius:10px;
      padding:10px;
      border:1px solid rgba(61,18,3,0.05);
      max-height:220px;
      overflow:auto;
    }

    .room-item {
      display:flex;
      justify-content:space-between;
      align-items:center;
      padding:10px;
      margin-bottom:10px;
      border-radius:8px;
      background:#fffaf5;
      border:1px solid rgba(61,18,3,0.04);
    }
    .room-item .r-name { color:var(--accent); font-weight:700; }
    .room-item .r-amt { color:var(--accent); font-weight:800; }

    .summary-card {
      background: linear-gradient(135deg, var(--accent), #f39c12);
      color:#fff;
      padding:18px;
      border-radius:12px;
      border:1px solid rgba(255,255,255,0.08);
      box-shadow:0 10px 28px rgba(0, 0, 0, 0.15);
    }
    .summary-card .label { font-weight:700; font-size:13px; }
    .summary-card .meta { color: rgba(255,255,255,0.95); font-size:13px; margin-top:6px; }
    .summary-card .total { font-size:26px; font-weight:900; text-align:right; }

    .btn-book {
      width:100%;
      padding:12px 14px;
      border-radius:50px;
      border:none;
      background:var(--primary);
      color:#e7d7c7;
      font-weight:800;
      font-size:15px;
      cursor:pointer;
      margin-top:12px;
      transition: all 0.3s;
    }
    .btn-book:hover { background:var(--secondary); color:#fff; transform:translateY(-2px); box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2); }

    #bookRoomModal .modal-content {
      border-radius: 12px;
      border: 1px solid rgba(61,18,3,0.06);
      box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
      overflow: hidden;
    }

    #bookRoomModal .modal-header {
      background: linear-gradient(135deg, var(--primary), var(--secondary));
      color: #e7d7c7;
      padding: 18px 22px;
      border-bottom: 3px solid var(--accent);
    }

    #bookRoomModal .modal-title { font-weight:800; font-size:20px; }

    #bookRoomModal .modal-body {
      padding: 24px;
      background: linear-gradient(180deg, rgba(245, 240, 235, 0.3), var(--card-bg));
    }

    /* Navigation Bar */
    .nav-bar {
      position: fixed;
      bottom: 0;
      left: 0;
      right: 0;
      background: white;
      padding: 0.8rem 0;
      box-shadow: 0 -4px 20px rgba(0, 0, 0, 0.1);
      z-index: 999;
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
      color: var(--secondary);
      background: rgba(230, 133, 36, 0.1);
    }

    /* Scrollbar Styling */
    .room-list-wrapper::-webkit-scrollbar {
      width: 7px;
    }

    .room-list-wrapper::-webkit-scrollbar-track {
      background: #f1f1f1;
      border-radius: 4px;
    }

    .room-list-wrapper::-webkit-scrollbar-thumb {
      background: var(--accent);
      border-radius: 4px;
    }

    .room-list-wrapper::-webkit-scrollbar-thumb:hover {
      background: var(--secondary);
    }

    /* Responsive Design */
    @media (max-width: 1200px) {
      .booking-layout {
        grid-template-columns: 1fr 360px;
        gap: 20px;
      }
    }

    @media (max-width: 992px) {
      .header-inner {
        flex-wrap: wrap;
        gap: 12px;
      }
      
      .filter-bar {
        order: 3;
        width: 100%;
        justify-content: center;
      }

      body {
        padding-bottom: 400px;
      }

      .booking-layout {
        grid-template-columns: 1fr;
        gap: 0;
      }

      .cart-container {
        position: fixed;
        bottom: 70px;
        left: 0;
        right: 0;
        z-index: 998;
        padding: 0 16px;
      }

      .selected-section {
        position: relative;
        top: 0;
        max-height: 350px;
        border-radius: 12px 12px 0 0;
        border-bottom: none;
      }

      .toggle-icon {
        display: block;
      }

      .selected-header {
        cursor: pointer;
        user-select: none;
      }

      .selected-section.collapsed .toggle-icon {
        transform: rotate(180deg);
      }

      .selected-section.collapsed .selected-content {
        display: none;
      }

      .room-list-wrapper {
        max-height: 150px;
      }
    }

    @media (max-width: 767px) {
      body {
        padding-bottom: 400px;
      }

      .header-inner {
        padding: 14px 16px;
      }
      
      .brand img {
        width: 45px;
      }
      
      .brand h3 {
        font-size: 1.1rem;
      }

      .brand small {
        font-size: 0.8rem;
      }

      .filter-bar {
        flex-wrap: wrap;
      }

      .filter-bar label {
        font-size: 0.9rem;
      }

      .filter-bar input {
        padding: 10px 12px;
        font-size: 0.95rem;
        min-width: 120px;
      }

      .filter-bar button {
        padding: 10px 18px;
        font-size: 0.95rem;
      }

      .welcome-user {
        font-size: 0.9rem;
        padding: 8px 10px;
        text-align: center;
        width: 100%;
      }

      .room-row {
        flex-direction: column;
        align-items: stretch;
      }

      .room-image {
        width: 100%;
        height: 180px;
        flex: none;
      }

      .room-actions {
        align-items: stretch;
        min-width: auto;
        flex-direction: row;
        justify-content: space-between;
      }

      .selected-section {
        bottom: 65px;
      }

      .book-btn {
        padding: 14px;
        font-size: 1.05rem;
      }

      .total-label {
        font-size: 1.2rem;
      }

      .nav-item {
        font-size: 0.75rem;
        padding: 0.4rem 0.6rem;
      }

      .nav-item i {
        font-size: 1.2rem;
      }
    }

    @media (max-width: 480px) {
      .room-info h4 {
        font-size: 0.95rem;
      }

      .room-info p {
        font-size: 0.85rem;
      }

      .selected-section h5 {
        font-size: 1rem;
      }

      .cart-badge {
        width: 22px;
        height: 22px;
        font-size: 0.75rem;
      }
    }
  </style>
</head>
<body>

<header>
  <div class="header-inner">
    <div class="brand">
      <img src="images/Dampa Logo.png" alt="DAMPA Logo">
      <div>
        <h3>DAMPA Resort</h3>
        <small>Rooms & Reservations</small>
      </div>
    </div>

    <div class="filter-bar">
      <label for="filterDate">Date:</label>
      <input type="date" id="filterDate">
      <button id="filterBtn">Filter</button>
    </div>

    <div class="welcome-user">
      <?php if (!empty($customerFullName)): ?>
        <span>Choose your room, <?= htmlspecialchars($customerFullName) ?>!</span>
      <?php else: ?>
        <span>Welcome, Guest!</span>
      <?php endif; ?>
    </div>
  </div>
</header>

<main class="container my-4">
  <div class="booking-layout">
    
    <!-- Left Column: Room Selection -->
    <div class="rooms-container">
      <?php if (!empty($roomsData)): ?>
        <?php foreach ($roomsData as $room):
            $statusColor = ($room['status'] === 'Available') ? '#2ecc71' : '#e74c3c';
            $statusText = htmlspecialchars($room['status']);
        ?>
        <div class="room-row"
             data-price="<?= htmlspecialchars($room['rate']) ?>"
             data-capacity="<?= htmlspecialchars($room['capacity']) ?>"
             data-key="<?= htmlspecialchars($room['room_name']) ?>">

          <div class="room-image">
            <img src="<?= $room['image_path'] ?>" alt="<?= htmlspecialchars($room['room_name']) ?>" loading="lazy">
          </div>

          <div class="room-info">
            <h4><?= htmlspecialchars($room['room_name']) ?></h4>
            <p><strong>₱<?= number_format($room['rate'], 2) ?> / night</strong></p>
            <p>Capacity: <?= htmlspecialchars($room['capacity']) ?> pax</p>
            <?php if (!empty($room['amenities'])): ?>
              <small class="text-muted"><?= nl2br(htmlspecialchars($room['amenities'])) ?></small>
            <?php endif; ?>
            <span class="details-link" onclick="showRoomDetails('<?= addslashes($room['room_name']) ?>')">
              <i class="fas fa-info-circle"></i> Details
            </span>
          </div>

          <div class="room-actions">
            <div>Status:
              <span class="room-status" style="font-weight:800; color:<?= $statusColor ?>;">
                <?= $statusText ?>
              </span>
            </div>
            <?php if ($room['status'] === 'Available'): ?>
              <button class="add-btn"
                      onclick="addRoom('<?= addslashes($room['room_name']) ?>', <?= htmlspecialchars($room['rate']) ?>, this)">
                <i class="fas fa-plus"></i> Add
              </button>
            <?php else: ?>
              <button class="add-btn" disabled><i class="fas fa-lock"></i> Unavailable</button>
            <?php endif; ?>
          </div>

        </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="text-center py-5">
          <i class="fas fa-bed" style="font-size: 4rem; color: #ccc;"></i>
          <p class="text-muted mt-3">No rooms available at the moment.</p>
        </div>
      <?php endif; ?>
    </div>

    <!-- Right Column: Selected Rooms Cart -->
    <div class="cart-container">
      <div class="selected-section">
        <div class="selected-section-inner">
          <div class="selected-header">
            <h5>
              <i class="fas fa-shopping-cart"></i> 
              Selected Rooms 
              <span class="cart-badge" id="cartCount">0</span>
            </h5>
            <i class="fas fa-chevron-up toggle-icon"></i>
          </div>
          
          <div class="selected-content">
            <div class="room-list-wrapper">
              <ul id="room-list">
                <li class="text-center text-muted py-3" id="emptyMessage" style="background: none; box-shadow: none;">
                  <i class="fas fa-info-circle"></i> No rooms selected yet
                </li>
              </ul>
            </div>
            
            <div class="selected-footer">
              <div class="total-label">Total: ₱<span id="total">0</span>.00</div>
             <button class="book-btn" id="bookBtn" type="button">
  <i class="fas fa-calendar-check"></i> Book Now
</button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Booking Modal -->
<div class="modal fade" id="bookRoomModal" tabindex="-1" aria-labelledby="bookRoomModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content p-4" style="border-radius:12px;">
      <div class="modal-header">
        <h5 class="modal-title" id="bookRoomModalLabel">
          <i class="fas fa-calendar-check"></i> Book Room
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      
      <div class="modal-body">
        <div id="bookingFormContent">
          <!-- Inline booking form (modal) -->
          <div class="container-fluid">
            <div class="row gx-3">
              <div class="col-md-7">
                <div class="mb-2">
                  <label for="modalGuestName">Guest Name</label>
                  <input id="modalGuestName" class="input-plain" type="text" placeholder="Guest name (from account)">
                </div>

                <div class="mb-2">
                  <label>Room Type(s)</label>
                  <div id="modalRoomTypes" class="room-types-box"></div>
                </div>

                <div class="row g-2 mb-2">
                  <div class="col-6">
                    <label>Check-in Date</label>
                    <input id="modalCheckInDate" class="input-plain" type="date">
                  </div>
                  <div class="col-6">
                    <label>Check-in Time</label>
                    <input id="modalCheckInTime" class="input-plain" type="time">
                  </div>
                </div>

                <div class="row g-2 mb-2">
                  <div class="col-6">
                    <label>Check-out Date</label>
                    <input id="modalCheckOutDate" class="input-plain" type="date">
                  </div>
                  <div class="col-6">
                    <label>Check-out Time</label>
                    <input id="modalCheckOutTime" class="input-plain" type="time">
                  </div>
                </div>

                <div class="mb-2">
                  <label for="modalPax">Pax</label>
                  <input id="modalPax" class="input-plain" type="number" min="1" value="1">
                </div>
              </div>

              <div class="col-md-5">
                <div class="summary-card">
                  <div class="d-flex justify-content-between align-items-start">
                    <div>
                      <div class="label">Total</div>
                      <div id="modalRoomCount" class="meta">0 rooms</div>
                    </div>
                    <div id="modalTotalAmount" class="total">₱0.00</div>
                  </div>

                  <div class="mt-2">
                    <div class="label">Reservation Fee</div>
                    <div class="total">₱1,000.00</div>
                  </div>

                  <div class="mt-3">
                    <div class="small-muted" style="color:rgba(255,255,255,0.95)">Booking Date</div>
                    <div id="modalBookingDateSmall" class="meta"></div>
                  </div>

                  <button id="confirmBookingBtn" class="btn-book">Pay Reservation Fee & Book</button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
      </div>
    </div>
  </div>
</div>



  </div>
</main>

<!-- Room Details Modal -->
<div class="modal fade" id="roomModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="border-radius: 12px;">
      <div class="modal-header" style="background:var(--accent); color:#fff;">
        <h5 class="modal-title" id="roomModalLabel"></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="filter: invert(1);"></button>
      </div>
      <div class="modal-body" id="roomModalBody" style="color:var(--text-dark);"></div>
    </div>
  </div>
</div>

<!-- Navigation Bar -->
<nav class="nav-bar">
  <div class="nav-container">
    <a href="user_Home.php?id=<?= $customer_id ?>" class="nav-item">
      <i class="fas fa-home"></i> Home
    </a>
    <a href="explore_rooms.php?id=<?= $customer_id ?>" class="nav-item">
      <i class="fas fa-tree"></i> Explore
    </a>
    <a href="book_rooms.php?id=<?= $customer_id ?>" class="nav-item active">
      <i class="fas fa-book-open"></i> Book Room
    </a>
    <a href="customer_dashboard.php?id=<?= $customer_id ?>" class="nav-item">
      <i class="fas fa-user"></i> Profile
    </a>
  </div>
</nav>
 

<div class="modal fade" id="paymentModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-md modal-dialog-centered">
    <div class="modal-content" id="paymentModalContent" style="border-radius:12px;">
    
    </div>
  </div>
</div>

<div id="notification" style="position: fixed; top: 100px; right: 20px; background: var(--accent); color: #fff; padding: 12px 20px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.3); display: none; z-index: 2000; font-weight: 600; min-width: 250px;"></div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
const loggedInUserName = <?= json_encode($customerFullName ?: '') ?>;
const bookedRooms = <?= json_encode($bookedRooms) ?>;
const roomsData = <?= json_encode($roomsData, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP) ?>;
const RESERVATION_FEE = 1000;

function addRoom(name, price, btn) {
  const key = btn.closest('.room-row').dataset.key || name;
  const list = document.getElementById("room-list");
  const existing = [...list.children].find(li => li.dataset.roomName === key);
  
  if (existing) { 
    showNotification(`⚠️ ${key} is already added.`, 'warning'); 
    return; 
  }

  const emptyMsg = document.getElementById('emptyMessage');
  if (emptyMsg) emptyMsg.remove();

  const li = document.createElement("li");
  li.dataset.roomName = key;
  li.dataset.price = price;
  li.dataset.qty = 1;
  li.innerHTML = `
    <div class="room-left"><strong>${key}</strong></div>
    <div style="display:flex; align-items:center; gap:12px;">
      <div class="room-right">₱${price.toLocaleString()}</div>
      <button class="remove-room" title="Remove" aria-label="Remove ${key}">&times;</button>
    </div>
  `;
  li.querySelector('.remove-room').addEventListener('click', () => {
    li.remove(); 
    updateTotal(); 
    showNotification(`❌ Removed ${key}`, 'error');
    
    if (document.querySelectorAll("#room-list li").length === 0) {
      document.getElementById("room-list").innerHTML = `
        <li class="text-center text-muted py-3" id="emptyMessage" style="background: none; box-shadow: none;">
          <i class="fas fa-info-circle"></i> No rooms selected yet
        </li>
      `;
    }
  });
  list.appendChild(li);
  updateTotal(); 
  showNotification(`✅ Added ${key} to cart`, 'success');
}

function updateTotal() {
  let total = 0;
  const items = document.querySelectorAll("#room-list li[data-room-name]");
  items.forEach(li => {
    total += Number(li.dataset.price) * (Number(li.dataset.qty) || 1);
  });
  document.getElementById("total").textContent = total.toLocaleString();
  document.getElementById("cartCount").textContent = items.length;
}

function showNotification(message, type = 'info') {
  const box = document.getElementById("notification"); 
  if (!box) return;
  
  const colors = {
    success: '#27ae60',
    error: '#e74c3c',
    warning: '#f39c12',
    info: 'var(--accent)'
  };
  
  box.style.background = colors[type] || colors.info;
  box.textContent = message; 
  box.style.display = "block"; 
  box.style.opacity = "1";
  
  setTimeout(() => { 
    box.style.transition = "opacity 0.5s"; 
    box.style.opacity = "0"; 
  }, 2500);
  
  setTimeout(() => { 
    box.style.display = "none"; 
    box.style.opacity = "1"; 
    box.style.transition = "none"; 
  }, 3000);
}

function showRoomDetails(roomName) {
  const room = roomsData.find(r => r.room_name === roomName); 
  if (!room) return;
  
  document.getElementById('roomModalLabel').textContent = room.room_name;
  document.getElementById('roomModalBody').innerHTML = `
    <img src="${room.image_path}" alt="${room.room_name}" style="width:100%;height:auto;margin-bottom:15px;border-radius:8px;">
    <h5 style="color: var(--accent); margin-bottom: 10px;">₱${parseFloat(room.rate).toLocaleString()} / night</h5>
    <p><strong><i class="fas fa-users"></i> Capacity:</strong> ${room.capacity} pax</p>
    <hr>
    <h6><i class="fas fa-star"></i> Amenities:</h6>
    <p>${room.amenities ? room.amenities.replace(/\n/g, '<br>') : 'No amenities listed.'}</p>
  `;
  new bootstrap.Modal(document.getElementById('roomModal')).show();
}

function applyFilters() {
  const selectedDate = document.getElementById("filterDate")?.value; 
  if (!selectedDate) {
    alert("Please select a date first."); 
    return;
  }
  
  const selected = new Date(selectedDate); 
  selected.setHours(0, 0, 0, 0);
  
  document.querySelectorAll(".room-row").forEach(room => {
    let reserved = false;
    
    bookedRooms.forEach(b => {
      const checkInDate = new Date(b.check_in.split(" ")[0]);
      const checkOutDate = new Date(b.check_out.split(" ")[0]);
      checkInDate.setHours(0, 0, 0, 0); 
      checkOutDate.setHours(0, 0, 0, 0);
      
      if (b.name.toLowerCase().trim() === room.dataset.key.toLowerCase().trim() &&
          selected >= checkInDate && selected <= checkOutDate) { 
        reserved = true; 
      }
    });
    
    const statusEl = room.querySelector(".room-status");
    const addBtn = room.querySelector(".add-btn");
    
    if (reserved) { 
      statusEl.textContent = "Reserved"; 
      statusEl.style.color = "red"; 
      addBtn.disabled = true; 
      addBtn.innerHTML = '<i class="fas fa-lock"></i> Reserved';
      addBtn.style.opacity = "0.6"; 
      addBtn.style.cursor = "not-allowed"; 
    } else { 
      statusEl.textContent = "Available"; 
      statusEl.style.color = "#2ecc71"; 
      addBtn.disabled = false; 
      addBtn.innerHTML = '<i class="fas fa-plus"></i> Add';
      addBtn.style.opacity = "1"; 
      addBtn.style.cursor = "pointer"; 
    }
  });
  
  showNotification(`✓ Filtered for ${new Date(selectedDate).toLocaleDateString()}`, 'success');
}

document.getElementById("filterBtn").addEventListener("click", applyFilters);


document.getElementById("bookBtn").addEventListener("click", (e) => {
  if (!loggedInUserName) {
    alert("Please log in first before booking.");
    window.location.href = "customer-login.php";
    return;
  }

  const list = document.querySelectorAll("#room-list li[data-room-name]");
  if (list.length === 0) {
    showNotification("⚠️ Please select at least one room before booking.", 'warning');
    return;
  }

  const selectedRooms = [];
  list.forEach(li => {
    const name = li.dataset.roomName;
    const price = Number(li.dataset.price);
    const qty = Number(li.dataset.qty || 1);
    const amount = price * qty;
    selectedRooms.push({name, price, qty, amount});
  });

  const totalAmount = selectedRooms.reduce((sum, r) => sum + r.amount, 0);
  const bookingData = { rooms: selectedRooms, total: totalAmount, bookingDate: new Date().toISOString() };
  localStorage.setItem("dampa_booking", JSON.stringify(bookingData));

  // Populate modal fields
  try {
    const modalGuest = document.getElementById('modalGuestName');
    const modalRoomTypes = document.getElementById('modalRoomTypes');
    const modalRoomCount = document.getElementById('modalRoomCount');
    const modalTotalAmount = document.getElementById('modalTotalAmount');
    const modalBookingDateSmall = document.getElementById('modalBookingDateSmall');

    modalRoomTypes.innerHTML = '';
    let total = 0;
    bookingData.rooms.forEach(r => {
      const item = document.createElement('div');
      item.className = 'room-item';
      item.innerHTML = `<div class="r-name">${r.name} x${r.qty}</div><div class="r-amt">₱${Number(r.amount).toLocaleString()}</div>`;
      modalRoomTypes.appendChild(item);
      total += Number(r.amount);
    });

    modalRoomCount.textContent = `${bookingData.rooms.length} room${bookingData.rooms.length > 1 ? 's' : ''}`;
    modalTotalAmount.textContent = '₱' + Number(total).toLocaleString();
    modalBookingDateSmall.textContent = new Date(bookingData.bookingDate).toLocaleString();

    if (loggedInUserName) {
      modalGuest.value = loggedInUserName;
      modalGuest.readOnly = true;
    } else {
      modalGuest.value = '';
      modalGuest.readOnly = false;
    }
  } catch (err) {
    console.error('Error populating modal:', err);
  }

  const modalEl = document.getElementById('bookRoomModal');
  const modal = new bootstrap.Modal(modalEl);
  modal.show();
});


document.querySelector('.selected-header').addEventListener('click', function() {
  document.querySelector('.selected-section').classList.toggle('collapsed');
});

window.addEventListener('load', () => {
  window.scrollTo(0, 0);
  updateTotal();
});

document.getElementById('confirmBookingBtn')?.addEventListener('click', async function() {
  const guest = document.getElementById('modalGuestName')?.value.trim();
  const checkInDate = document.getElementById('modalCheckInDate')?.value;
  const checkInTime = document.getElementById('modalCheckInTime')?.value;
  const checkOutDate = document.getElementById('modalCheckOutDate')?.value;
  const checkOutTime = document.getElementById('modalCheckOutTime')?.value;
  const pax = Number(document.getElementById('modalPax')?.value || 1);

  if (!guest) return showNotification('Please provide guest name.', false);
  if (!checkInDate || !checkInTime || !checkOutDate || !checkOutTime) return showNotification('Select check-in & check-out date/time.', false);

  const booking = (() => { try { return JSON.parse(localStorage.getItem('dampa_booking')) || null; } catch { return null; } })();
  if (!booking || !booking.rooms || booking.rooms.length === 0) return showNotification('No rooms to book.', false);

  const payload = {
    guestName: guest,
    checkIn: `${checkInDate}T${checkInTime}`,
    checkOut: `${checkOutDate}T${checkOutTime}`,
    pax,
    rooms: booking.rooms,
    total: booking.total || 0,
    bookingDate: booking.bookingDate || new Date().toISOString()
  };

  try {
    const res = await fetch('book.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload)
    });

    const result = await res.json();
    if (res.ok && result.success) {
      showNotification('✅ Booking saved successfully!');
      localStorage.removeItem('dampa_booking');
      
      try { bootstrap.Modal.getInstance(document.getElementById('bookRoomModal'))?.hide(); } catch(e){}
     
      setTimeout(async () => {
        try {
          const paymentUrl = `customer_payment.php?booking_id=${result.booking_id}&amount=${RESERVATION_FEE}&ajax=1`;
          const r = await fetch(paymentUrl, { credentials: 'same-origin' });
          const html = await r.text();
          document.getElementById('paymentModalContent').innerHTML = html;
          const pm = new bootstrap.Modal(document.getElementById('paymentModal'));
          pm.show();
        } catch (err) {
          console.error('Failed to load payment modal', err);
        
          window.location.href = `customer_payment.php?booking_id=${result.booking_id}&amount=${RESERVATION_FEE}`;
        }
      }, 900);
    } else {
      showNotification(result.error || 'Failed to save booking.', false);
    }
  } catch (e) {
    console.error(e);
    showNotification('An error occurred while saving booking.', false);
  }
});



</script>
</body>
</html>