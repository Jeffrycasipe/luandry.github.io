<?php
session_start();
include 'conn.php';

$message = "";

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Correct table name
    $stmt = $conn->prepare("SELECT * FROM customers WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    // Plain text password comparison
    if($user && $password == $user['password']){
        $_SESSION['customer_id'] = $user['customer_id'];
        $_SESSION['customer_name'] = $user['full_name'];
        header("Location: customer_dashboard.php");
        exit;
    } else {
        $message = "Invalid email or password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Customer Login</title>

<style>
body {
    background: #f1f2f6;
    font-family: Poppins, sans-serif;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}
.login-box {
    background: white;
    padding: 40px;
    width: 380px;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    text-align: center;
}
h2 { margin-bottom: 20px; color: #2d3436; }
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
    margin-top: 10px;
}
button:hover { background: #74b9ff; }
.error { color: #d63031; margin: 10px 0; }
a { display: block; margin-top: 15px; color: #0984e3; text-decoration: none; }
</style>
</head>

<body>

<div class="login-box">
    <h2>Customer Login</h2>

    <?php if($message != ""): ?>
        <div class="error"><?= $message ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="email" name="email" placeholder="Enter Email" required>
        <input type="password" name="password" placeholder="Enter Password" required>

        <button type="submit" name="login">Login</button>
    </form>

    <a href="customer_register.php">Create an Account</a>
</div>

</body>
</html>
