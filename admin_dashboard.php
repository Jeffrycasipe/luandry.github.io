<?php
session_start();
include 'conn.php';
if(!isset($_SESSION['admin_id'])){ header("Location: admin_login.php"); exit; }

// Stats
$customers_count = $conn->query("SELECT COUNT(*) FROM customers")->fetchColumn();
$owners_count = $conn->query("SELECT COUNT(*) FROM shop_owners")->fetchColumn();
$bookings_count = $conn->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$pending_bookings = $conn->query("SELECT COUNT(*) FROM orders WHERE status='pending'")->fetchColumn();
$completed_bookings = $conn->query("SELECT COUNT(*) FROM orders WHERE status='completed'")->fetchColumn();
$active_shops = $conn->query("SELECT COUNT(*) FROM laundry_shops WHERE status='active'")->fetchColumn();
$payments_count = $conn->query("SELECT COUNT(*) FROM payments")->fetchColumn();

// Recent bookings
$stmt = $conn->query("SELECT o.order_id, c.full_name AS customer, s.shop_name AS shop, o.total_price, o.status, o.created_at 
                      FROM orders o
                      LEFT JOIN customers c ON o.customer_id=c.customer_id
                      LEFT JOIN laundry_shops s ON o.shop_id=s.shop_id
                      ORDER BY o.created_at DESC LIMIT 5");
$recent = $stmt->fetchAll();

$page_title = 'Dashboard';
$active_page = 'dashboard';
?>
<?php include 'admin_template_header.php'; ?>
<div class="main">
    <h1 style="text-align:center; color:#2d3436;">Dashboard</h1>

    <div style="display:flex; flex-wrap:wrap; gap:25px; justify-content:center; margin-bottom:30px;">
        <div style="background:#00b894; color:white; padding:25px; border-radius:15px; width:260px; height:150px; text-align:center; box-shadow:0 4px 15px rgba(0,0,0,0.1); transition: transform 0.3s;">
            <h2 style="margin:0; font-size:36px;"><?= $customers_count ?></h2>
            <p style="margin-top:10px; font-size:18px;">👤 Total Customers</p>
        </div>
        <div style="background:#00b894; color:white; padding:25px; border-radius:15px; width:260px; height:150px; text-align:center; box-shadow:0 4px 15px rgba(0,0,0,0.1); transition: transform 0.3s;">
            <h2 style="margin:0; font-size:36px;"><?= $owners_count ?></h2>
            <p style="margin-top:10px; font-size:18px;">🏪 Total Shop Owners</p>
        </div>
        <div style="background:#00b894; color:white; padding:25px; border-radius:15px; width:260px; height:150px; text-align:center; box-shadow:0 4px 15px rgba(0,0,0,0.1); transition: transform 0.3s;">
            <h2 style="margin:0; font-size:36px;"><?= $bookings_count ?></h2>
            <p style="margin-top:10px; font-size:18px;">🛒 Total Bookings</p>
        </div>
        <div style="background:#00b894; color:white; padding:25px; border-radius:15px; width:260px; height:150px; text-align:center; box-shadow:0 4px 15px rgba(0,0,0,0.1); transition: transform 0.3s;">
            <h2 style="margin:0; font-size:36px;"><?= $pending_bookings ?></h2>
            <p style="margin-top:10px; font-size:18px;">⏳ Pending Bookings</p>
        </div>
        <div style="background:#00b894; color:white; padding:25px; border-radius:15px; width:260px; height:150px; text-align:center; box-shadow:0 4px 15px rgba(0,0,0,0.1); transition: transform 0.3s;">
            <h2 style="margin:0; font-size:36px;"><?= $completed_bookings ?></h2>
            <p style="margin-top:10px; font-size:18px;">✅ Completed Bookings</p>
        </div>
       
        
    </div>
</div>

<style>
div[style*="transition"] { cursor:pointer; }
div[style*="transition"]:hover { transform: translateY(-5px); box-shadow:0 6px 20px rgba(0,0,0,0.15); }

@media (max-width:1024px){
    div[style*="width:260px"]{ width:220px !important; height:140px !important; }
    div[style*="font-size:36px"]{ font-size:30px !important; }
    div[style*="font-size:18px"]{ font-size:16px !important; }
}
@media (max-width:768px){
    div[style*="width:260px"]{ width:100% !important; height:140px !important; }
    div[style*="font-size:36px"]{ font-size:28px !important; }
    div[style*="font-size:18px"]{ font-size:16px !important; }
}
</style>
</body>
</html>
