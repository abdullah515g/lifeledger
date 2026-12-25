<?php
include("header.php");
include("config.php");
$user_id = $_SESSION['user_id'];
?>

<h2>Transactions</h2>

<?php
if (isset($_GET['success'])) {
    echo "<p class='alert alert-success'>Transaction added</p>";
}
if (isset($_GET['updated'])) {
    echo "<p class='alert alert-success'>Transaction updated</p>";
}
if (isset($_GET['deleted'])) {
    echo "<p class='alert alert-success'>Transaction deleted</p>";
}
?>

<a href="transaction_form.php" class="btn btn-success">Add transaction</a>

<table class="table mt-4">
    <tr>
        <th>Date</th>
        <th>Account</th>
        <th>Category</th>
        <th>Type</th>
        <th>Amount</th>
        <th>Description</th>
        <th>Tags</th>
        <th>Actions</th>
    </tr>
    <?php
    $sql = "SELECT t.*, a.account_name, c.category_name, c.category_type
            FROM transactions t
            JOIN accounts a ON t.account_id = a.account_id
            JOIN categories c ON t.category_id = c.category_id
            WHERE a.user_id='$user_id'
            ORDER BY t.transaction_date DESC";
    $result = mysqli_query($conn, $sql);
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>" . $row['transaction_date'] . "</td>";
        echo "<td>" . $row['account_name'] . "</td>";
        echo "<td>" . $row['category_name'] . "</td>";
        echo "<td>" . $row['category_type'] . "</td>";
        echo "<td>" . $row['amount'] . "</td>";
        echo "<td>" . $row['description'] . "</td>";
                $tid = $row['transaction_id'];
        $tags = mysqli_query($conn, "SELECT g.tag_name FROM transaction_tags tt
                                     JOIN tags g ON tt.tag_id = g.tag_id
                                     WHERE tt.transaction_id='$tid'");
        echo "<td>";
        while ($g = mysqli_fetch_assoc($tags)) {
            echo $g['tag_name'] . " ";
        }
        echo "</td>";
        echo "<td><a href='transaction_edit.php?id=" . $row['transaction_id'] . "'>Edit</a> | ";
        echo "<a href='transaction_delete.php?id=" . $row['transaction_id'] . "' onclick=\"return confirm('Delete?')\">Delete</a></td>";
        echo "</tr>";
    }
    ?>
</table>

</div>
</body>

</html>