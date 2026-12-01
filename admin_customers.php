<?php
session_start();
include 'conn.php';
if(!isset($_SESSION['admin_id'])){ header("Location: admin_login.php"); exit; }

// Fetch all customers
$stmt = $conn->query("SELECT * FROM customers ORDER BY customer_id DESC");
$customers = $stmt->fetchAll();
?>
<?php include 'admin_template_header.php'; ?>
<div class="main">
    <h1>Manage Customers</h1>
    <div class="card">
        <table>
            <tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Actions</th></tr>
            <?php foreach($customers as $c): ?>
            <tr>
                <td><?= $c['customer_id'] ?></td>
                <td><?= $c['full_name'] ?></td>
                <td><?= $c['email'] ?></td>
                <td><?= $c['phone'] ?></td>
                <td>
                    <a href="edit_customer.php?id=<?= $c['customer_id'] ?>">Edit</a> |
                    <a href="delete_customer.php?id=<?= $c['customer_id'] ?>" onclick="return confirm('Delete this customer?')">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</div>
</body>
</html>
