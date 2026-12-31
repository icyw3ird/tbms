<?php
session_start(); 
include '../includes/db_connect.php';
include '../includes/auth_check.php';
require_admin();

// basic stats
$total_bookings = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as cnt FROM booking WHERE status <> 'cancelled'"))['cnt'];
$total_customers = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as cnt FROM users WHERE role='customer'"))['cnt'];
$total_packages = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as cnt FROM travel_package"))['cnt'];

$revenue_row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(p.amount) as total FROM payment p JOIN booking b ON b.booking_id = p.booking_id WHERE p.payment_status='paid' AND b.status <> 'cancelled'"));
$total_revenue = $revenue_row['total'] ? $revenue_row['total'] : 0;

// most popular packages (by number of bookings)
$popular_sql = "SELECT tp.package_name, COUNT(b.booking_id) as booking_count
                 FROM booking b JOIN travel_package tp ON b.package_id = tp.package_id   /*this connects the booking table and travel package table*/
                 WHERE b.status <> 'cancelled' GROUP BY b.package_id ORDER BY booking_count DESC LIMIT 5";
$popular_result = mysqli_query($conn, $popular_sql);

// Read-only dashboard activity lists.
$recent_bookings = mysqli_query($conn, "SELECT b.booking_id, b.booking_date, b.status, u.name, tp.package_name
    FROM booking b JOIN users u ON u.user_id = b.user_id
    JOIN travel_package tp ON tp.package_id = b.package_id
    ORDER BY b.booking_date DESC, b.booking_id DESC LIMIT 5");
$new_callbacks = mysqli_query($conn, "SELECT request_id, contact_name, destination, created_at
    FROM callback_request WHERE status = 'new'
    ORDER BY created_at DESC, request_id DESC LIMIT 5");

include '../includes/header.php';
?>

<section aria-label="Business statistics" class="admin-stats">
    <div class="admin-stat">
        <span class="admin-stat-label">Total bookings</span>
        <strong><?php echo $total_bookings; ?></strong>
        <small>Excludes cancelled</small>
    </div>
    <div class="admin-stat">
        <span class="admin-stat-label">Registered customers</span>
        <strong><?php echo $total_customers; ?></strong>
        <small>Customer accounts</small>
    </div>
    <div class="admin-stat">
        <span class="admin-stat-label">Travel packages</span>
        <strong><?php echo $total_packages; ?></strong>
        <small>In your catalogue</small>
    </div>
    <div class="admin-stat">
        <span class="admin-stat-label">Total revenue</span>
        <strong>NPR <?php echo number_format($total_revenue); ?></strong>
        <small>Paid, excluding cancelled</small>
    </div>
</section>

<div class="admin-dashboard-grid">
    <section class="admin-card">
        <div class="admin-card-heading">
            <h2>Recent bookings</h2>
            <a href="manage_bookings.php">View bookings</a>
        </div>
        <?php if (!mysqli_num_rows($recent_bookings)): ?>
            <p class="admin-empty">No bookings yet.</p>
        <?php else: ?>
            <div class="admin-table-scroll" tabindex="0" aria-label="Recent bookings table">
                <table class="admin-table">
                    <thead><tr><th>Customer</th><th>Package</th><th>Date</th><th>Status</th></tr></thead>
                    <tbody>
                    <?php while ($booking = mysqli_fetch_assoc($recent_bookings)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($booking['name']); ?></td>
                            <td><?php echo htmlspecialchars($booking['package_name']); ?></td>
                            <td><?php echo htmlspecialchars($booking['booking_date']); ?></td>
                            <td><span class="status status-<?php echo htmlspecialchars($booking['status']); ?>"><?php echo htmlspecialchars(ucfirst($booking['status'])); ?></span></td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>

    <section class="admin-card">
        <div class="admin-card-heading">
            <h2>New callbacks</h2>
            <a href="callback_requests.php">View callbacks</a>
        </div>
        <?php if (!mysqli_num_rows($new_callbacks)): ?>
            <p class="admin-empty">No new callback requests.</p>
        <?php else: ?>
            <ul class="admin-activity-list">
                <?php while ($callback = mysqli_fetch_assoc($new_callbacks)): ?>
                    <li>
                        <strong><?php echo htmlspecialchars($callback['contact_name']); ?></strong>
                        <span><?php echo htmlspecialchars($callback['destination']); ?></span>
                        <small><?php echo htmlspecialchars($callback['created_at']); ?></small>
                    </li>
                <?php endwhile; ?>
            </ul>
        <?php endif; ?>
    </section>
</div>

<section class="admin-card admin-popular">
    <div class="admin-card-heading"><h2>Most popular packages</h2></div>
    <?php if (!mysqli_num_rows($popular_result)): ?>
        <p class="admin-empty">No active bookings yet.</p>
    <?php else: ?>
        <div class="admin-table-scroll" tabindex="0" aria-label="Popular packages table">
            <table class="admin-table">
                <thead><tr><th>Package</th><th>Bookings</th></tr></thead>
                <tbody>
                <?php while ($p = mysqli_fetch_assoc($popular_result)): ?>
                    <tr><td><?php echo htmlspecialchars($p['package_name']); ?></td><td><?php echo $p['booking_count']; ?></td></tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<?php include '../includes/footer.php'; ?>