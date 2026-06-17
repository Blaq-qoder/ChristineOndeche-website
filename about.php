<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>About | Christine Shop</title>
  <link rel="stylesheet" href="CSS/reset.css" />
  <link rel="stylesheet" href="CSS/main.css" />
</head>
<body>
  <?php require_once 'Includes/header.php'; ?>

  <main>
    <section class="section container">
      <div class="section-title">Our story</div>
      <p class="section-subtitle">Christine Shop was created to bring thoughtfully selected apparel and lifestyle pieces to customers who appreciate everyday luxury without the fuss.</p>
    </section>

    <section class="section container">
      <div class="about-grid">
        <div>
          <div class="feature-card">
            <h3>Curated quality</h3>
            <p>Each item is chosen for its craftsmanship, fabric, and timeless style so that every purchase feels special and lasting.</p>
          </div>

          <div class="feature-card" style="margin-top: 1.5rem;">
            <h3>Thoughtful design</h3>
            <p>From wardrobe essentials to gift-ready accessories, our collection is designed to make dressing, gifting, and hosting feel elegant and effortless.</p>
          </div>
        </div>

        <img src="https://via.placeholder.com/900x620?text=Shop+Team" alt="Shop team" />
      </div>
    </section>

    <section class="section container">
      <div class="section-title">Values that matter</div>
      <div class="grid grid-3">
        <div class="feature-card">
          <h3>Friendly service</h3>
          <p>Our team is here to help you find the perfect item, answer questions, and make shopping feel personal and easy.</p>
        </div>
        <div class="feature-card">
          <h3>Fast shipping</h3>
          <p>Orders ship quickly in secure packaging, with updates delivered right to your inbox.</p>
        </div>
        <div class="feature-card">
          <h3>Easy returns</h3>
          <p>We want every purchase to feel right. If it doesn’t, our return process is simple and customer-focused.</p>
        </div>
      </div>
    </section>
  </main>

  <?php require_once 'Includes/footer.php'; ?>
