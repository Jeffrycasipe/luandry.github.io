<?php
session_start();
include 'conn.php';

if(!isset($_SESSION['customer_id'])){
    header("Location: customer_login.php");
    exit;
}

$customer_id = $_SESSION['customer_id'];

// Fetch customer info
$stmt = $conn->prepare("SELECT * FROM customers WHERE customer_id = ?");
$stmt->execute([$customer_id]);
$customer = $stmt->fetch();

// Handle profile update
$message = "";
if(isset($_POST['update_profile'])){
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    $stmt = $conn->prepare("UPDATE customers SET full_name=?, email=?, phone=? WHERE customer_id=?");
    $stmt->execute([$full_name, $email, $phone, $customer_id]);
    $message = "Profile updated successfully!";
    
    // Refresh customer data
    $stmt = $conn->prepare("SELECT * FROM customers WHERE customer_id = ?");
    $stmt->execute([$customer_id]);
    $customer = $stmt->fetch();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Customer Profile</title>
<style>
/* General Styles */
body { font-family:Poppins,sans-serif; margin:0; background:#f5f6fa; }
h1,h2 { color:#2d3436; margin-bottom:20px; }
.card { background:white; padding:20px; border-radius:15px; box-shadow:0 4px 15px rgba(5,236,201,0.3); margin-bottom:30px; }
table { width:100%; border-collapse:collapse; }
th, td { padding:12px; border-bottom:1px solid #eee; text-align:left; }
th { background:#00b894; color:white; }
tr:hover { background:#d0f0e0; }
form select, form input, form textarea { width:100%; padding:10px; margin:8px 0; border-radius:10px; border:1px solid #ccc; font-size:16px; }
form button { padding:12px; background:#00b894; color:white; border:none; border-radius:10px; font-size:18px; cursor:pointer; }
form button:hover { background:#27ae60; }
a.pay-now { padding:6px 12px; background:#00b894; color:white; border-radius:5px; text-decoration:none; }
a.pay-now:hover { background:#27ae60; }

/* Header and Sidebar */
header { background:#00b894; color:white; padding:15px 20px; display:flex; justify-content:space-between; align-items:center; }
header h1 { margin:0; font-size:24px; }
header a { color:white; text-decoration:none; font-weight:bold; }
nav { width:220px; background:#00b894; height:100vh; position:fixed; top:0; left:0; padding-top:20px; }
nav a { display:block; color:white; text-decoration:none; padding:12px 20px; margin:5px 0; border-radius:5px; }
nav a:hover, nav a.active { background:#55efc4; }

/* Main Content */
.main { margin-left:240px; padding:20px; }
#map { height:400px; width:100%; border-radius:15px; margin-bottom:20px; }
</style>
</head>
<body>

<header>

</header>

<nav>
    <a href="customer_dashboard.php">Home</a>
    <a href="customer_bookings.php">Previous Bookings</a>
    <a href="customer_profile.php" class="active">Profile</a>
    <a href="customer_logout.php">Log out</a>
</nav>

<div class="main">
    <h2>Your Profile</h2>
    <div class="card">
        <?php if($message != ""): ?>
            <div class="message"><?= $message ?></div>
        <?php endif; ?>
        <form method="POST">
            <label>Full Name</label>
            <input type="text" name="full_name" value="<?= htmlspecialchars($customer['full_name']) ?>" required>

            <label>Email</label>
            <input type="email" name="email" value="<?= htmlspecialchars($customer['email']) ?>" required>

            <label>Phone Number</label>
            <input type="text" name="phone" value="<?= htmlspecialchars($customer['phone']) ?>" required>

            <button type="submit" name="update_profile">Update Profile</button>
        </form>
    </div>
</div>

</body>
</html>
