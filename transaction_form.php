<?php
include("header.php");
include("config.php");
$user_id = $_SESSION['user_id'];
?>

<h2>Add Transaction</h2>

<form method="post" action="transaction_add_q.php">
    <select name="account_id" class="form-select mb-2" required>
        <?php
        $result = mysqli_query($conn, "SELECT * FROM accounts WHERE user_id='$user_id'");
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<option value='" . $row['account_id'] . "'>" . $row['account_name'] . "</option>";
        }
        ?>
    </select>
    <select name="category_id" class="form-select mb-2" required>
        <?php
        $result = mysqli_query($conn, "SELECT * FROM categories ORDER BY category_type ASC");
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<option value='" . $row['category_id'] . "'>" . $row['category_type'] . " - " . $row['category_name'] . "</option>";
        }
        ?>
    </select>
    <input type="number" name="amount" class="form-control mb-2" step="0.001" min="0.001" placeholder="Amount" required>
    <input type="date" name="transaction_date" class="form-control mb-2" required>
    <input type="text" name="description" class="form-control mb-2" placeholder="Description">
    <div class="mb-2">
        <?php
        $result = mysqli_query($conn, "SELECT * FROM tags");
        while ($row = mysqli_fetch_assoc($result)) {
            $tag_id = $row['tag_id'];
            echo "<label class='me-3'><input type='checkbox' name='tag$tag_id'> " . $row['tag_name'] . "</label>";
        }
        ?>
    </div>
    <input type="submit" value="Save" class="btn btn-success">
</form>

</div>
</body>
</html>
