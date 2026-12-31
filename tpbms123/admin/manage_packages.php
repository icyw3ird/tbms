<?php
session_start();
include '../includes/db_connect.php';
include '../includes/auth_check.php';
require_admin();

$error = "";
$success = "";

require_once __DIR__ . '/../includes/package_image_upload.php';

// add new package
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_package'])) {
    $name = trim($_POST['package_name']);
    $desc = trim($_POST['description']);
    $price = (float)$_POST['price'];
    $duration = (int)$_POST['duration_days'];
    $destination = trim($_POST['destination']);
    $category_id = (int)$_POST['category_id'];

    if (empty($name) || $price <= 0 || $duration <= 0) {
        $error = "Please fill all required fields with valid values.";
    } else {
        $image = null;
        try {
            $image = save_package_image($_FILES['package_image'] ?? null);
            $stmt = mysqli_prepare($conn, "INSERT INTO travel_package
                (package_name, description, price, duration_days, destination, category_id, image_filename)
                VALUES (?, ?, ?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, 'ssdisis', $name, $desc, $price, $duration, $destination, $category_id, $image);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            $success = "Package added successfully.";
        } catch (Throwable $e) {
            remove_package_image($image);
            $error = $e instanceof RuntimeException && !($e instanceof mysqli_sql_exception)
                ? $e->getMessage() : "Could not save the package. Please try again.";
        }
    }
}

// Remove an uploaded photo only after its package has been deleted.
if (isset($_GET['delete'])) {
    $del_id = (int)$_GET['delete'];
    try {
        $row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT image_filename FROM travel_package WHERE package_id=$del_id"));
        if ($row && mysqli_query($conn, "DELETE FROM travel_package WHERE package_id=$del_id")) {
            remove_package_image($row['image_filename']);
            header("Location: manage_packages.php");
            exit();
        }
        $error = 'Package not found.';
    } catch (mysqli_sql_exception $e) {
        $error = 'This package could not be deleted. It may have existing bookings or reviews.';
    }
}

$categories = mysqli_query($conn, "SELECT * FROM category ORDER BY category_name");
$packages = mysqli_query($conn, "SELECT tp.*, c.category_name FROM travel_package tp
                                   LEFT JOIN category c ON tp.category_id = c.category_id
                                   ORDER BY tp.package_name ASC, tp.package_id ASC");

include '../includes/header.php';
?>
<?php $category_options = mysqli_fetch_all($categories, MYSQLI_ASSOC); ?>
<?php if ($error): ?><p class="alert-error"><?php echo htmlspecialchars($error); ?></p><?php endif; ?>
<?php if ($success): ?><p class="alert-success"><?php echo htmlspecialchars($success); ?></p><?php endif; ?>

<details class="admin-disclosure" <?php if ($error && isset($_POST['add_package'])) echo 'open'; ?>>
    <summary class="admin-primary">Add Package</summary>
    <section class="admin-card admin-form-card">
        <h2>Add new package</h2>
        <form method="POST" action="manage_packages.php" enctype="multipart/form-data" class="admin-form">
            <div class="admin-field-grid">
                <div><label for="package-name">Package name</label><input id="package-name" type="text" name="package_name" required></div>
                <div><label for="package-destination">Destination</label><input id="package-destination" type="text" name="destination"></div>
                <div><label for="package-category">Category</label>
                    <select id="package-category" name="category_id">
                        <?php foreach ($category_options as $c): ?><option value="<?php echo $c['category_id']; ?>"><?php echo htmlspecialchars($c['category_name']); ?></option><?php endforeach; ?>
                    </select>
                </div>
                <div><label for="package-price">Price (NPR)</label><input id="package-price" type="number" name="price" step="0.01" required></div>
                <div><label for="package-duration">Duration (days)</label><input id="package-duration" type="number" name="duration_days" required></div>
                <div><label for="package-image">Package image (optional)</label><input id="package-image" type="file" name="package_image" accept="image/jpeg,image/png,image/webp"></div>
                <div class="admin-field-wide"><label for="package-description">Description</label><textarea id="package-description" name="description" rows="3"></textarea></div>
            </div>
            <p class="note">JPG, PNG or WebP, up to 5 MB and 16 megapixels.</p>
            <button type="submit" name="add_package" class="admin-primary">Add Package</button>
        </form>
    </section>
</details>

<section class="admin-card">
    <div class="admin-card-heading"><h2>Package catalogue</h2></div>
    <div class="admin-filters" data-admin-filters="package-list" hidden>
        <div><label for="package-search">Search packages</label><input id="package-search" type="search" data-filter-search placeholder="Name or destination"></div>
        <div><label for="package-filter">Category</label>
            <select id="package-filter" data-filter-category>
                <option value="">All categories</option>
                <?php foreach ($category_options as $c): ?><option value="<?php echo $c['category_id']; ?>"><?php echo htmlspecialchars($c['category_name']); ?></option><?php endforeach; ?>
            </select>
        </div>
    </div>
    <div class="admin-table-scroll" tabindex="0" aria-label="Package catalogue table">
        <table class="admin-table" id="package-list">
            <thead><tr><th>ID</th><th>Name</th><th>Destination</th><th>Category</th><th>Price</th><th>Days</th><th>Actions</th></tr></thead>
            <tbody>
            <?php if (!mysqli_num_rows($packages)): ?><tr><td colspan="7" class="admin-empty">No packages yet. Use Add Package to create one.</td></tr><?php endif; ?>
            <?php while ($pkg = mysqli_fetch_assoc($packages)): ?>
                <tr data-filter-row data-category="<?php echo (int)$pkg['category_id']; ?>" data-search="<?php echo htmlspecialchars($pkg['package_name'] . ' ' . $pkg['destination']); ?>">
                    <td><?php echo $pkg['package_id']; ?></td>
                    <td><strong><?php echo htmlspecialchars($pkg['package_name']); ?></strong></td>
                    <td><?php echo htmlspecialchars($pkg['destination'] ?? ''); ?></td>
                    <td><?php echo htmlspecialchars($pkg['category_name'] ?? ''); ?></td>
                    <td>NPR <?php echo number_format($pkg['price']); ?></td>
                    <td><?php echo $pkg['duration_days']; ?></td>
                    <td><div class="admin-actions">
                        <a class="admin-action" href="edit_package.php?id=<?php echo $pkg['package_id']; ?>">Edit</a>
                        <a class="admin-danger" href="manage_packages.php?delete=<?php echo $pkg['package_id']; ?>" onclick="return confirm('Delete this package?');">Delete</a>
                    </div></td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <p class="admin-empty" data-filter-empty hidden>No packages match these filters.</p>
</section>
<?php include '../includes/footer.php'; ?>
