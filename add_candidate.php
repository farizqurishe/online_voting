<?php
session_start();
include 'db.php';

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

$name = $_POST['name'];
$details = $_POST['details'];

$photo = $_FILES['photo']['name'];
$tmp = $_FILES['photo']['tmp_name'];

move_uploaded_file($tmp, "uploads/".$photo);

$query = "INSERT INTO candidates (name, details, photo) 
          VALUES ('$name','$details','$photo')";

if(mysqli_query($conn,$query)){
    echo "<script>alert('Candidate Added');window.location='admin_dashboard.php';</script>";
}else{
    echo "Error: ".mysqli_error($conn);
}
?>
