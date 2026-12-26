<?php
session_start(); 
include '../includes/db_connect.php';
include '../includes/auth_check.php';
require_admin();

// basic stats
$total_bookings = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as cnt FROM booking"))['cnt'];
$total_customers = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as cnt FROM users WHERE role='customer'"))['cnt'];
$total_packages = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as cnt FROM travel_package"))['cnt'];

$revenue_row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(amount) as total FROM payment WHERE payment_status='paid'"));
$total_revenue = $revenue_row['total'] ? $revenue_row['total'] : 0;

// most popular packages (by number of bookings)
$popular_sql = "SELECT tp.package_name, COUNT(b.booking_id) as booking_count
                 FROM booking b JOIN travel_package tp ON b.package_id = tp.package_id   /*this connects the booking table and travel package table*/
                 GROUP BY b.package_id ORDER BY booking_count DESC LIMIT 5";
$popular_result = mysqli_query($conn, $popular_sql);

include '../includes/header.php';
?>

<h2 class="section-title">Admin Dashboard</h2>

<div class="stats-grid">
    <div class="stat-box">
        <h3><?php echo $total_bookings; ?></h3>
        <p>Total Bookings</p>
    </div>
    <div class="stat-box">
        <h3><?php echo $total_customers; ?></h3>
        <p>Registered Customers</p>
    </div>
    <div class="stat-box">
        <h3><?php echo $total_packages; ?></h3>
        <p>Travel Packages</p>
    </div>
    <div class="stat-box">
        <h3>NPR <?php echo number_format($total_revenue); ?></h3>
        <p>Total Revenue</p>
    </div>
</div>

<div class="admin-links">
    <a href="manage_packages.php" class="btn-secondary">Manage Packages</a>
    <a href="manage_categories.php" class="btn-secondary">Manage Categories</a>
    <a href="manage_bookings.php" class="btn-secondary">Manage Bookings</a>
</div>

<h3 class="section-title">Most Popular Packages</h3>
<table class="data-table">
    <tr>
        <th>Package</th>
        <th>Number of Bookings</th>
    </tr>
    <?php if (mysqli_num_rows($popular_result) == 0): ?>
        <tr><td colspan="2">No bookings yet.</td></tr>
    <?php endif; ?>
    <?php while ($p = mysqli_fetch_assoc($popular_result)): ?> 
        <tr>
            <td><?php echo htmlspecialchars($p['package_name']); ?></td>       
            <td><?php echo $p['booking_count']; ?></td>                          
        </tr>
    <?php endwhile; ?>
</table>

<?php include '../includes/footer.php'; ?>