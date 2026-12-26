<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-4">
        <h2>Login</h2>
        <?php
        if (isset($_GET['success'])) {
            echo "<p class='alert alert-success'>Account created successfully</p>";
        }
        if (isset($_GET['error'])) {
            echo "<p class='alert alert-danger'>Wrong email or password</p>";
        }
        ?>
        <form method="post" action="checklogin.php">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control mb-3" required>
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control mb-3" required>
            <input type="submit" value="Login" class="btn btn-success">
            <a href="index.php" class="btn btn-secondary">Back</a>
        </form>
        <p class="mt-3">Don't have an account? <a href="register.php">Create New Account</a></p>
    </div>
</body>

</html>