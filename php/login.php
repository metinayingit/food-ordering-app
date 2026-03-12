<?php
session_start();
require_once 'db.php';

$user = $_POST['username'] ?? '';
$pass = $_POST['password'] ?? '';

$stmt = $db->prepare("SELECT * FROM users WHERE username = ?");
$stmt->execute([$user]);
$userData = $stmt->fetch(PDO::FETCH_ASSOC);

if ($userData && password_verify($pass, $userData['password'])) {
    $_SESSION['logged_in'] = true;
    $_SESSION['username'] = $userData['username'];
    $_SESSION['user_id'] = $userData['id']; // KRİTİK EKLEME
    $_SESSION['message'] = "Welcome back, " . $userData['username'] . "!";
} else {
    $_SESSION['message'] = "Invalid username or password!";
}

header("Location: ../index.php");
exit;
?>