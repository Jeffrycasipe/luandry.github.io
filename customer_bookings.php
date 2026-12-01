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
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Customer Bookings</title>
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
form button:hover { background:#27ae60; }
a.pay-now { padding:6px 12px; background:#00b894; color:white; border-radius:5px; text-decoration:none; }
a.pay-now:hover { background:#27ae60; }

/* Header and Sidebar */
header { background:#00b894; color:white; padding:15px 20px; display:flex; justify-content:space-between; align-items:center; }
header h1 { margin:0; font-size:24px; }
header a { color:white; text-decoration:none; font-weight:bold; }
nav { width:220px; background:#00b894; height:100vh; position:fixed; top:0; left:0; padding-top:20px; }
nav a { display:block; color:white; text-decoration:none; padding:12px 20px; margin:5px 0; border-radius:5px; }
nav a:hover, nav a.active { background:#55efc4; }

/* Main Content */
.main { margin-left:240px; padding:20px; }
#map { height:400px; width:100%; border-radius:15px; margin-bottom:20px; }
</style>
</head>
<body>

<header>
    <a href="customer_logout.php" class="logout">Logout</a>
</header>

<nav>
    <a href="customer_dashboard.php">Dashboard</a>
    <a href="customer_bookings.php" class="active">My Bookings</a>
    <a href="customer_profile.php">Profile</a>
    <a href="customer_logout.php">Log out</a>
</nav>

<div class="main">
    <h2>Your Previous Bookings</h2>
    <div class="card">
        <table>
            <tr>
                <th>Order ID</th>
                <th>Shop</th>
                <th>Total Price</th>
                <th>Delivery / Pickup</th>
                <th>Payment Method</th>
                <th>Payment Status</th>
                <th>Status</th>
                <th>Booking Date</th>
                <th>Action</th>
            </tr>
            <?php foreach($bookings as $b): ?>
            <tr>
                <td><?= $b['order_id'] ?></td>
                <td><?= $b['shop_name'] ?></td>
                <td>₱<?= $b['total_price'] ?></td>
                <td><?= $b['option_type'] ?? 'None' ?></td>
                <td><?= strtoupper($b['payment_method'] ?? 'COD') ?></td>
                <td><?= ucfirst($b['payment_status'] ?? 'pending') ?></td>
                <td><?= ucfirst($b['status']) ?></td>
                <td><?= $b['created_at'] ?></td>
                <td>
                    <?php 
                    if($b['payment_method']=='gcash' && $b['payment_status']=='pending'){
                        echo '<a class="pay-now" href="payment_simulation.php?order_id='.$b['order_id'].'">Pay Now</a>';
                    } else {
                        echo '-';
                    }
                    ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</div>

</body>
</html>
