<?php
session_start();
include 'conn.php';

$message = "";

if(isset($_POST['register'])){
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Check if email already exists
    $stmt = $conn->prepare("SELECT * FROM customers WHERE email = ?");
    $stmt->execute([$email]);
    if($stmt->rowCount() > 0){
        $message = "Email already registered!";
    } else {
        $stmt = $conn->prepare("INSERT INTO customers (full_name,email,phone,password) VALUES (?,?,?,?)");
        $stmt->execute([$full_name,$email,$phone,$password]);
        $_SESSION['customer_id'] = $conn->lastInsertId();
        header("Location: customer_dashboard.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Customer Registration</title>

<style>
body {
    background: #f1f2f6;
    font-family: Poppins, sans-serif;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}
.register-box {
    background: white;
    padding: 40px;
    width: 400px;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    text-align: center;
}
h2 {
    margin-bottom: 20px;
    color: #2d3436;
}
input {
    width: 100%;
    padding: 12px;
    margin: 10px 0;
    border-radius: 10px;
    border: 1px solid #ccc;
    font-size: 16px;
}
button {
    width: 100%;
    padding: 12px;
    background: #0984e3;
    border: none;
    color: white;
    font-size: 18px;
    border-radius: 10px;
    cursor: pointer;
}
button:hover { background: #74b9ff; }
.error { color: #d63031; margin: 10px 0; }
a { display: block; margin-top: 15px; color: #0984e3; text-decoration: none; }
</style>
</head>
<body>

<div class="register-box">
    <h2>Customer Registration</h2>

    <?php if($message != ""): ?>
    <div class="error"><?= $message ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="full_name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="phone" placeholder="Phone" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="register">Register</button>
    </form>

    <a href="index.html">Back to Login</a>
</div>

</body>
</html>
