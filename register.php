<?php
include 'db.php';

// Initialize variables to track state
$success = false;
$error = "";

if (isset($_POST['submit'])) {
    $matric = $_POST['matric'];
    $name = $_POST['name'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    $sql = "INSERT INTO users (matric, name, password, role) VALUES ('$matric', '$name', '$password', '$role')";

    try {
        if ($conn->query($sql) === TRUE) {
            $success = true; // Mark as successful to trigger the view change
        }
    } catch (mysqli_sql_exception $e) {
        // Handle duplicate entry error (Code 1062)
        if ($e->getCode() == 1062) {
            $error = "Error: The Matric number '$matric' is already registered.";
        } else {
            $error = "Error: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registration Page</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Special style for the 'Go to Login' button to match the theme */
        .btn-login {
            display: inline-block;
            background-color: #007BFF; /* Blue color */
            color: white;
            padding: 12px 20px;
            text-decoration: none;
            border-radius: 4px;
            font-size: 16px;
            margin-top: 15px;
            width: 100%;
            box-sizing: border-box;
        }
        .btn-login:hover {
            background-color: #0056b3;
            color: white;
        }
    </style>
</head>
<body>
    <div class="container">
        
        <?php if ($success): ?>
            <h3 style="color: green;">Registration Successful!</h3>
            <p>Your account has been created.</p>
            <a href="login.php" class="btn-login">Go to Login Page</a>

        <?php else: ?>
            <h3>Register New User</h3>
            
            <?php if (!empty($error)): ?>
                <p style="color: red; background-color: #ffe6e6; padding: 10px; border-radius: 5px;">
                    <?php echo $error; ?>
                </p>
            <?php endif; ?>

            <form action="register.php" method="post">
                <label for="matric">Matric:</label>
                <input type="text" name="matric" id="matric" required>
                
                <label for="name">Name:</label>
                <input type="text" name="name" id="name" required>
                
                <label for="password">Password:</label>
                <input type="password" name="password" id="password" required>
                
                <label for="role">Role:</label>
                <select name="role" id="role" required>
                    <option value="">Please select</option>
                    <option value="lecturer">Lecturer</option>
                    <option value="student">Student</option>
                </select>
                
                <input type="submit" name="submit" value="Submit">
            </form>
            
            <p>Already have an account? <a href="login.php">Login here</a></p>
        <?php endif; ?>

    </div>
</body>
</html>