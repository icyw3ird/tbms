<?php
// basic db connection using mysqli
$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "tpbms";

$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);  //this line connect  php to mysql.

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error()); //    shows the actual connection error.
}
?>
