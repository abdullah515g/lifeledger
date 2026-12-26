<?php
include("config.php");
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$id = (int)$_POST['id'];
$name = $_POST['account_name'];
$type = $_POST['account_type'];
$balance = $_POST['initial_balance'];

$result = mysqli_query($conn, "SELECT * FROM accounts WHERE user_id='$user_id' AND account_name='$name'");
$row = mysqli_fetch_assoc($result);

// the name is used by another account
if ($row && $row['account_id'] != $id) {
    header("Location: accounts.php?error=1");
} else {
    mysqli_query($conn, "UPDATE accounts SET account_name='$name', account_type='$type', initial_balance='$balance'
                         WHERE account_id='$id' AND user_id='$user_id'");
    header("Location: accounts.php?updated=1");
}
exit();
?>