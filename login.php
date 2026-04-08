<?php
session_start();
require_once 'db.php';
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        header('Location: index.php');
        exit;
    } else {
        $error = "Неверный логин или пароль";
    }
}
?>
<!doctype html><html><head><title>Вход</title><link rel="stylesheet" href="main.css"></head>
<body><header><div><h2>ДарыМорей</h2></div></header>
<div style="max-width:400px; margin:50px auto; background:white; padding:20px; border-radius:10px">
<h2>Вход</h2>
<?php if(isset($error)): ?><p style="color:red"><?= $error ?></p><?php endif; ?>
<form method="post">
  <input type="text" name="username" placeholder="Логин" required><br><br>
  <input type="password" name="password" placeholder="Пароль" required><br><br>
  <button type="submit">Войти</button>
</form>
<p>Нет аккаунта? <a href="register.php">Зарегистрируйтесь</a></p>
</div></body></html>