<?php
$admin_page = basename($_SERVER['SCRIPT_NAME'] ?? 'dashboard.php');
$admin_pages = [
    'dashboard.php' => ['Dashboard', 'Overview of your travel business.'],
    'manage_packages.php' => ['Packages', 'Manage your travel package catalogue.'],
    'edit_package.php' => ['Edit package', 'Update package details and images.'],
    'manage_categories.php' => ['Categories', 'Organise your travel categories.'],
    'manage_bookings.php' => ['Bookings', 'Review and manage customer bookings.'],
    'callback_requests.php' => ['Callbacks', 'Follow up on customer callback requests.'],
];
[$admin_title, $admin_description] = $admin_pages[$admin_page] ?? ['Administration', 'Manage TPBMS.'];
$admin_navigation = [
    'dashboard.php' => 'Dashboard',
    'manage_packages.php' => 'Packages',
    'manage_categories.php' => 'Categories',
    'manage_bookings.php' => 'Bookings',
    'callback_requests.php' => 'Callbacks',
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo htmlspecialchars($admin_title); ?> | TPBMS Admin</title>
    <link rel="stylesheet" href="<?php echo $base; ?>/css/style.css?v=7">
    <link rel="stylesheet" href="<?php echo $base; ?>/css/admin.css?v=2">
    <script src="<?php echo $base; ?>/assets/admin-filters.js?v=1" defer></script>
</head>
<body class="admin-panel">
<a class="admin-skip" href="#admin-main">Skip to content</a>
<div class="admin-shell">
    <aside class="admin-sidebar">
        <a class="admin-brand" href="<?php echo $base; ?>/admin/dashboard.php">
            <span class="admin-brand-mark" aria-hidden="true">
                <svg viewBox="0 0 48 48" fill="none"><path d="M5 34 19 11l8 13 5-8 12 18H5Z" stroke="currentColor" stroke-width="2.8" stroke-linejoin="round"/><circle cx="35" cy="10" r="3" fill="currentColor"/></svg>
            </span>
            <span>TPBMS<small>Nepal Travel · Admin</small></span>
        </a>
        <nav class="admin-nav" aria-label="Admin navigation">
            <?php foreach ($admin_navigation as $page => $label):
                $current = $admin_page === $page || ($page === 'manage_packages.php' && $admin_page === 'edit_package.php');
            ?>
                <a href="<?php echo $base; ?>/admin/<?php echo $page; ?>" <?php if ($current) echo 'aria-current="page"'; ?>>
                    <?php echo $label; ?>
                </a>
            <?php endforeach; ?>
        </nav>
        <div class="admin-sidebar-bottom">
            <a href="<?php echo $base; ?>/index.php">View website</a>
            <a href="<?php echo $base; ?>/logout.php">Logout</a>
        </div>
    </aside>
    <div class="admin-workspace">
        <header class="admin-page-header">
            <div>
                <p class="admin-kicker">Administration</p>
                <h1><?php echo htmlspecialchars($admin_title); ?></h1>
                <p class="admin-description"><?php echo htmlspecialchars($admin_description); ?></p>
            </div>
        </header>
        <main id="admin-main" class="admin-content">
