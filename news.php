<?php
session_start();
require_once 'db.php';
?>
<!doctype html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ДарыМорей — Новости</title>
  <link rel="stylesheet" href="news.css">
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
    <h1>Новости и события</h1>
    <div class="hero-placeholder"></div>
  </div>

  <div class="news-grid">
    <div class="news-card">
      <div class="news-img-placeholder">
        <img src="image/джиган.jpg" alt="Джиган" style="width:100%; height:100%; object-fit:cover;">
      </div>
      <h3>Джиган поймал рыбу вертихвостку НА НАШУ УДОЧКУ</h3>
      <p class="date">12 апреля 2026</p>
      <a href="#" class="read-more">Читать →</a>
    </div>
    <div class="news-card">
      <div class="news-img-placeholder">
        <img src="image/егор.jpg" alt="Егор Крид" style="width:100%; height:100%; object-fit:cover;">
      </div>
      <h3>С помощью НАШЕЙ ЛОДКИ Егор Крид утонул в болоте</h3>
      <p class="date">5 апреля 2026</p>
      <a href="#" class="read-more">Читать →</a>
    </div>
    <div class="news-card">
      <div class="news-img-placeholder">
        <img src="image/баста.jpg" alt="Баста" style="width:100%; height:100%; object-fit:cover;">
      </div>
      <h3>Баста поженился с женой из-за улова на НАШ СПИНИНГ</h3>
      <p class="date">1 апреля 2026</p>
      <a href="#" class="read-more">Читать →</a>
    </div>
    <div class="news-card">
      <div class="news-img-placeholder">
        <img src="image/брудочка.jpg" alt="Открытие шоу-рума" style="width:100%; height:100%; object-fit:cover;">
      </div>
      <h3>Открытие шоу-рума в Уфе</h3>
      <p class="date">25 марта 2026</p>
      <a href="#" class="read-more">Читать →</a>
    </div>
  </div>

  <footer>
    <p>© ДарыМорей — свежие новости для рыбаков</p>
  </footer>
</body>
</html>