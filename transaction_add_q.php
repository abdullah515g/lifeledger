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

    // the new transaction has the biggest id in this account
    $result = mysqli_query($conn, "SELECT MAX(transaction_id) AS new_id FROM transactions WHERE account_id='$account_id'");
    $row = mysqli_fetch_assoc($result);
    $id = $row['new_id'];

    $tags = mysqli_query($conn, "SELECT * FROM tags");
    while ($tag = mysqli_fetch_assoc($tags)) {
        $tag_id = $tag['tag_id'];
        if (isset($_POST["tag$tag_id"])) {
            mysqli_query($conn, "INSERT INTO transaction_tags (transaction_id, tag_id) VALUES ('$id', '$tag_id')");
        }
    }
    header("Location: transactions.php?success=1");
} else {
    header("Location: transaction_form.php");
}
exit();
?>
