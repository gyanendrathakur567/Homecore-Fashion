<?php
session_start();  // Start session to check login
include "db.php";

// Check if user is logged in
if(!isset($_SESSION['username'])) {
    // Redirect to login page
    header("Location: login.php");
    exit();  // Stop executing further
}

// Get POST data from buynow.html
$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$product_name = $_POST['product_name'];
$size = $_POST['size'];
$quantity = $_POST['quantity'];
$price = $_POST['price'];
$payment = $_POST['payment'];
$address = $_POST['address'];
$city = $_POST['city'];
$state = $_POST['state'];
$pincode = $_POST['pincode'];
$country = $_POST['country'];

// Prepare statement to avoid SQL errors for special characters
$stmt = $conn->prepare("INSERT INTO orders (name,email,phone,product_name,size,quantity,price,payment_method,address,city,state,pincode,country) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)");
$stmt->bind_param("sssssidssssss", $name, $email, $phone, $product_name, $size, $quantity, $price, $payment, $address, $city, $state, $pincode, $country);

if ($stmt->execute()) {
    echo "<div style='
        max-width:500px;
        margin:50px auto;
        padding:30px;
        background:#4CAF50;
        color:white;
        font-size:22px;
        font-weight:bold;
        border-radius:12px;
        text-align:center;
    '>
    Order placed successfully!<br><br>
    <a href='index.html' style='
        display:inline-block;
        padding:12px 25px;
        background:#ff4757;
        color:white;
        font-size:18px;
        text-decoration:none;
        border-radius:8px;
        margin-top:10px;
    '>Continue Shopping</a>
    </div>";
} else {
    echo "<div style='
        max-width:500px;
        margin:50px auto;
        padding:30px;
        background:#e74c3c;
        color:white;
        font-size:20px;
        font-weight:bold;
        border-radius:12px;
        text-align:center;
    '>
    Error: " . $stmt->error . "
    </div>";
}

$stmt->close();
$conn->close();
?>