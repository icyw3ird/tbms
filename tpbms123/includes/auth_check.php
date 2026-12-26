<?php
// call session_start() before including this file
// checks if user is logged in, and optionally checks for a required role

function require_login() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: /login.php");
        exit();
    }
}

function require_admin() {
    require_login();
    if ($_SESSION['role'] !== 'admin') {
        echo "Access denied. Admins only.";
        exit();
    }
}
?>