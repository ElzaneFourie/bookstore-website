<?php include 'includes/header.php';
$stmt = $pdo->query("SELECT * FROM books WHERE is_available = 1");
$books = $stmt->fetchAll();
?>
<main class="main-content homepage">
<?php foreach(['Fiction','Science Fiction','Fantasy','Mystery','Romance'] as $genre): ?>
  <section class="genre-section">
    <div class="section-header">
      <h2 class="section-title"><?= htmlspecialchars($genre) ?></h2>
      <a class="view-all-link" href="search_results.php?q=<?= urlencode($genre) ?>">View All</a>
    </div>
    <div id="carousel-<?= str_replace(' ','-',$genre) ?>" class="carousel-container">
      <button class="carousel-arrow carousel-prev" onclick="scrollCarousel('prev','carousel-<?= str_replace(' ','-',$genre) ?>')">‹</button>
      <div class="carousel-track">
        <?php foreach(array_filter($books, fn($b)=>$b['genre']==$genre) as $book): ?>
          <div class="book-card">
            <div class="book-content">
              <h3 class="book-title"><a href="book_detail.php?id=<?= $book['id'] ?>"><?= htmlspecialchars($book['title']) ?></a></h3>
              <p class="book-author"><?= htmlspecialchars($book['author'] ?: 'Unknown Author') ?></p>
              <div class="book-price">R<?= number_format($book['price'],2) ?></div>
              <span class="condition-badge condition-<?= $book['condition_type'] ?>"><?= ucfirst($book['condition_type']) ?></span>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
      <button class="carousel-arrow carousel-next" onclick="scrollCarousel('next','carousel-<?= str_replace(' ','-',$genre) ?>')">›</button>
    </div>
  </section>
<?php endforeach; ?>
</main>