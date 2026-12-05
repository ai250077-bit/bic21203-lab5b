<?php
// Start session and restrict access if user is not logged in
session_start();
if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}

include 'database.php';

// Fetch all users from the database
$sql = "SELECT matric, name, role FROM users";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Users List</title>
</head>
<body>
    <!-- Table displaying registered users with Update and Delete actions -->
    <table border="1">
        <tr>
            <th>Matric</th>
            <th>Name</th>
            <th>Level</th>
            <th colspan="2">Action</th>
        </tr>
        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['matric']; ?></td>
                    <td><?php echo $row['name']; ?></td>
                    <td><?php echo $row['role']; ?></td>
                    <!-- Pass user's matric via URL parameter for Update and Delete -->
                    <td><a href="update.php?matric=<?php echo $row['matric']; ?>">Update</a></td>
                    <td><a href="delete.php?matric=<?php echo $row['matric']; ?>" onclick="return confirm('Are you sure you want to delete this user?');">Delete</a></td>
                </tr>
            <?php endwhile; ?>
        <?php endif; ?>
    </table>
    <br>
    <!-- Logout link -->
    <a href="logout.php">Logout</a>
</body>
</html>