<?php
include 'includes/header.php';
require_login();

$errors = [];
$title = $author = $genre = $isbn = $description = $price = $condition = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect & validate inputs
    $title       = trim($_POST['title']);
    $author      = trim($_POST['author']);
    $genre       = trim($_POST['genre']);
    $isbn        = trim($_POST['isbn']);
    $description = trim($_POST['description']);
    $price       = trim($_POST['price']);
    $condition   = trim($_POST['condition']);

    if ($title === '')       $errors[] = 'Title is required.';
    if ($genre === '')       $errors[] = 'Genre is required.';
    if ($description === '') $errors[] = 'Description is required.';
    if (!is_numeric($price)) $errors[] = 'Price must be a number.';
    if ($condition === '')   $errors[] = 'Condition is required.';

    // Check unique ISBN
    if ($isbn !== '') {
        $stmt = $pdo->prepare("SELECT 1 FROM books WHERE isbn = ?");
        $stmt->execute([$isbn]);
        if ($stmt->fetchColumn()) {
            $errors[] = 'A book with that ISBN already exists.';
        }
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("
            INSERT INTO books (title, author, genre, isbn, description, price, condition_type, seller_id, is_available)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, 1)
        ");
        $stmt->execute([
            $title, $author, $genre, $isbn, $description,
            (float)$price, $condition, $_SESSION['user_id']
        ]);

        // Promote user to seller
        $stmt2 = $pdo->prepare("UPDATE users SET user_type = 'seller' WHERE id = ? AND user_type = 'buyer'");
        $stmt2->execute([ $_SESSION['user_id'] ]);

        header('Location: my_listings.php');
        exit;
    }
}
?>

<main class="main-content">
  <h1>List A Book</h1>

  <?php if ($errors): ?>
    <div class="alert alert-danger">
      <ul>
        <?php foreach ($errors as $e): ?>
          <li><?= htmlspecialchars($e) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <form class="auth-form" method="POST">
    <div class="form-group"><label>Title</label>
      <input class="form-input" name="title" value="<?= htmlspecialchars($title) ?>" required>
    </div>

    <div class="form-group"><label>Author</label>
      <input class="form-input" name="author" value="<?= htmlspecialchars($author) ?>">
    </div>

    <div class="form-group"><label>Genre</label>
      <input class="form-input" name="genre" value="<?= htmlspecialchars($genre) ?>" required>
    </div>

    <div class="form-group"><label>ISBN</label>
      <input class="form-input" name="isbn" value="<?= htmlspecialchars($isbn) ?>">
    </div>

    <div class="form-group"><label>Description</label>
      <textarea class="form-input" name="description" required><?= htmlspecialchars($description) ?></textarea>
    </div>

    <div class="form-group"><label>Price</label>
      <input class="form-input" name="price" value="<?= htmlspecialchars($price) ?>" required>
    </div>

    <div class="form-group"><label>Condition</label>
      <select class="form-input" name="condition" required>
        <option value="">Select</option>
        <option value="new"     <?= $condition==='new'?'selected':'' ?>>New</option>
        <option value="used"    <?= $condition==='used'?'selected':'' ?>>Used</option>
        <option value="damaged" <?= $condition==='damaged'?'selected':'' ?>>Damaged</option>
      </select>
    </div>

    <button class="btn-primary" type="submit">Upload Listing</button>
  </form>
</main>