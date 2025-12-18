


<?php
$host = "localhost";
$user = "root";
$pass = "";          // EMPTY password
$db   = "unicconnect";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Database connection failed");
}
?>
