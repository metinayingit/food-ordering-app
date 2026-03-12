<?php
session_start();
require_once 'db.php';

// Sepet Boş mu Kontrolü
if (!isset($_SESSION['cart']) || count($_SESSION['cart']) === 0) {
    $_SESSION['message'] = "Your cart is empty!";
    header("Location: ../index.php#cart-page");
    exit;
}

// Formdan gelen yeni veriler
$address = $_POST['address'] ?? 'No address provided';
$paymentMethod = $_POST['payment_method'] ?? 'Cash on Delivery';

// Sipariş Detaylarını ve Toplam Fiyatı Oluşturma
$orderDetails = "📍 Delivery Address: $address\n";
$orderDetails .= "💳 Payment: $paymentMethod\n\n";
$orderDetails .= "🛍️ Ordered Items:\n";

$totalPrice = 0;

foreach ($_SESSION['cart'] as $item) {
    // ₺ yerine $ kullanıldı ve başa alındı
    $orderDetails .= "- " . $item['details'] . " ($" . number_format($item['price'], 2) . ")\n";
    $totalPrice += $item['price'];
}

// Üye mi Yoksa Ziyaretçi mi Kontrolü
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    $userId = $_SESSION['user_id'];

    // ÜYELERE ÖZEL: $50 üzeri %20 İndirim Kuralı
    if ($totalPrice >= 20) {
        $totalPrice = $totalPrice - ($totalPrice * 0.20);
        $orderDetails .= "\n🎁 20% Discount Applied!";
    }

    // Siparişi veritabanına kaydet
    $stmt = $db->prepare("INSERT INTO orders (user_id, order_details, total_price) VALUES (?, ?, ?)");
    $stmt->execute([$userId, $orderDetails, $totalPrice]);

    // Kullanıcının sipariş sayısını artır
    $updateCount = $db->prepare("UPDATE users SET order_count = order_count + 1 WHERE id = ?");
    $updateCount->execute([$userId]);

    $_SESSION['message'] = "Order completed successfully! Check your Order History.";
} else {
    // ZİYARETÇİ SİPARİŞİ (Veritabanı kaydı yok)
    $_SESSION['message'] = "Guest order placed successfully! Log in next time for a 20% discount.";
}

// İşlem bitince sepeti boşalt
$_SESSION['cart'] = [];

header("Location: ../index.php");
exit;
?>