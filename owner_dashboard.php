<?php
session_start();
include 'conn.php';
if(!isset($_SESSION['owner_id'])){
    header("Location: owner_login.php");
    exit;
}

$owner_id = $_SESSION['owner_id'];

// Fetch owner info
$stmt = $conn->prepare("SELECT * FROM shop_owners WHERE owner_id = ?");
$stmt->execute([$owner_id]);
$owner = $stmt->fetch();

// Fetch shop info
$stmt = $conn->prepare("SELECT * FROM laundry_shops WHERE owner_id = ?");
$stmt->execute([$owner_id]);
$shop = $stmt->fetch();

// Fetch services
$services_stmt = $conn->prepare("SELECT * FROM services WHERE shop_id=?");
$services_stmt->execute([$shop['shop_id']]);
$services = $services_stmt->fetchAll();

// Fetch orders
$orders_stmt = $conn->prepare("
    SELECT o.*, c.full_name, p.method AS payment_method, p.status AS payment_status, d.option_type
    FROM orders o
    LEFT JOIN customers c ON o.customer_id = c.customer_id
    LEFT JOIN payments p ON o.order_id = p.order_id
    LEFT JOIN delivery_options d ON o.delivery_option_id = d.option_id
    WHERE o.shop_id = ?
    ORDER BY o.created_at DESC
");
$orders_stmt->execute([$shop['shop_id']]);
$orders = $orders_stmt->fetchAll();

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
<style>
/* General Styles */
body { font-family:Poppins,sans-serif; margin:0; background:#f5f6fa; }
h1,h2 { color:#2d3436; margin-bottom:20px; }
.card { background:white; padding:20px; border-radius:15px; box-shadow:0 4px 15px rgba(5,236,201,0.3); margin-bottom:30px; }
table { width:100%; border-collapse:collapse; }
th, td { padding:12px; border-bottom:1px solid #eee; text-align:left; }
th { background:#00b894; color:white; }
tr:hover { background:#d0f0e0; }
form select, form input, form textarea { width:100%; padding:10px; margin:8px 0; border-radius:10px; border:1px solid #ccc; font-size:16px; }
form button { padding:12px; background:#00b894; color:white; border:none; border-radius:10px; font-size:18px; cursor:pointer; }
form button:hover { background:#55efc4; }

/* Header and Sidebar */
header { background:#00b894; color:white; padding:15px 20px; display:flex; justify-content:space-between; align-items:center; }
header h1 { margin:0; font-size:24px; }
header a { color:white; text-decoration:none; font-weight:bold; }
nav { width:220px; background:#00b894; height:100vh; position:fixed; top:0; left:0; padding-top:20px; }
nav a { display:block; color:white; text-decoration:none; padding:12px 20px; margin:5px 0; border-radius:5px; }
nav a:hover, nav a.active { background:#55efc4; }

/* Main Content */
.main { margin-left:240px; padding:20px; }
</style>
</head>
<body>

<header>
    <h1><?= $page_title ?></h1>
</header>

<nav>
    <a href="owner_dashboard.php" class="<?= ($active_page=='dashboard')?'active':'' ?>">Dashboard</a>
    <a href="owner_services.php" class="<?= ($active_page=='services')?'active':'' ?>">Services</a>
    <a href="owner_orders.php" class="<?= ($active_page=='orders')?'active':'' ?>">Bookings</a>
    <a href="owner_profile.php" class="<?= ($active_page=='profile')?'active':'' ?>">Profile</a>
    <a href="owner_logout.php" class="<?= ($active_page=='logout')?'active':'' ?>">Log out</a>
</nav>

<div class="main">
    <h2>Welcome, <?= $owner['full_name'] ?></h2>

    <!-- Shop Info Card -->
    <div class="card">
        <h2>Shop Information</h2>
        <p><strong>Shop Name:</strong> <?= $shop['shop_name'] ?? 'Not Assigned' ?></p>
        <p><strong>Address:</strong> <?= $shop['full_address'] ?? '-' ?>, <?= $shop['barangay'] ?? '-' ?></p>
    </div>

</div>

</body>
</html>
