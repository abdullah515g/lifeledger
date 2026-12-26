<?php
include("config.php");
session_start();

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE email='$email' AND password_hash='$password'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 1) {
    $row = mysqli_fetch_assoc($result);
    $_SESSION['user_id'] = $row['user_id'];
    $_SESSION['full_name'] = $row['full_name'];
    header("Location: dashboard.php");
} else {
    header("Location: login.php?error=1");
}
exit();
?>