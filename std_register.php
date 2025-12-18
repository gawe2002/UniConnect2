
<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullname = trim($_POST["fullname"]);
    $mobile = trim($_POST["mobile_num"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"]; 

    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Invalid email format'); window.history.back();</script>";
        exit;
    }

    if (!preg_match("/^[0-9]{10}$/", $mobile)) {
        echo "<script>alert('Mobile number must be 10 digits'); window.history.back();</script>";
        exit;
    }

    
    if (strlen($password) < 6) {
        echo "<script>alert('Password must be at least 6 characters'); window.history.back();</script>";
        exit;
    }

    
    if ($password !== $confirm_password) {
        echo "<script>alert('Passwords do not match'); window.history.back();</script>";
        exit;
    }

    
    $check = "SELECT email FROM student WHERE email='$email'";
    $result = mysqli_query($conn, $check);

    if (mysqli_num_rows($result) > 0) {
        echo "<script>alert('Email already registered'); window.history.back();</script>";
        exit;
    }

    
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    
    $sql = "INSERT INTO student (fullname, mobile_num, email, password)
            VALUES ('$fullname', '$mobile', '$email', '$hashed_password')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Registration successful!'); window.location='student_signin.html';</script>";
    } else {
        echo "<script>alert('Registration failed'); window.history.back();</script>";
    }
}
?>
