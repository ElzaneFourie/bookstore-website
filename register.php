<?php include 'includes/header.php';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $username = $_POST['username']; $email = $_POST['email'];
    $first = $_POST['first_name']; $last = $_POST['last_name'];
    $password = $_POST['password'];
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
    $stmt->execute([$username, $email]);
    if ($stmt->fetch()) {
        echo "<p>Username or email already exists.</p>";
    } else {
        $stmt = $pdo->prepare("INSERT INTO users (username,email,password,first_name,last_name) VALUES (?,?,?,?,?)");
        $stmt->execute([$username,$email,$password,$first,$last]);
        echo "<p>Registration successful!</p>";
    }
}
?>
<div class="auth-container"><div class="auth-form-wrapper"><form class="auth-form" method="POST">
<h2 class="auth-title">Register</h2>
<div class="form-group"><label>Username</label><input class="form-input" type="text" name="username" required></div>
<div class="form-group"><label>Email</label><input class="form-input" type="email" name="email" required></div>
<div class="form-group"><label>First Name</label><input class="form-input" type="text" name="first_name" required></div>
<div class="form-group"><label>Last Name</label><input class="form-input" type="text" name="last_name" required></div>
<div class="form-group"><label>Password</label><input class="form-input" type="password" name="password" required></div>
<button class="btn-primary" type="submit">Register</button>
</form></div></div>