<?php
session_start();

// --- Database Connection ---
 require_once  'db_connect.php';

// --- GET CUSTOMER ID ---
$customer_id = $_SESSION['customer_id'] ?? null;
if (!$customer_id) {
    header('Location: customer-login.php');
    exit;
}

// --- Custom order for rooms ---
$custom_order = ['Room 1','Room 2','Room 3','Couple Room','Big Room'];
$order_sql = "FIELD(room_name,'".implode("','",$custom_order)."')";

$rooms = [];
$q = $conn->query("SELECT * FROM rooms ORDER BY $order_sql ASC");
while ($row = $q->fetch_assoc()) $rooms[] = $row;

// --- Get ratings for each room ---
function get_room_ratings($conn, $roomName) {
    $stmt = $conn->prepare("
        SELECT r.rating, r.review_text, r.review_date,
               CONCAT(c.first_name,' ',c.last_name) AS full_name
        FROM ratings r
        JOIN bookings b ON r.booking_id = b.booking_id
        JOIN customer c ON r.customer_id = c.customer_id
        WHERE JSON_SEARCH(b.rooms,'one',?) IS NOT NULL
        ORDER BY r.created_at DESC
    ");
    $stmt->bind_param("s", $roomName);
    $stmt->execute();
    $res = $stmt->get_result();
    $ratings = [];
    while ($row = $res->fetch_assoc()) $ratings[] = $row;
    $stmt->close();
    return $ratings;
}

$roomRatings = []; 
$roomStats = [];   
$maxBookings = 0;  

foreach ($rooms as $room) {
    $rId = $room['id'];
    $ratings = get_room_ratings($conn, $room['room_name']);
    $roomRatings[$rId] = $ratings;

    $total = count($ratings);
    $avg = $total ? array_sum(array_column($ratings,'rating'))/$total : 0;

    $stmt = $conn->prepare("SELECT COUNT(*) AS cnt FROM bookings WHERE JSON_SEARCH(rooms,'one',?) IS NOT NULL");
    $stmt->bind_param("s", $room['room_name']);
    $stmt->execute();
    $cntRow = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    $bookings_count = intval($cntRow['cnt'] ?? 0);

    $roomStats[$rId] = ['avg'=>round($avg,2),'total'=>$total,'bookings'=>$bookings_count];
    if($bookings_count > $maxBookings) $maxBookings = $bookings_count; 
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Explore Rooms - DAMPA Resort</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>
:root{
    --primary: #3d1202;
    --secondary: #6e3821;
    --accent: #e68524;
    --light-bg: #f5f0eb;
    --card-bg: #ffffff;
    --text-dark: #2c1810;
    --text-muted: #8b7665;
    --radius:12px;
}
body{
    margin:0;
    font-family:"Poppins",sans-serif;
    background:var(--light-bg);
    color:var(--text-muted);
    padding:20px;
    padding-bottom: 100px;
}
.header{
    background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
    border-radius: 0 0 14px 14px;
    box-shadow: 0 4px 15px rgba(61, 18, 3, 0.2);
    display:flex;
    align-items:center;
    gap:16px;
    margin-bottom:18px;
    padding: 18px 24px;
}
.brand{
    display:flex;
    align-items:center;
    gap:8px;
}
.brand img{
    height:55px;
    border-radius:10px;
    border: 2px solid var(--accent);
    box-shadow: 0 2px 8px rgba(230, 133, 36, 0.3);
}
h1{
    margin:0;
    font-size:1.4rem;
    color:#e7d7c7;
    font-weight: 700;
}
.controls{
    display:flex;
    gap:10px;
    flex-wrap:wrap;
    margin-bottom:18px;
}
.search{
    flex:1 1 320px;
    display:flex;
    align-items:center;
    gap:8px;
    background:var(--card-bg);
    padding:8px 10px;
    border-radius:10px;
    border:1px solid rgba(0,0,0,0.06);
}
.search input{
    border:0;
    outline:0;
    flex:1;
    font-size:0.95rem;
}
.selects{
    display:flex;
    gap:8px;
    align-items:center;
}
select{
    border: 1px solid rgba(0,0,0,0.1);
    border-radius: 8px;
    padding: 8px 12px;
    font-size: 0.9rem;
    background: white;
    cursor: pointer;
}
.grid{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(320px,1fr));
    gap:18px;
}
.room-card{
    background:var(--card-bg);
    border-radius:var(--radius);
    overflow:hidden;
    box-shadow:0 6px 20px rgba(30,20,18,0.06);
    border:1px solid rgba(0,0,0,0.03);
    display:flex;
    flex-direction:column;
    height:100%;
    transition: transform 0.3s ease;
}
.room-card:hover{
    transform: translateY(-4px);
    box-shadow:0 8px 24px rgba(30,20,18,0.1);
}
.room-media{
    position:relative;
    height:200px;
    overflow:hidden;
    cursor:pointer;
}
.room-media img{
    width:100%;
    height:100%;
    object-fit:cover;
    transition:transform .45s;
}
.room-media:hover img{
    transform:scale(1.05);
}
.badges{
    position:absolute;
    top:10px;
    left:10px;
    display:flex;
    gap:8px;
}
.badge{
    background:rgba(230, 133, 36, 0.95);
    color:white;
    padding:6px 8px;
    border-radius:999px;
    font-weight:600;
    font-size:0.8rem;
}
.room-body{
    flex:1 1 auto;
    padding:14px;
    display:flex;
    flex-direction:column;
}
.title-row{
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:10px;
    margin-bottom: 8px;
}
.room-title{
    font-weight:700;
    color:var(--accent);
    font-size: 1.1rem;
}
.price{
    font-weight:800;
    color:var(--accent);
}
.meta{
    font-size:0.9rem;
    color:var(--text-muted);
    margin-top:6px;
    display:flex;
    gap:12px;
    align-items:center;
    flex-wrap:wrap;
}
.amenities{
    margin-top:8px;
    display:flex;
    gap:8px;
    flex-wrap:wrap;
    font-size:0.85rem;
    color:var(--text-dark);
}
.amenity{
    background:#fff3ee;
    padding:6px 8px;
    border-radius:8px;
    font-weight:600;
}
.card-actions{
    margin-top:auto;
    display:flex;
    gap:8px;
    align-items:center;
    padding-top: 10px;
}
.btn{
    padding:8px 12px;
    border-radius:50px;
    border:0;
    cursor:pointer;
    font-weight:700;
    transition: all 0.3s ease;
    font-size: 0.85rem;
}
.btn-primary{
    background:var(--accent);
    color:white;
}
.btn-primary:hover{
    background: var(--secondary);
    transform: translateY(-2px);
}
.btn-outline{
    background:transparent;
    border:1px solid rgba(0,0,0,0.08);
    color:var(--text-muted);
}
.btn-outline:hover{
    background: rgba(230, 133, 36, 0.1);
}
.rating{
    display:flex;
    gap:6px;
    align-items:center;
    font-weight:700;
    color:var(--accent);
}
.modal{
    position:fixed;
    inset:0;
    display:none;
    align-items:center;
    justify-content:center;
    background:rgba(0,0,0,0.6);
    z-index:9999;
    padding:20px;
}
.modal .content{
    width:100%;
    max-width:900px;
    background:white;
    border-radius:12px;
    overflow:hidden;
    position:relative;
    max-height: 90vh;
    overflow-y: auto;
}
.modal .content img{
    width:100%;
    height:auto;
    max-height: 520px;
    object-fit:cover;
    display:block;
}
.modal .close{
    position:absolute;
    right:12px;
    top:12px;
    background:white;
    border-radius:999px;
    padding:8px 10px;
    cursor:pointer;
    box-shadow: 0 2px 8px rgba(0,0,0,0.2);
    z-index: 10;
}
.modal .close:hover{
    background: #f0f0f0;
}
.ratings-display{
    padding: 20px;
}
.ratings-display h3{
    color: var(--accent);
    margin-bottom: 15px;
}
.review-item{
    padding: 12px;
    margin-bottom: 10px;
    background: #f9f9f9;
    border-radius: 8px;
}
.review-item strong{
    color: var(--accent);
}
.small{
    font-size:0.85rem;
    color:var(--text-muted);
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

@media(max-width:768px){
    .room-media{height:160px}
    .controls{flex-direction:column}
    
    .header{
        padding: 14px 16px;
        flex-direction: column;
        align-items: flex-start;
    }
    
    .brand img{
        height: 45px;
    }
    
    h1{
        font-size: 1.2rem;
    }
    
    .nav-item {
        font-size: 0.75rem;
        padding: 0.3rem 0.5rem;
    }

    .nav-item i {
        font-size: 1.2rem;
    }
}
</style>
</head>
<body>

<!-- Header Section -->
<div class="header">
    <div class="brand">
        <img src="images/Dampa Logo.png" alt="logo" onerror="this.style.display='none'">
        <div>
            <h1>Explore Rooms</h1>
            <div class="small">Check availability, ratings & amenities</div>
        </div>
    </div>
</div>

<!-- Search & Sort Controls -->
<div class="controls">
    <div class="search">
        <i class="fa fa-search"></i>
        <input type="text" id="searchInput" placeholder="Search by room name or amenity...">
    </div>
    <div class="selects">
        <select id="sortSelect">
            <option value="default">Sort: Default</option>
            <option value="price_asc">Price: Low → High</option>
            <option value="price_desc">Price: High → Low</option>
            <option value="rating_desc">Rating: High → Low</option>
        </select>
    </div>
</div>

<!-- Rooms Grid -->
<div id="roomsGrid" class="grid">
<?php 
$placeholder = 'images/default-room.jpg';

foreach ($rooms as $room):
    $rId = $room['id'];
    $stats = $roomStats[$rId];
    $ratings = $roomRatings[$rId];

    $filename = $room['room_image']; 
    $imagePath = 'uploads/' . $filename;
    if (!empty($filename) && file_exists($imagePath)) {
        $image = 'uploads/' . rawurlencode($filename);
    } else {
        $image = $placeholder;
    }

    $amenities = !empty($room['amenities']) ? preg_split("/[\n,]+/", $room['amenities']) : [];

    $isTopRated = ($stats['avg'] >= 4.5 && $stats['total'] >= 3); 
    $isPopular = ($maxBookings > 0 && $stats['bookings'] >= max(1, intval($maxBookings * 0.6))); 
?>
<div class="room-card" 
     data-price="<?= $room['rate'] ?>" 
     data-rating="<?= $stats['avg'] ?>" 
     data-name="<?= strtolower($room['room_name']) ?>" 
     data-amenities="<?= strtolower(implode(',',$amenities)) ?>">

    <div class="room-media" onclick="openModal('<?= htmlspecialchars($image) ?>')">
        <img src="<?= htmlspecialchars($image) ?>" alt="<?= htmlspecialchars($room['room_name']) ?>" onerror="this.src='<?= $placeholder ?>'">
        <div class="badges">
            <?php if($isTopRated): ?><div class="badge">Top Rated</div><?php endif; ?>
            <?php if($isPopular): ?><div class="badge">Most Booked</div><?php endif; ?>
        </div>
    </div>

    <div class="room-body">
        <div class="title-row">
            <div class="room-title"><?= htmlspecialchars($room['room_name']) ?></div>
            <div class="price">₱<?= number_format($room['rate'],2) ?></div>
        </div>
        
        <div class="rating"><?= $stats['total'] ? number_format($stats['avg'],1).' ★' : 'No ratings' ?></div>
        
        <div class="meta">
            <span><i class="fas fa-users"></i> <?= htmlspecialchars($room['capacity']) ?> pax</span>
        </div>

        <?php if($amenities): ?>
        <div class="amenities"><?php foreach(array_slice($amenities, 0, 3) as $am): ?><div class="amenity"><?= htmlspecialchars($am) ?></div><?php endforeach; ?></div>
        <?php endif; ?>

        <div class="card-actions">
            <button class="btn btn-primary" onclick="window.location.href='book_rooms.php?id=<?= $customer_id ?>'">Book Now</button>
            <button class="btn btn-outline" onclick="openRatingsModal(<?= $rId ?>)">Reviews</button>
        </div>

        <div class="rating-section" id="ratings-<?= $rId ?>" style="display:none;">
            <?php if(!empty($ratings)):
                $total=count($ratings);
                $avg=array_sum(array_column($ratings,'rating'))/$total;
            ?>
            <div class="ratings-display">
                <h3>Reviews & Ratings</h3>
                <p><strong>Average Rating:</strong> <?= number_format($avg,1) ?> ★ (<?= $total ?> reviews)</p>
                <?php foreach($ratings as $r): ?>
                    <div class="review-item">
                        <div><?= str_repeat('★',(int)$r['rating']) ?></div>
                        <strong><?= htmlspecialchars($r['full_name']) ?></strong>
                        <?php if(!empty($r['review_text'])): ?>
                            <p>"<?= htmlspecialchars($r['review_text']) ?>"</p>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
            <?php else: ?>
            <div class="ratings-display">
                <h3>Reviews & Ratings</h3>
                <p>No ratings yet for this room.</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php endforeach; ?>
</div>

<!-- Navigation Bar -->
<nav class="nav-bar">
    <div class="nav-container">
        <a href="user_Home.php?id=<?= $customer_id ?>" class="nav-item">
            <i class="fas fa-home"></i> Home
        </a>
        <a href="explore_rooms.php?id=<?= $customer_id ?>" class="nav-item active">
            <i class="fas fa-tree"></i> Explore
        </a>
        <a href="book_rooms.php?id=<?= $customer_id ?>" class="nav-item">
            <i class="fas fa-book-open"></i> Book Room
        </a>
        <a href="customer_dashboard.php?id=<?= $customer_id ?>" class="nav-item">
            <i class="fas fa-user"></i> Profile
        </a>
    </div>
</nav>

<!-- Image Modal -->
<div id="modal" class="modal">
    <div class="content">
        <button class="close" onclick="closeModal()"><i class="fa fa-times"></i></button>
        <img id="modalImage" src="" alt="Room image">
    </div>
</div>

<!-- Ratings Modal -->
<div id="ratingsModal" class="modal">
    <div class="content">
        <button class="close" onclick="closeRatingsModal()"><i class="fa fa-times"></i></button>
        <div id="ratingsContent"></div>
    </div>
</div>

<script>
function openModal(src){document.getElementById('modalImage').src=src;document.getElementById('modal').style.display='flex';}
function closeModal(){document.getElementById('modal').style.display='none';}

function openRatingsModal(id){
    document.getElementById('ratingsContent').innerHTML=document.getElementById('ratings-'+id).innerHTML;
    document.getElementById('ratingsModal').style.display='flex';
}
function closeRatingsModal(){document.getElementById('ratingsModal').style.display='none';}

const roomsGrid = document.getElementById('roomsGrid');
const searchInput = document.getElementById('searchInput');
const sortSelect = document.getElementById('sortSelect');
const allCards = Array.from(roomsGrid.querySelectorAll('.room-card'));

function applyFilters(){
    let q = searchInput.value.trim().toLowerCase();
    let sort = sortSelect.value;

    let filtered = allCards.filter(c=>c.dataset.name.includes(q) || c.dataset.amenities.includes(q));

    if(sort==='default') {
        const order=['room 1','room 2','room 3','couple room','big room'];
        filtered.sort((a,b)=>order.indexOf(a.dataset.name)-order.indexOf(b.dataset.name));
    } else if(sort==='price_asc') filtered.sort((a,b)=>parseFloat(a.dataset.price)-parseFloat(b.dataset.price));
    else if(sort==='price_desc') filtered.sort((a,b)=>parseFloat(b.dataset.price)-parseFloat(a.dataset.price));
    else if(sort==='rating_desc') filtered.sort((a,b)=>parseFloat(b.dataset.rating)-parseFloat(a.dataset.rating));

    roomsGrid.innerHTML='';
    filtered.forEach(c=>roomsGrid.appendChild(c));
}

searchInput.addEventListener('input',applyFilters);
sortSelect.addEventListener('change',applyFilters);
applyFilters();

document.getElementById('modal').addEventListener('click',function(e){if(e.target===this)closeModal();});
document.getElementById('ratingsModal').addEventListener('click',function(e){if(e.target===this)closeRatingsModal();});
</script>

</body>
</html>
