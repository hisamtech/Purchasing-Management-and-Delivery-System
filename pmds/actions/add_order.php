<?php
session_start();
if(!isset($_SESSION['user'])) header('Location: ../index.php');
include '../config.php';
$supplier_id = intval($_POST['supplier_id']);
$product = mysqli_real_escape_string($conn, $_POST['product']);
$quantity = intval($_POST['quantity']);
$date = mysqli_real_escape_string($conn, $_POST['date']);
$notes = mysqli_real_escape_string($conn, $_POST['notes']);
mysqli_query($conn, "INSERT INTO purchase_orders (supplier_id,product,quantity,date,status,notes) VALUES ($supplier_id,'$product',$quantity,'$date','Pending','$notes')");
$order_id = mysqli_insert_id($conn);
mysqli_query($conn, "INSERT INTO deliveries (order_id,product,scheduled_date,status) VALUES ($order_id,'$product','$date','Pending')");
header('Location: ../dashboard.php');
?>