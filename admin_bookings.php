<?php
session_start();
include 'conn.php';
if(!isset($_SESSION['admin_id'])){ header("Location: admin_login.php"); exit; }

// Fetch bookings
$stmt = $conn->query("SELECT o.order_id, c.full_name AS customer, s.shop_name AS shop, o.total_price, o.status, o.created_at 
                      FROM orders o
                      LEFT JOIN customers c ON o.customer_id=c.customer_id
                      LEFT JOIN laundry_shops s ON o.shop_id=s.shop_id
                      ORDER BY o.created_at DESC");
$bookings = $stmt->fetchAll();
?>
<?php include 'admin_template_header.php'; ?>
<div class="main">
    <h1>Bookings</h1>
    <div class="card">
        <table>
            <tr><th>Order ID</th><th>Customer</th><th>Shop</th><th>Total</th><th>Status</th><th>Date</th></tr>
            <?php foreach($bookings as $b): ?>
            <tr>
                <td><?= $b['order_id'] ?></td>
                <td><?= $b['customer'] ?></td>
                <td><?= $b['shop'] ?></td>
                <td>₱<?= $b['total_price'] ?></td>
                <td><?= ucfirst($b['status']) ?></td>
                <td><?= $b['created_at'] ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</div>
</body>
</html>
