<?php
session_start();
include 'conn.php';

$message = "";

// List of valid barangays in Lambunao
$valid_barangays = [
    "Barangay 1", "Barangay 2", "Barangay 3", "Barangay 4", "Barangay 5",
    "Barangay 6", "Barangay 7", "Barangay 8", "Barangay 9", "Barangay 10"
    // Add all actual barangays of Lambunao here
];

if(isset($_POST['register'])){
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $password = $_POST['password']; // plain password
    $shop_name = $_POST['shop_name'];
    $barangay = $_POST['barangay'];

    // Validate barangay
    if(!in_array($barangay, $valid_barangays)){
        $message = "Invalid barangay! Only Lambunao barangays are allowed.";
    } else {
        // Default coordinates (center of Lambunao)
        $default_latitude = 11.0756;
        $default_longitude = 122.5645;

        // Check if email already exists
        $stmt = $conn->prepare("SELECT * FROM shop_owners WHERE email = ?");
        $stmt->execute([$email]);
        if($stmt->rowCount() > 0){
            $message = "Email already registered!";
        } else {
            // Insert shop owner
            $stmt = $conn->prepare("INSERT INTO shop_owners (full_name, email, password, status) VALUES (?,?,?,?)");
            $stmt->execute([$full_name, $email, $password, 'pending']);
            $owner_id = $conn->lastInsertId();

            // Insert shop application with default coordinates
            $stmt = $conn->prepare("INSERT INTO laundry_shops (owner_id, shop_name, barangay, latitude, longitude, status) VALUES (?,?,?,?,?,?)");
            $stmt->execute([$owner_id, $shop_name, $barangay, $default_latitude, $default_longitude, 'pending']);

            $message = "Registration successful! Your account is pending approval.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Shop Owner Registration</title>
<style>
body { font-family:Poppins,sans-serif; background:#f1f2f6; display:flex; justify-content:center; align-items:center; height:100vh; }
.register-box { background:white; padding:40px; border-radius:15px; width:400px; box-shadow:0 4px 15px rgba(0,0,0,0.1); }
h2 { margin-bottom:20px; color:#2d3436; text-align:center; }
input, select { width:100%; padding:12px; margin:10px 0; border-radius:10px; border:1px solid #ccc; font-size:16px; }
button { width:100%; padding:12px; background:#00b894; color:white; border:none; border-radius:10px; font-size:18px; cursor:pointer; }
button:hover { background:#55efc4; }
.message { color:#00b894; margin-bottom:10px; font-weight:bold; text-align:center; }
a { display:block; margin-top:15px; text-align:center; color:#0984e3; text-decoration:none; }
</style>
</head>
<body>

<div class="register-box">
    <h2>Shop Owner Registration</h2>

    <?php if($message != ""): ?>
        <div class="message"><?= $message ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="full_name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>

        <h3>Shop Application</h3>
        <input type="text" name="shop_name" placeholder="Shop Name" required>
        <input type="text" name="barangay" placeholder="Barangay (Lambunao only)" required>

        <button type="submit" name="register">Register</button>
    </form>

    <a href="owner_login.php">Back to Login</a>
</div>

</body>
</html>
