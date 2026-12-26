<?php $base = '/tpbms123'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>TPBMS - Travel Package Booking</title>
<link rel="stylesheet" href="<?php echo $base; ?>/css/style.css">
</head>
<body>

<header class="main-header">
    <div class="logo">TPBMS</div>
    <nav>
        <a href="<?php echo $base; ?>/index.php">Home</a>
        <a href="<?php echo $base; ?>/customer/browse_packages.php">Packages</a>
        <a href="<?php echo $base; ?>/index.php#about">About</a>
        <a href="<?php echo $base; ?>/index.php#contact">Contact</a>
        <?php if (isset($_SESSION['user_id'])): ?>                                 
            <?php if ($_SESSION['role'] == 'admin'): ?>                            //Check whether the logged-in user is admin
                <a href="<?php echo $base; ?>/admin/dashboard.php">Admin Dashboard</a>   
            <?php else: ?>
                <a href="<?php echo $base; ?>/customer/my_bookings.php">My Bookings</a>
            <?php endif; ?>
            <span class="welcome-text">Hi, <?php echo htmlspecialchars($_SESSION['name']); ?></span>
            <a href="<?php echo $base; ?>/logout.php">Logout</a>
        <?php else: ?>
            <a href="<?php echo $base; ?>/login.php">Login</a>
            <a href="<?php echo $base; ?>/register.php">Register</a>
        <?php endif; ?>
    </nav>
</header>

<div class="container">