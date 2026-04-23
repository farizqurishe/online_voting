<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'db.php';

if (isset($_POST['register'])) {
    $name = $_POST['name'];
    $roll = $_POST['roll'];
    $dept = $_POST['dept'];
    $password = $_POST['password'];

    // PHP validation
    if (strlen($password) < 5) {
        echo "<script>alert('Password must be at least 5 characters');</script>";
    } else {

        // Check duplicate roll
        $check = mysqli_query($conn, "SELECT * FROM users WHERE roll_no='$roll'");

        if (mysqli_num_rows($check) > 0) {
            echo "<script>alert('Roll number already registered');</script>";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $query = "INSERT INTO users (name, roll_no, department, password)
                      VALUES ('$name','$roll','$dept','$hash')";

            if (mysqli_query($conn, $query)) {
                echo "<script>alert('Registration successful');</script>";
            } else {
                echo "<script>alert('Registration failed');</script>";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<form method="post" class="box" onsubmit="return validateRegister();">
    <h2>Register</h2>
    <input type="text" id="name" name="name" placeholder="Name" required>
    <input type="text" id="roll" name="roll" placeholder="Roll No" required>
    <input type="text" name="dept" placeholder="Department">
    <input type="password" id="password" name="password" placeholder="Password" required>
    <button name="register">Register</button>
</form>

<a href="login.php" class="btn">Login</a>
<script src="js/script.js"></script>
</body>
</html>

