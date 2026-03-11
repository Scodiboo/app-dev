<?php
include "db.php";

if(!isset($_POST['username']) || !isset($_POST['email']) || !isset($_POST['password'])){
    echo "Invalid request";
    exit();
}

$username = $_POST['username'];
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO users (username,email,password) VALUES (?,?,?)");
$stmt->bind_param("sss", $username, $email, $password);

if($stmt->execute()){
    echo "success";
}else{
    echo "Username already exists";
}

$stmt->close();
$conn->close();
?>