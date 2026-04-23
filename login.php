<?php
session_start();
include 'db.php';

if (isset($_POST['login'])) {
    $roll = trim($_POST['roll']);
    $pass = $_POST['password'];

    $query = "SELECT * FROM users WHERE roll_no='$roll'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);

        if (password_verify($pass, $row['password'])) {
            $_SESSION['user_id'] = $row['user_id'];
            header("Location: vote.php");
            exit(); // IMPORTANT
        } else {
            echo "<script>alert('Wrong password');</script>";
        }
    } else {
        echo "<script>alert('User not found');</script>";
    }
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<form method="post" class="box" onsubmit="return validateLogin();">
    <h2>Login</h2>
    <input type="text" id="roll" name="roll" placeholder="Roll No" required>
    <input type="password" id="password" name="password" placeholder="Password" required>
    <button name="login">Login</button>
</form>

<a href="register.php" class="btn">Register</a>
<script src="js/script.js"></script>
</body>
</html>
