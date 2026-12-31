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

<?php
require_once __DIR__ . '/../includes/package_image.php';
[$image_file, $image_alt] = package_image_info($pkg);
?>
<section class="package-hero">
    <img src="<?php echo $base; ?>/assets/images/<?php echo $image_file; ?>" alt="<?php echo htmlspecialchars($image_alt); ?>">
    <div><p class="eyebrow"><span></span> Nepal travel collection</p><h1><?php echo htmlspecialchars($pkg['package_name']); ?></h1>
    <p><?php echo htmlspecialchars($pkg['destination']); ?> · <?php echo htmlspecialchars($pkg['category_name']); ?></p></div>
</section>
<div class="package-detail-layout">
    <section class="detail-sections">
        <div class="detail-tabs" hidden>
            <button type="button" data-panel="overview">Overview</button>
            <button type="button" data-panel="itinerary">Itinerary</button>
            <button type="button" data-panel="inclusions">Inclusions</button>
        </div>
        <section id="overview"><h2>Overview</h2><p><?php echo nl2br(htmlspecialchars($pkg['description'])); ?></p>
        <p><strong>Duration:</strong> <?php echo (int)$pkg['duration_days']; ?> days</p></section>
        <section id="itinerary"><h2>Itinerary</h2><p class="note">Day-by-day itinerary not yet provided.</p></section>
        <section id="inclusions"><h2>Inclusions</h2><p class="note">Package inclusions not yet provided.</p></section>
    </section>
    <aside class="booking-box">
        <p class="note">Price per person</p>
        <p class="price"><?php echo (float)$pkg['price'] > 0 ? 'NPR ' . number_format($pkg['price']) : 'Price to be confirmed'; ?></p>
        <p><?php echo (int)$pkg['duration_days']; ?> days</p>
        <?php if ((float)$pkg['price'] <= 0): ?>
            <p class="note">Booking opens when the price is confirmed.</p>
        <?php elseif (isset($_SESSION['user_id']) && $_SESSION['role'] == 'customer'): ?>
            <a href="book_package.php?id=<?php echo $pkg['package_id']; ?>" class="btn-primary">Book This Package</a>
        <?php elseif (!isset($_SESSION['user_id'])): ?>
            <p>Please <a href="../login.php">login</a> to book this package.</p>
        <?php endif; ?>
    </aside>
</div>
<script>
(function () {
    const tabs = document.querySelector('.detail-tabs');
    const buttons = tabs.querySelectorAll('button');
    function select(id) {
        buttons.forEach(function (button) {
            const active = button.dataset.panel === id;
            button.setAttribute('aria-pressed', String(active));
            document.getElementById(button.dataset.panel).hidden = !active;
        });
    }
    buttons.forEach(function (button) { button.addEventListener('click', function () { select(button.dataset.panel); }); });
    select('overview');
    tabs.hidden = false;
})();
</script>

<?php include '../includes/footer.php'; ?>