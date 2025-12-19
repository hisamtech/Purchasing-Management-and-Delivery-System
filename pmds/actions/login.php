<?php
session_start();
include '../config.php';
$username = mysqli_real_escape_string($conn, $_POST['username']);
$password = $_POST['password'];
$role = mysqli_real_escape_string($conn, $_POST['role']);

$res = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' LIMIT 1");
if(mysqli_num_rows($res)==0){
    header('Location: ../index.php?error=1'); exit;
}
$row = mysqli_fetch_assoc($res);
$stored = $row['password'];

$ok = false;
// support both md5 legacy and password_hash
if($stored === md5($password)) $ok = true;
if(password_verify($password, $stored)) $ok = true;

if($ok){
    $_SESSION['user'] = $row['username'];
    $_SESSION['role'] = $row['role'];
    header('Location: ../dashboard.php');
} else {
    header('Location: ../index.php?error=1');
}
?>