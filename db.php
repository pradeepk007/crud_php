<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "role_system";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

session_start(); // Always start session
?>
