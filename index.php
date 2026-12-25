<?php
include("header.php");
include("config.php");
$user_id = $_SESSION['user_id'];

$result = mysqli_query($conn, "SELECT IFNULL(SUM(initial_balance), 0) AS total FROM accounts WHERE user_id='$user_id'");
$row = mysqli_fetch_assoc($result);
$opening = $row['total'];

$income = 0;
$expense = 0;

$sql = "SELECT c.category_type, SUM(t.amount) AS total
        FROM transactions t
        JOIN accounts a ON t.account_id = a.account_id
        JOIN categories c ON t.category_id = c.category_id
        WHERE a.user_id='$user_id'
        GROUP BY c.category_type";
$result = mysqli_query($conn, $sql);
while ($row = mysqli_fetch_assoc($result)) {
    if ($row['category_type'] == 'Income') {
        $income = $row['total'];
    } else {
        $expense = $row['total'];
    }
}

$balance = $opening + $income - $expense;
?>

<h2>Welcome, <?php echo $_SESSION['full_name']; ?></h2>

<table class="table">
    <tr><th>Total balance</th><th>Income</th><th>Expenses</th></tr>
    <tr>
        <td><?php echo number_format($balance, 3); ?> JD</td>
        <td class="text-success"><?php echo number_format($income, 3); ?> JD</td>
        <td class="text-danger"><?php echo number_format($expense, 3); ?> JD</td>
    </tr>
</table>

</div>
</body>
</html>