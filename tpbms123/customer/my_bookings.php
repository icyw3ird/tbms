<?php
session_start();

if (!isset($conn)) {
    include __DIR__ . '/../includes/db_connect.php';
}
include __DIR__ . '/../includes/auth_check.php';
require_login();

$user_id = $_SESSION['user_id'];

// handle cancel action
if (isset($_GET['cancel'])) {
    $cancel_id = (int)$_GET['cancel'];
    // make sure this booking belongs to the logged in user before cancelling
    mysqli_query($conn, "UPDATE booking SET status = 'cancelled' WHERE booking_id = $cancel_id AND user_id = $user_id");
    header("Location: my_bookings.php");
    exit();
}

$sql = "SELECT b.*, tp.package_name, tp.destination FROM booking b
        JOIN travel_package tp ON b.package_id = tp.package_id
        WHERE b.user_id = $user_id
        ORDER BY b.booking_date DESC";
$result = mysqli_query($conn, $sql);

include '../includes/header.php';
?>

<h2 class="section-title">My Bookings</h2>

<table class="data-table">
    <tr>
        <th>Booking ID</th>
        <th>Package</th>
        <th>Travel Date</th>
        <th>Travelers</th>
        <th>Total Amount</th>
        <th>Status</th>
        <th>Action</th>
    </tr>
    <?php if (mysqli_num_rows($result) == 0): ?>
        <tr><td colspan="7">You haven't booked any packages yet.</td></tr>
    <?php endif; ?>

    <?php while ($b = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td>#<?php echo $b['booking_id']; ?></td>
            <td><?php echo htmlspecialchars($b['package_name']); ?> (<?php echo htmlspecialchars($b['destination']); ?>)</td>
            <td><?php echo $b['travel_date']; ?></td>
            <td><?php echo $b['num_travelers']; ?></td>
            <td>NPR <?php echo number_format($b['total_amount']); ?></td>
            <td><span class="status status-<?php echo $b['status']; ?>"><?php echo ucfirst($b['status']); ?></span></td>
            <td>
                <?php if ($b['status'] == 'pending'): ?>
                    <a href="payment.php?booking_id=<?php echo $b['booking_id']; ?>">Pay</a>
                <?php endif; ?>
                <?php if ($b['status'] != 'cancelled'): ?>
                    | <a href="my_bookings.php?cancel=<?php echo $b['booking_id']; ?>" onclick="return confirm('Cancel this booking?');">Cancel</a>
                <?php endif; ?>
            </td>
        </tr>
    <?php endwhile; ?>
</table>

<?php include '../includes/footer.php'; ?>