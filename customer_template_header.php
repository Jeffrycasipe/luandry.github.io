<?php
if(!isset($_SESSION)) session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $page_title ?? 'Customer Dashboard' ?></title>
<style>
body { font-family:Poppins,sans-serif; margin:0; background:#f5f6fa; }
header { background:#0984e3; color:white; padding:15px 20px; display:flex; justify-content:space-between; align-items:center; }
header h1 { margin:0; font-size:24px; }
nav { width:220px; background:#2d3436; height:100vh; position:fixed; top:0; left:0; padding-top:20px; }
nav a { display:block; color:white; text-decoration:none; padding:12px 20px; margin:5px 0; border-radius:5px; }
nav a:hover { background:#636e72; }
.main { margin-left:240px; padding:20px; }
h1 { color:#2d3436; margin-bottom:20px; }
.card { background:white; padding:20px; border-radius:15px; box-shadow:0 4px 15px rgba(0,0,0,0.1); }
table { width:100%; border-collapse:collapse; }
th, td { padding:12px; border-bottom:1px solid #eee; text-align:left; }
th { background:#0984e3; color:white; }
tr:hover { background:#f1f2f6; }
a.pay-now { padding:6px 12px; background:#00b894; color:white; border-radius:5px; text-decoration:none; }
a.pay-now:hover { background:#55efc4; }
#map { height:400px; width:100%; border-radius:15px; margin-bottom:20px; }
input, select, textarea, button { font-family:Poppins,sans-serif; }
form select, form input, form textarea { width:100%; padding:10px; margin:8px 0; border-radius:10px; border:1px solid #ccc; font-size:16px; }
form button { padding:12px; background:#0984e3; color:white; border:none; border-radius:10px; font-size:18px; cursor:pointer; }
form button:hover { background:#74b9ff; }
</style>
</head>
<body>

<header>
    <h1><?= $page_title ?? 'Customer Dashboard' ?></h1>
    <a href="customer_logout.php" style="color:white; text-decoration:none;">Logout</a>
</header>

<nav>
    <a href="customer_dashboard.php" <?= ($active_page=='dashboard')?'style="background:#636e72;"':'' ?>>Dashboard</a>
    <a href="customer_bookings.php" <?= ($active_page=='bookings')?'style="background:#636e72;"':'' ?>>My Bookings</a>
    <a href="customer_profile.php" <?= ($active_page=='profile')?'style="background:#636e72;"':'' ?>>Profile</a>
</nav>

<div class="main">
