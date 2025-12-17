<?php

session_start();
require 'includes/db.php';
require 'includes/functions.php';
require_login();

// If they clicked cancel send them back to the cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancel'])) {
    header('Location: cart.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['complete'])) {

    $required = ['cardholder_name','cardholder_surname','address','city','postal_code','country','card_expiry','cvv'];
    $errors = [];
    foreach ($required as $f) {
        if (empty(trim($_POST[$f] ?? ''))) {
            $errors[] = $f . ' is required';
        }
    }
    
    if (empty($errors)) {
        // Calculates cart total + delivery
        $stmt = $pdo->prepare("SELECT b.price FROM cart_items c JOIN books b ON c.book_id=b.id WHERE c.user_id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $prices = $stmt->fetchAll(PDO::FETCH_COLUMN);
        $subtotal = array_sum($prices);
        $delivery = 50.00; 
        $grandTotal = $subtotal + $delivery;
        
        $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_amount) VALUES (?, ?)");
        $stmt->execute([$_SESSION['user_id'], $grandTotal]);
        $orderId = $pdo->lastInsertId();
        
        // For each cart item, move to order_items and mark book unavailable
        $stmt = $pdo->prepare("SELECT book_id, price FROM cart_items c JOIN books b ON c.book_id=b.id WHERE c.user_id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $items = $stmt->fetchAll();
        $insertOI = $pdo->prepare("INSERT INTO order_items (order_id, book_id, price_at_time) VALUES (?, ?, ?)");
        $markUnavailable = $pdo->prepare("UPDATE books SET is_available = 0 WHERE id = ?");
        foreach ($items as $item) {
            $insertOI->execute([$orderId, $item['book_id'], $item['price']]);
            $markUnavailable->execute([$item['book_id']]);
        }
        
        // Clear cart
        $pdo->prepare("DELETE FROM cart_items WHERE user_id = ?")
            ->execute([$_SESSION['user_id']]);
        
        // Redirect to order history
        header('Location: order_history.php');
        exit;
    }
}

include 'includes/header.php';
?>

<main class="main-content">
  <div class="auth-container">
    <div class="auth-form-wrapper">
      <h2 class="auth-title text-center">Payment Gateway</h2>
      <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
          <ul>
            <?php foreach ($errors as $e): ?>
              <li><?= htmlspecialchars($e) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>
      <form method="POST" class="auth-form">
        <div class="form-group">
          <label class="form-label">Name of cardholder</label>
          <input name="cardholder_name" class="form-input" value="<?= htmlspecialchars($_POST['cardholder_name'] ?? '') ?>">
        </div>
        <div class="form-group">
          <label class="form-label">Surname of cardholder</label>
          <input name="cardholder_surname" class="form-input" value="<?= htmlspecialchars($_POST['cardholder_surname'] ?? '') ?>">
        </div>
        <div class="form-group">
          <label class="form-label">Address</label>
          <textarea name="address" class="form-input"><?= htmlspecialchars($_POST['address'] ?? '') ?></textarea>
        </div>
        <div class="form-group">
          <label class="form-label">City</label>
          <input name="city" class="form-input" value="<?= htmlspecialchars($_POST['city'] ?? '') ?>">
        </div>
        <div class="form-group">
          <label class="form-label">Postal Code</label>
          <input name="postal_code" class="form-input" value="<?= htmlspecialchars($_POST['postal_code'] ?? '') ?>">
        </div>
        <div class="form-group">
          <label class="form-label">Country</label>
          <input name="country" class="form-input" value="<?= htmlspecialchars($_POST['country'] ?? '') ?>">
        </div>
        <div class="form-group">
          <label class="form-label">Card Expiry Date</label>
          <input name="card_expiry" placeholder="MM/YY" class="form-input" value="<?= htmlspecialchars($_POST['card_expiry'] ?? '') ?>">
        </div>
        <div class="form-group">
          <label class="form-label">CVV</label>
          <input name="cvv" class="form-input" value="<?= htmlspecialchars($_POST['cvv'] ?? '') ?>">
        </div>
        <div class="auth-footer d-flex justify-content-between">
          <button name="cancel" type="submit" class="btn-secondary">Cancel</button>
          <button name="complete" type="submit" class="btn-primary">Complete Checkout</button>
        </div>
      </form>
    </div>
  </div>
</main>