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

<h2>Edit Transaction</h2>

<form method="post" action="transaction_edit_q.php">
    <input type="hidden" name="id" value="<?php echo $id; ?>">
    <select name="account_id" class="form-select mb-2" required>
        <?php
        $result = mysqli_query($conn, "SELECT * FROM accounts WHERE user_id='$user_id'");
        while ($row = mysqli_fetch_assoc($result)) {
            $selected = "";
            if ($row['account_id'] == $t['account_id']) {
                $selected = "selected";
            }
            echo "<option value='" . $row['account_id'] . "' $selected>" . $row['account_name'] . "</option>";
        }
        ?>
    </select>
    <select name="category_id" class="form-select mb-2" required>
        <?php
        $result = mysqli_query($conn, "SELECT * FROM categories ORDER BY category_type ASC");
        while ($row = mysqli_fetch_assoc($result)) {
            $selected = "";
            if ($row['category_id'] == $t['category_id']) {
                $selected = "selected";
            }
            echo "<option value='" . $row['category_id'] . "' $selected>" . $row['category_type'] . " - " . $row['category_name'] . "</option>";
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
            $tag_id = $row['tag_id'];
            $check = mysqli_query($conn, "SELECT * FROM transaction_tags WHERE transaction_id='$id' AND tag_id='$tag_id'");
            $checked = "";
            if (mysqli_num_rows($check) == 1) {
                $checked = "checked";
            }
            echo "<label class='me-3'><input type='checkbox' name='tag$tag_id' $checked> " . $row['tag_name'] . "</label>";
        }
        ?>
    </div>
    <input type="submit" value="Save" class="btn btn-success">
</form>

</div>
</body>
</html>
