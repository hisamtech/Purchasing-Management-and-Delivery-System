<?php
session_start();
if(!isset($_SESSION['user'])) header('Location: ../index.php');
include '../config.php';
$name = mysqli_real_escape_string($conn, $_POST['name']);
$contact = mysqli_real_escape_string($conn, $_POST['contact']);
$email = mysqli_real_escape_string($conn, $_POST['email']);
$products = mysqli_real_escape_string($conn, $_POST['products']);
$address = mysqli_real_escape_string($conn, $_POST['address']);
mysqli_query($conn, "INSERT INTO suppliers (name,contact,email,products,address) VALUES ('$name','$contact','$email','$products','$address')");
header('Location: ../dashboard.php');
?>