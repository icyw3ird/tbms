<?php
session_start();
include '../includes/db_connect.php';
include '../includes/auth_check.php';
require_admin();

require_once __DIR__ . '/../includes/package_image_upload.php';
$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_category'])) {
    $category_name = trim($_POST['category_name']);
    if ($category_name === '' || mb_strlen($category_name, 'UTF-8') > 50) {
        $error = 'Enter a category name of up to 50 characters.';
    } else {
        $image = null;
        try {
            $image = save_package_image($_FILES['category_image'] ?? null, 'categories');
            $stmt = mysqli_prepare($conn, 'INSERT INTO category (category_name, image_filename) VALUES (?, ?)');
            mysqli_stmt_bind_param($stmt, 'ss', $category_name, $image);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            $success = 'Category added.';
        } catch (Throwable $e) {
            remove_package_image($image, 'categories');
            $error = $e instanceof RuntimeException && !($e instanceof mysqli_sql_exception)
                ? $e->getMessage() : 'Could not add the category.';
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_category'])) {
    $cat_id = (int)$_POST['category_id'];
    $category_name = trim($_POST['category_name_edit']);
    if ($category_name === '' || mb_strlen($category_name, 'UTF-8') > 50) {
        $error = 'Enter a category name of up to 50 characters.';
    } else {
        $new_image = null;
        try {
            $row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT image_filename FROM category WHERE category_id=$cat_id"));
            if (!$row) throw new RuntimeException('Category not found.');
            $new_image = save_package_image($_FILES['category_image'] ?? null, 'categories');
            $image = $new_image ?? (isset($_POST['remove_image']) ? null : $row['image_filename']);
            $stmt = mysqli_prepare($conn, 'UPDATE category SET category_name=?, image_filename=? WHERE category_id=?');
            mysqli_stmt_bind_param($stmt, 'ssi', $category_name, $image, $cat_id);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            if ($image !== $row['image_filename']) remove_package_image($row['image_filename'], 'categories');
            $success = 'Category updated.';
        } catch (Throwable $e) {
            remove_package_image($new_image, 'categories');
            $error = $e instanceof RuntimeException && !($e instanceof mysqli_sql_exception)
                ? $e->getMessage() : 'Could not update the category.';
        }
    }
}

if (isset($_GET['delete'])) {
    $del_id = (int)$_GET['delete'];
    try {
        $row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT image_filename FROM category WHERE category_id=$del_id"));
        if ($row && mysqli_query($conn, "DELETE FROM category WHERE category_id=$del_id")) {
            remove_package_image($row['image_filename'], 'categories');
            header("Location: manage_categories.php");
            exit();
        }
        $error = 'Category not found.';
    } catch (mysqli_sql_exception $e) {
        $error = 'This category may still be used by packages.';
    }
}

$result = mysqli_query($conn, "SELECT * FROM category ORDER BY category_id DESC");

include '../includes/header.php';
?>
<?php if ($error): ?><p class="alert-error"><?php echo htmlspecialchars($error); ?></p><?php endif; ?>
<?php if ($success): ?><p class="alert-success"><?php echo htmlspecialchars($success); ?></p><?php endif; ?>
<section class="admin-card admin-form-card">
    <h2>Add new category</h2>
    <form method="POST" action="manage_categories.php" enctype="multipart/form-data" class="admin-form">
        <div class="admin-field-grid">
            <div><label for="category-name">Category name</label><input id="category-name" type="text" name="category_name" placeholder="Category Name" required></div>
            <div><label for="category-image">Category image (optional)</label><input id="category-image" type="file" name="category_image" accept="image/jpeg,image/png,image/webp"></div>
        </div>
        <p class="note">JPG, PNG or WebP, up to 5 MB and 16 megapixels.</p>
        <button type="submit" name="add_category" class="admin-primary">Add Category</button>
    </form>
</section>
<section class="admin-card">
    <div class="admin-card-heading"><h2>Categories</h2></div>
    <div class="admin-table-scroll" tabindex="0" aria-label="Categories table">
        <table class="admin-table">
            <thead><tr><th>ID</th><th>Category name</th><th>Image</th><th>Actions</th></tr></thead>
            <tbody>
            <?php if (!mysqli_num_rows($result)): ?><tr><td colspan="4" class="admin-empty">No categories yet.</td></tr><?php endif; ?>
            <?php while ($cat = mysqli_fetch_assoc($result)): $form_id = 'category-form-' . (int)$cat['category_id']; ?>
                <tr>
                    <td><?php echo $cat['category_id']; ?></td>
                    <td>
                        <form id="<?php echo $form_id; ?>" method="POST" action="manage_categories.php" enctype="multipart/form-data" class="admin-form">
                            <input type="hidden" name="category_id" value="<?php echo $cat['category_id']; ?>">
                            <input type="text" name="category_name_edit" aria-label="Category name" value="<?php echo htmlspecialchars($cat['category_name']); ?>">
                        </form>
                    </td>
                    <td>
                        <?php if (!empty($cat['image_filename'])): ?>
                            <img class="admin-thumb" src="<?php echo $base; ?>/assets/images/categories/<?php echo rawurlencode($cat['image_filename']); ?>" alt="Category image">
                            <label class="admin-check"><input form="<?php echo $form_id; ?>" type="checkbox" name="remove_image" value="1"> Remove image</label>
                        <?php else: ?><span class="admin-muted">No image</span><?php endif; ?>
                        <input form="<?php echo $form_id; ?>" type="file" name="category_image" accept="image/jpeg,image/png,image/webp" aria-label="Replace category image">
                    </td>
                    <td><div class="admin-actions">
                        <button form="<?php echo $form_id; ?>" type="submit" name="update_category" class="admin-action">Update</button>
                        <a class="admin-danger" href="manage_categories.php?delete=<?php echo $cat['category_id']; ?>" onclick="return confirm('Delete this category?');">Delete</a>
                    </div></td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</section>
<?php include '../includes/footer.php'; ?>
