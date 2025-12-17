<?php

require_once 'includes/db.php';
require_once 'includes/functions.php';
require_login();

$user_id = (int)$_SESSION['user_id'];

// Fetch all wishlist items and their book data
$stmt = $pdo->prepare("
  SELECT b.*
  FROM wishlist_items w
  JOIN books b ON w.book_id = b.id
  WHERE w.user_id = ?
    AND b.is_available = 1
");

$stmt->execute([$user_id]);
$books = $stmt->fetchAll();

include 'includes/header.php';
?>

<main class="main-content">
  <h1>My Wishlist</h1>

  <?php if (empty($books)): ?>
    <p>You have no books in your wishlist.</p>
  <?php else: ?>
    <div class="books-grid">
      <?php foreach ($books as $b): ?>
        <div class="book-card">
          <div class="book-content">
            <h3 class="book-title">
              <a href="book_detail.php?id=<?= $b['id'] ?>">
                <?= htmlspecialchars($b['title']) ?>
              </a>
            </h3>
            <p class="book-author">
              <?= htmlspecialchars($b['author'] ?: 'Unknown Author') ?>
            </p>
            <div class="book-price">
              R<?= number_format($b['price'], 2) ?>
            </div>
            <span class="condition-badge condition-<?= $b['condition_type'] ?>">
              <?= ucfirst($b['condition_type']) ?>
            </span>

            <form method="POST" action="remove_from_wishlist.php" style="margin-top: 1rem;">
              <input type="hidden" name="book_id" value="<?= $b['id'] ?>">
              <button class="btn-danger" type="submit">Remove from Wishlist</button>
            </form>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</main>