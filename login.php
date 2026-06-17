<?php
require_once 'Includes/auth.php';
if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$errors = [];
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $errors[] = 'Email and password are required.';
    } else {
        $user = getUserByEmail($email);
        if (!$user || !password_verify($password, $user['password'])) {
            $errors[] = 'Email or password is incorrect.';
        } else {
            loginUser($user);
            header('Location: index.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login | Christine Shop</title>
  <link rel="stylesheet" href="CSS/reset.css" />
  <link rel="stylesheet" href="CSS/main.css" />
</head>
<body>
  <?php require_once 'Includes/header.php'; ?>

  <main class="section container">
    <div class="section-title">Login to your account</div>
    <p class="section-subtitle">Enter your credentials to access saved carts and account details.</p>

    <?php if ($errors): ?>
      <div class="card feature-card" style="border-color:#e06b5f;">
        <ul style="color:#b43830;">
          <?php foreach ($errors as $error): ?>
            <li><?= htmlspecialchars($error) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <div class="card form-card">
      <form method="post" action="login.php">
        <div class="form-group">
          <label for="email">Email</label>
          <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" required />
        </div>
        <div class="form-group">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" required />
        </div>
        <button class="btn" type="submit">Login</button>
      </form>
      <p style="margin-top:1rem; color:#6e675f;">Don't have an account? <a href="register.php">Register here</a>.</p>
    </div>
  </main>

  <?php require_once 'Includes/footer.php'; ?>
