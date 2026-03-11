<?php
session_start(); // start session to remember logged in user

include "db.php";

if(!isset($_POST['username']) || !isset($_POST['password'])){
    echo "Invalid request";
    exit();
}

$username = $_POST['username'];
$password = $_POST['password'];

// Prepare query to get user by username
$sql = "SELECT * FROM users WHERE username=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows === 0){
    echo "Invalid username or password";
    exit();
}

$user = $result->fetch_assoc();

// Verify the hashed password
if(password_verify($password, $user['password'])){
    // Successful login, save session
    $_SESSION['username'] = $user['username'];
    $_SESSION['email'] = $user['email'];

    echo "success";
}else{
    echo "Invalid username or password";
}

$stmt->close();
$conn->close();
?>