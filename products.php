<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Products | Christine Shop</title>
  <link rel="stylesheet" href="CSS/reset.css" />
  <link rel="stylesheet" href="CSS/main.css" />
</head>
<body>
  <?php require_once 'Includes/header.php'; ?>

  <main>
    <section class="section container">
      <div class="section-title">Curated products for every day.</div>
      <p class="section-subtitle">Shop quality fashion, accessories, and lifestyle pieces selected for effortless elegance and daily comfort.</p>
    </section>

    <section class="section container">
      <div class="product-grid">
        <article class="product-card">
          <img src="Photos/IMG-20210724-WA0002.jpg" alt="Classic leather handbag" />
          <div class="product-card-body">
            <div class="product-meta">
              <span class="badge">Bags</span>
              <span class="product-price">$96.00</span>
            </div>
            <h3>Classic Leather Handbag</h3>
            <p>A versatile tote with soft leather texture and polished hardware for everyday luxury.</p>
            <button class="add-cart" data-id="handbag" data-name="Classic Leather Handbag" data-price="96.00">Add to cart</button>
          </div>
        </article>

        <article class="product-card">
          <img src="Photos/IMG-20210724-WA0003.jpg" alt="Signature silk scarf" />
          <div class="product-card-body">
            <div class="product-meta">
              <span class="badge">Accessories</span>
              <span class="product-price">$42.00</span>
            </div>
            <h3>Signature Silk Scarf</h3>
            <p>Luxurious silk with an elegant print, designed to elevate outfits with a refined finish.</p>
            <button class="add-cart" data-id="scarf" data-name="Signature Silk Scarf" data-price="42.00">Add to cart</button>
          </div>
        </article>

        <article class="product-card">
          <img src="Photos/Cream1.jpg" alt="Comfort knit sweater" />
          <div class="product-card-body">
            <div class="product-meta">
              <span class="badge">Apparel</span>
              <span class="product-price">$68.00</span>
            </div>
            <h3>Soft Knit Sweater</h3>
            <p>A cozy timeless sweater with a relaxed fit, perfect for layering through every season.</p>
            <button class="add-cart" data-id="sweater" data-name="Soft Knit Sweater" data-price="68.00">Add to cart</button>
          </div>
        </article>

        <article class="product-card">
          <img src="https://via.placeholder.com/600x420?text=Minimalist+Watch" alt="Minimalist watch" />
          <div class="product-card-body">
            <div class="product-meta">
              <span class="badge">Jewelry</span>
              <span class="product-price">$72.00</span>
            </div>
            <h3>Minimalist Watch</h3>
            <p>Understated attention to detail with a slim profile that works from morning meetings to evening plans.</p>
            <button class="add-cart" data-id="watch" data-name="Minimalist Watch" data-price="72.00">Add to cart</button>
          </div>
        </article>

        <article class="product-card">
          <img src="https://via.placeholder.com/600x420?text=Everyday+Sneakers" alt="Everyday sneakers" />
          <div class="product-card-body">
            <div class="product-meta">
              <span class="badge">Shoes</span>
              <span class="product-price">$84.00</span>
            </div>
            <h3>Everyday Sneakers</h3>
            <p>Lightweight trainers built for all-day comfort with a clean design you can wear anywhere.</p>
            <button class="add-cart" data-id="sneakers" data-name="Everyday Sneakers" data-price="84.00">Add to cart</button>
          </div>
        </article>

        <article class="product-card">
          <img src="https://via.placeholder.com/600x420?text=Candle+Set" alt="Candle gift set" />
          <div class="product-card-body">
            <div class="product-meta">
              <span class="badge">Home</span>
              <span class="product-price">$34.00</span>
            </div>
            <h3>Signature Candle Set</h3>
            <p>Three hand-poured candles with warm notes of amber, vanilla, and cedarwood for a welcoming home.</p>
            <button class="add-cart" data-id="candles" data-name="Signature Candle Set" data-price="34.00">Add to cart</button>
          </div>
        </article>
      </div>
    </section>
  </main>

  <?php require_once 'Includes/footer.php'; ?>
