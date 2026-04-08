<?php
session_start();
require_once 'db.php';
if(!isset($_SESSION['user_id'])) die("Доступ запрещён");
$id = (int)$_POST['id'];
$qty = (int)$_POST['quantity'];
$pdo = Database::getConnection();
$pdo->prepare("UPDATE cart SET quantity = ? WHERE id = ? AND user_id = ?")->execute([$qty, $id, $_SESSION['user_id']]);
header('Location: cart.php');