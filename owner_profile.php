<?php
session_start();
include 'conn.php';
if(!isset($_SESSION['owner_id'])){
    header("Location: owner_login.php");
    exit;
}

$owner_id = $_SESSION['owner_id'];

// Fetch owner info
$stmt = $conn->prepare("SELECT * FROM shop_owners WHERE owner_id = ?");
$stmt->execute([$owner_id]);
$owner = $stmt->fetch();

$page_title = 'Profile';
$active_page = 'profile';

// Handle update
$message = "";
if(isset($_POST['update_profile'])){
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $contact = $_POST['contact'];

    $stmt = $conn->prepare("UPDATE shop_owners SET full_name=?, email=?, contact=? WHERE owner_id=?");
    $stmt->execute([$full_name,$email,$contact,$owner_id]);
    $message = "Profile updated successfully!";
}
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
form input { width:100%; padding:10px; margin:8px 0; border-radius:10px; border:1px solid #ccc; font-size:16px; }
form button { padding:12px; background:#00b894; color:white; border:none; border-radius:10px; font-size:18px; cursor:pointer; }
form button:hover { background:#27ae60; }
.message { color:#00b894; font-weight:bold; margin-bottom:15px; }
</style>
</head>
<body>

<header>
    <h1><?= $page_title ?></h1>
    <a href="logout.php">Logout</a>
</header>

<nav>
    <a href="owner_dashboard.php" class="<?= ($active_page=='dashboard')?'active':'' ?>">Dashboard</a>
    <a href="owner_services.php" class="<?= ($active_page=='services')?'active':'' ?>">Services</a>
    <a href="owner_orders.php" class="<?= ($active_page=='orders')?'active':'' ?>">Bookings</a>
    <a href="owner_profile.php" class="<?= ($active_page=='profile')?'active':'' ?>">Profile</a>
    <a href="owner_logout.php" class="<?= ($active_page=='logout')?'active':'' ?>">Log out</a>
</nav>

<div class="main">
    <?php if($message != ""): ?>
        <div class="message"><?= $message ?></div>
    <?php endif; ?>

    <div class="card">
        <h2>Update Profile</h2>
        <form method="POST">
            <input type="text" name="full_name" value="<?= $owner['full_name'] ?>" placeholder="Full Name" required>
            <input type="email" name="email" value="<?= $owner['email'] ?>" placeholder="Email" required>
            <input type="text" name="phone" value="<?= $owner['phone'] ?>" placeholder="Contact Number" required>
            <button type="submit" name="update_profile">Update Profile</button>
        </form>
    </div>
</div>

</body>
</html>
