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

if ($_SERVER['REQUEST_METHOD'] == 'POST') {                              //Check whether this page was accessed/submitted using the POST method.
    $name = trim($_POST['package_name']);
    $desc = trim($_POST['description']);
    $price = (float)$_POST['price'];
    $duration = (int)$_POST['duration_days'];
    $destination = trim($_POST['destination']);
    $category_id = (int)$_POST['category_id'];

    if (empty($name) || $price <= 0 || $duration <= 0) {                                      //checks whether the NAME is empty or price/duration is less than 0 or negative.
        $error = "Please fill all fields correctly.";
    } else {
        $sql = "UPDATE travel_package SET
                package_name='$name', description='$desc', price=$price,
                duration_days=$duration, destination='$destination', category_id=$category_id
                WHERE package_id=$id";                                                         //specifies the package to update based on the package_id.
        if (mysqli_query($conn, $sql)) {   
            $success = "Package updated.";
        } else {
            $error = "Update failed.";
        }
    }
}

$pkg_result = mysqli_query($conn, "SELECT * FROM travel_package WHERE package_id=$id"); //get the package information
if (mysqli_num_rows($pkg_result) == 0) {
    echo "Package not found.";
    exit();
}
$pkg = mysqli_fetch_assoc($pkg_result);   //get package inf as an array

$categories = mysqli_query($conn, "SELECT * FROM category ORDER BY category_name");   //get all categories from category table

include '../includes/header.php';
?>

<div class="form-box">
    <h2>Edit Package</h2>

    <?php if ($error): ?><p class="alert-error"><?php echo $error; ?></p><?php endif; ?>
    <?php if ($success): ?><p class="alert-success"><?php echo $success; ?></p><?php endif; ?>

    <form method="POST" action="edit_package.php?id=<?php echo $id; ?>">
        <label>Package Name</label>
        <input type="text" name="package_name" value="<?php echo htmlspecialchars($pkg['package_name']); ?>" required>

        <label>Description</label>
        <textarea name="description" rows="3"><?php echo htmlspecialchars($pkg['description']); ?></textarea>

        <label>Destination</label>
        <input type="text" name="destination" value="<?php echo htmlspecialchars($pkg['destination']); ?>">

        <label>Category</label> 
        <select name="category_id">
            <?php while ($c = mysqli_fetch_assoc($categories)): ?>  //get catagories one by one from database.
                <option value="<?php echo $c['category_id']; ?>" <?php if ($c['category_id'] == $pkg['category_id']) echo 'selected'; ?>>
                    <?php echo htmlspecialchars($c['category_name']); ?>  //display category name
                </option>
            <?php endwhile; ?>
        </select>

        <label>Price (NPR)</label>
        <input type="number" name="price" step="0.01" value="<?php echo $pkg['price']; ?>" required>

        <label>Duration (days)</label>
        <input type="number" name="duration_days" value="<?php echo $pkg['duration
        _days']; ?>" required>

        <button type="submit">Save Changes</button>
    </form>
    <a href="manage_packages.php">Back to package list</a>
</div>

<?php include '../includes/footer.php'; ?>