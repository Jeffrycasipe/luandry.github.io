<?php
session_start();
include 'conn.php';

if(!isset($_SESSION['owner_id'])){
    header("Location: owner_login.php");
    exit;
}

$owner_id = $_SESSION['owner_id'];

// Fetch the shop associated with the owner
$stmt = $conn->prepare("SELECT * FROM laundry_shops WHERE owner_id=? LIMIT 1");
$stmt->execute([$owner_id]);
$shop = $stmt->fetch();
if(!$shop){
    die("Shop not found for this owner.");
}
$shop_id = $shop['shop_id'];

// Handle status update
if(isset($_POST['update_status'])){
    $order_id = $_POST['order_id'];
    $new_status = $_POST['status'];

    $stmt = $conn->prepare("UPDATE orders SET status=? WHERE order_id=? AND shop_id=?");
    $stmt->execute([$new_status, $order_id, $shop_id]);

    $message = "Order #$order_id status updated to '$new_status'.";
}

// Fetch orders for this shop
$stmt = $conn->prepare("
    SELECT o.*, c.full_name AS customer_name, p.status AS payment_status
    FROM orders o
    LEFT JOIN customers c ON o.customer_id = c.customer_id
    LEFT JOIN payments p ON o.order_id = p.order_id
    WHERE o.shop_id=?
    ORDER BY o.created_at DESC
");
$stmt->execute([$shop_id]);
$orders = $stmt->fetchAll();

$page_title = "Manage Orders";
$active_page = "orders";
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
header h1 { margin:0; }
nav { width:220px; background:#00b894; height:100vh; position:fixed; top:0; left:0; padding-top:20px; }
nav a { display:block; color:white; text-decoration:none; padding:12px 20px; margin:5px 0; border-radius:5px; }
nav a:hover, nav a.active { background:#009f7f; }
.main { margin-left:240px; padding:20px; }
h1, h2 { color:#2d3436; margin-bottom:20px; text-align:center; }
.card { background:white; padding:20px; border-radius:15px; box-shadow:0 4px 15px rgba(0,0,0,0.1); margin-bottom:30px; }
table { width:100%; border-collapse:collapse; }
th, td { padding:12px; border-bottom:1px solid #eee; text-align:left; }
th { background:#00b894; color:white; }
tr:hover { background:#f1f2f6; }
form select, form button { padding:8px 12px; border-radius:8px; border:1px solid #ccc; font-size:14px; }
form button { background:#00b894; color:white; border:none; cursor:pointer; }
form button:hover { background:#009f7f; }
.message { background:#dff9fb; color:#22a6b3; padding:10px 15px; border-radius:10px; margin-bottom:20px; text-align:center; }
</style>
</head>
<body>

<header>
    <h1><?= $page_title ?></h1>
    <a href="owner_logout.php" style="color:white; text-decoration:none;">Logout</a>
</header>

<nav>
    <a href="owner_dashboard.php">Dashboard</a>
    <a href="owner_services.php">Services</a>
    <a href="owner_orders.php" class="active">Orders</a>
    <a href="owner_profile.php">Profile</a>
</nav>

<div class="main">
    <?php if(isset($message)): ?>
        <div class="message"><?= $message ?></div>
    <?php endif; ?>

    <div class="card">
        <h2>Orders for <?= $shop['shop_name'] ?></h2>
        <table>
            <tr>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Total Price</th>
                <th>Payment Status</th>
                <th>Order Status</th>
                <th>Change Status</th>
            </tr>
            <?php foreach($orders as $o): ?>
            <tr>
                <td><?= $o['order_id'] ?></td>
                <td><?= $o['customer_name'] ?></td>
                <td>₱<?= $o['total_price'] ?></td>
                <td><?= ucfirst($o['payment_status']) ?></td>
                <td><?= ucfirst($o['status']) ?></td>
                <td>
                    <form method="POST">
                        <input type="hidden" name="order_id" value="<?= $o['order_id'] ?>">
                        <select name="status" required>
                            <option value="pending" <?= $o['status']=='pending'?'selected':'' ?>>Pending</option>
                            <option value="in_progress" <?= $o['status']=='in_progress'?'selected':'' ?>>In Progress</option>
                            <option value="completed" <?= $o['status']=='completed'?'selected':'' ?>>Completed</option>
                        </select>
                        <button type="submit" name="update_status">Update</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</div>

</body>
</html>
