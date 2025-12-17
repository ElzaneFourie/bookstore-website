<?php

include 'includes/header.php';
require_login();

// Fetch all listings for this seller
$stmt = $pdo->prepare("
  SELECT id, title, author, price, condition_type, is_available
    FROM books
   WHERE seller_id = ?
   ORDER BY id DESC
");
$stmt->execute([$_SESSION['user_id']]);
$books = $stmt->fetchAll();
?>

<main class="main-content">
  <h1>My Listings</h1>

  <?php if (empty($books)): ?>
    <p>You haven’t listed any books yet.</p>
  <?php else: ?>
    <div class="listings-grid">
      <?php foreach ($books as $b): ?>
        <div class="book-card">
          <div class="book-content">
            <h3 class="book-title"><?= htmlspecialchars($b['title']) ?></h3>
            <p class="book-author"><?= htmlspecialchars($b['author'] ?: 'Unknown Author') ?></p>
            <div class="book-price">R&nbsp;<?= number_format($b['price'],2) ?></div>
            <span class="condition-badge condition-<?= $b['condition_type'] ?>">
              <?= ucfirst($b['condition_type']) ?>
            </span>
          </div>

          <div class="book-actions">
            <!-- Remove button -->
            <form method="POST" action="remove_listing.php">
              <input type="hidden" name="book_id" value="<?= $b['id'] ?>">
              <button type="submit" class="btn-danger">Remove</button>
            </form>

            <!-- Edit vs Sold -->
            <?php if ($b['is_available']): ?>
              <a href="edit_listing.php?id=<?= $b['id'] ?>"
                 class="btn-secondary">Edit</a>
            <?php else: ?>
              <span class="btn-outline-dark sold">SOLD ✓</span>
            <?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</main>