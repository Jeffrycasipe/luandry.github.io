<?php
session_start();
include 'conn.php';

if(!isset($_SESSION['customer_id'])){
    header("Location: customer_login.php");
    exit;
}

$customer_id = $_SESSION['customer_id'];

if(isset($_POST['book_laundry'])){
    $shop_id = $_POST['shop_id'];
    $delivery_option_id = $_POST['delivery_option_id'];
    $services = $_POST['service_id'] ?? [];      // array of service IDs
    $quantities = $_POST['quantity'] ?? [];      // array of quantities
    $payment_method = $_POST['payment_method'];
    $other_services = $_POST['other_services'] ?? []; // optional services

    $total_price = 0;

    // Calculate selected services total
    foreach($services as $index => $service_id){
        $stmt = $conn->prepare("SELECT price FROM services WHERE service_id=?");
        $stmt->execute([$service_id]);
        $service = $stmt->fetch();
        if($service){
            $total_price += $service['price'] * ($quantities[$index] ?? 1);
        }
    }

    // Add delivery fee
    if($delivery_option_id != 0){
        $stmt = $conn->prepare("SELECT fee FROM delivery_options WHERE option_id=?");
        $stmt->execute([$delivery_option_id]);
        $fee = $stmt->fetch();
        $total_price += $fee['fee'];
    }

    // Insert order
    $stmt = $conn->prepare("INSERT INTO orders (customer_id, shop_id, delivery_option_id, total_price, status) VALUES (?,?,?,?,?)");
    $stmt->execute([$customer_id, $shop_id, $delivery_option_id, $total_price, 'pending']);
    $order_id = $conn->lastInsertId();

    // Insert order items for selected services
    foreach($services as $index => $service_id){
        $stmt = $conn->prepare("SELECT price FROM services WHERE service_id=?");
        $stmt->execute([$service_id]);
        $service = $stmt->fetch();
        $line_total = $service['price'] * ($quantities[$index] ?? 1);
        $stmt2 = $conn->prepare("INSERT INTO order_items (order_id, service_id, quantity, price) VALUES (?,?,?,?)");
        $stmt2->execute([$order_id, $service_id, ($quantities[$index] ?? 1), $line_total]);
    }

    // Insert optional services (must exist in services table)
    foreach($other_services as $os){
        $stmt = $conn->prepare("SELECT service_id, price FROM services WHERE service_name=?");
        $stmt->execute([ucfirst($os)]);
        $service = $stmt->fetch();
        if($service){
            $stmt2 = $conn->prepare("INSERT INTO order_items (order_id, service_id, quantity, price) VALUES (?,?,?,?)");
            $stmt2->execute([$order_id, $service['service_id'], 1, $service['price']]);
            $total_price += $service['price']; // add optional service to total price
        }
    }

    // Update order total in case optional services added
    $stmt = $conn->prepare("UPDATE orders SET total_price=? WHERE order_id=?");
    $stmt->execute([$total_price, $order_id]);

    // Insert payment record
    $stmt = $conn->prepare("INSERT INTO payments (order_id, amount, method, status) VALUES (?,?,?,?)");
    $stmt->execute([$order_id, $total_price, $payment_method, 'pending']);

    $message = "Booking successfully submitted!";
} else {
    header("Location: customer_dashboard.php");
    exit;
}

// Page variables
$page_title = 'Booking Submitted';
$active_page = 'bookings';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $page_title ?></title>
<style>
body { font-family:Poppins,sans-serif; margin:0; background:#f5f6fa; }
header { background:#00b894; color:white; padding:15px 20px; text-align:center; }
.main { padding:40px; text-align:center; }
.card { background:white; display:inline-block; padding:30px; border-radius:15px; box-shadow:0 4px 15px rgba(0,0,0,0.1); }
a { display:inline-block; margin-top:20px; padding:12px 20px; background:#00b894; color:white; text-decoration:none; border-radius:10px; font-size:16px; }
a:hover { background:#009f7f; }
</style>
</head>
<body>

<header>
    <h1><?= $page_title ?></h1>
</header>

<div class="main">
    <div class="card">
        <p style="font-size:18px; margin-bottom:20px;"><?= $message ?></p>
        <a href="customer_dashboard.php">Back to Dashboard</a>
    </div>
</div>

</body>
</html>
