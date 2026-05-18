<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = new mysqli("localhost:3307", "root", "", "food");

if($conn->connect_error){
    die("Connection Failed: " . $conn->connect_error);
}

$id = $_GET['id'];

$sql = "UPDATE orders SET status='Delivered' WHERE id=$id";

if($conn->query($sql) === TRUE){
    header("Location: manage-orders.php");
} else {
    echo "Error updating order: " . $conn->error;
}

$conn->close();
?>
