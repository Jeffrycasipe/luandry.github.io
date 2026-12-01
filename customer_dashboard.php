<?php
session_start();
include 'conn.php';
if(!isset($_SESSION['customer_id'])){
    header("Location: customer_login.php");
    exit;
}

$customer_id = $_SESSION['customer_id'];

// Fetch customer info
$stmt = $conn->prepare("SELECT * FROM customers WHERE customer_id = ?");
$stmt->execute([$customer_id]);
$customer = $stmt->fetch();

// Fetch all active shops
$shops_stmt = $conn->prepare("SELECT * FROM laundry_shops WHERE status='active'");
$shops_stmt->execute();
$shops = $shops_stmt->fetchAll();

// Fetch delivery options
$delivery_stmt = $conn->prepare("SELECT * FROM delivery_options");
$delivery_stmt->execute();
$delivery_options = $delivery_stmt->fetchAll();

// Fetch services
$services_stmt = $conn->prepare("SELECT * FROM services WHERE status='active'");
$services_stmt->execute();
$all_services = $services_stmt->fetchAll();

// Fetch previous bookings
$booking_stmt = $conn->prepare("
    SELECT o.*, s.shop_name, d.option_type, p.method AS payment_method, p.status AS payment_status 
    FROM orders o
    LEFT JOIN laundry_shops s ON o.shop_id = s.shop_id
    LEFT JOIN delivery_options d ON o.delivery_option_id = d.option_id
    LEFT JOIN payments p ON o.order_id = p.order_id
    WHERE o.customer_id = ? 
    ORDER BY o.created_at DESC
");
$booking_stmt->execute([$customer_id]);
$bookings = $booking_stmt->fetchAll();

// Page variables
$page_title = '';
$active_page = 'dashboard';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $page_title ?></title>
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>
<style>
body { font-family:Poppins,sans-serif; margin:0; background:#f5f6fa; }
header { background:#00b894; color:white; padding:15px 20px; display:flex; justify-content:space-between; align-items:center; }
header h1 { margin:0; font-size:24px; }
header a { color:white; text-decoration:none; font-weight:bold; }
nav { width:220px; background:#00b894; height:100vh; position:fixed; top:0; left:0; padding-top:20px; }
nav a { display:block; color:white; text-decoration:none; padding:12px 20px; margin:5px 0; border-radius:5px; }
nav a:hover, nav a.active { background:#55efc4; } /* slightly darker mint for hover/active */
.main { margin-left:240px; padding:20px; }
h1, h2 { color:#2d3436; margin-bottom:20px; }
.card { background:white; padding:20px; border-radius:15px; box-shadow:0 4px 15px rgba(5, 236, 201, 0.3); margin-bottom:30px; }
table { width:100%; border-collapse:collapse; }
th, td { padding:12px; border-bottom:1px solid #eee; text-align:left; }
th { background:#00b894; color:white; }
tr:hover { background:#d0f0e0; }
#map { height:400px; width:100%; border-radius:15px; margin-bottom:20px; }
form select, form input, form textarea { width:100%; padding:10px; margin:8px 0; border-radius:10px; border:1px solid #ccc; font-size:16px; }
form button { padding:12px; background:#00b894; color:white; border:none; border-radius:10px; font-size:18px; cursor:pointer; }
form button:hover { background:#27ae60; }
a.pay-now { padding:6px 12px; background:#00b894; color:white; border-radius:5px; text-decoration:none; }
a.pay-now:hover { background:#27ae60; }
</style>


</head>
<body>

<header>
    <h1><?= $page_title ?></h1>
</header>

<nav>
    <a href="customer_dashboard.php" class="<?= ($active_page=='dashboard')?'active':'' ?>">Dashboard</a>
    <a href="customer_bookings.php" class="<?= ($active_page=='bookings')?'active':'' ?>">My Bookings</a>
    <a href="customer_profile.php" class="<?= ($active_page=='profile')?'active':'' ?>">Profile</a>
    <a href="customer_logout.php" class="<?= ($active_page=='log out')?'active':'' ?>">Log out</a>
</nav>

<div class="main">
<h2>Welcome, <?= $customer['full_name'] ?></h2>

<h2>Shop Locations</h2>
<div id="map"></div>

<h2>Book Laundry Service</h2>
<form method="POST" action="customer_booking_submit.php">
    <label>Select Shop:</label>
    <select name="shop_id" required>
        <option value="">--Choose Shop--</option>
        <?php foreach($shops as $shop): ?>
            <option value="<?= $shop['shop_id'] ?>" data-lat="<?= $shop['latitude'] ?>" data-lng="<?= $shop['longitude'] ?>">
                <?= $shop['shop_name'] ?> (<?= $shop['barangay'] ?>)
            </option>
        <?php endforeach; ?>
    </select>

    <label>Select Services:</label>
    <?php foreach($all_services as $service): ?>
        <input type="checkbox" name="service_id[]" value="<?= $service['service_id'] ?>" data-price="<?= $service['price'] ?>">
        <?= $service['service_name'] ?> (₱<?= $service['price'] ?> / <?= $service['per_unit'] ?>)
        <input type="number" name="quantity[]" value="1" min="1" style="width:80px;margin-left:10px;"><br>
    <?php endforeach; ?>

    <label>Optional Services:</label><br>
    <input type="checkbox" name="other_services[]" value="wash" data-price="30"> Wash (₱30)<br>
    <input type="checkbox" name="other_services[]" value="ironing" data-price="20"> Ironing (₱20)<br>
    <input type="checkbox" name="other_services[]" value="fold" data-price="10"> Fold (₱10)<br>

    <label>Delivery / Pickup:</label>
    <select name="delivery_option_id">
        <option value="0" data-fee="0">None</option>
        <?php foreach($delivery_options as $option): ?>
            <option value="<?= $option['option_id'] ?>" data-fee="<?= $option['fee'] ?>">
                <?= ucfirst($option['option_type']) ?> (₱<?= $option['fee'] ?>)
            </option>
        <?php endforeach; ?>
    </select>

    <label>Payment Method:</label>
    <select name="payment_method" required>
        <option value="cod">Cash / Personal Payment</option>
        <option value="gcash">GCash / Online Payment</option>
    </select>

    <button type="submit" name="book_laundry">Submit Booking</button>
</form>


<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script>
// Initialize map
var map = L.map('map').setView([11.0756, 122.5645], 13);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; OpenStreetMap contributors'
}).addTo(map);

// Add shop markers
var shopSelect = document.querySelector('select[name="shop_id"]');
var markers = [];
Array.from(shopSelect.options).forEach(function(opt){
    if(opt.value != ""){
        var lat = parseFloat(opt.dataset.lat) || 11.0756;
        var lng = parseFloat(opt.dataset.lng) || 122.5645;
        var marker = L.marker([lat, lng]).addTo(map).bindPopup(opt.text);
        marker.shopId = opt.value;
        markers.push(marker);
    }
});

// Highlight selected shop
shopSelect.addEventListener('change', function(){
    var selectedId = this.value;
    markers.forEach(function(m){
        if(m.shopId == selectedId){
            map.setView(m.getLatLng(), 15);
            m.openPopup();
        }
    });
});
</script>

</div>
</body>
</html>
