<?php
session_start();
include '../includes/db_connect.php';
include '../includes/auth_check.php';
require_login();

// Secret token so other websites can't submit this form
if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

if (!isset($_GET['booking_id'])) {
    header("Location: my_bookings.php");
    exit();
}

$booking_id = (int)$_GET['booking_id'];
$user_id = $_SESSION['user_id'];

$booking_sql = "SELECT b.*, tp.package_name FROM booking b
                 JOIN travel_package tp ON b.package_id = tp.package_id
                 WHERE b.booking_id = $booking_id AND b.user_id = $user_id";
$booking_result = mysqli_query($conn, $booking_sql);

if (mysqli_num_rows($booking_result) == 0) {
    echo "Booking not found.";
    exit();
}
$booking = mysqli_fetch_assoc($booking_result);

$error = "";
$methods = ['Esewa', 'Khalti', 'Cash', 'Bank Transfer'];

// check if a payment already exists for this booking
$check = mysqli_query($conn, "SELECT * FROM payment WHERE booking_id = $booking_id");
$payment = mysqli_fetch_assoc($check);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!isset($_POST['csrf']) || !is_string($_POST['csrf']) || !hash_equals($_SESSION['csrf'], $_POST['csrf'])) {
        http_response_code(403);
        exit('Form expired. Go back, refresh the page and try again.');
    }
    $method = $_POST['payment_method'] ?? '';

    if (!in_array($method, $methods, true)) {
        $error = "Please choose a valid payment method.";
    } else {
        try {
            mysqli_begin_transaction($conn);
            // Re-read the booking while holding its row lock so status and payment stay in sync.
            $locked = mysqli_query($conn, "SELECT status, total_amount FROM booking
                WHERE booking_id = $booking_id AND user_id = $user_id FOR UPDATE");
            $current = mysqli_fetch_assoc($locked);
            $existing = mysqli_query($conn, "SELECT payment_id FROM payment WHERE booking_id = $booking_id LIMIT 1");
            if (!$current || $current['status'] !== 'pending' || mysqli_num_rows($existing) > 0) {
                mysqli_rollback($conn);
                $error = "This booking can't be paid.";
            } else {
                $payment_date = date("Y-m-d");
                $amount = $current['total_amount'];
                // Demo payments are recorded as paid immediately.
                $status = 'paid';
                $stmt = mysqli_prepare($conn, "INSERT INTO payment (booking_id, amount, payment_date, payment_method, payment_status)
                        VALUES (?, ?, ?, ?, ?)");
                mysqli_stmt_bind_param($stmt, 'issss', $booking_id, $amount, $payment_date, $method, $status);
                if (!mysqli_stmt_execute($stmt)) {
                    throw new RuntimeException('Payment insert failed.');
                }
                mysqli_stmt_close($stmt);
                if (!mysqli_query($conn, "UPDATE booking SET status = 'confirmed' WHERE booking_id = $booking_id")) {
                    throw new RuntimeException('Booking update failed.');
                }
                mysqli_commit($conn);
                header("Location: payment.php?booking_id=" . $booking_id);
                exit();
            }
        } catch (Throwable $e) {
            mysqli_rollback($conn);
            $error = "Payment failed. Please try again.";
        }
    }
}

include '../includes/header.php';
?>

<div class="form-box">
    <h2>Payment for Booking #<?php echo $booking_id; ?></h2>
    <p><strong>Package:</strong> <?php echo htmlspecialchars($booking['package_name']); ?></p>
    <p><strong>Travel Date:</strong> <?php echo $booking['travel_date']; ?></p>
    <p><strong>Travelers:</strong> <?php echo $booking['num_travelers']; ?></p>
    <p class="price"><strong>Total Amount:</strong> NPR <?php echo number_format($booking['total_amount']); ?></p>

    <?php if ($error): ?>
        <p class="alert-error"><?php echo $error; ?></p>
    <?php endif; ?>

    <?php if ($booking['status'] === 'cancelled'): ?>
        <p class="alert-error">This booking is cancelled.</p>
    <?php elseif ($booking['status'] === 'confirmed'): ?>
        <p class="alert-success">Your booking is confirmed.</p>
    <?php elseif ($payment): ?>
        <p class="note">Payment recorded. Your booking will be confirmed once the admin receives it.</p>
    <?php else: ?>
        <form method="POST" action="payment.php?booking_id=<?php echo $booking_id; ?>">
        <input type="hidden" name="csrf" value="<?php echo $_SESSION['csrf']; ?>">
            <label>Payment Method</label>
            <select name="payment_method" required>
                <option value="Esewa">Esewa</option>
                <option value="Khalti">Khalti</option>
                <option value="Cash">Cash on Visit</option>
                <option value="Bank Transfer">Bank Transfer</option>
            </select>

            <button type="submit">Pay Now</button>
        </form>
        <p class="note">Note: this is a simulated payment for demo purposes, no real transaction happens.</p>
    <?php endif; ?>
    <a href="my_bookings.php" class="btn-primary">View My Bookings</a>
</div>

<?php include '../includes/footer.php'; ?>