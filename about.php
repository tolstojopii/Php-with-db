<?php
session_start();
require_once 'db.php';
?>
<!doctype html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ДарыМорей — О нас</title>
  <link rel="stylesheet" href="about.css">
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
    <h1>О нас</h1>
    <div class="hero-placeholder"></div>
  </div>

  <div class="content">
    <div class="about-text">
      <h2>Кто мы такие?</h2>
      <p>«ДарыМорей» — команда фанатов рыбалки, которая помогает другим рыбакам находить надёжное снаряжение. Мы на рынке с 2017 года, и за это время проверили сотни лодок, моторов и удилищ лично.</p>
      <p>Наша цель — чтобы каждый выезд на воду приносил только удовольствие, а не головную боль от сломанного оборудования.</p>
    </div>
    <div class="contacts">
      <h2>Свяжитесь с нами</h2>
      <p><strong>Телефон:</strong> +7 91239 92349 39</p>
      <p><strong>Email:</strong> sales@dari-morya.ru</p>
      <p><strong>Адрес производства:</strong> г. Уфа, ул. Индустриальное шоссе 37</p>
      <p><strong>Режим работы:</strong> с 10 до 22 по МСК</p>
      <p><strong>VK:</strong> +7 917 497 0 497</p>
    </div>
  </div>

  <footer>
    <p>© ДарыМорей — для тех, кто рыбачит душой</p>
  </footer>
</body>
</html>