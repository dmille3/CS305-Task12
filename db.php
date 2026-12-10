<?php
$host = "127.0.0.1"; // Use 127.0.0.1 in Linux/Codespaces so TCP connects reliably
$db_user = "root";
$db_pass = "";
$db_name = "user_auth";

$conn = mysqli_connect($host, $db_user, $db_pass, $db_name);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>