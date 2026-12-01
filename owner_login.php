<?php
session_start();
include 'conn.php';

$message = "";

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM shop_owners WHERE email = ?");
    $stmt->execute([$email]);
    $owner = $stmt->fetch();

    if($owner){
        // Plain text password check
        if($password === $owner['password']){
            if($owner['status'] == 'approved'){
                $_SESSION['owner_id'] = $owner['owner_id'];
                header("Location: owner_dashboard.php");
                exit;
            } else {
                $message = "Your account is still under review.";
            }
        } else {
            $message = "Invalid email or password!";
        }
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
<title>Shop Owner Login</title>

<style>
body {
    background: #ecf0f1;
    font-family: Poppins, sans-serif;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}
.login-box {
    width: 380px;
    padding: 40px;
    background: white;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.12);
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
    border: 1px solid #b2bec3;
    font-size: 16px;
}
button {
    width: 100%;
    padding: 12px;
    background: #00b894;
    border: none;
    font-size: 18px;
    color: white;
    border-radius: 10px;
    cursor: pointer;
}
button:hover {
    background: #55efc4;
}
a {
    margin-top: 15px;
    display: block;
    color: #0984e3;
    text-decoration: none;
}
.error {
    color: #d63031;
    margin: 10px 0;
}
</style>
</head>

<body>

<div class="login-box">
    <h2>Shop Owner Login</h2>

    <?php if ($message != ""): ?>
    <div class="error"><?= $message ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="email" name="email" placeholder="Enter Email" required>
        <input type="password" name="password" placeholder="Enter Password" required>

        <button type="submit" name="login">Login</button>
    </form>

    <a href="owner_register.php">Apply as Shop Owner</a>
</div>

</body>
</html>
