<?php

require_once 'includes/db.php';
require_once 'includes/functions.php';

// Make sure the user is logged in
require_login();


if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['book_id'])) {
    $book_id = (int)$_POST['book_id'];
    $user_id = (int)$_SESSION['user_id'];

    $stmt = $pdo->prepare(
      "DELETE FROM wishlist_items WHERE user_id = ? AND book_id = ?"
    );
    $stmt->execute([$user_id, $book_id]);
}

// Redirect user back to the wishlist page
header('Location: wishlist.php');
exit;
