<?php
include("config.php");
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$id = (int)$_POST['id'];

$result = mysqli_query($conn, "SELECT * FROM transactions WHERE transaction_id='$id'");
$t = mysqli_fetch_assoc($result);
if (!$t) {
    die("Transaction not found");
}

$account_id = $t['account_id'];
$check = mysqli_query($conn, "SELECT * FROM accounts WHERE account_id='$account_id' AND user_id='$user_id'");

if (mysqli_num_rows($check) == 1) {
    mysqli_query($conn, "DELETE FROM transactions WHERE transaction_id='$id'");
    header("Location: transactions.php?deleted=1");
} else {
    header("Location: transactions.php");
}
exit();
?>
