<?php
include("config.php");
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$account_id = (int)$_POST['account_id'];
$category_id = (int)$_POST['category_id'];
$amount = $_POST['amount'];
$date = $_POST['transaction_date'];
$description = $_POST['description'];

$result = mysqli_query($conn, "SELECT * FROM accounts WHERE account_id='$account_id' AND user_id='$user_id'");

if (mysqli_num_rows($result) == 1 && $amount > 0) {
    mysqli_query($conn, "INSERT INTO transactions (account_id, category_id, amount, transaction_date, description)
                         VALUES ('$account_id', '$category_id', '$amount', '$date', '$description')");
    header("Location: transactions.php?success=1");
} else {
    header("Location: transaction_form.php");
}
exit();
?>