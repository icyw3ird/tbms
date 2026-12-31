<?php
$base = '/tpbms123';
$is_admin_layout = preg_match('~/admin/[^/]+\.php$~', $_SERVER['SCRIPT_NAME'] ?? '') === 1;
if ($is_admin_layout) {
    include __DIR__ . '/admin_header.php';
    return;
}
$show_admin_dashboard = isset($_SESSION['user_id'], $_SESSION['role']) && $_SESSION['role'] === 'admin';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>TPBMS | Nepal Travel</title>
<link rel="stylesheet" href="<?php echo $base; ?>/css/style.css?v=7">
<?php if ($show_admin_dashboard): ?>
<link rel="stylesheet" href="<?php echo $base; ?>/css/admin-return.css?v=1">
<?php endif; ?>
</head>
<body>
<header class="main-header">
    <div class="header-inner">
        <a class="brand" href="<?php echo $base; ?>/index.php" aria-label="TPBMS home">
            <span class="brand-mark" aria-hidden="true">
                <svg viewBox="0 0 48 48" fill="none"><path d="M5 34 19 11l8 13 5-8 12 18H5Z" stroke="currentColor" stroke-width="2.8" stroke-linejoin="round"/><path d="m13 21 6 4 5-5M28 24l4 3 4-4" stroke="currentColor" stroke-width="2.2" stroke-linejoin="round"/><circle cx="35" cy="10" r="3" fill="currentColor"/></svg>
            </span>
            <span class="brand-name">TPBMS<small>Nepal travel</small></span>
        </a>
        <nav aria-label="Main navigation">
            <a href="<?php echo $base; ?>/index.php">Home</a>
            <a href="<?php echo $base; ?>/customer/browse_packages.php">Packages</a>
            <a href="<?php echo $base; ?>/index.php#destinations">Destinations</a>
            <a href="<?php echo $base; ?>/reviews.php">Reviews</a>
            <a href="<?php echo $base; ?>/about.php">About</a>
            <a href="<?php echo $base; ?>/index.php#contact">Contact</a>
            <?php if (isset($_SESSION['user_id'])): ?>
                <?php if ($_SESSION['role'] != 'admin'): ?>
                    <a href="<?php echo $base; ?>/customer/my_bookings.php">My Bookings</a>
                <?php endif; ?>
                <?php if ($show_admin_dashboard): ?>
                    <a class="admin-dashboard-link" href="<?php echo $base; ?>/admin/dashboard.php">← Admin dashboard</a>
                <?php endif; ?>
                <span class="welcome-text">Hi, <?php echo htmlspecialchars($_SESSION['name']); ?></span>
                <a class="nav-action" href="<?php echo $base; ?>/logout.php">Logout</a>
            <?php else: ?>
                <a href="<?php echo $base; ?>/login.php">Login</a>
                <a class="nav-action" href="<?php echo $base; ?>/register.php">Register</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<script>
(function () {
    function updateNavigation() {
        const path = location.pathname.replace(/\/$/, '/index.php');
        const hash = location.hash;
        document.querySelectorAll('.main-header nav a').forEach(function (link) {
            const url = new URL(link.href);
            const packagePage = path.endsWith('/customer/package_details.php') && url.pathname.endsWith('/customer/browse_packages.php');
            const destinationPage = path.endsWith('/destination.php') && url.hash === '#destinations';
            const current = packagePage || destinationPage || (url.pathname === path && (url.hash ? url.hash === hash : !hash));
            if (current) link.setAttribute('aria-current', 'page');
            else link.removeAttribute('aria-current');
        });
    }
    updateNavigation();
    window.addEventListener('hashchange', updateNavigation);
})();
</script>
<div class="container">
