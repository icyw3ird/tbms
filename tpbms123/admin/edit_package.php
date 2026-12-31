<?php
session_start();
include '../includes/db_connect.php';
include '../includes/auth_check.php';
require_admin();

if (!isset($_GET['id'])) { 
    header("Location: manage_packages.php");
    exit();
}
$id = (int)$_GET['id'];        // get the package id from the URL and convert it to an integer

$error = "";
$success = "";
require_once __DIR__ . '/../includes/package_image_upload.php';

$pkg_result = mysqli_query($conn, "SELECT * FROM travel_package WHERE package_id=$id");
if (mysqli_num_rows($pkg_result) == 0) {
    echo "Package not found.";
    exit();
}
$pkg = mysqli_fetch_assoc($pkg_result);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['package_name']);
    $desc = trim($_POST['description']);
    $price = (float)$_POST['price'];
    $duration = (int)$_POST['duration_days'];
    $destination = trim($_POST['destination']);
    $category_id = (int)$_POST['category_id'];

    if (empty($name) || $price <= 0 || $duration <= 0) {
        $error = "Please fill all fields correctly.";
    } else {
        $new_image = null;
        try {
            $new_image = save_package_image($_FILES['package_image'] ?? null);
            $old_image = $pkg['image_filename'] ?? null;
            $image = $new_image ?? (isset($_POST['remove_image']) ? null : $old_image);
            $stmt = mysqli_prepare($conn, "UPDATE travel_package SET
                package_name=?, description=?, price=?, duration_days=?, destination=?, category_id=?, image_filename=?
                WHERE package_id=?");
            mysqli_stmt_bind_param($stmt, 'ssdisisi', $name, $desc, $price, $duration, $destination, $category_id, $image, $id);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            if ($old_image !== $image) remove_package_image($old_image);
            $success = "Package updated.";
            $pkg = array_merge($pkg, [
                'package_name' => $name, 'description' => $desc, 'price' => $price,
                'duration_days' => $duration, 'destination' => $destination,
                'category_id' => $category_id, 'image_filename' => $image
            ]);
        } catch (Throwable $e) {
            remove_package_image($new_image);
            $error = $e instanceof RuntimeException && !($e instanceof mysqli_sql_exception)
                ? $e->getMessage() : "Could not update the package. Please try again.";
        }
    }
}

// Enhanced submissions stay on this page. Regular form submissions still work.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && strpos($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') !== false) {
    header('Content-Type: application/json; charset=utf-8');
    if ($error) http_response_code(422);
    echo json_encode([
        'ok' => !$error,
        'message' => $error ?: $success,
        'image_filename' => $pkg['image_filename'] ?? null
    ]);
    exit();
}

$categories = mysqli_query($conn, "SELECT * FROM category ORDER BY category_name");   //get all categories from category table

include '../includes/header.php';
?>
<section class="admin-card admin-form-card">
    <p id="package-save-message" role="status" aria-live="polite" <?php if (!$error && !$success) echo 'hidden'; ?> class="<?php echo $error ? 'alert-error' : 'alert-success'; ?>"><?php echo htmlspecialchars($error ?: $success); ?></p>
    <form id="package-edit-form" method="POST" action="edit_package.php?id=<?php echo $id; ?>" enctype="multipart/form-data" class="admin-form">
        <div class="admin-field-grid">
            <div><label for="edit-name">Package name</label><input id="edit-name" type="text" name="package_name" value="<?php echo htmlspecialchars($pkg['package_name']); ?>" required></div>
            <div><label for="edit-destination">Destination</label><input id="edit-destination" type="text" name="destination" value="<?php echo htmlspecialchars($pkg['destination'] ?? ''); ?>"></div>
            <div><label for="edit-category">Category</label>
                <select id="edit-category" name="category_id">
                    <?php while ($c = mysqli_fetch_assoc($categories)): ?>
                        <option value="<?php echo $c['category_id']; ?>" <?php if ($c['category_id'] == $pkg['category_id']) echo 'selected'; ?>><?php echo htmlspecialchars($c['category_name']); ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div><label for="edit-price">Price (NPR)</label><input id="edit-price" type="number" name="price" step="0.01" value="<?php echo $pkg['price']; ?>" required></div>
            <div><label for="edit-duration">Duration (days)</label><input id="edit-duration" type="number" name="duration_days" value="<?php echo $pkg['duration_days']; ?>" required></div>
            <div><label for="edit-image">Replace image (optional)</label><input id="edit-image" type="file" name="package_image" accept="image/jpeg,image/png,image/webp"></div>
            <div class="admin-field-wide"><label for="edit-description">Description</label><textarea id="edit-description" name="description" rows="3"><?php echo htmlspecialchars($pkg['description'] ?? ''); ?></textarea></div>
        </div>
        <p class="note">JPG, PNG or WebP, up to 5 MB and 16 megapixels.</p>
        <div id="package-current-image" class="admin-current-image" <?php if (empty($pkg['image_filename'])) echo 'hidden'; ?>>
            <img class="admin-thumb" id="package-preview" <?php if (!empty($pkg['image_filename'])): ?>src="<?php echo $base; ?>/assets/images/packages/<?php echo rawurlencode($pkg['image_filename']); ?>"<?php endif; ?> alt="Current package image">
            <label><input type="checkbox" name="remove_image" value="1"> Remove uploaded image</label>
        </div>
        <div class="admin-actions"><button type="submit" class="admin-primary">Save Changes</button><a class="admin-action" href="manage_packages.php">Back to packages</a></div>
    </form>
</section>
<script src="<?php echo $base; ?>/assets/package-edit.js?v=1" defer></script>
<?php include '../includes/footer.php'; ?>
