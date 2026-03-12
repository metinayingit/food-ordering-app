<?php
session_start();

$cartId = $_POST['cart_id'] ?? '';

if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $key => $item) {
        if ($item['id'] === $cartId) {
            unset($_SESSION['cart'][$key]);
            $_SESSION['cart'] = array_values($_SESSION['cart']); 
            break;
        }
    }
}

$_SESSION['message'] = "Item removed from cart.";
header("Location: ../index.php#cart-page");
exit;
?>