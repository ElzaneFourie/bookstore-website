<?php
include 'includes/header.php';
require_login();

// Validate and fetch book
$bookId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare("
  SELECT b.*, u.first_name, u.last_name
  FROM books b
  JOIN users u ON b.seller_id = u.id
  WHERE b.id = ?
");
$stmt->execute([$bookId]);
$book = $stmt->fetch();

if (!$book) {
    echo "<main class='main-content'><p>Book not found.</p></main>";
    include 'includes/footer.php';
    exit;
}

// Check if in cart/wishlist
$inCart = false;
$inWish = false;
$uid = $_SESSION['user_id'];

$cartStmt = $pdo->prepare("SELECT 1 FROM cart_items WHERE user_id = ? AND book_id = ?");
$cartStmt->execute([$uid, $bookId]);
$inCart = (bool)$cartStmt->fetchColumn();

$wishStmt = $pdo->prepare("SELECT 1 FROM wishlist_items WHERE user_id = ? AND book_id = ?");
$wishStmt->execute([$uid, $bookId]);
$inWish = (bool)$wishStmt->fetchColumn();
?>

<main class="main-content">
  <div class="book-detail-container">
    <div class="book-detail-header">
      <h1 class="book-detail-title"><?= htmlspecialchars($book['title']) ?></h1>
      <p class="book-detail-author"><?= htmlspecialchars($book['author'] ?: 'Unknown Author') ?></p>
      <p>Seller: <?= htmlspecialchars($book['first_name'] . ' ' . $book['last_name']) ?></p>
    </div>

    <div class="book-detail-meta">
      <div class="book-detail-price">R<?= number_format($book['price'],2) ?></div>
      <span class="condition-badge condition-<?= $book['condition_type'] ?>">
        <?= ucfirst($book['condition_type']) ?>
      </span>
    </div>

    <div class="book-detail-description">
      <p><?= nl2br(htmlspecialchars($book['description'])) ?></p>
    </div>

    <div class="book-detail-actions">
      <?php if ($book['is_available'] && $book['seller_id'] != $uid): ?>
        <?php if (!$inCart): ?>
          <form method="POST" action="add_to_cart.php">
            <input type="hidden" name="book_id" value="<?= $bookId ?>">
            <button class="btn-success" type="submit">Add to Cart</button>
          </form>
        <?php else: ?>
          <button class="btn-outline-dark" disabled>In Cart</button>
        <?php endif; ?>

        <?php if (!$inWish): ?>
          <form method="POST" action="add_to_wishlist.php">
            <input type="hidden" name="book_id" value="<?= $bookId ?>">
            <button class="btn-success" type="submit">Add to Wishlist</button>
          </form>
        <?php else: ?>
          <button class="btn-outline-dark" disabled>In Wishlist</button>
        <?php endif; ?>
      <?php endif; ?>
    </div>
  </div>
</main>