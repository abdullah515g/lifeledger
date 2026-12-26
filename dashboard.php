<?php
include("header.php");
include("config.php");
$user_id = $_SESSION['user_id'];

$balance = 0;
$income = 0;
$expense = 0;
$accounts_list = "";

$accounts = mysqli_query($conn, "SELECT * FROM accounts WHERE user_id='$user_id'");
while ($a = mysqli_fetch_assoc($accounts)) {
    $account_id = $a['account_id'];
    $total = (float)$a['initial_balance'];

    $result = mysqli_query($conn, "SELECT * FROM transactions WHERE account_id='$account_id'");
    while ($t = mysqli_fetch_assoc($result)) {
        $category_id = $t['category_id'];
        $cat = mysqli_query($conn, "SELECT * FROM categories WHERE category_id='$category_id'");
        $c = mysqli_fetch_assoc($cat);

        if ($c['category_type'] == 'Income') {
            $total = $total + $t['amount'];
            $income = $income + $t['amount'];
        } else {
            $total = $total - $t['amount'];
            $expense = $expense + $t['amount'];
        }
    }
    $balance = $balance + $total;

    $accounts_list .= "<div class='d-flex justify-content-between align-items-center border-top py-2'>";
    $accounts_list .= "<div>" . $a['account_name'];
    $accounts_list .= "<div class='text-secondary small'>" . $a['account_type'] . "</div></div>";
    $accounts_list .= "<span class='fw-bold'>" . $total . " JD</span>";
    $accounts_list .= "</div>";
}
if ($accounts_list == "") {
    $accounts_list = "<p class='text-secondary mb-0'>No accounts yet</p>";
}
?>

<h2 class="h4 mb-3">Welcome, <?php echo $_SESSION['full_name']; ?></h2>

<div class="card mb-3">
    <div class="card-body">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <div class="text-secondary">Total balance</div>
                <div class="fs-1 fw-bold"><?php echo $balance; ?> JD</div>
            </div>
            <a href="transaction_form.php" class="btn btn-success">+ Add transaction</a>
        </div>
        <div class="d-flex gap-5 mt-3">
            <div>
                <div class="text-secondary">Income</div>
                <div class="text-success fw-bold"><?php echo $income; ?> JD</div>
            </div>
            <div>
                <div class="text-secondary">Expenses</div>
                <div class="text-danger fw-bold"><?php echo $expense; ?> JD</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <span class="fw-bold">Recent transactions</span>
                    <a href="transactions.php" class="text-success">View all</a>
                </div>
                <?php
                $i = 0;
                $result = mysqli_query($conn, "SELECT * FROM transactions ORDER BY transaction_date DESC");
                while ($t = mysqli_fetch_assoc($result)) {
                    $account_id = $t['account_id'];
                    $category_id = $t['category_id'];

                    $check = mysqli_query($conn, "SELECT * FROM accounts WHERE account_id='$account_id' AND user_id='$user_id'");
                    if (mysqli_num_rows($check) == 1 && $i < 5) {
                        $cat = mysqli_query($conn, "SELECT * FROM categories WHERE category_id='$category_id'");
                        $c = mysqli_fetch_assoc($cat);

                        if ($c['category_type'] == 'Income') {
                            $color = "text-success";
                            $sign = "+";
                        } else {
                            $color = "text-danger";
                            $sign = "-";
                        }
                        echo "<div class='d-flex justify-content-between align-items-center border-top py-2'>";
                        echo "<div>" . $c['category_name'];
                        echo "<div class='text-secondary small'>" . $t['transaction_date'] . " " . $t['description'] . "</div></div>";
                        echo "<span class='fw-bold $color'>" . $sign . $t['amount'] . "</span>";
                        echo "</div>";
                        $i++;
                    }
                }
                if ($i == 0) {
                    echo "<p class='text-secondary mb-0'>No transactions yet</p>";
                }
                ?>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <span class="fw-bold">My accounts</span>
                    <a href="accounts.php" class="text-success">Manage</a>
                </div>
                <?php echo $accounts_list; ?>
            </div>
        </div>
    </div>
</div>

</div>
</body>
</html>
