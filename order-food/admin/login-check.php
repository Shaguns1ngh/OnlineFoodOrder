<?php
session_start();

// Hardcoded Login Credentials
$valid_username = "admin";
$valid_password = "12345";

$username = $_POST['username'];
$password = $_POST['password'];

if($username === $valid_username && $password === $valid_password){
    
    $_SESSION['admin_logged_in'] = true;
    header("Location: manage-orders.php");
    exit();

} else {

    $_SESSION['login_error'] = "Incorrect Username or Password!";
    header("Location: admin-login.php");
    exit();
}
?>
