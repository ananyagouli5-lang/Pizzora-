<?php
$host = "localhost";//stores database credentials
$username = "root";
$password = "";
$database = "pizzora";

$conn = mysqli_connect(//for connection
    $host,
    $username,
    $password,
    $database
);
if (!$conn) {
    die("Database Connection Failed: " . mysqli_connect_error());
}
?>
