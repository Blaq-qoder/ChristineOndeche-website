<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Contact | Christine Shop</title>
  <link rel="stylesheet" href="CSS/reset.css" />
  <link rel="stylesheet" href="CSS/main.css" />
</head>
<body>
  <?php require_once 'Includes/header.php'; ?>

  <main>
    <section class="section container">
      <div class="section-title">Get in touch</div>
      <p class="section-subtitle">Have a question about an order or want styling advice? Send us a message and our support team will respond within one business day.</p>
    </section>

    <section class="section container">
      <div class="contact-grid">
        <div class="contact-card">
          <h3>Contact details</h3>
          <p>Christine Shop<br />123 Boutique Lane<br />City Center, CA 90210</p>
          <p>
            <strong>Email:</strong> <a href="mailto:oduorvictor1995@gmail.com">oduorvictor1995@gmail.com</a><br />
            <strong>Phone:</strong> <a href="tel:+254719881957">+254 (719) 881-957</a>
          </p>
          <p>We’re available 24/7.</p>
        </div>

        <div class="form-card">
          <h3>Send a message</h3>
          <form>
            <div class="form-group">
              <label for="name">Name</label>
              <input type="text" id="name" name="name" placeholder="Your name" required />
            </div>
            <div class="form-group">
              <label for="email">Email</label>
              <input type="email" id="email" name="email" placeholder="you@example.com" required />
            </div>
            <div class="form-group">
              <label for="message">Message</label>
              <textarea id="message" name="message" placeholder="How can we help?" required></textarea>
            </div>
            <button class="btn" type="submit">Send message</button>
          </form>
        </div>
      </div>
    </section>
  </main>

  <?php require_once 'Includes/footer.php'; ?>
