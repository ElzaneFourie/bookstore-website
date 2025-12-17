<?php
include 'includes/db.php';
include 'includes/functions.php';

// If user is already logged in, send them to home
if (is_logged_in()) {
    header('Location: index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    // Fetch user by email
    $stmt = $pdo->prepare("SELECT id, password, user_type FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && $password === $user['password']) {
        $_SESSION['user_id']   = $user['id'];
        $_SESSION['user_type'] = $user['user_type'];
        header('Location: index.php');
        exit;
    } else {
        $error = 'Invalid email or password.';
    }
}

include 'includes/header.php';
?>

<main class="main-content">
  <h1>Login</h1>

  <?php if ($error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <form class="auth-form" method="POST" action="login.php">
    <div class="form-group">
      <label>Email</label>
      <input
        class="form-input"
        type="email"
        name="email"
        value="<?= htmlspecialchars($email ?? '') ?>"
        required
      >
    </div>

    <div class="form-group">
      <label>Password</label>
      <input
        class="form-input"
        type="password"
        name="password"
        required
      >
    </div>

    <button class="btn-primary" type="submit">Sign In</button>
  </form>

  <form action="register.php" method="get">
    <button class="btn-primary">Register</button>
  </form>
</main>