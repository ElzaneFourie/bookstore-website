<?php

require_once 'includes/db.php';
require_once 'includes/functions.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['book_id'])) {
    header('Location: index.php');
    exit;
}

$book_id = (int)$_POST['book_id'];
$user_id = (int)$_SESSION['user_id'];

// Verify book exists and is available
$stmt = $pdo->prepare("SELECT seller_id, is_available FROM books WHERE id = ?");
$stmt->execute([$book_id]);
$book = $stmt->fetch();

if (!$book || !$book['is_available'] || $book['seller_id'] === $user_id) {
    header('Location: book_detail.php?id=' . $book_id);
    exit;
}

// Add to cart if not already there
$stmt = $pdo->prepare("SELECT 1 FROM cart_items WHERE user_id = ? AND book_id = ?");
$stmt->execute([$user_id, $book_id]);

if (!$stmt->fetch()) {
    $insert = $pdo->prepare("INSERT INTO cart_items (user_id, book_id) VALUES (?, ?)");
    $insert->execute([$user_id, $book_id]);
}

header('Location: cart.php');
exit;
