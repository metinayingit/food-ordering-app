<?php
session_start();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$itemName = $_POST['item_name'] ?? 'Product';
$quantity = intval($_POST['quantity'] ?? 1);
$basePrice = floatval($_POST['base_price'] ?? 0);
$size = $_POST['size'] ?? 'Medium';
$beverage = $_POST['beverage'] ?? '';

$extraCost = ($size === 'Large') ? 5 : 0;
$totalPrice = ($basePrice + $extraCost) * $quantity;

$details = "$quantity x $size $itemName";
if ($beverage) {
    $details .= " ($beverage)";
}

$cartItem = [
    'id' => uniqid(),
    'name' => $itemName,
    'details' => $details,
    'price' => $totalPrice
];

$_SESSION['cart'][] = $cartItem;
$_SESSION['message'] = "$itemName successfully added to your cart!";

header("Location: ../index.php#menu-page");
exit;
?>