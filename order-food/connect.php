<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if form submitted
if(isset($_POST['submit'])) {

    $food = "Black Currant Magic";
    $price = 800;
    $qty = $_POST['qty'];
    $full_name = trim($_POST['full-name']);
    $contact = trim($_POST['contact']);
    $email = trim($_POST['email']);
    $address = trim($_POST['address']);

    // Backend Validation
    if(empty($full_name) || empty($contact) || empty($email) || empty($address)) {
        echo "<script>alert('All fields are mandatory! Please fill all details.'); window.history.back();</script>";
        exit;
    }

    // Database Connection
    $conn = new mysqli('localhost:3307', 'root', '', 'food');

    if ($conn->connect_error) {
        die("Connection Failed: " . $conn->connect_error);
    }

    // Insert Query using Prepared Statement
    $stmt = $conn->prepare("INSERT INTO orders 
    (food, price, quantity, customer_name, customer_contact, customer_email, customer_address) 
    VALUES (?, ?, ?, ?, ?, ?, ?)");

    $stmt->bind_param("siissss", $food, $price, $qty, $full_name, $contact, $email, $address);

    if ($stmt->execute()) {
        echo "<script>
        alert('Order Confirmed Successfully ✔');
        window.location.href = 'index.html';
        </script>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
