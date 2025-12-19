<?php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['role']!='admin') header('Location: ../index.php');
include '../config.php';
$username = mysqli_real_escape_string($conn, $_POST['username']);
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
$role = mysqli_real_escape_string($conn, $_POST['role']);
mysqli_query($conn, "INSERT INTO users (username,password,role,status) VALUES ('$username','$password','$role','Active')");
header('Location: ../dashboard.php');
?>