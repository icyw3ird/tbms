<?php
session_start();
include '../includes/db_connect.php';
include '../includes/auth_check.php';
require_admin();

$error = "";
$success = "";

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
        $sql = "INSERT INTO travel_package (package_name, description, price, duration_days, destination, category_id)
                VALUES ('$name', '$desc', $price, $duration, '$destination', $category_id)";
        if (mysqli_query($conn, $sql)) {
            $success = "Package added successfully.";
        } else {
            $error = "Failed to add package: " . mysqli_error($conn);
        }
    }
}

// delete package
if (isset($_GET['delete'])) {
    $del_id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM travel_package WHERE package_id=$del_id");
    header("Location: manage_packages.php");
    exit();
}

$categories = mysqli_query($conn, "SELECT * FROM category ORDER BY category_name");
$packages = mysqli_query($conn, "SELECT tp.*, c.category_name FROM travel_package tp
                                   LEFT JOIN category c ON tp.category_id = c.category_id
                                   ORDER BY tp.package_id DESC");

include '../includes/header.php';
?>

<h2 class="section-title">Manage Travel Packages</h2>

<?php if ($error): ?><p class="alert-error"><?php echo $error; ?></p><?php endif; ?>
<?php if ($success): ?><p class="alert-success"><?php echo $success; ?></p><?php endif; ?>

<div class="form-box">
    <h3>Add New Package</h3>
    <form method="POST" action="manage_packages.php">
        <label>Package Name</label>
        <input type="text" name="package_name" required>

        <label>Description</label>
        <textarea name="description" rows="3"></textarea>

        <label>Destination</label>
        <input type="text" name="destination">

        <label>Category</label>
        <select name="category_id">
            <?php mysqli_data_seek($categories, 0); ?>
            <?php while ($c = mysqli_fetch_assoc($categories)): ?>
                <option value="<?php echo $c['category_id']; ?>"><?php echo htmlspecialchars($c['category_name']); ?></option>
            <?php endwhile; ?>
        </select>

        <label>Price (NPR)</label>
        <input type="number" name="price" step="0.01" required>

        <label>Duration (days)</label>
        <input type="number" name="duration_days" required>

        <button type="submit" name="add_package">Add Package</button>
    </form>
</div>

<table class="data-table">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Destination</th>
        <th>Category</th>
        <th>Price</th>
        <th>Days</th>
        <th>Action</th>
    </tr>
    <?php while ($pkg = mysqli_fetch_assoc($packages)): ?>
        <tr>
            <td><?php echo $pkg['package_id']; ?></td>
            <td><?php echo htmlspecialchars($pkg['package_name']); ?></td>
            <td><?php echo htmlspecialchars($pkg['destination']); ?></td>
            <td><?php echo htmlspecialchars($pkg['category_name']); ?></td>
            <td>NPR <?php echo number_format($pkg['price']); ?></td>
            <td><?php echo $pkg['duration_days']; ?></td>
            <td>
                <a href="edit_package.php?id=<?php echo $pkg['package_id']; ?>">Edit</a> |
                <a href="manage_packages.php?delete=<?php echo $pkg['package_id']; ?>" onclick="return confirm('Delete this package?');">Delete</a>
            </td>
        </tr>
    <?php endwhile; ?>
</table>

<?php include '../includes/footer.php'; ?>