<?php
require_once 'Includes/auth.php';
requireLogin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Cart | Christine Shop</title>
  <link rel="stylesheet" href="CSS/reset.css" />
  <link rel="stylesheet" href="CSS/main.css" />
</head>
<body>
  <?php require_once 'Includes/header.php'; ?>

  <main>
    <section class="section container">
      <div class="section-title">Your cart</div>
      <p class="section-subtitle">Review the items in your cart, update quantities, or clear your cart before checkout.</p>
    </section>

    <section class="section container">
      <div id="cart-items"></div>
      <div class="cart-summary">
        <strong>Total:</strong>
        <span id="cart-total">$0.00</span>
      </div>
      <div id="cart-action"></div>
    </section>
  </main>

  <?php require_once 'Includes/footer.php'; ?>
