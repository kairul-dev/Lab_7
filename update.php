<?php
session_start();
include 'db.php';

// Check if user is logged in
if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}

// Initialize $row to prevent "Undefined Variable" errors
$row = null;

// SCENARIO 1: GET Request (User clicked "Update" from the list)
if (isset($_GET['matric'])) {
    $matric = $_GET['matric'];
    
    // Fetch user data from database
    $sql = "SELECT * FROM users WHERE matric = '$matric'";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
    } else {
        // If no user found with that matric
        echo "Error: User not found.";
        exit();
    }
} 
// SCENARIO 2: POST Request (User clicked "Update" button on this form)
elseif (isset($_POST['update'])) {
    $matric = $_POST['matric'];
    $name = $_POST['name'];
    $role = $_POST['role'];

    $sql = "UPDATE users SET name='$name', role='$role' WHERE matric='$matric'";

    if ($conn->query($sql) === TRUE) {
        header("Location: display.php");
        exit();
    } else {
        echo "Error updating record: " . $conn->error;
    }
} 
// SCENARIO 3: Direct Access (User tried to open update.php without clicking a link)
else {
    header("Location: display.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update User</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h3>Update User</h3>
        
        <?php if ($row): ?>
            <form action="update.php" method="post">
                <label for="matric">Matric:</label>
                <input type="text" name="matric" value="<?php echo $row['matric']; ?>" readonly>
                
                <label for="name">Name:</label>
                <input type="text" name="name" value="<?php echo $row['name']; ?>" required>
                
                <label for="role">Access Level:</label>
                <select name="role" required>
                    <option value="lecturer" <?php if($row['role'] == 'lecturer') echo 'selected'; ?>>Lecturer</option>
                    <option value="student" <?php if($row['role'] == 'student') echo 'selected'; ?>>Student</option>
                </select>
                
                <input type="submit" name="update" value="Update">
                <a href="display.php" style="display:block; margin-top:10px;">Cancel</a>
            </form>
        <?php else: ?>
            <p>Error: No user data loaded.</p>
            <a href="display.php">Back to List</a>
        <?php endif; ?>
    </div>
</body>
</html>