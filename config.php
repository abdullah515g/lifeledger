<?php
$host = "Localhost";
$root = "root";
$password = "";
$db = "lifeledger";
$conn = mysqli_connect($host, $root, $password, $db);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>