<?php
session_start();
include "db.php";

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM tutors WHERE email='$email'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 1) {

    $row = mysqli_fetch_assoc($result);

    if (password_verify($password, $row['password'])) {

        $_SESSION['tutor_name'] = $row['fullname'];
        header("Location: tutor_dashboard.php");

    } else {
     echo "<script>alert('Invalid email or password'); window.history.back();</script>";
    }

} else {
    
    echo "<script>alert('Account not found. Please register.'); window.history.back();</script>";

}
?>
