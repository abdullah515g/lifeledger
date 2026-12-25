<?php
include("config.php");
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$name = $_POST['account_name'];
$type = $_POST['account_type'];
$balance = $_POST['initial_balance'];

$result = mysqli_query($conn, "SELECT * FROM accounts WHERE user_id='$user_id' AND account_name='$name'");

if (mysqli_num_rows($result) > 0) {
    header("Location: accounts.php?error=1");
} else {
    mysqli_query($conn, "INSERT INTO accounts (user_id, account_name, account_type, initial_balance)
                         VALUES ('$user_id', '$name', '$type', '$balance')");
    header("Location: accounts.php?success=1");
}
exit();
?>