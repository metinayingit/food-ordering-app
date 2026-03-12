<?php
session_start();
session_destroy();

session_start();
$_SESSION['message'] = "Logged out successfully. Have a great day!";
header("Location: ../index.php");
exit;
?>