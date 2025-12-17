<?php

require_once 'includes/db.php';
require_once 'includes/functions.php';
require_login();

$user_id = (int)$_SESSION['user_id'];

// Fetch cart items and their book info
$stmt = $pdo->prepare("
  SELECT ci.id AS item_id, b.title, b.author, b.genre, b.isbn,
         b.price, b.condition_type
  FROM cart_items ci
  JOIN books b ON ci.book_id = b.id
  WHERE ci.user_id = ?
");
$stmt->execute([$user_id]);
$cart_items = $stmt->fetchAll();

// Calculate totals
$delivery_fee = 50;
$total_price = array_reduce($cart_items, function($sum, $item) {
    return $sum + $item['price'];
}, 0.0);
$grand_total = $total_price + $delivery_fee;

include 'includes/header.php';
?>

<main class="main-content">
  <div class="cart-layout">
    <!-- Items -->
    <section class="cart-items-list">
      <h1>My Cart</h1>

      <?php if (empty($cart_items)): ?>
        <p>Your cart is empty.</p>
      <?php else: ?>
        <?php foreach ($cart_items as $ci): ?>
          <div class="cart-item">
            <div class="cart-item-info">
              <h3><?= htmlspecialchars($ci['title']) ?></h3>
              <p>
                <?= htmlspecialchars($ci['author'] ?: 'Unknown Author') ?>
                <?php if ($ci['isbn']): ?>
                  • ISBN <?= htmlspecialchars($ci['isbn']) ?>
                <?php endif; ?>
              </p>
            </div>
            <div class="cart-item-actions">
              <span class="cart-item-price">R <?= number_format($ci['price'], 2) ?></span>
              <form method="POST" action="remove_from_cart.php">
                <input type="hidden" name="item_id" value="<?= $ci['item_id'] ?>">
                <button class="btn-danger" type="submit">Remove</button>
              </form>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </section>

    <!-- Summary -->
    <aside class="cart-summary">
      <h2>Summary</h2>
      <div class="summary-line">
        <span>Total Price:</span>
        <span>R <?= number_format($total_price, 2) ?></span>
      </div>
      <div class="summary-line">
        <span>Delivery Fee:</span>
        <span>R <?= number_format($delivery_fee, 2) ?></span>
      </div>
      <hr>
      <div class="summary-line grand-total">
        <strong>Grand Total:</strong>
        <strong>R <?= number_format($grand_total, 2) ?></strong>
      </div>
      <?php if (!empty($cart_items)): ?>
        <form method="POST" action="process_payment.php">
            <button type="submit" class="btn-success w-100">Proceed to Payment</button>
        </form>
      <?php endif; ?>
    </aside>
  </div>
</main>