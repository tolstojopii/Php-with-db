<?php
session_start();
require_once 'db.php';
?>
<!doctype html>
<html lang="ru">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>ДарыМорей — Главная</title>
  <link rel="stylesheet" href="main.css">
</head>
<body>
  <header>
    <div>
      <h2>ДарыМорей</h2>
      <small>Магазин для опытных рыбаков</small>
    </div>
    <nav>
      <a href="catalog.php">Каталог</a>
      <a href="news.php">Новости</a>
      <a href="index.php">Главная</a>
      <a href="about.php">О нас</a>
      <?php if(isset($_SESSION['user_id'])): ?>
        <a href="cart.php">Корзина</a>
        <a href="logout.php">Выйти (<?= htmlspecialchars($_SESSION['username']) ?>)</a>
      <?php else: ?>
        <a href="login.php">Вход</a>
        <a href="register.php">Регистрация</a>
      <?php endif; ?>
    </nav>
  </header>

  <div class="hero">
    <h1>Лучшие рыбы средиземья</h1>
    <img src="image/fisher.jpg" alt="рыбак">
  </div>

  <div class="section">
    <a class="btn" href="catalog.php">Перейти в каталог</a>
  </div>

  <div class="section">
    <div class="card">
      <p>15 лет на рынке России и зарубежья</p>
      <p>У нас имеется:</p>
      <p>Наживки с характером.</p>
      <p>Прикормки с секретным ингредиентом крабсбургера</p>
    </div>
  </div>

  <div class="section product">
    <h2>Хит продаж</h2>
    <img src="image/spin.jpg" alt="удочка" />
    <p class="price">993$</p>
    <p>Этот спиннинг умеет ловить рыбу</p>
  </div>

  <div class="warning">
    <h2>WARNING</h2>
    <p>Рыба в ассортименте не представлена — ловите сами</p>
  </div>
</body>
</html>