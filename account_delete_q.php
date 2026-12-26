<?php
include("config.php");
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$id = (int)$_POST['id'];

$result = mysqli_query($conn, "SELECT * FROM transactions WHERE account_id='$id'");

if (mysqli_num_rows($result) > 0) {
    header("Location: accounts.php?used=1");
} else {
    mysqli_query($conn, "DELETE FROM accounts WHERE account_id='$id' AND user_id='$user_id'");
    header("Location: accounts.php?deleted=1");
}
exit();
?>
