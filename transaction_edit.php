<?php
include("header.php");
include("config.php");
$user_id = $_SESSION['user_id'];
$id = (int)$_GET['id'];

$result = mysqli_query($conn, "SELECT t.* FROM transactions t
                               JOIN accounts a ON t.account_id = a.account_id
                               WHERE t.transaction_id='$id' AND a.user_id='$user_id'");
$t = mysqli_fetch_assoc($result);
if (!$t) {
    die("Transaction not found");
}
?>

<h2>Edit Transaction</h2>

<form method="post" action="transaction_edit_q.php">
    <input type="hidden" name="id" value="<?php echo $id; ?>">
    <select name="account_id" class="form-select mb-2" required>
        <?php
        $result = mysqli_query($conn, "SELECT * FROM accounts WHERE user_id='$user_id'");
        while ($row = mysqli_fetch_assoc($result)) {
            $sel = $row['account_id'] == $t['account_id'] ? "selected" : "";
            echo "<option value='" . $row['account_id'] . "' $sel>" . $row['account_name'] . "</option>";
        }
        ?>
    </select>
    <select name="category_id" class="form-select mb-2" required>
        <?php
        foreach (['Income', 'Expense'] as $type) {
            echo "<optgroup label='$type'>";
            $result = mysqli_query($conn, "SELECT * FROM categories WHERE category_type='$type'");
            while ($row = mysqli_fetch_assoc($result)) {
                $sel = $row['category_id'] == $t['category_id'] ? "selected" : "";
                echo "<option value='" . $row['category_id'] . "' $sel>" . $row['category_name'] . "</option>";
            }
            echo "</optgroup>";
        }
        ?>
    </select>
    <input type="number" name="amount" class="form-control mb-2" step="0.001" min="0.001" value="<?php echo $t['amount']; ?>" required>
    <input type="date" name="transaction_date" class="form-control mb-2" value="<?php echo $t['transaction_date']; ?>" required>
    <input type="text" name="description" class="form-control mb-2" value="<?php echo $t['description']; ?>">
    <div class="mb-2">
        <?php
        $result = mysqli_query($conn, "SELECT * FROM tags");
        while ($row = mysqli_fetch_assoc($result)) {
            $tag = $row['tag_id'];
            $check = mysqli_query($conn, "SELECT * FROM transaction_tags WHERE transaction_id='$id' AND tag_id='$tag'");
            $checked = mysqli_num_rows($check) > 0 ? "checked" : "";
            echo "<label class='me-3'><input type='checkbox' name='tags[]' value='$tag' $checked> " . $row['tag_name'] . "</label>";
        }
        ?>
    </div>
    <input type="submit" value="Save" class="btn btn-success">
</form>

</div>
</body>

</html>