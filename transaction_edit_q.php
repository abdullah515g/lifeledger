<?php
include("config.php");
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$id = (int)$_POST['id'];
$account_id = (int)$_POST['account_id'];
$category_id = (int)$_POST['category_id'];
$amount = $_POST['amount'];
$date = $_POST['transaction_date'];
$description = $_POST['description'];

$result = mysqli_query($conn, "SELECT * FROM accounts WHERE account_id='$account_id' AND user_id='$user_id'");

if (mysqli_num_rows($result) == 1 && $amount > 0) {
    mysqli_query($conn, "UPDATE transactions SET account_id='$account_id', category_id='$category_id',
                         amount='$amount', transaction_date='$date', description='$description'
                         WHERE transaction_id='$id'
                         AND account_id IN (SELECT account_id FROM accounts WHERE user_id='$user_id')");
    $owner = mysqli_query($conn, "SELECT t.transaction_id FROM transactions t
                                  JOIN accounts a ON t.account_id = a.account_id
                                  WHERE t.transaction_id='$id' AND a.user_id='$user_id'");
    if (mysqli_num_rows($owner) == 1) {
        mysqli_query($conn, "DELETE FROM transaction_tags WHERE transaction_id='$id'");
        if (isset($_POST['tags'])) {
            foreach ($_POST['tags'] as $tag) {
                $tag = (int)$tag;
                mysqli_query($conn, "INSERT INTO transaction_tags (transaction_id, tag_id) VALUES ('$id', '$tag')");
            }
        }
    }
    header("Location: transactions.php?updated=1");
} else {
    header("Location: transactions.php");
}
exit();
