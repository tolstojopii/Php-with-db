<?php
session_start();
require_once 'db.php';
?>
<!doctype html>
<html lang="ru">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>ДарыМорей — Каталог</title>
  <link rel="stylesheet" href="catalog.css">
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
    <h1>Каталог товаров в Курске</h1>
    <p>В каталоге представлены лодки ПВХ, лодочные моторы и необходимые аксессуары для качественного путешествия по воде!</p>
    <div class="box"></div>
  </div>

  <div class="card-box">
    <?php
    $products = [
      ['name' => 'Лодки РЫБЧКИ', 'price' => 1200, 'img' => 'лодка2.jpg'],
      ['name' => 'Лодочные Моторы', 'price' => 1200, 'img' => 'мотор.jpg'],
      ['name' => 'ЛучшиеУДИЛИЩА', 'price' => 1200, 'img' => 'спининг.jpg'],
      ['name' => 'ЛодкиРЫБЧКИ', 'price' => 1200, 'img' => 'лодка.jpg'],
      ['name' => 'Лодочные Моторы', 'price' => 1200, 'img' => 'мотор2.jpg'],
      ['name' => 'ЛучшиеУДИЛИЩА', 'price' => 1200, 'img' => 'спининг2.jpg']
    ];
    foreach($products as $p): ?>
    <div class="card">
      <p><?= $p['name'] ?></p>
      <img src="image/<?= $p['img'] ?>" alt="">
      <p><?= $p['price'] ?>$</p>
      <?php if(isset($_SESSION['user_id'])): ?>
        <button class="add-to-cart" data-name="<?= $p['name'] ?>" data-price="<?= $p['price'] ?>">В корзину</button>
      <?php else: ?>
        <button class="add-to-cart-disabled" disabled>Войдите, чтобы купить</button>
      <?php endif; ?>
    </div>
    <?php endforeach; ?>
  </div>

  <div class="facts">
    <div class="same-facts"><h2>Гарантия до 5 лет</h2><p>Прямая гарантия производителя на швы и установленную фурнитуру.</p></div>
    <div class="same-facts"><h2>Лучшие цена-качество</h2><p>Наилучшее соотношение цены и комплектации лодок в России</p></div>
    <div class="same-facts"><h2>Самая богатая комплетация</h2><p>Предусмотрели все, что нужно для комфортного отдыха на воде</p></div>
  </div>

  <?php if(isset($_SESSION['user_id'])): ?>
  <script>
    // AJAX добавление в корзину
    document.querySelectorAll('.add-to-cart').forEach(btn => {
      btn.addEventListener('click', () => {
        let name = btn.dataset.name;
        let price = btn.dataset.price;
        fetch('add_to_cart.php', {
          method: 'POST',
          headers: {'Content-Type': 'application/x-www-form-urlencoded'},
          body: 'name=' + encodeURIComponent(name) + '&price=' + encodeURIComponent(price)
        })
        .then(res => res.text())
        .then(data => alert(data));
      });
    });
  </script>
  <?php endif; ?>
</body>
</html>