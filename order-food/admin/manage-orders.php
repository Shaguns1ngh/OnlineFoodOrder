<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database Connection
$conn = new mysqli("localhost:3307", "root", "", "food");

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM orders ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin | Manage Orders</title>
    <link rel="stylesheet" href="css/style.css">

    <style>
        body {
            background: #f2f4f7;
        }

        .admin-container {
            width: 95%;
            margin: auto;
            margin-top: 40px;
            background: #fff;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0px 0px 15px rgba(0,0,0,0.15);
        }

        h2 {
            text-align: center;
            color: #ff4757;
            font-size: 2rem;
            margin-bottom: 20px;
            text-transform: uppercase;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            overflow: hidden;
            border-radius: 10px;
        }

        th {
            background-color: #ff6b81;
            color: white;
            padding: 12px;
            font-size: 1rem;
        }

        td {
            padding: 12px;
            color: #2f3542;
        }

        tr:nth-child(even) {
            background: #fceef0;
        }

        tr:hover {
            background: #ffdde3;
            transition: 0.3s;
        }

        .status-btn {
            padding: 5px 10px;
            border-radius: 5px;
            background: #57606f;
            color: #fff;
            font-size: 0.9rem;
        }

.btn-update {
    background: #1e90ff;
    padding: 6px 10px;
    display: inline-block;
    color: #fff;
    border-radius: 5px;
    font-size: 0.9rem;
    text-decoration:none;
}
.btn-update:hover {
    background: #0077e6;
    transition: 0.3s;
}

.delivered {
    background: #2ed573;
    color: white;
    padding: 6px 10px;
    border-radius: 5px;
    font-weight: bold;
}




.logout-container {
    text-align: center;
    margin-bottom: 20px;
}

.btn-logout {
    background: #ff4757;
    color: #fff;
    padding: 10px 25px;
    text-decoration: none;
    font-size: 18px;
    font-weight: bold;
    border-radius: 8px;
    box-shadow: 0px 4px 12px rgba(255,71,87,0.5);
    transition: 0.3s ease-in-out;
    display: inline-block;
}

.btn-logout:hover {
    background: #e84118;
    transform: scale(1.08);
    box-shadow: 0px 6px 18px rgba(255,71,87,0.7);
}







    </style>
</head>

<body>

<div class="admin-container">
    <h2>📦 All Orders</h2>

    <table border="1">
        <tr>
            <th>ID</th>
            <th>Food</th>
            <th>Price</th>
            <th>Qty</th>
            <th>Name</th>
            <th>Phone</th>
            <th>Email</th>
            <th>Address</th>
            <th>Order Date</th>
            <th>Status</th>
        </tr>




<?php
if ($result->num_rows > 0) {

    while($row = $result->fetch_assoc()) {
?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['food'] ?></td>
        <td>₹<?= $row['price'] ?></td>
        <td><?= $row['quantity'] ?></td>
        <td><?= $row['customer_name'] ?></td>
        <td><?= $row['customer_contact'] ?></td>
        <td><?= $row['customer_email'] ?></td>
        <td><?= $row['customer_address'] ?></td>
        <td><?= $row['order_date'] ?></td>

        <td>
            <?php if($row['status'] == "Ordered") { ?>
                <a href="update-status.php?id=<?= $row['id']; ?>" class="btn-update">Mark Delivered</a>
            <?php } else { ?>
                <span class="delivered">Delivered ✔</span>
            <?php } ?>
        </td>
    </tr>
<?php
    } // end while
} else {
?>
    <tr><td colspan="10" style="text-align:center;">No Orders Found ❌</td></tr>
<?php
}

$conn->close();
?>


    </table>
</div>
                  <!---
             <a href="logout.php" style="float:right; color:#ff4757; font-weight:bold;">Logout</a>
--->

<br>
<br>
<br>

<!---
<div class="logout-container">
    <a href="logout.php" class="btn-logout">Logout</a>
</div>
--->

<div class="logout-container">
    <span>
    <a href="logout.php" class="btn-logout">Logout</a>
</span>
 <span>
    <a href="../index.html" class="btn-logout">Home Page</a>
</span>

</div>







</body>
</html>
