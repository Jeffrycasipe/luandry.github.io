<?php
session_start();
include 'conn.php';
if(!isset($_SESSION['admin_id'])){ header("Location: admin_login.php"); exit; }

// Fetch all shop owners
$stmt = $conn->query("SELECT * FROM shop_owners ORDER BY owner_id DESC");
$owners = $stmt->fetchAll();
?>
<?php include 'admin_template_header.php'; ?>
<div class="main">
    <h1>Manage Shop Owners</h1>
    <div class="card">
        <table>
            <tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Status</th><th>Actions</th></tr>
            <?php foreach($owners as $o): ?>
            <tr>
                <td><?= $o['owner_id'] ?></td>
                <td><?= $o['full_name'] ?></td>
                <td><?= $o['email'] ?></td>
                <td><?= $o['phone'] ?></td>
                <td><?= ucfirst($o['status']) ?></td>
                <td>
                    <?php if($o['status']=='pending'): ?>
                        <a href="approve_owner.php?id=<?= $o['owner_id'] ?>">Approve</a> |
                        <a href="reject_owner.php?id=<?= $o['owner_id'] ?>">Reject</a>
                    <?php else: ?>
                        -
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</div>
</body>
</html>
