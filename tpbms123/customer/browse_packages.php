<?php
session_start();
include '../includes/db_connect.php';

// get categories for the filter dropdown
$cat_result = mysqli_query($conn, "SELECT * FROM category ORDER BY category_name");

// build the search/filter query
$where_clauses = array();

if (!empty($_GET['destination'])) {
    $dest = mysqli_real_escape_string($conn, $_GET['destination']);
    $where_clauses[] = "destination LIKE '%$dest%'";
}
if (!empty($_GET['category'])) {
    $cat_id = (int)$_GET['category'];
    $where_clauses[] = "category_id = $cat_id";
}
if (!empty($_GET['max_price'])) {
    $max_price = (float)$_GET['max_price'];
    $where_clauses[] = "price <= $max_price";
}

$sql = "SELECT tp.*, c.category_name FROM travel_package tp
        LEFT JOIN category c ON tp.category_id = c.category_id";

if (count($where_clauses) > 0) {
    $sql .= " WHERE " . implode(" AND ", $where_clauses);
}
$sql .= " ORDER BY tp.package_id DESC";

$result = mysqli_query($conn, $sql);

include '../includes/header.php';
?>

<h2 class="section-title">Browse Travel Packages</h2>

<form method="GET" action="browse_packages.php" class="filter-bar">
    <input type="text" name="destination" placeholder="Destination" value="<?php echo isset($_GET['destination']) ? htmlspecialchars($_GET['destination']) : ''; ?>">

    <select name="category">
        <option value="">All Categories</option>
        <?php while ($cat = mysqli_fetch_assoc($cat_result)): ?>
            <option value="<?php echo $cat['category_id']; ?>" <?php if (isset($_GET['category']) && $_GET['category'] == $cat['category_id']) echo 'selected'; ?>>
                <?php echo htmlspecialchars($cat['category_name']); ?>
            </option>
        <?php endwhile; ?>
    </select>

    <input type="number" name="max_price" placeholder="Max Price" value="<?php echo isset($_GET['max_price']) ? htmlspecialchars($_GET['max_price']) : ''; ?>">

    <button type="submit">Search</button>
</form>

<div class="package-grid">
    <?php if (mysqli_num_rows($result) == 0): ?>
        <p>No packages found matching your search.</p>
    <?php endif; ?>

    <?php while ($pkg = mysqli_fetch_assoc($result)): ?>
        <div class="package-card">
            <h3><?php echo htmlspecialchars($pkg['package_name']); ?></h3>
            <p class="destination"><?php echo htmlspecialchars($pkg['destination']); ?> - <?php echo htmlspecialchars($pkg['category_name']); ?></p>
            <p><?php echo htmlspecialchars(substr($pkg['description'], 0, 90)); ?>...</p>
            <p><?php echo $pkg['duration_days']; ?> days</p>
            <p class="price">NPR <?php echo number_format($pkg['price']); ?></p>
            <a href="package_details.php?id=<?php echo $pkg['package_id']; ?>" class="btn-secondary">View Details</a>
        </div>
    <?php endwhile; ?>
</div>

<?php include '../includes/footer.php'; ?>