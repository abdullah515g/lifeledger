<?php
include("config.php");

$name = $_POST['full_name'];
$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE email='$email'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    echo "Email already exists<br>";
    echo "<a href='register.php'>Back</a>";
} else {
    $sql = "INSERT INTO users (full_name, email, password_hash)
            VALUES ('$name', '$email', '$password')";

    $result = mysqli_query($conn, $sql);

    if ($result) {
        header("Location: login.php?success=1");
        exit();
    } else {
        echo "ERROR: " . mysqli_error($conn);
    }
}

mysqli_close($conn);
?>
