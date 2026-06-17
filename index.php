<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Christine Shop | Home</title>
  <link rel="stylesheet" href="CSS/reset.css" />
  <link rel="stylesheet" href="CSS/main.css" />
</head>
<body>
  <?php require_once 'Includes/header.php'; ?>

  <main>
    <section class="hero">
      <div class="hero-copy container">
        <h1>Shop refined fashion &amp; everyday essentials.</h1>
        <p>Discover thoughtfully curated pieces that add warmth, polish, and ease to your wardrobe and home.</p>
        <div>
          <a class="btn" href="products.php">Shop the collection</a>
          <a class="secondary-btn" href="about.php">Learn our story</a>
        </div>
      </div>
    </section>

    <section class="section container">
      <div class="section-title">Featured collections</div>
      <p class="section-subtitle">Stylish essentials for every season, selected to make daily shopping feel effortless and inspired.</p>
      <div class="grid grid-3" style="margin-top: 2rem;">
        <article class="feature-card">
          <h3>Fresh arrivals</h3>
          <p>New seasonal pieces with modern silhouettes, cozy textures, and rich neutrals for all-day wear.</p>
        </article>
        <article class="feature-card">
          <h3>Everyday essentials</h3>
          <p>Versatile basics, accessories, and home items designed to look polished and feel comfortable.</p>
        </article>
        <article class="feature-card">
          <h3>Perfect gifts</h3>
          <p>Thoughtful items for friends and family, ideal for birthdays, celebrations, or a special surprise.</p>
        </article>
      </div>
    </section>

    <section class="section container">
      <div class="card card-hero">
        <div>
          <h2>Shop with confidence</h2>
          <p>Enjoy easy browsing, fast shipping, and a simple cart experience whether you’re shopping for yourself or gifting someone special.</p>
          <p>Every order is packed with care, and our team is ready to support your style choices.</p>
          <a class="btn" href="products.php">Browse products</a>
        </div>
        <img src="Photos/IMG-20210724-WA0003.jpg" alt="Stylish boutique products" />
      </div>
    </section>

    <section class="section container">
      <div class="section-title">Why Christine Shop?</div>
      <div class="product-grid">
        <article class="product-card">
          <img src="https://via.placeholder.com/600x420?text=Curated+Style" alt="Curated style" />
          <div class="product-card-body">
            <h3>Curated style</h3>
            <p>Effortless looks built from quality pieces that work for everyday life and special moments.</p>
          </div>
        </article>
        <article class="product-card">
          <img src="Cream1.jpg" alt="Thoughtful gifts" />
          <div class="product-card-body">
            <h3>Thoughtful gifts</h3>
            <p>Beautiful packaging, timeless design, and reliable delivery make gifting easy and memorable.</p>
          </div>
        </article>
        <article class="product-card">
          <img src="https://via.placeholder.com/600x420?text=Fast+Shipping" alt="Fast shipping" />
          <div class="product-card-body">
            <h3>Fast shipping</h3>
            <p>Enjoy quick, dependable delivery across the region so your order arrives when you need it.</p>
          </div>
        </article>
      </div>
    </section>
  </main>

  <?php require_once 'Includes/footer.php'; ?>
