<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-4">
        <h2>Register</h2>

        <form method="post" action="register_q.php">
            <label class="form-label">Full name</label>
            <input type="text" name="full_name" class="form-control mb-3" required>

            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control mb-3" required>

            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control mb-3" required>

            <input type="submit" value="Create" class="btn btn-success">
            <a href="login.php" class="btn btn-secondary">Back</a>
        </form>
    </div>
</body>

</html>