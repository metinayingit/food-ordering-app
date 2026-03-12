<?php
session_start();
require_once 'db.php';

$user = $_POST['username'] ?? '';
$pass = $_POST['password'] ?? '';

$stmt = $db->prepare("SELECT id FROM users WHERE username = ?");
$stmt->execute([$user]);

if ($stmt->rowCount() == 0) {
    $hashedPass = password_hash($pass, PASSWORD_DEFAULT);
    $insert = $db->prepare("INSERT INTO users (username, password, order_count) VALUES (?, ?, 0)");
    
    if ($insert->execute([$user, $hashedPass])) {
        $_SESSION['message'] = "Registration successful! Please log in.";
    } else {
        $_SESSION['message'] = "An error occurred during registration.";
    }
} else {
    $_SESSION['message'] = "Username is already taken!";
}

header("Location: ../index.php");
exit;
?>