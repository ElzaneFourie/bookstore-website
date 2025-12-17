<?php
include 'includes/header.php';
require_login();
require_admin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id && $id !== $_SESSION['user_id']) {
  $pdo->prepare("DELETE FROM wishlist_items WHERE user_id=?")->execute([$id]);
  $pdo->prepare("DELETE FROM cart_items     WHERE user_id=?")->execute([$id]);
  $pdo->prepare("DELETE FROM order_items    WHERE order_id IN (SELECT id FROM orders WHERE user_id=?)")->execute([$id]);
  $pdo->prepare("DELETE FROM orders         WHERE user_id=?")->execute([$id]);
  $pdo->prepare("DELETE FROM books          WHERE seller_id=?")->execute([$id]);
  $pdo->prepare("DELETE FROM users          WHERE id=?")->execute([$id]);
}

header('Location: admin.php');
exit;
