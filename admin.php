<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'includes/header.php';
require_login();
require_admin();  // Ensure only admins can access

// Fetch all users
$userStmt = $pdo->query("SELECT id, username, first_name, last_name, email, user_type FROM users ORDER BY id");
$users = $userStmt->fetchAll();

// Fetch all books with seller info
$bookStmt = $pdo->query("
    SELECT b.id, b.title, b.author, b.genre, b.condition_type, b.price,
           u.first_name AS seller_first, u.last_name AS seller_last
    FROM books b
    JOIN users u ON b.seller_id = u.id
    ORDER BY b.id
");
$books = $bookStmt->fetchAll();
?>

<main class="main-content">
  <h1>Admin Panel</h1>

  <!-- Users Management -->
  <section class="admin-section">
    <h2 class="admin-title">Manage Users</h2>
    <input type="text" id="userSearch" class="search-input-admin" placeholder="Search users...">
    <div id="usersList" class="search-results">
      <?php foreach ($users as $u): ?>
        <div class="search-result-item" data-username="<?= strtolower($u['username']) ?>" data-email="<?= strtolower($u['email']) ?>">
          <div>
            <strong><?= htmlspecialchars($u['first_name'] . ' ' . $u['last_name']) ?></strong>
            <span>(<?= htmlspecialchars($u['username']) ?> - <?= htmlspecialchars($u['email']) ?>)</span>
            <em><?= htmlspecialchars(ucfirst($u['user_type'])) ?></em>
          </div>
          <?php if ($u['id'] != $_SESSION['user_id']): ?>
            <button class="btn-danger" onclick="if(confirm('Remove this user?')) location.href='remove_user.php?id=<?= $u['id'] ?>'">
              Remove
            </button>
            <button class="btn-secondary" onclick="toggleRole(<?= $u['id'] ?>)">
              Toggle Role
            </button>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- Books Management -->
  <section class="admin-section">
    <h2 class="admin-title">Manage Books</h2>
    <input type="text" id="bookSearch" class="search-input-admin" placeholder="Search books...">
    <div id="booksList" class="search-results">
      <?php foreach ($books as $b): ?>
        <div class="search-result-item"
             data-title="<?= strtolower($b['title']) ?>"
             data-author="<?= strtolower($b['author']) ?>"
             data-seller="<?= strtolower($b['seller_first'] . ' ' . $b['seller_last']) ?>">
          <div>
            <strong><?= htmlspecialchars($b['title']) ?></strong>
            <span><?= htmlspecialchars($b['author'] ?: 'Unknown') ?></span>
            <em>by <?= htmlspecialchars($b['seller_first'] . ' ' . $b['seller_last']) ?></em>
            <p>Genre: <?= htmlspecialchars($b['genre']) ?> | Condition: <?= htmlspecialchars(ucfirst($b['condition_type'])) ?> | $<?= number_format($b['price'],2) ?></p>
          </div>
          <button class="btn-danger" onclick="if(confirm('Remove this book?')) location.href='remove_book.php?id=<?= $b['id'] ?>'">
            Remove
          </button>
        </div>
      <?php endforeach; ?>
    </div>
  </section>
</main>

<script>
// Search for users
document.getElementById('userSearch').addEventListener('input', function(){
  const q = this.value.toLowerCase();
  document.querySelectorAll('#usersList .search-result-item').forEach(item => {
    const username = item.dataset.username;
    const email = item.dataset.email;
    item.style.display = (username.includes(q) || email.includes(q)) ? 'flex' : 'none';
  });
});

// Search for books
document.getElementById('bookSearch').addEventListener('input', function(){
  const q = this.value.toLowerCase();
  document.querySelectorAll('#booksList .search-result-item').forEach(item => {
    const title = item.dataset.title;
    const author = item.dataset.author;
    const seller = item.dataset.seller;
    item.style.display = (title.includes(q) || author.includes(q) || seller.includes(q)) ? 'flex' : 'none';
  });
});

// Toggle user role
function toggleRole(userId) {
  const newType = prompt('Enter new role (admin, seller, buyer):');
  if (!newType) return;
  fetch('toggle_user_role.php', {
    method: 'POST',
    headers: {'Content-Type':'application/json'},
    body: JSON.stringify({id: userId, new_type: newType})
  })
    .then(r => r.json())
    .then(res => {
      alert(res.message);
      if (res.success) location.reload();
    });
}
</script>