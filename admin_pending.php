<?php
session_start();
include 'conn.php';

if(!isset($_SESSION['admin_id'])){
    header("Location: admin_login.php");
    exit;
}

// Approve
if(isset($_GET['approve'])){
    $id = $_GET['approve'];
    $conn->query("UPDATE shop_owners SET status='approved' WHERE owner_id=$id");
    header("Location: admin_pending.php");
    exit;
}

// Reject
if(isset($_GET['reject'])){
    $id = $_GET['reject'];
    $conn->query("DELETE FROM shop_owners WHERE owner_id=$id");
    header("Location: admin_pending.php");
    exit;
}

$pending = $conn->query("SELECT * FROM shop_owners WHERE status='pending'")->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
<title>Pending Approvals</title>
<style>
<?php include 'style.txt'; ?>
</style>
</head>

<body>

<?php include 'sidebar.php'; ?>

<div class="content">
<h1 class="page-title">Pending Owner Approvals</h1>

<table class="table">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>phone</th>
    <th>Action</th>
</tr>

<?php foreach($pending as $row): ?>
<tr>
    <td><?= $row['owner_id'] ?></td>
    <td><?= $row['full_name'] ?></td>
    <td><?= $row['email'] ?></td>
    <td><?= $row['phone'] ?></td>
    <td>
        <a class="btn-approve" href="admin_pending.php?approve=<?= $row['owner_id'] ?>">Approve</a>
        <a class="btn-reject" href="admin_pending.php?reject=<?= $row['owner_id'] ?>">Reject</a>
    </td>
</tr>
<?php endforeach; ?>
</table>

</div>
</body>
</html>
