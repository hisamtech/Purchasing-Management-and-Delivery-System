<?php
session_start();
include '../config.php';
if(isset($_GET['order_id'])){
    $id = intval($_GET['order_id']);
    mysqli_query($conn, "UPDATE purchase_orders SET status='Approved' WHERE id=$id");
}
if(isset($_GET['delivery_id'])){
    $id = intval($_GET['delivery_id']);
    $d = mysqli_fetch_assoc(mysqli_query($conn, "SELECT status FROM deliveries WHERE id=$id"));
    $statuses = ['Pending','In Transit','Delivered'];
    $cur = array_search($d['status'],$statuses);
    $next = ($cur === false) ? 0 : ($cur+1) % count($statuses);
    mysqli_query($conn, "UPDATE deliveries SET status='{$statuses[$next]}' WHERE id=$id");
}
header('Location: ../dashboard.php');
?>