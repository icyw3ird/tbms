<?php
session_start();
include '../includes/db_connect.php';
include '../includes/auth_check.php';
require_admin();

$error = "";
$success = "";

// add new category
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_category'])) {
    $category_name = trim($_POST['category_name']);
    if (empty($category_name)) {
        $error = "Category name is required.";
    } else {
        $sql = "INSERT INTO category (category_name) VALUES ('$category_name')";
        if (mysqli_query($conn, $sql)) {
            $success = "Category added.";
        } else {
            $error = "Failed to add category.";
        }
    }
}

// update category
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_category'])) {
    $cat_id = (int)$_POST['category_id'];
    $category_name = trim($_POST['category_name_edit']);
    mysqli_query($conn, "UPDATE category SET category_name='$category_name' WHERE category_id=$cat_id");
    $success = "Category updated.";
}

// delete category
if (isset($_GET['delete'])) {
    $del_id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM category WHERE category_id=$del_id");
    header("Location: manage_categories.php");
    exit();
}

$result = mysqli_query($conn, "SELECT * FROM category ORDER BY category_id DESC");

include '../includes/header.php';
?>

<h2 class="section-title">Manage Categories</h2>

<?php if ($error): ?><p class="alert-error"><?php echo $error; ?></p><?php endif; ?>
<?php if ($success): ?><p class="alert-success"><?php echo $success; ?></p><?php endif; ?>

<div class="form-box">
    <h3>Add New Category</h3>
    <form method="POST" action="manage_categories.php">
        <input type="text" name="category_name" placeholder="Category Name" required>
        <button type="submit" name="add_category">Add Category</button>
    </form>
</div>

<table class="data-table">
    <tr>
        <th>ID</th>
        <th>Category Name</th>
        <th>Actions</th>
    </tr>
    <?php while ($cat = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?php echo $cat['category_id']; ?></td>
            <td>
                <form method="POST" action="manage_categories.php" class="inline-form">
                    <input type="hidden" name="category_id" value="<?php echo $cat['category_id']; ?>">
                    <input type="text" name="category_name_edit" value="<?php echo htmlspecialchars($cat['category_name']); ?>">
                    <button type="submit" name="update_category">Update</button>
                </form>
            </td>
            <td>
                <a href="manage_categories.php?delete=<?php echo $cat['category_id']; ?>" onclick="return confirm('Delete this category?');">Delete</a>
            </td>
        </tr>
    <?php endwhile; ?>
</table>

<?php include '../includes/footer.php'; ?>