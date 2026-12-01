<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Lambunao Laundry Services</title>

<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: "Poppins", sans-serif;
    }

    body {
        background: #f5f6fa;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }

    .container {
        width: 90%;
        max-width: 1100px;
        text-align: center;
    }

    h1 {
        margin-bottom: 10px;
        font-size: 42px;
        font-weight: 700;
        color: #2d3436;
    }

    p {
        margin-bottom: 40px;
        font-size: 18px;
        color: #636e72;
    }

    .card-wrapper {
        display: flex;
        justify-content: center;
        gap: 30px;
        flex-wrap: wrap;
    }

    .card {
        background: white;
        width: 300px;
        padding: 30px 20px;
        border-radius: 15px;
        box-shadow: 0px 4px 15px rgba(0,0,0,0.1);
        transition: 0.3s ease;
        cursor: pointer;
        border: 2px solid transparent;
    }

    .card:hover {
        transform: translateY(-8px);
        border-color: #0984e3;
        box-shadow: 0px 8px 20px rgba(0,0,0,0.15);
    }

    .card h2 {
        margin-top: 15px;
        font-size: 26px;
        color: #2d3436;
        font-weight: 600;
    }

    .card p {
        font-size: 15px;
        color: #636e72;
        margin: 15px 0 25px;
    }

    .btn {
        display: inline-block;
        width: 100%;
        padding: 12px 0;
        border-radius: 10px;
        background: #0984e3;
        color: white;
        font-size: 18px;
        text-decoration: none;
        transition: 0.3s ease;
    }

    .btn:hover {
        background: #74b9ff;
    }

    /* Icon Style */
    .icon {
        font-size: 60px;
        color: #0984e3;
    }

    @media (max-width: 768px) {
        h1 { font-size: 32px; }
        p { font-size: 16px; }
    }
</style>

</head>
<body>

<div class="container">
    <h1>Lambunao Laundry & Ironing Services</h1>
    <p>Book your laundry, manage schedules, and track your orders easily.</p>

    <div class="card-wrapper">

        <!-- Customer Login -->
        <div class="card" onclick="location.href='customer_login.php'">
            <div class="icon">🧺</div>
            <h2>Customer</h2>
            <p>Book laundry services, schedule pickup & delivery, and pay online.</p>
            <a href="customer_login.php" class="btn">Login as Customer</a>
        </div>

        <!-- Shop Owner Login -->
        <div class="card" onclick="location.href='owner_login.php'">
            <div class="icon">🏪</div>
            <h2>Shop Owner</h2>
            <p>Manage your laundry shop, services, customers, and bookings.</p>
            <a href="owner_login.php" class="btn">Login as Shop Owner</a>
        </div>

        <!-- Admin Login -->
        <div class="card" onclick="location.href='admin_login.php'">
            <div class="icon">🛠️</div>
            <h2>Admin</h2>
            <p>Manage users, shops, services, and system-wide operations.</p>
            <a href="admin_login.php" class="btn">Login as Admin</a>
        </div>

    </div>
</div>

</body>
</html>
