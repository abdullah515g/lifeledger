<?php
include("header.php");
include("config.php");
$user_id = $_SESSION['user_id'];
?>

<h2>Accounts</h2>

<?php
if (isset($_GET['success'])) {
    echo "<p class='alert alert-success'>Account added</p>";
}
if (isset($_GET['error'])) {
    echo "<p class='alert alert-danger'>Account name already exists</p>";
}
if (isset($_GET['updated'])) {
    echo "<p class='alert alert-success'>Account updated</p>";
}
if (isset($_GET['deleted'])) {
    echo "<p class='alert alert-success'>Account deleted</p>";
}
if (isset($_GET['used'])) {
    echo "<p class='alert alert-danger'>Account has transactions, cannot delete</p>";
}
?>

<form method="post" action="account_add_q.php">
    <input type="text" name="account_name" class="form-control mb-2" placeholder="Account name" required>
    <select name="account_type" class="form-select mb-2">
        <option>Cash</option>
        <option>Bank</option>
        <option>Wallet</option>
    </select>
    <input type="number" name="initial_balance" class="form-control mb-2" step="0.001" placeholder="Opening balance" required>
    <input type="submit" value="Add" class="btn btn-success">
</form>

<table class="table mt-4">
    <tr>
        <th>Name</th>
        <th>Type</th>
        <th>Opening balance</th>
    </tr>
    <?php
    $result = mysqli_query($conn, "SELECT * FROM accounts WHERE user_id='$user_id'");
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>" . $row['account_name'] . "</td>";
        echo "<td>" . $row['account_type'] . "</td>";
        echo "<td>" . $row['initial_balance'] . "</td>";
         echo "<td><a href='account_edit.php?id=" . $row['account_id'] . "'>Edit</a> | ";
        echo "<a href='account_delete.php?id=" . $row['account_id'] . "' onclick=\"return confirm('Delete?')\">Delete</a></td>";
        echo "</tr>";
       
    }
    ?>
</table>

</div>
</body>

</html>