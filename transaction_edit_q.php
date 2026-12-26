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

$result = mysqli_query($conn, "SELECT * FROM transactions WHERE transaction_id='$id'");
$t = mysqli_fetch_assoc($result);
if (!$t) {
    die("Transaction not found");
}

// the old account and the new account must both belong to the user
$old_account = $t['account_id'];
$old = mysqli_query($conn, "SELECT * FROM accounts WHERE account_id='$old_account' AND user_id='$user_id'");
$new = mysqli_query($conn, "SELECT * FROM accounts WHERE account_id='$account_id' AND user_id='$user_id'");

if (mysqli_num_rows($old) == 1 && mysqli_num_rows($new) == 1 && $amount > 0) {
    mysqli_query($conn, "UPDATE transactions SET account_id='$account_id', category_id='$category_id',
                         amount='$amount', transaction_date='$date', description='$description'
                         WHERE transaction_id='$id'");

    mysqli_query($conn, "DELETE FROM transaction_tags WHERE transaction_id='$id'");
    $tags = mysqli_query($conn, "SELECT * FROM tags");
    while ($tag = mysqli_fetch_assoc($tags)) {
        $tag_id = $tag['tag_id'];
        if (isset($_POST["tag$tag_id"])) {
            mysqli_query($conn, "INSERT INTO transaction_tags (transaction_id, tag_id) VALUES ('$id', '$tag_id')");
        }
    }
    header("Location: transactions.php?updated=1");
} else {
    header("Location: transactions.php");
}
exit();
?>
