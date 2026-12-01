<?php
session_start();
include 'conn.php';

$message = "";

// Check if form submitted
if(isset($_POST['login'])){
    $full_name = $_POST['username'];  // input name="username"
    $password = $_POST['password'];

    // Correct table name and column
    $stmt = $conn->prepare("SELECT * FROM admin WHERE full_name = ?");
    $stmt->execute([$full_name]);
    $admin = $stmt->fetch();

    // Plain text password comparison for testing
    if($admin && $password == $admin['password']){
        $_SESSION['admin_id'] = $admin['admin_id'];
        $_SESSION['admin_name'] = $admin['full_name'];
        header("Location: admin_dashboard.php");
        exit;
    } else {
        $message = "Invalid username or password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login</title>

<style>
body {
    background: #dfe6e9;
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
    background: #6c5ce7;
    border: none;
    font-size: 18px;
    color: white;
    border-radius: 10px;
    cursor: pointer;
}

button:hover { background: #a29bfe; }

.error { color: #d63031; margin: 10px 0; font-weight: bold; }
</style>
</head>

<body>
<div class="login-box">
    <h2>Admin Login</h2>

    <?php if ($message != ""): ?>
        <div class="error"><?= $message ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="username" placeholder="Enter Full Name" required>
        <input type="password" name="password" placeholder="Enter Password" required>
        <button type="submit" name="login">Login</button>
    </form>
</div>
</body>
</html>
