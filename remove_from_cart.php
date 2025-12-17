<?php

require_once 'includes/db.php';
require_once 'includes/functions.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['item_id'])) {
    $item_id = (int)$_POST['item_id'];
    $user_id = (int)$_SESSION['user_id'];

    // Delete that cart item
    $stmt = $pdo->prepare(
      "DELETE FROM cart_items WHERE id = ? AND user_id = ?"
    );
    $stmt->execute([$item_id, $user_id]);
}

// Redirect back to the cart page
header('Location: cart.php');
exit;