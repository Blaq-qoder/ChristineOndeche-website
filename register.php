<?php
require_once 'Includes/auth.php';
if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$errors = [];
$name = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if ($name === '' || $email === '' || $password === '' || $confirmPassword === '') {
        $errors[] = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    } elseif ($password !== $confirmPassword) {
        $errors[] = 'Passwords do not match.';
    } elseif (getUserByEmail($email)) {
        $errors[] = 'That email is already registered.';
    } else {
        $userId = createUser($name, $email, $password);
        if ($userId) {
            $user = getUserByEmail($email);
            loginUser($user);
            header('Location: index.php');
            exit;
        }
        $errors[] = 'Unable to create account at this time. Please try again later.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Register | Christine Shop</title>
  <link rel="stylesheet" href="CSS/reset.css" />
  <link rel="stylesheet" href="CSS/main.css" />
</head>
<body>
  <?php require_once 'Includes/header.php'; ?>

  <main class="section container">
    <div class="section-title">Create your account</div>
    <p class="section-subtitle">Sign up to save your cart, view order details, and access member-only features.</p>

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
      <form method="post" action="register.php">
        <div class="form-group">
          <label for="name">Full name</label>
          <input type="text" id="name" name="name" value="<?= htmlspecialchars($name) ?>" required />
        </div>
        <div class="form-group">
          <label for="email">Email</label>
          <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" required />
        </div>
        <div class="form-group">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" required />
        </div>
        <div class="form-group">
          <label for="confirm_password">Confirm password</label>
          <input type="password" id="confirm_password" name="confirm_password" required />
        </div>
        <button class="btn" type="submit">Register</button>
      </form>
      <p style="margin-top:1rem; color:#6e675f;">Already have an account? <a href="login.php">Login here</a>.</p>
    </div>
  </main>

  <?php require_once 'Includes/footer.php'; ?>
