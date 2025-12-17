<?php
include 'includes/header.php';
require_login();

// Fetch orders
$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY id DESC");
$stmt->execute([ $_SESSION['user_id'] ]);
$orders = $stmt->fetchAll();
?>

<main class="main-content">
  <h1>Order History</h1>

  <?php if (!$orders): ?>
    <p>You have not placed any orders.</p>
  <?php else: ?>
    <?php foreach ($orders as $o): ?>
      <div class="order-summary">
        <h3>Order #<?= $o['id'] ?> - R<?= number_format($o['total_amount'],2) ?></h3>
        <ul>
          <?php
          $itemStmt = $pdo->prepare("SELECT b.title, oi.price_at_time FROM order_items oi JOIN books b ON oi.book_id=b.id WHERE oi.order_id = ?");
          $itemStmt->execute([ $o['id'] ]);
          $orderItems = $itemStmt->fetchAll();
          foreach ($orderItems as $oi): ?>
            <li><?= htmlspecialchars($oi['title']) ?> — R<?= number_format($oi['price_at_time'],2) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</main>