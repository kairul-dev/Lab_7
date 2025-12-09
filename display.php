<?php
session_start();
// Check if user is logged in
if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}

// Connect to database
include 'db.php';

// Fetch users data
$sql = "SELECT matric, name, role FROM users";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Users List</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container-wide">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <h3>Users List</h3>
            <div>
                <span>Welcome, <strong><?php echo $_SESSION['name']; ?></strong></span>
                <a href="logout.php" class="logout-btn">Logout</a>
            </div>
        </div>

        <table>
            <tr>
                <th>Matric</th>
                <th>Name</th>
                <th>Level</th>
                <th>Action</th>
            </tr>
            <?php
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row["matric"] . "</td>";
                    echo "<td>" . $row["name"] . "</td>";
                    echo "<td>" . $row["role"] . "</td>";
                    echo "<td>
                            <a href='update.php?matric=" . $row["matric"] . "' class='btn-edit'>Update</a>
                            <a href='delete.php?matric=" . $row["matric"] . "' class='btn-delete'>Delete</a>
                          </td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='4' style='text-align:center;'>No users found</td></tr>";
            }
            ?>
        </table>
    </div>
</body>
</html>