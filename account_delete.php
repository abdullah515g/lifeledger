<?php
include("header.php");
include("config.php");
$user_id = $_SESSION['user_id'];
$id = (int)$_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM accounts WHERE account_id='$id' AND user_id='$user_id'");
$row = mysqli_fetch_assoc($result);
if (!$row) {
    die("Account not found");
}
?>

<h2>Are you sure you want to delete this account?</h2>
<p><strong>Name:</strong> <?php echo $row['account_name']; ?></p>
<p><strong>Type:</strong> <?php echo $row['account_type']; ?></p>

<form method="post" action="account_delete_q.php">
    <input type="hidden" name="id" value="<?php echo $id; ?>">
    <input type="submit" value="Delete" class="btn btn-danger">
    <a href="accounts.php" class="btn btn-secondary">Cancel</a>
</form>

</div>
</body>

</html>