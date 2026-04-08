<?php
session_start();
require_once 'db.php';

if(!isset($_SESSION['user_id'])) {
    echo "Необходимо войти";
    exit;
}

$name = $_POST['name'] ?? '';
$price = (int)($_POST['price'] ?? 0);
if(empty($name) || $price <= 0) {
    echo "Неверные данные";
    exit;
}

$pdo = Database::getConnection();
$userId = $_SESSION['user_id'];

// Проверяем, есть ли уже такой товар у пользователя
$stmt = $pdo->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND product_name = ?");
$stmt->execute([$userId, $name]);
$existing = $stmt->fetch(PDO::FETCH_ASSOC);

if($existing) {
    $newQty = $existing['quantity'] + 1;
    $update = $pdo->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
    $update->execute([$newQty, $existing['id']]);
} else {
    $insert = $pdo->prepare("INSERT INTO cart (user_id, product_name, price, quantity) VALUES (?, ?, ?, 1)");
    $insert->execute([$userId, $name, $price]);
}

echo "Товар добавлен в корзину!";
?>