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

<h2>Edit Account</h2>

<form method="post" action="account_edit_q.php">
    <input type="hidden" name="id" value="<?php echo $id; ?>">
    <input type="text" name="account_name" class="form-control mb-2" value="<?php echo $row['account_name']; ?>" required>
    <select name="account_type" class="form-select mb-2">
        <option <?php if ($row['account_type'] == 'Cash') { echo "selected"; } ?>>Cash</option>
        <option <?php if ($row['account_type'] == 'Bank') { echo "selected"; } ?>>Bank</option>
        <option <?php if ($row['account_type'] == 'Wallet') { echo "selected"; } ?>>Wallet</option>
    </select>
    <input type="number" name="initial_balance" class="form-control mb-2" step="0.001" value="<?php echo $row['initial_balance']; ?>" required>
    <input type="submit" value="Save" class="btn btn-success">
</form>

</div>
</body>
</html>