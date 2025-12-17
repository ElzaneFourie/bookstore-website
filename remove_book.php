<?php
include 'includes/header.php';
require_login();
require_admin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id) {
  $pdo->prepare("DELETE FROM wishlist_items WHERE book_id=?")->execute([$id]);
  $pdo->prepare("DELETE FROM cart_items     WHERE book_id=?")->execute([$id]);
  $pdo->prepare("DELETE FROM books          WHERE id=?")->execute([$id]);
}

header('Location: admin.php');
exit;
