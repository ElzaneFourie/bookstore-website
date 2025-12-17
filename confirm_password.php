<?php

include 'includes/db.php';
include 'includes/functions.php';
require_login();

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pwd = $_POST['password'] ?? '';

    // Fetch stored password
    $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
    $stmt->execute([ $_SESSION['user_id'] ]);
    $user = $stmt->fetch();

    if ($user && $pwd === $user['password']) {
        $_SESSION['password_confirmed'] = true;
        header('Location: edit_account.php');
        exit;
    } else {
        $message = 'Incorrect password.';
    }
}

include 'includes/header.php';
?>

<main class="main-content">
  <h1>Confirm Password</h1>

  <?php if ($message): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($message) ?></div>
  <?php endif; ?>

  <form class="auth-form" method="POST">
    <div class="form-group">
      <label>Password</label>
      <input
        class="form-input"
        type="password"
        name="password"
        required
      >
    </div>
    <button class="btn-primary" type="submit">Confirm</button>
  </form>
</main>