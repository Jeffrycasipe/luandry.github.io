<?php
session_start();
include 'conn.php';
if(!isset($_SESSION['owner_id'])){
    header("Location: owner_login.php");
    exit;
}

$owner_id = $_SESSION['owner_id'];

// Fetch shop info
$stmt = $conn->prepare("SELECT * FROM laundry_shops WHERE owner_id = ?");
$stmt->execute([$owner_id]);
$shop = $stmt->fetch();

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

$page_title = 'Manage Orders';
$active_page = 'orders';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $page_title ?></title>
<style>
body { font-family:Poppins,sans-serif; margin:0; background:#f5f6fa; }
header { background:#00b894; color:white; padding:15px 20px; display:flex; justify-content:space-between; align-items:center; }
header h1 { margin:0; font-size:24px; }
header a { color:white; text-decoration:none; font-weight:bold; }
nav { width:220px; background:#00b894; height:100vh; position:fixed; top:0; left:0; padding-top:20px; }
nav a { display:block; color:white; text-decoration:none; padding:12px 20px; margin:5px 0; border-radius:5px; }
nav a:hover, nav a.active { background:#55efc4; }
.main { margin-left:240px; padding:20px; }
h1,h2 { color:#2d3436; margin-bottom:20px; }
.card { background:white; padding:20px; border-radius:15px; box-shadow:0 4px 15px rgba(5,236,201,0.3); margin-bottom:30px; }
table { width:100%; border-collapse:collapse; }
th, td { padding:12px; border-bottom:1px solid #eee; text-align:left; }
th { background:#00b894; color:white; }
tr:hover { background:#d0f0e0; }
form select { padding:6px; border-radius:5px; border:1px solid #ccc; }
form button { padding:6px 10px; background:#00b894; color:white; border:none; border-radius:5px; cursor:pointer; }
form button:hover { background:#27ae60; }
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
    <div class="card">
        <h2>Customer Bookings</h2>
        <table>
            <tr>
                <th>ID</th>
                <th>Customer</th>
                <th>Total Price</th>
                <th>Delivery/Pickup</th>
                <th>Payment Method</th>
                <th>Payment Status</th>
                <th>Status</th>
                <th>Date</th>
                <th>Update Status</th>
            </tr>
            <?php foreach($orders as $o): ?>
            <tr>
                <td><?= $o['order_id'] ?></td>
                <td><?= $o['full_name'] ?></td>
                <td>₱<?= $o['total_price'] ?></td>
                <td><?= $o['option_type'] ?? 'None' ?></td>
                <td><?= strtoupper($o['payment_method'] ?? 'COD') ?></td>
                <td><?= ucfirst($o['payment_status'] ?? 'pending') ?></td>
                <td><?= ucfirst($o['status']) ?></td>
                <td><?= $o['created_at'] ?></td>
                <td>
                    <form method="POST" action="owner_update_order_status.php">
                        <input type="hidden" name="order_id" value="<?= $o['order_id'] ?>">
                        <select name="status">
                            <option value="pending" <?= $o['status']=='pending'?'selected':'' ?>>Pending</option>
                            <option value="in progress" <?= $o['status']=='in progress'?'selected':'' ?>>In Progress</option>
                            <option value="completed" <?= $o['status']=='completed'?'selected':'' ?>>Completed</option>
                        </select>
                        <button type="submit">Update</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</div>
</body>
</html>
