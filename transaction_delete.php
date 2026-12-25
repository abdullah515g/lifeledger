<?php
include("config.php");
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$id = (int)$_GET['id'];

mysqli_query($conn, "DELETE FROM transactions WHERE transaction_id='$id'
                     AND account_id IN (SELECT account_id FROM accounts WHERE user_id='$user_id')");
header("Location: transactions.php?deleted=1");
exit();
?>