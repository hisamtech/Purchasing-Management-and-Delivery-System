<?php
session_start();
include '../config.php';
if(isset($_GET['order_id'])){
    $id = intval($_GET['order_id']);
    mysqli_query($conn, "DELETE FROM purchase_orders WHERE id=$id");
    mysqli_query($conn, "DELETE FROM deliveries WHERE order_id=$id");
}
if(isset($_GET['supplier_id'])){
    $id = intval($_GET['supplier_id']);
    mysqli_query($conn, "DELETE FROM suppliers WHERE id=$id");
}
if(isset($_GET['user_id'])){
    $id = intval($_GET['user_id']);
    mysqli_query($conn, "DELETE FROM users WHERE id=$id");
}
header('Location: ../dashboard.php');
?>