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
    $where_clauses[] = "tp.category_id = $cat_id";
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

$selected_category = null;
if (!empty($_GET['category'])) {
    $selected_id = (int)$_GET['category'];
    $selected_category = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT category_name, image_filename FROM category WHERE category_id=$selected_id"));
}

include '../includes/header.php';
?>

<div class="page-intro">
    <p class="eyebrow"><span></span> Nepal travel collection</p>
    <h1>Browse travel packages</h1>
    <p>Explore journeys by destination, category or budget.</p>
</div>

<div class="listing-layout">
<aside class="listing-sidebar">
<h2>Filter packages</h2>
<form method="GET" action="browse_packages.php" class="filter-bar">
    <label for="filter-destination">Destination</label>
    <input id="filter-destination" type="text" name="destination" placeholder="Destination" value="<?php echo isset($_GET['destination']) ? htmlspecialchars($_GET['destination']) : ''; ?>">

    <label for="filter-category">Category</label>
    <select id="filter-category" name="category">
        <option value="">All Categories</option>
        <?php while ($cat = mysqli_fetch_assoc($cat_result)): ?>
            <option value="<?php echo $cat['category_id']; ?>" <?php if (isset($_GET['category']) && $_GET['category'] == $cat['category_id']) echo 'selected'; ?>>
                <?php echo htmlspecialchars($cat['category_name']); ?>
            </option>
        <?php endwhile; ?>
    </select>

    <label for="filter-price">Maximum price</label>
    <input id="filter-price" type="number" name="max_price" placeholder="Max Price" value="<?php echo isset($_GET['max_price']) ? htmlspecialchars($_GET['max_price']) : ''; ?>">

    <button type="submit">Search</button>
</form>
</aside>

<div>
<?php if ($selected_category && !empty($selected_category['image_filename'])): ?>
    <section class="category-banner">
        <img src="<?php echo $base; ?>/assets/images/categories/<?php echo rawurlencode($selected_category['image_filename']); ?>" alt="<?php echo htmlspecialchars($selected_category['category_name']); ?>">
        <h2><?php echo htmlspecialchars($selected_category['category_name']); ?></h2>
    </section>
<?php endif; ?>
<div class="package-grid">
    <?php if (mysqli_num_rows($result) == 0): ?>
        <p>No packages found matching your search.</p>
    <?php endif; ?>

    <?php while ($pkg = mysqli_fetch_assoc($result)): ?>
        <?php include __DIR__ . '/../includes/package_card.php'; ?>
    <?php endwhile; ?>
</div>
</div>

</div><!-- listing layout -->
<?php include '../includes/footer.php'; ?>