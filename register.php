<?php

include "db.php";

$username = $_POST['username'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$password = $_POST['password'];

$hash = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO users (username, email, phone, password) 
VALUES ('$username', '$email', '$phone', '$hash')";

if ($conn->query($sql) === TRUE) {

header("Location: login.html");
exit();

} else {

echo "Error: " . $conn->error;

}

$conn->close();

?>