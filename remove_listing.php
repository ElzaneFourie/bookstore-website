<?php
include 'includes/header.php';
require_login();

// Fetch current user's listings
$stmt = $pdo->prepare("SELECT * FROM books WHERE seller_id = ? ORDER BY id DESC");
$stmt->execute([ $_SESSION['user_id'] ]);
$books = $stmt->fetchAll();
?>

<main class="main-content">
  <h1>My Book Listings</h1>

  <?php if (!$books): ?>
    <p>You have no active listings.</p>
  <?php else: ?>
    <div class="carousel-container" id="my-listings-track">
      <button class="carousel-arrow carousel-prev" onclick="scrollCarousel('prev','my-listings-track')">‹</button>
      <div class="carousel-track">
        <?php foreach ($books as $b): ?>
          <div class="book-card">
            <div class="book-content">
              <h3 class="book-title">
                <a href="book_detail.php?id=<?= $b['id'] ?>"><?= htmlspecialchars($b['title']) ?></a>
              </h3>
              <p class="book-author"><?= htmlspecialchars($b['author'] ?: 'Unknown Author') ?></p>
              <div class="book-price">$<?= number_format($b['price'],2) ?></div>
              <span class="condition-badge condition-<?= $b['condition_type'] ?>"><?= ucfirst($b['condition']) ?></span>
              <div class="book-actions">
                <form method="POST" action="remove_listing.php">
                  <input type="hidden" name="book_id" value="<?= $b['id'] ?>">
                  <button class="btn-danger" type="submit">Remove</button>
                </form>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
      <button class="carousel-arrow carousel-next" onclick="scrollCarousel('next','my-listings-track')">›</button>
    </div>
  <?php endif; ?>
</main>