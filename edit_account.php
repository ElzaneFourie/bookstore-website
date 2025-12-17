<?php

include 'includes/db.php';
include 'includes/functions.php';
require_login();

// Redirect if password not confirmed
if (empty($_SESSION['password_confirmed'])) {
    header('Location: confirm_password.php');
    exit;
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first = trim($_POST['first_name']);
    $last  = trim($_POST['last_name']);
    $phone = trim($_POST['phone']);
    $age   = trim($_POST['age']);

    if ($first === '') { $errors[] = 'First name is required.'; }
    if ($last === '')  { $errors[] = 'Last name is required.'; }

    if (empty($errors)) {
        $update = $pdo->prepare(
            "UPDATE users
             SET first_name = ?, last_name = ?, phone = ?, age = ?
             WHERE id = ?"
        );
        $update->execute([
            $first,
            $last,
            $phone ?: null,
            $age ?: null,
            $_SESSION['user_id']
        ]);

        unset($_SESSION['password_confirmed']);
        header('Location: account.php');
        exit;
    }
}

include 'includes/header.php';

// Fetch current user data
$stmt = $pdo->prepare("SELECT first_name, last_name, phone, age FROM users WHERE id = ?");
$stmt->execute([ $_SESSION['user_id'] ]);
$user = $stmt->fetch();
?>

<main class="main-content">
  <h1>Edit Account</h1>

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
    <div class="form-group">
      <label>First Name</label>
      <input
        class="form-input"
        type="text"
        name="first_name"
        value="<?= htmlspecialchars($user['first_name']) ?>"
        required
      >
    </div>

    <div class="form-group">
      <label>Last Name</label>
      <input
        class="form-input"
        type="text"
        name="last_name"
        value="<?= htmlspecialchars($user['last_name']) ?>"
        required
      >
    </div>

    <div class="form-group">
      <label>Phone</label>
      <input
        class="form-input"
        type="text"
        name="phone"
        value="<?= htmlspecialchars($user['phone']) ?>"
      >
    </div>

    <div class="form-group">
      <label>Age</label>
      <input
        class="form-input"
        type="number"
        name="age"
        value="<?= htmlspecialchars($user['age']) ?>"
        min="0"
      >
    </div>

    <button class="btn-primary" type="submit">Save Changes</button>
  </form>
</main>