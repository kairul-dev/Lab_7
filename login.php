<?php
session_start();
include 'db.php';

if (isset($_POST['login'])) {
    $matric = $_POST['matric'];
    $password = $_POST['password'];

    $sql = "SELECT matric, password, role, name FROM users WHERE matric = '$matric'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        
        // Verify the hashed password
        if (password_verify($password, $row['password'])) {
            // Success: Set session variables and redirect
            $_SESSION['matric'] = $row['matric'];
            $_SESSION['name'] = $row['name'];
            $_SESSION['role'] = $row['role'];
            
            header("Location: display.php"); 
            exit();
        } else {
            $error = "Invalid username or password, try login again.";
        }
    } else {
        $error = "Invalid username or password, try login again.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Page</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h3>Login</h3>
        <form action="login.php" method="post">
            <label for="matric">Matric:</label>
            <input type="text" name="matric" id="matric" required>
            
            <label for="password">Password:</label>
            <input type="password" name="password" id="password" required>
            
            <input type="submit" name="login" value="Login">
        </form>
        
        <?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
        
        <p>Don't have an account? <a href="register.php">Register here</a></p>
    </div>
</body>
</html>