<?php
// Initialize the current session
session_start();

// Clear all session variables and destroy the session
session_unset();
session_destroy();

// Redirect user back to the login page
header("Location: login.php");
exit();
?>