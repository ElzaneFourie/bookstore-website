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

// Prevent adding your own listing
$stmt = $pdo->prepare("SELECT seller_id FROM books WHERE id = ?");
$stmt->execute([$book_id]);
$book = $stmt->fetch();

if (!$book || $book['seller_id'] === $user_id) {
    header('Location: book_detail.php?id=' . $book_id);
    exit;
}

// Add to wishlist if not already there
$stmt = $pdo->prepare("SELECT 1 FROM wishlist_items WHERE user_id = ? AND book_id = ?");
$stmt->execute([$user_id, $book_id]);

if (!$stmt->fetch()) {
    $insert = $pdo->prepare("INSERT INTO wishlist_items (user_id, book_id) VALUES (?, ?)");
    $insert->execute([$user_id, $book_id]);
}

header('Location: wishlist.php');
exit;
