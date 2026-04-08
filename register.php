<?php
session_start();
require_once 'db.php';
$error = '';
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $pdo = Database::getConnection();
    try {
        $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
        $stmt->execute([$username, $password]);
        $_SESSION['user_id'] = $pdo->lastInsertId();
        $_SESSION['username'] = $username;
        header('Location: index.php');
        exit;
    } catch(PDOException $e) {
        $error = "Пользователь уже существует";
    }
}
?>
<!doctype html><html><head><title>Регистрация</title><link rel="stylesheet" href="main.css"></head>
<body><header><div><h2>ДарыМорей</h2></div></header>
<div style="max-width:400px; margin:50px auto; background:white; padding:20px; border-radius:10px">
<h2>Регистрация</h2>
<?php if($error): ?><p style="color:red"><?= $error ?></p><?php endif; ?>
<form method="post">
  <input type="text" name="username" placeholder="Логин" required><br><br>
  <input type="password" name="password" placeholder="Пароль" required><br><br>
  <button type="submit">Зарегистрироваться</button>
</form>
<p>Уже есть аккаунт? <a href="login.php">Войдите</a></p>
</div></body></html>