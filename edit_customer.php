<?php
session_start();
include 'conn.php';
if(!isset($_SESSION['admin_id'])){
    header("Location: admin_login.php");
    exit;
}

$customer_id = $_GET['id'] ?? null;
if(!$customer_id){
    header("Location: admin_customers.php");
    exit;
}

// Fetch customer info
$stmt = $conn->prepare("SELECT * FROM customers WHERE customer_id = ?");
$stmt->execute([$customer_id]);
$customer = $stmt->fetch();

// Handle form submission
$message = '';
if(isset($_POST['update_customer'])){
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $contact = $_POST['contact'];
    $address = $_POST['address'];

    $stmt = $conn->prepare("UPDATE customers SET full_name=?, email=?, contact=?, address=? WHERE customer_id=?");
    if($stmt->execute([$full_name, $email, $contact, $address, $customer_id])){
        $message = "Customer updated successfully!";
        // Refresh customer data
        $stmt = $conn->prepare("SELECT * FROM customers WHERE customer_id = ?");
        $stmt->execute([$customer_id]);
        $customer = $stmt->fetch();
    } else {
        $message = "Failed to update customer.";
    }
}

$page_title = 'Edit Customer';
$active_page = 'customers';
?>
<?php include 'admin_template_header.php'; ?>
<div class="main">
    <h1 style="text-align:center; color:#2d3436;">Edit Customer</h1>

    <?php if($message != ''): ?>
        <div style="background:#00b894; color:white; padding:15px; border-radius:10px; text-align:center; margin-bottom:20px;">
            <?= $message ?>
        </div>
    <?php endif; ?>

    <div class="card" style="max-width:600px; margin:auto;">
        <form method="POST">
            <label>Full Name:</label>
            <input type="text" name="full_name" value="<?= htmlspecialchars($customer['full_name']) ?>" required>

            <label>Email:</label>
            <input type="email" name="email" value="<?= htmlspecialchars($customer['email']) ?>" required>

            <label>Contact Number:</label>
            <input type="text" name="phone" value="<?= htmlspecialchars($customer['phone']) ?>" required>

            <label>Address:</label>
            <textarea name="address" rows="3" required><?= htmlspecialchars($customer['address']) ?></textarea>

            <button type="submit" name="update_customer">Update Customer</button>
        </form>
    </div>
</div>

<style>
.card { background:white; padding:20px; border-radius:15px; box-shadow:0 4px 15px rgba(5,236,201,0.89); }
form input, form textarea { width:100%; padding:12px; margin:10px 0; border-radius:10px; border:1px solid #ccc; font-size:16px; }
form button { width:100%; padding:14px; background:#00b894; color:white; border:none; border-radius:10px; font-size:18px; cursor:pointer; transition:0.3s; }
form button:hover { background:#00d08c; }
label { font-weight:bold; margin-top:10px; display:block; }
</style>
</body>
</html>
