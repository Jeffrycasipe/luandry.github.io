<?php
session_start();
include 'conn.php';
if(!isset($_SESSION['admin_id'])){ header("Location: admin_login.php"); exit; }

$admin_id = $_SESSION['admin_id'];
$stmt = $conn->prepare("SELECT * FROM admin WHERE admin_id=?");
$stmt->execute([$admin_id]);
$admin = $stmt->fetch();

$message = "";
if(isset($_POST['update'])){
    $name = $_POST['full_name'];
    $email = $_POST['password'];
    $stmt = $conn->prepare("UPDATE admin SET full_name=?, password=? WHERE admin_id=?");
    $stmt->execute([$name,$password,$admin_id]);
    $message = "Profile updated!";
}
?>
<?php include 'admin_template_header.php'; ?>
<div class="main">
    <h1>Settings</h1>
    <div class="card">
        <?php if($message != ""): ?><p style="color:green;"><?= $message ?></p><?php endif; ?>
        <form method="POST">
            <input type="text" name="full_name" value="<?= $admin['full_name'] ?>" required><br><br>
            <input type="password" name="password" value="<?= $admin['password'] ?>" required><br><br>
            <button type="submit" name="update">Update Profile</button>
        </form>
    </div>
</div>
</body>
</html>
