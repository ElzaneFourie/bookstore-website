<?php
header('Content-Type: application/json');
include 'includes/header.php';
require_login();
require_admin();

$data = json_decode(file_get_contents('php://input'), true);
$id = (int)$data['id'];
$new = $data['new_type'] ?? '';

if (!in_array($new, ['admin','seller','buyer'], true)) {
  echo json_encode(['success'=>false,'message'=>'Invalid role']); exit;
}

if ($id === $_SESSION['user_id']) {
  echo json_encode(['success'=>false,'message'=>'Cannot change your own role']); exit;
}

// If demoting user from admin to buyer but they sold books, make them seller
if ($new === 'buyer') {
  $has = $pdo->prepare("SELECT 1 FROM books WHERE seller_id=? LIMIT 1");
  $has->execute([$id]);
  if ($has->fetchColumn()) {
    $new = 'seller';
  }
}

$upd = $pdo->prepare("UPDATE users SET user_type=? WHERE id=?");
$upd->execute([$new, $id]);
echo json_encode(['success'=>true,'message'=>"Role updated to $new"]);
