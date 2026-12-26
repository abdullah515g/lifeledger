<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LifeLedger</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>

<body>
    <nav class="navbar navbar-expand bg-white border-bottom">
        <div class="container">
            <a class="navbar-brand" href="index.php">LifeLedger</a>
            <div class="navbar-nav align-items-center">
                <a class="nav-link me-2" href="login.php">Login</a>
                <a class="btn btn-success btn-sm" href="register.php">Register</a>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="row align-items-center g-4 mb-5">
            <div class="col-md-6">
                <h1 class="fw-bold">Know where your money goes</h1>
                <p class="text-secondary fs-5">Track your income and expenses, manage your accounts, and see your balance in one place.</p>
                <a href="register.php" class="btn btn-success">Create account</a>
                <a href="login.php" class="btn btn-outline-success">Login</a>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <div class="text-secondary">Total balance</div>
                        <div class="fs-1 fw-bold mb-2">735 JD</div>
                        <div class="d-flex justify-content-between border-top py-2">
                            <span>Salary</span>
                            <span class="text-success fw-bold">+800</span>
                        </div>
                        <div class="d-flex justify-content-between border-top py-2">
                            <span>Utilities</span>
                            <span class="text-danger fw-bold">-45</span>
                        </div>
                        <div class="d-flex justify-content-between border-top pt-2">
                            <span>Food</span>
                            <span class="text-danger fw-bold">-20</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="fw-bold">Accounts</div>
                        <div class="text-secondary">Cash, bank and wallet together.</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="fw-bold">Transactions</div>
                        <div class="text-secondary">Add income and expenses easily.</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="fw-bold">Categories and tags</div>
                        <div class="text-secondary">Keep every record organized.</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
