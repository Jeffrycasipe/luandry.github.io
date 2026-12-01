<?php
session_start();
include 'conn.php';

if(!isset($_SESSION['admin_id'])){
    header("Location: admin_login.php");
    exit;
}

$shops = $conn->query("
    SELECT s.*, o.full_name as owner 
    FROM laundry_shops s
    LEFT JOIN shop_owners o ON s.owner_id = o.owner_id
    ORDER BY s.shop_id DESC
")->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
<title>Laundry Shops</title>
<style>
<?php include 'style.txt'; ?>
</style>
</head>

<body>

<?php include 'sidebar.php'; ?>

<div class="content">
<h1 class="page-title">Laundry Shops</h1>

<table class="table">
<tr>
    <th>ID</th>
    <th>Shop Name</th>
    <th>Owner</th>
    <th>Barangay</th>
    <th>Status</th>
</tr>

<?php foreach($shops as $row): ?>
<tr>
    <td><?= $row['shop_id'] ?></td>
    <td><?= $row['shop_name'] ?></td>
    <td><?= $row['owner'] ?></td>
    <td><?= $row['barangay'] ?></td>
    <td><?= ucfirst($row['status']) ?></td>
</tr>
<?php endforeach; ?>

</table>
</div>
</body>
</html>
