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
    // shortcut: reads the transactions of all users, slow if the table gets very big
    $result = mysqli_query($conn, "SELECT * FROM transactions ORDER BY transaction_date DESC");
    while ($t = mysqli_fetch_assoc($result)) {
        $id = $t['transaction_id'];
        $account_id = $t['account_id'];
        $category_id = $t['category_id'];

        $acc = mysqli_query($conn, "SELECT * FROM accounts WHERE account_id='$account_id' AND user_id='$user_id'");
        if (mysqli_num_rows($acc) == 1) {
            $a = mysqli_fetch_assoc($acc);

            $cat = mysqli_query($conn, "SELECT * FROM categories WHERE category_id='$category_id'");
            $c = mysqli_fetch_assoc($cat);

            echo "<tr>";
            echo "<td>" . $t['transaction_date'] . "</td>";
            echo "<td>" . $a['account_name'] . "</td>";
            echo "<td>" . $c['category_name'] . "</td>";
            echo "<td>" . $c['category_type'] . "</td>";
            echo "<td>" . $t['amount'] . "</td>";
            echo "<td>" . $t['description'] . "</td>";
            echo "<td>";
            $links = mysqli_query($conn, "SELECT * FROM transaction_tags WHERE transaction_id='$id'");
            while ($link = mysqli_fetch_assoc($links)) {
                $tag_id = $link['tag_id'];
                $tags = mysqli_query($conn, "SELECT * FROM tags WHERE tag_id='$tag_id'");
                $tag = mysqli_fetch_assoc($tags);
                echo $tag['tag_name'] . " ";
            }
            echo "</td>";
            echo "<td><a href='transaction_edit.php?id=$id'>Edit</a> | ";
            echo "<a href='transaction_delete.php?id=$id'>Delete</a></td>";
            echo "</tr>";
        }
    }
    ?>
</table>

</div>
</body>
</html>
