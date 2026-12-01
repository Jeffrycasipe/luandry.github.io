<?php
session_start();
include 'conn.php';
if(!isset($_SESSION['admin_id'])){
    header("Location: admin_login.php");
    exit;
}

// Fetch payments with order date
$stmt = $conn->query("
    SELECT p.payment_id, c.full_name AS customer, s.shop_name AS shop, p.amount, p.method, p.status, o.created_at AS order_date
    FROM payments p
    LEFT JOIN orders o ON p.order_id = o.order_id
    LEFT JOIN customers c ON o.customer_id = c.customer_id
    LEFT JOIN laundry_shops s ON o.shop_id = s.shop_id
    ORDER BY o.created_at DESC
");
$payments = $stmt->fetchAll();

// Set page variables for template
$page_title = 'Admin Dashboard - Payments';
$active_page = 'payments';

// Include header + sidebar + style
include 'admin_template_header.php';
?>

<h1>Payments</h1>
<div class="card">
    <table>
        <tr>
            <th>ID</th>
            <th>Customer</th>
            <th>Shop</th>
            <th>Amount</th>
            <th>Method</th>
            <th>Status</th>
            <th>Order Date</th>
        </tr>
        <?php foreach($payments as $p): ?>
        <tr>
            <td><?= $p['payment_id'] ?></td>
            <td><?= $p['customer'] ?></td>
            <td><?= $p['shop'] ?></td>
            <td>₱<?= $p['amount'] ?></td>
            <td><?= strtoupper($p['method']) ?></td>
            <td><?= ucfirst($p['status']) ?></td>
            <td><?= $p['order_date'] ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>

</div> <!-- main -->
</body>
</html>
