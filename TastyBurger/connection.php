<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "tastyburger";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    // For production, consider logging error and showing user-friendly message
    die("Connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>
