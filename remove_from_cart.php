<?php
session_start();
require_once 'db.php';
if(!isset($_SESSION['user_id'])) die("Доступ запрещён");
$id = (int)$_GET['id'];
$pdo = Database::getConnection();
$pdo->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?")->execute([$id, $_SESSION['user_id']]);
header('Location: cart.php');