<?php
include 'includes/header.php';
require_login();

// Fetch user info
$stmt = $pdo->prepare("SELECT username, email, first_name, last_name, phone, age, user_type FROM users WHERE id = ?");
$stmt->execute([ $_SESSION['user_id'] ]);
$user = $stmt->fetch();
?>

<main class="main-content">
  <h1>Account Information</h1>

  <?php if ($user): ?>
    <div class="auth-form" style="max-width:600px; margin:auto;">
      <p><strong>Username:</strong> <?= htmlspecialchars($user['username']) ?></p>
      <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
      <p><strong>Name:</strong> <?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?></p>
      <?php if ($user['phone']): ?>
        <p><strong>Phone:</strong> <?= htmlspecialchars($user['phone']) ?></p>
      <?php endif; ?>
      <?php if ($user['age']): ?>
        <p><strong>Age:</strong> <?= (int)$user['age'] ?></p>
      <?php endif; ?>
      <p><strong>Role:</strong> <?= htmlspecialchars(ucfirst($user['user_type'])) ?></p>
      <a class="btn-primary" href="edit_account.php">Edit Account</a>
    </div>
  <?php else: ?>
    <p>User not found.</p>
  <?php endif; ?>
</main>