<?php
session_start();
include '../includes/db_connect.php';

if (!isset($_GET['id'])) {
    header("Location: browse_packages.php");
    exit();
}

$id = (int)$_GET['id'];
$sql = "SELECT tp.*, c.category_name FROM travel_package tp
        LEFT JOIN category c ON tp.category_id = c.category_id
        WHERE tp.package_id = $id";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    echo "Package not found.";
    exit();
}

$pkg = mysqli_fetch_assoc($result);

include '../includes/header.php';
?>

<div class="details-box">
    <h2><?php echo htmlspecialchars($pkg['package_name']); ?></h2>
    <p class="destination"><?php echo htmlspecialchars($pkg['destination']); ?> &middot; <?php echo htmlspecialchars($pkg['category_name']); ?></p>
    <p><?php echo nl2br(htmlspecialchars($pkg['description'])); ?></p>
    <p><strong>Duration:</strong> <?php echo $pkg['duration_days']; ?> days</p>
    <p class="price"><strong>Price per person:</strong> NPR <?php echo number_format($pkg['price']); ?></p>

    <?php if (isset($_SESSION['user_id']) && $_SESSION['role'] == 'customer'): ?>
        <a href="book_package.php?id=<?php echo $pkg['package_id']; ?>" class="btn-primary">Book This Package</a>
    <?php elseif (!isset($_SESSION['user_id'])): ?>
        <p>Please <a href="../login.php">login</a> to book this package.</p>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>