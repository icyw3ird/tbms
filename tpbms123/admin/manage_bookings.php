<?php
session_start();
include '../includes/db_connect.php';
include '../includes/auth_check.php';
require_admin();

// update booking status
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $booking_id = (int)$_POST['booking_id'];
    $new_status = $_POST['status'];

    // only allow expected values, basic whitelist check
    $allowed = array('pending', 'confirmed', 'cancelled');
    if (in_array($new_status, $allowed)) {
        mysqli_query($conn, "UPDATE booking SET status='$new_status' WHERE booking_id=$booking_id");
    }
    header("Location: manage_bookings.php");
    exit();
}

$sql = "SELECT b.*, tp.package_name, u.name as customer_name, u.email
        FROM booking b
        JOIN travel_package tp ON b.package_id = tp.package_id
        JOIN users u ON b.user_id = u.user_id
        ORDER BY b.booking_date DESC";
$result = mysqli_query($conn, $sql);

include '../includes/header.php';
?>

<h2 class="section-title">Manage Bookings</h2>

<table class="data-table">
    <tr>
        <th>ID</th>
        <th>Customer</th>
        <th>Package</th>
        <th>Travel Date</th>
        <th>Travelers</th>
        <th>Amount</th>
        <th>Status</th>
        <th>Update</th>
    </tr>
    <?php while ($b = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td>#<?php echo $b['booking_id']; ?></td>
            <td><?php echo htmlspecialchars($b['customer_name']); ?><br><small><?php echo htmlspecialchars($b['email']); ?></small></td>
            <td><?php echo htmlspecialchars($b['package_name']); ?></td>
            <td><?php echo $b['travel_date']; ?></td>
            <td><?php echo $b['num_travelers']; ?></td>
            <td>NPR <?php echo number_format($b['total_amount']); ?></td>
            <td><span class="status status-<?php echo $b['status']; ?>"><?php echo ucfirst($b['status']); ?></span></td>
            <td>
                <form method="POST" action="manage_bookings.php" class="inline-form">
                    <input type="hidden" name="booking_id" value="<?php echo $b['booking_id']; ?>">
                    <select name="status">
                        <option value="pending" <?php if ($b['status']=='pending') echo 'selected'; ?>>Pending</option>
                        <option value="confirmed" <?php if ($b['status']=='confirmed') echo 'selected'; ?>>Confirmed</option>
                        <option value="cancelled" <?php if ($b['status']=='cancelled') echo 'selected'; ?>>Cancelled</option>
                    </select>
                    <button type="submit" name="update_status">Update</button>
                </form>
            </td>
        </tr>
    <?php endwhile; ?>
</table>

<?php include '../includes/footer.php'; ?>