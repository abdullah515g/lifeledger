<?php
include("header.php");
include("config.php");
$user_id = $_SESSION['user_id'];
$id = (int)$_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM transactions WHERE transaction_id='$id'");
$t = mysqli_fetch_assoc($result);
if (!$t) {
    die("Transaction not found");
}

$account_id = $t['account_id'];
$check = mysqli_query($conn, "SELECT * FROM accounts WHERE account_id='$account_id' AND user_id='$user_id'");
if (mysqli_num_rows($check) == 0) {
    die("Transaction not found");
}
?>

<h2>Are you sure you want to delete this transaction?</h2>
<p><strong>Date:</strong> <?php echo $t['transaction_date']; ?></p>
<p><strong>Amount:</strong> <?php echo $t['amount']; ?> JD</p>
<p><strong>Description:</strong> <?php echo $t['description']; ?></p>

<form method="post" action="transaction_delete_q.php">
    <input type="hidden" name="id" value="<?php echo $id; ?>">
    <input type="submit" value="Delete" class="btn btn-danger">
    <a href="transactions.php" class="btn btn-secondary">Cancel</a>
</form>

</div>
</body>
</html>
