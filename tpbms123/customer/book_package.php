<?php
session_start();
include '../includes/db_connect.php';
include '../includes/auth_check.php';
require_login();

// Secret token so other websites can't submit this form
if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

if ($_SESSION['role'] != 'customer') {
    echo "Only customers can book packages.";
    exit();
}

if (!isset($_GET['id']) && !isset($_POST['package_id'])) {
    header("Location: browse_packages.php");
    exit();
}

$package_id = isset($_POST['package_id']) ? (int)$_POST['package_id'] : (int)$_GET['id'];

$pkg_result = mysqli_query($conn, "SELECT * FROM travel_package WHERE package_id = $package_id");
if (mysqli_num_rows($pkg_result) == 0) {
    echo "Package not found.";
    exit();
}
$pkg = mysqli_fetch_assoc($pkg_result);

// free or unpriced packages can't be booked, even by typing the URL
if ((float)$pkg['price'] <= 0) {
    echo "Booking opens when the price is confirmed.";
    exit();
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!isset($_POST['csrf']) || !is_string($_POST['csrf']) || !hash_equals($_SESSION['csrf'], $_POST['csrf'])) {
        http_response_code(403);
        exit('Form expired. Go back, refresh the page and try again.');
    }
    $travel_date = is_string($_POST['travel_date'] ?? null) ? $_POST['travel_date'] : '';
    $date = DateTime::createFromFormat('Y-m-d', $travel_date);
    $num_travelers = (int)$_POST['num_travelers'];
    $user_id = $_SESSION['user_id'];

    $today = date("Y-m-d");

    if (empty($travel_date)) {
        $error = "Please select a travel date.";
    } elseif (!$date || $date->format('Y-m-d') !== $travel_date) {
        $error = "Please enter a valid travel date.";
    } elseif ($travel_date < $today) {
        $error = "Travel date cannot be in the past.";
    } elseif ($num_travelers < 1) {
        $error = "Number of travelers must be at least 1.";
    } else {
        $total_amount = $pkg['price'] * $num_travelers;
        $booking_date = date("Y-m-d");

        $stmt = mysqli_prepare($conn, "INSERT INTO booking (user_id, package_id, booking_date, travel_date, num_travelers, total_amount, status)
                VALUES (?, ?, ?, ?, ?, ?, 'pending')");
        mysqli_stmt_bind_param($stmt, 'iissid', $user_id, $package_id, $booking_date, $travel_date, $num_travelers, $total_amount);

        if (mysqli_stmt_execute($stmt)) {
            $booking_id = mysqli_insert_id($conn);
            header("Location: payment.php?booking_id=" . $booking_id);
            exit();
        } else {
            $error = "Something went wrong while booking. Please try again.";
        }
    }
}

include '../includes/header.php';
?>

<div class="form-box">
    <h2>Book: <?php echo htmlspecialchars($pkg['package_name']); ?></h2>
    <p class="price">Price per person: NPR <?php echo number_format($pkg['price']); ?></p>

    <?php if ($error): ?>
        <p class="alert-error"><?php echo $error; ?></p>
    <?php endif; ?>

    <form method="POST" action="book_package.php" id="bookingForm">
        <input type="hidden" name="csrf" value="<?php echo $_SESSION['csrf']; ?>">
        <input type="hidden" name="package_id" value="<?php echo $package_id; ?>">

        <label>Travel Date</label>
        <input type="date" name="travel_date" id="travel_date" required min="<?php echo date('Y-m-d'); ?>">

        <label>Number of Travelers</label>
        <input type="number" name="num_travelers" id="num_travelers" value="1" min="1" required>

        <p>Estimated Total: NPR <span id="totalDisplay"><?php echo number_format($pkg['price']); ?></span></p>

        <button type="submit">Continue to Payment</button>
    </form>
</div>
 
<script> 
// simple live total calculation
var pricePerPerson = <?php echo $pkg['price']; ?>;
var travelersInput = document.getElementById('num_travelers');
var totalDisplay = document.getElementById('totalDisplay');

travelersInput.addEventListener('input', function() {
    var travelers = parseInt(travelersInput.value) || 1;
    var total = pricePerPerson * travelers;
    totalDisplay.innerText = total.toLocaleString();
});
</script>

<?php include '../includes/footer.php'; ?>