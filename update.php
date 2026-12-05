<?php
// Start session and restrict access if user is not logged in
session_start();
if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}

include 'database.php';

// Handle form submission to update user record
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $matric = $_POST['matric'];
    $name = $_POST['name'];
    $role = $_POST['role'];

    // Prepare SQL UPDATE statement
    $sql = "UPDATE users SET name = ?, role = ? WHERE matric = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $name, $role, $matric);

    if ($stmt->execute()) {
        header("Location: display.php");
        exit();
    } else {
        echo "Error updating record: " . $conn->error;
    }
}

// Fetch existing user data to pre-fill the update form
$matric = $_GET['matric'];
$sql = "SELECT * FROM users WHERE matric = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $matric);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Update User</title>
</head>
<body>
    <h2>Update User</h2>
    <!-- Update User Form -->
    <form action="" method="post">
        <label for="matric">Matric</label>
        <!-- Matric is readonly because it is the primary key -->
        <input type="text" name="matric" id="matric" value="<?php echo $user['matric']; ?>" readonly><br><br>

        <label for="name">Name</label>
        <input type="text" name="name" id="name" value="<?php echo $user['name']; ?>" required><br><br>

        <label for="role">Access Level</label>
        <input type="text" name="role" id="role" value="<?php echo $user['role']; ?>" required><br><br>

        <input type="submit" value="Update">
        <a href="display.php">Cancel</a>
    </form>
</body>
</html>