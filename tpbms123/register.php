<?php
session_start();
include 'includes/db_connect.php';

// Secret token so other websites can't submit this form
if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}
function post_value($key) {
    return isset($_POST[$key]) && is_string($_POST[$key]) ? $_POST[$key] : '';
}

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!hash_equals($_SESSION['csrf'], post_value('csrf'))) {
        http_response_code(403);
        exit('Form expired. Go back, refresh the page and try again.');
    }
    $username = trim(post_value('username'));
    $password = post_value('password');
    $confirm_password = post_value('confirm_password');
    $name = trim(post_value('name'));
    $email = trim(post_value('email'));
    $phone = trim(post_value('phone'));

    // basic validation
    if (empty($username) || empty($password) || empty($name) || empty($email)  || empty($phone)) {
        $error = "Please fill in all required fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } elseif (strlen($password) < 6) {
        $error = "Password should be at least 6 characters.";
    } else {
        // check if username or email already used
        $check = mysqli_prepare($conn, 'SELECT * FROM users WHERE username = ? OR email = ?');
        mysqli_stmt_bind_param($check, 'ss', $username, $email);
        mysqli_stmt_execute($check);
        $check_result = mysqli_stmt_get_result($check);

        if (mysqli_num_rows($check_result) > 0) {
            $error = "Username or email already registered.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $stmt = mysqli_prepare($conn, "INSERT INTO users (username, password, name, email, phone, role)
                    VALUES (?, ?, ?, ?, ?, 'customer')");
            mysqli_stmt_bind_param($stmt, 'sssss', $username, $hashed_password, $name, $email, $phone);

            if (mysqli_stmt_execute($stmt)) {
                $success = "Registration successful! You can now login.";
            } else {
                $error = "Something went wrong. Try again.";
            }
        }
    }
}

include 'includes/header.php';
?>

<div class="account-layout">
    <div class="account-photo"><img src="<?php echo $base; ?>/assets/images/pokhara.jpg" alt=""><span>Nepal travel collection</span></div>
<div class="form-box">
    <h2>Create an Account</h2>

    <?php if ($error): ?>
        <p class="alert-error"><?php echo $error; ?></p>
    <?php endif; ?>
    <?php if ($success): ?>
        <p class="alert-success"><?php echo $success; ?> <a href="login.php">Login here</a></p>
    <?php endif; ?>

    <form method="POST" action="register.php">
        <input type="hidden" name="csrf" value="<?php echo $_SESSION['csrf']; ?>">
        <label>Full Name</label>
        <input type="text" name="name" value="<?php echo $success ? '' : htmlspecialchars(post_value('name')); ?>" required>

        <label>Username</label>
        <input type="text" name="username" value="<?php echo $success ? '' : htmlspecialchars(post_value('username')); ?>" required>

        <label>Email</label>
        <input type="email" name="email" value="<?php echo $success ? '' : htmlspecialchars(post_value('email')); ?>" required>

        <label>Phone</label>
        <input type="text" name="phone" value="<?php echo $success ? '' : htmlspecialchars(post_value('phone')); ?>" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <label>Confirm Password</label>
        <input type="password" name="confirm_password" required>

        <button type="submit">Register</button>
    </form>
    <p>Already have an account? <a href="login.php">Login</a></p>
</div>

</div><!-- account layout -->
<?php include 'includes/footer.php'; ?>