<?php
session_start();
include __DIR__ . '/includes/db_connect.php';
$message = '';
$error = '';
$is_customer = isset($_SESSION['user_id'], $_SESSION['role']) && $_SESSION['role'] === 'customer';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $is_customer) {
    $package_id = (int)($_POST['package_id'] ?? 0);
    $rating = (int)($_POST['rating'] ?? 0);
    $name = trim($_POST['display_name'] ?? '');
    $text = trim($_POST['review_text'] ?? '');
    $valid = mysqli_prepare($conn, 'SELECT package_id FROM travel_package WHERE package_id = ?');
    mysqli_stmt_bind_param($valid, 'i', $package_id);
    mysqli_stmt_execute($valid);
    mysqli_stmt_store_result($valid);
    $exists = mysqli_stmt_num_rows($valid) > 0;
    mysqli_stmt_close($valid);
    if (!$exists || $rating < 1 || $rating > 5 || $name === '' || mb_strlen($name, 'UTF-8') > 80 || $text === '' || mb_strlen($text, 'UTF-8') > 600) {
        $error = 'Choose a package and rating, and enter a name and review within the displayed limits.';
    } else {
        $user_id = (int)$_SESSION['user_id'];
        $stmt = mysqli_prepare($conn, 'INSERT INTO traveller_review (package_id, user_id, display_name, rating, review_text, is_sample) VALUES (?, ?, ?, ?, ?, 0)');
        mysqli_stmt_bind_param($stmt, 'iisis', $package_id, $user_id, $name, $rating, $text);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        header('Location: ' . (isset($review_entry_from_customer) ? '../' : '') . 'reviews.php?posted=1');
        exit();
    }
}
if (isset($_GET['posted'])) $message = 'Your review has been added.';
$packages = mysqli_query($conn, 'SELECT package_id, package_name FROM travel_package ORDER BY package_name');
$reviews = mysqli_query($conn, "SELECT r.*, p.package_name FROM traveller_review r
    LEFT JOIN travel_package p ON p.package_id = r.package_id
    ORDER BY r.is_sample ASC, r.created_at DESC, r.review_id DESC");
include __DIR__ . '/includes/header.php';
?>
<div class="review-page-heading">
<div class="page-intro">
    <p class="eyebrow"><span></span> Traveller voices</p>
    <h1>Journey reviews</h1>
    <p>Read experiences from the collection. Sample reviews are labelled for the demo.</p>
</div>
<div class="review-actions"><a class="btn-primary" data-open-review href="reviews.php?share=1">Share a review</a></div>
</div>
<?php if ($message): ?><p class="alert-success"><?php echo htmlspecialchars($message); ?></p><?php endif; ?>
<div class="reviews-grid review-scroll" tabindex="0" role="region" aria-label="Journey reviews">
    <?php while ($review = mysqli_fetch_assoc($reviews)): ?>
        <?php include __DIR__ . '/includes/review_card.php'; ?>
    <?php endwhile; ?>
</div>
<?php
$open_review_dialog = $error !== '' || isset($_GET['share']);
include __DIR__ . '/includes/review_dialog.php';
?>
<?php include __DIR__ . '/includes/footer.php'; ?>
