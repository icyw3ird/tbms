<?php
session_start();
include '../includes/db_connect.php';
include '../includes/auth_check.php';
require_admin();

$error = '';

// Update booking and payment together when confirming a booking.
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $booking_id = (int)$_POST['booking_id'];
    $new_status = $_POST['status'] ?? '';
    $allowed = ['pending', 'confirmed', 'cancelled'];
    if (!in_array($new_status, $allowed, true)) {
        $error = 'Please choose a valid status.';
    } else {
        try {
            mysqli_begin_transaction($conn);
            $locked = mysqli_query($conn, "SELECT total_amount FROM booking WHERE booking_id=$booking_id FOR UPDATE");
            $booking = mysqli_fetch_assoc($locked);
            if (!$booking) {
                throw new RuntimeException('Booking not found.');
            }
            if ($new_status === 'confirmed') {
                $payments = mysqli_query($conn, "SELECT payment_id FROM payment WHERE booking_id=$booking_id");
                if (mysqli_num_rows($payments) > 0) {
                    if (!mysqli_query($conn, "UPDATE payment SET payment_status='paid' WHERE booking_id=$booking_id")) {
                        throw new RuntimeException('Payment update failed.');
                    }
                } else {
                    // Admin confirmation records payment as received. No method was supplied.
                    $amount = $booking['total_amount'];
                    $date = date('Y-m-d');
                    $stmt = mysqli_prepare($conn, "INSERT INTO payment (booking_id, amount, payment_date, payment_method, payment_status)
                        VALUES (?, ?, ?, NULL, 'paid')");
                    mysqli_stmt_bind_param($stmt, 'iss', $booking_id, $amount, $date);
                    if (!mysqli_stmt_execute($stmt)) {
                        throw new RuntimeException('Payment insert failed.');
                    }
                    mysqli_stmt_close($stmt);
                }
            }
            if (!mysqli_query($conn, "UPDATE booking SET status='$new_status' WHERE booking_id=$booking_id")) {
                throw new RuntimeException('Booking update failed.');
            }
            mysqli_commit($conn);
            header("Location: manage_bookings.php");
            exit();
        } catch (Throwable $e) {
            mysqli_rollback($conn);
            $error = 'Booking update failed. No changes were saved.';
        }
    }
}

$sql = "SELECT b.*, tp.package_name, u.name as customer_name, u.email
        FROM booking b
        JOIN travel_package tp ON b.package_id = tp.package_id
        JOIN users u ON b.user_id = u.user_id
        ORDER BY b.booking_date DESC";
$result = mysqli_query($conn, $sql);

include '../includes/header.php';
?>
<?php if ($error): ?><p class="alert-error"><?php echo htmlspecialchars($error); ?></p><?php endif; ?>
<section class="admin-card">
    <div class="admin-card-heading"><h2>Booking list</h2></div>
    <div class="admin-filters" data-admin-filters="booking-list" hidden>
        <div><label for="booking-status-filter">Status</label>
            <select id="booking-status-filter" data-filter-status>
                <option value="">All statuses</option>
                <option value="pending">Pending</option>
                <option value="confirmed">Confirmed</option>
                <option value="cancelled">Cancelled</option>
            </select>
        </div>
    </div>
    <div class="admin-table-scroll" tabindex="0" aria-label="Bookings table">
        <table class="admin-table" id="booking-list">
            <thead><tr><th>ID</th><th>Customer</th><th>Package</th><th>Travel date</th><th>Travellers</th><th>Amount</th><th>Status</th><th>Update</th></tr></thead>
            <tbody>
            <?php if (!mysqli_num_rows($result)): ?><tr><td colspan="8" class="admin-empty">No bookings yet.</td></tr><?php endif; ?>
            <?php while ($b = mysqli_fetch_assoc($result)): ?>
                <tr data-filter-row data-status="<?php echo htmlspecialchars($b['status']); ?>">
                    <td>#<?php echo $b['booking_id']; ?></td>
                    <td><strong><?php echo htmlspecialchars($b['customer_name']); ?></strong><br><small class="admin-muted"><?php echo htmlspecialchars($b['email']); ?></small></td>
                    <td><?php echo htmlspecialchars($b['package_name']); ?></td>
                    <td><?php echo htmlspecialchars($b['travel_date']); ?></td>
                    <td><?php echo $b['num_travelers']; ?></td>
                    <td>NPR <?php echo number_format($b['total_amount']); ?></td>
                    <td><span class="status status-<?php echo htmlspecialchars($b['status']); ?>"><?php echo htmlspecialchars(ucfirst($b['status'])); ?></span></td>
                    <td>
                        <form method="POST" action="manage_bookings.php" class="admin-inline-form">
                            <input type="hidden" name="booking_id" value="<?php echo $b['booking_id']; ?>">
                            <select name="status" aria-label="Status for booking <?php echo $b['booking_id']; ?>">
                                <option value="pending" <?php if ($b['status']=='pending') echo 'selected'; ?>>Pending</option>
                                <option value="confirmed" <?php if ($b['status']=='confirmed') echo 'selected'; ?>>Confirmed</option>
                                <option value="cancelled" <?php if ($b['status']=='cancelled') echo 'selected'; ?>>Cancelled</option>
                            </select>
                            <button type="submit" name="update_status" class="admin-action">Update</button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <p class="admin-empty" data-filter-empty hidden>No bookings match this status.</p>
</section>
<?php include '../includes/footer.php'; ?>
