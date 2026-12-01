<?php
session_start();
include 'conn.php';
if(!isset($_SESSION['admin_id'])){
    header("Location: admin_login.php");
    exit;
}

$owner_id = $_GET['id'] ?? null;
if(!$owner_id){
    header("Location: admin_owners.php");
    exit;
}

// Approve owner
$stmt = $conn->prepare("UPDATE shop_owners SET status='approved' WHERE owner_id=?");
if($stmt->execute([$owner_id])){
    $message = "Shop owner approved successfully!";
} else {
    $message = "Failed to approve shop owner.";
}

$page_title = 'Approve Owner';
$active_page = 'owners';
?>
<?php include 'admin_template_header.php'; ?>
<div class="main">
    <h1 style="text-align:center; color:#2d3436;"><?= $page_title ?></h1>
    <div class="card" style="max-width:500px; margin:auto; text-align:center;">
        <p style="font-size:18px; margin-bottom:20px;"><?= $message ?></p>
        <a href="admin_owners.php" style="padding:12px 20px; background:#00b894; color:white; border-radius:10px; text-decoration:none; font-size:16px;">Back to Owners</a>
    </div>
</div>
</body>
</html>
