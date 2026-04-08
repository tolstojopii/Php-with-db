<?php
session_start();
require_once 'db.php';
if(!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
$pdo = Database::getConnection();
$userId = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM cart WHERE user_id = ?");
$stmt->execute([$userId]);
$cartItems = $stmt->fetchAll(PDO::FETCH_ASSOC);
$total = array_sum(array_map(function($item) { return $item['price'] * $item['quantity']; }, $cartItems));
?>
<!doctype html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <title>Корзина</title>
  <link rel="stylesheet" href="main.css">
  <style>
    .cart-table { width: 80%; margin: 20px auto; border-collapse: collapse; background: white; }
    .cart-table th, .cart-table td { border: 1px solid #ddd; padding: 8px; text-align: center; }
    .cart-table th { background: #5b5bd6; color: white; }
    .total { text-align: right; font-size: 20px; margin: 20px auto; width: 80%; }
    .btn-danger { background: red; color: white; padding: 5px 10px; text-decoration: none; border-radius: 5px; }
  </style>
</head>
<body>
<header><div><h2>ДарыМорей</h2><small>Магазин для опытных рыбаков</small></div>
<nav>
  <a href="catalog.php">Каталог</a> <a href="news.php">Новости</a> <a href="index.php">Главная</a> <a href="about.php">О нас</a>
  <a href="cart.php">Корзина</a> <a href="logout.php">Выйти (<?= htmlspecialchars($_SESSION['username']) ?>)</a>
</nav></header>

<h2 style="text-align:center">Ваша корзина</h2>
<?php if(empty($cartItems)): ?>
  <p style="text-align:center">Корзина пуста. Перейдите в <a href="catalog.php">каталог</a>.</p>
<?php else: ?>
<table class="cart-table">
  <tr><th>Товар</th><th>Цена</th><th>Количество</th><th>Сумма</th><th></th></tr>
  <?php foreach($cartItems as $item): ?>
  <tr>
    <td><?= htmlspecialchars($item['product_name']) ?></td>
    <td><?= $item['price'] ?>$</td>
    <td>
      <form action="update_cart.php" method="post" style="display:inline-block">
        <input type="hidden" name="id" value="<?= $item['id'] ?>">
        <input type="number" name="quantity" value="<?= $item['quantity'] ?>" min="1" style="width:60px">
        <button type="submit">Обновить</button>
      </form>
    </td>
    <td><?= $item['price'] * $item['quantity'] ?>$</td>
    <td><a href="remove_from_cart.php?id=<?= $item['id'] ?>" class="btn-danger" onclick="return confirm('Удалить?')">Удалить</a></td>
  </tr>
  <?php endforeach; ?>
</table>
<div class="total">Общая сумма: <?= $total ?>$</div>
<?php endif; ?>
</body>
</html>