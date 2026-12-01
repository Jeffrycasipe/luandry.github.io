<?php
session_start();
include 'conn.php';

// Check if customer is logged in
if(!isset($_SESSION['customer_id'])){
    header("Location: customer_login.php");
    exit;
}

$customer_id = $_SESSION['customer_id'];

// Get order ID
if(!isset($_GET['order_id'])){
    die("Order ID not specified.");
}
$order_id = $_GET['order_id'];

// Fetch order info
$stmt = $conn->prepare("
    SELECT o.*, p.payment_id, p.status AS payment_status
    FROM orders o 
    LEFT JOIN payments p ON o.order_id=p.order_id
    WHERE o.order_id=? AND o.customer_id=?
");
$stmt->execute([$order_id, $customer_id]);
$order = $stmt->fetch();

if(!$order){
    die("Order not found.");
}

// Handle payment simulation
$message = "";
if(isset($_POST['pay_now'])){
    $stmt = $conn->prepare("UPDATE payments SET status='paid', paid_at=NOW() WHERE payment_id=?");
    $stmt->execute([$order['payment_id']]);
    $message = "Payment successful! Your order is now paid.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>GCash Payment</title>
<style>
body { font-family:Poppins,sans-serif; background:#f5f6fa; margin:0; padding:0; }
.container { padding:20px; max-width:600px; margin:auto; background:white; margin-top:50px; border-radius:15px; box-shadow:0 4px 15px rgba(0,0,0,0.1); }
h2 { color:#2d3436; margin-bottom:15px; }
button { padding:12px 20px; background:#0984e3; color:white; border:none; border-radius:10px; cursor:pointer; font-size:16px; }
button:hover { background:#74b9ff; }
.message { color:#00b894; font-weight:bold; margin-bottom:15px; }
</style>
</head>
<body>

<div class="container">
    <h2>GCash Payment Simulation</h2>

    <?php if($message!=""): ?>
        <div class="message"><?= $message ?></div>
    <?php endif; ?>

    <p><strong>Order ID:</strong> <?= $order['order_id'] ?></p>
    <p><strong>Total Amount:</strong> ₱<?= $order['total_price'] ?></p>
    <p><strong>Payment Status:</strong> <?= ucfirst($order['payment_status']) ?></p>

    <?php if($order['payment_status'] != 'paid'): ?>
    <form method="POST">
        <button type="submit" name="pay_now">Pay with GCash</button>
    </form>
    <?php else: ?>
    <p>Your payment is already completed.</p>
    <?php endif; ?>

    <a href="customer_dashboard.php" style="display:inline-block;margin-top:20px;">Back to Dashboard</a>
</div>

</body>
</html>
