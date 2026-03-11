<?php
// Database credentials
$host = "localhost";
$user = "root";
$password = ""; // your MySQL password
$database = "gamezone";

// Create connection
$conn = new mysqli($host, $user, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

// Optional: set charset to avoid encoding issues
$conn->set_charset("utf8mb4");
?>