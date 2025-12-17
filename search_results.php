<?php
include 'includes/header.php';
require_login();

$q = trim($_GET['q'] ?? '');
$books = [];

if ($q !== '') {
  $like = "%$q%";
  $stmt = $pdo->prepare(
    "SELECT * FROM books
     WHERE is_available = 1
       AND (title LIKE ? OR author LIKE ? OR genre LIKE ? OR isbn LIKE ?)"
  );
  $stmt->execute([$like,$like,$like,$like]);
  $books = $stmt->fetchAll();
}
?>

<main class="main-content">
  <h1>Search Results for “<?= htmlspecialchars($q) ?>”</h1>

  <?php if (!$books): ?>
    <p>No books found.</p>
  <?php else: ?>
    <div class="books-grid">
      <?php foreach ($books as $b): ?>
        <div class="book-card">
          <div class="book-content">
            <h3 class="book-title">
              <a href="book_detail.php?id=<?= $b['id'] ?>"><?= htmlspecialchars($b['title']) ?></a>
            </h3>
            <p class="book-author"><?= htmlspecialchars($b['author'] ?: 'Unknown Author') ?></p>
            <div class="book-price">R<?= number_format($b['price'],2) ?></div>
            <span class="condition-badge condition-<?= $b['condition_type'] ?>"><?= ucfirst($b['condition']) ?></span>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</main>