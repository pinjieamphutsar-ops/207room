
<?php
// ======================================
// 207 ROOM - DATABASE CONNECTION
// ======================================

$host = "localhost";
$username = "root";
$password = "";
$database = "room207_db";

// Connect MySQL
$conn = new mysqli(
    $host,
    $username,
    $password,
    $database
);

// Check connection
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Set character encoding
$conn->set_charset("utf8mb4");

?>
