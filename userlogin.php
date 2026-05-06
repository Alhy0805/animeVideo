<?php
session_start();  
header("Content-Type: application/json");

require_once "dbuser.php";

    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    $sql = "SELECT * FROM user_info WHERE email='$email' AND password='$password'";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();
        $_SESSION['logged_in'] = true;
        $_SESSION['email'] = $email;
        $_SESSION['aid'] = $row['aid'];
        $_SESSION['propic'] = $row['propic'];
        header("Location: home.html?id=".$email);
        exit();
    } else {
        header("Location: userlog.html?error=-1");
        exit();
    }
?>
