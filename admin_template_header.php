<?php
// Make sure the session is started in the including page
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard</title>

<style>
/* --- Reset & Base --- */
* { box-sizing:border-box; margin:0; padding:0; font-family:Poppins,sans-serif; }
body { background:#f5f6fa; }

/* --- Sidebar --- */
.sidebar {
    position: fixed;
    top:0;
    left:0;
    width:250px;
    height:100%;
    background:#00b894;
    color:white;
    padding-top:20px;
    display:flex;
    flex-direction:column;
    gap:15px;
}
.sidebar h2 { text-align:center; margin-bottom:20px; font-size:22px; }
.sidebar a {
    display:block;
    padding:12px 20px;
    color:white;
    text-decoration:none;
    border-left:4px solid transparent;
    transition:0.3s;
}
.sidebar a:hover { background:#55efc4; color:#2d3436; border-left:4px solid #0984e3; }

/* --- Main content --- */
.main {
    margin-left:260px;
    padding:20px;
}
h1 { margin-bottom:20px; color:#2d3436; }

/* --- Card --- */
.card {
    background:white;
    padding:20px;
    margin-bottom:20px;
    border-radius:12px;
    box-shadow:0 4px 15px rgba(0,0,0,0.1);
}

/* --- Table --- */
table {
    width:100%;
    border-collapse:collapse;
    border-radius:10px;
    overflow:hidden;
}
th, td {
    padding:12px;
    text-align:left;
    border-bottom:1px solid #eee;
}
th { background:#00b894; color:white; }
tr:hover { background:#f1f2f6; }

/* --- Buttons & Links --- */
button, .btn {
    padding:8px 15px;
    border:none;
    border-radius:8px;
    cursor:pointer;
    background:#00b894;
    color:white;
    font-weight:bold;
    transition:0.3s;
}
button:hover, .btn:hover { background:#55efc4; color:#2d3436; }

/* --- Form Inputs --- */
input, select, textarea {
    width:100%;
    padding:10px;
    margin:8px 0;
    border-radius:8px;
    border:1px solid #ccc;
    font-size:16px;
}
</style>
</head>
<body>

<div class="sidebar">
    <h2>Admin Panel</h2>
    <a href="admin_dashboard.php">Dashboard</a>
    <a href="admin_customers.php">Customers</a>
    <a href="admin_owners.php">Shop Owners</a>
    <a href="admin_bookings.php">Bookings</a>
    <a href="admin_payments.php">Payments</a>
    <a href="admin_logout.php">Logout</a>
</div>
