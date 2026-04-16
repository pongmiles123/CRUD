<?php
$host = "localhost";
$db = "simple_login";
$user = "root";
$pass = "";
$database = "simple_login";

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("connection failed: " . mysqli_connect_error());
}
?>