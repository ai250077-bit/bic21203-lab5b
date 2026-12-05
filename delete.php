<?php
// Start session and restrict access if user is not logged in
session_start();
if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}

include 'database.php';

// Check if matric parameter is passed in the URL and delete the record
if (isset($_GET['matric'])) {
    $matric = $_GET['matric'];
    $sql = "DELETE FROM users WHERE matric = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $matric);
    $stmt->execute();
}

// Redirect back to the users list page
header("Location: display.php");
exit();
?>