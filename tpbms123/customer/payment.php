<?php
session_start();
include '../includes/db_connect.php';
include '../includes/auth_check.php';
require_login();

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
$paid = false;

// check if a payment already exists for this booking
$check_payment = mysqli_query($conn, "SELECT * FROM payment WHERE booking_id = $booking_id");
if (mysqli_num_rows($check_payment) > 0) {
    $paid = true;
    $existing_payment = mysqli_fetch_assoc($check_payment);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && !$paid) {
    $payment_method = $_POST['payment_method'];
    $payment_date = date("Y-m-d");
    $amount = $booking['total_amount'];

    // this is a simulated payment - no real gateway integration
    $sql = "INSERT INTO payment (booking_id, amount, payment_date, payment_method, payment_status)
            VALUES ($booking_id, $amount, '$payment_date', '$payment_method', 'paid')";

    if (mysqli_query($conn, $sql)) {
        // mark booking as confirmed
        mysqli_query($conn, "UPDATE booking SET status = 'confirmed' WHERE booking_id = $booking_id");
        $paid = true;
    } else {
        $error = "Payment failed. Please try again.";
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

    <?php if ($paid): ?>
        <p class="alert-success">Payment successful! Your booking is confirmed.</p>
        <a href="my_bookings.php" class="btn-primary">View My Bookings</a>
    <?php else: ?>
        <?php if ($error): ?>
            <p class="alert-error"><?php echo $error; ?></p>
        <?php endif; ?>

        <form method="POST" action="payment.php?booking_id=<?php echo $booking_id; ?>">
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
</div>

<?php include '../includes/footer.php'; ?>