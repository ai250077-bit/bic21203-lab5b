<?php
// Database configuration credentials
$host = "localhost";
$username = "root";
$password = "";
$dbname = "Lab_5b";

// Create a new MySQLi connection
$conn = new mysqli($host, $username, $password, $dbname);

// Check if the connection succeeded or failed
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>