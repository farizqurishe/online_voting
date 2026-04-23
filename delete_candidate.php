<?php
session_start();
include 'db.php';

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

$id = $_GET['id'];
mysqli_query($conn,"DELETE FROM candidates WHERE candidate_id=$id");

header("Location: admin_dashboard.php");
?>
