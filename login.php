<?php
// Start session to store logged-in user data
session_start();
include 'database.php';

$error = "";

// Process login form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $matric = $_POST['matric'];
    $password = $_POST['password'];

    // Retrieve user record matching the entered matric number
    $sql = "SELECT * FROM users WHERE matric = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $matric);
    $stmt->execute();
    $result = $stmt->get_result();

    // Verify user existence and check hashed password
    if ($row = $result->fetch_assoc()) {
        if (password_verify($password, $row['password'])) {
            // Store user details in session variables and redirect to display page
            $_SESSION['matric'] = $row['matric'];
            $_SESSION['name'] = $row['name'];
            $_SESSION['role'] = $row['role'];
            header("Location: display.php");
            exit();
        } else {
            // Error message if password is incorrect
            $error = "Invalid username or password, try <a href='login.php'>login</a> again.";
        }
    } else {
        // Error message if matric number does not exist
        $error = "Invalid username or password, try <a href='login.php'>login</a> again.";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Login</title>
</head>
<body>
    <!-- User Login Form -->
    <form action="" method="post">
        <label for="matric">Matric:</label>
        <input type="text" name="matric" id="matric" required><br><br>

        <label for="password">Password:</label>
        <input type="password" name="password" id="password" required><br><br>

        <input type="submit" value="Login">
    </form>

    <!-- Link to registration page -->
    <p><a href="register.php">Register</a> here if you have not.</p>

    <!-- Display authentication error message if login fails -->
    <?php if ($error != ""): ?>
        <p><?php echo $error; ?></p>
    <?php endif; ?>
</body>
</html>