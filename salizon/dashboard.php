<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dough Re Mi | Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="dashboard">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <h2>Dough Re Mi</h2>
        <a href="#">Dashboard</a>
        <a href="#">My Orders</a>
        <a href="#">Pastries</a>
        <a href="#">Profile</a>
        <a href="logout.php">Logout</a>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main">

        <!-- HEADER -->
        <div class="header">
            <h1>Dashboard</h1>
            <div class="user">
                👋 Hello, <?php echo htmlspecialchars($_SESSION['user']); ?>
            </div>
        </div>

        <!-- WELCOME -->
        <div class="welcome">
            <h2>Welcome to Dough Re Mi</h2>
            <p>
                Manage your pastry orders, explore new treats,
                and enjoy freshly baked goodness made just for you.
            </p>
        </div>

        <!-- STATS CARDS -->
        <div class="cards">
            <div class="card">
                <h3>🧁 Orders</h3>
                <p>View and track your pastry orders</p>
            </div>

            <div class="card">
                <h3>🎂 Favorites</h3>
                <p>Your most loved desserts</p>
            </div>

            <div class="card">
                <h3>🍪 New Treats</h3>
                <p>Discover freshly baked items</p>
            </div>

            <div class="card">
                <h3>👤 Profile</h3>
                <p>Update your personal details</p>
            </div>
        </div>

    </div>
</div>

</body>
</html>
