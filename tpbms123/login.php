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

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!hash_equals($_SESSION['csrf'], post_value('csrf'))) {
        http_response_code(403);
        exit('Form expired. Go back, refresh the page and try again.');
    }
    $username = trim(post_value('username'));
    $password = post_value('password');

    if (empty($username) || empty($password)) {
        $error = "Please enter both username and password.";
    } else {
        $stmt = mysqli_prepare($conn, 'SELECT * FROM users WHERE username = ?');
        mysqli_stmt_bind_param($stmt, 's', $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($result && mysqli_num_rows($result) == 1) {
            $user = mysqli_fetch_assoc($result);

            if (password_verify($password, $user['password'])) {
                // login success: new session ID, then set session vars
                session_regenerate_id(true);
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['name'] = $user['name'];
                $_SESSION['role'] = $user['role'];

                if ($user['role'] == 'admin') {
                    header("Location: admin/dashboard.php");
                } else {
                    header("Location: customer/browse_packages.php");
                }
                exit();
            } else {
                $error = "Incorrect username or password.";
            }
        } else {
            $error = "Incorrect username or password.";
        }
    }
}

include 'includes/header.php';
?>

<div class="account-layout">
    <div class="account-photo"><img src="<?php echo $base; ?>/assets/images/annapurna-panorama.jpg" alt=""><span>Nepal travel collection</span></div>
<div class="form-box">
    <h2>Login</h2>

    <?php if ($error): ?>
        <p class="alert-error"><?php echo $error; ?></p>
    <?php endif; ?>

    <form method="POST" action="login.php">
        <input type="hidden" name="csrf" value="<?php echo $_SESSION['csrf']; ?>">
        <label>Username</label>
        <input type="text" name="username" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit">Login</button>
    </form>
    <p>Don't have an account? <a href="register.php">Register here</a></p>
</div>

</div><!-- account layout -->
<?php include 'includes/footer.php'; ?>