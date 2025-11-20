<?php declare(strict_types=1); session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Fusion of Flavours - Restaurant</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header>
  <?php require __DIR__ . '/partials/nav.php'; ?>
</header>


<section class="hero"></section>

<section class="welcomeSection">
  <div class="hero-content">
    <h2>Welcome to Fusion of Flavours</h2>
    <p>Experience the best culinary delights in town</p>
    <button onclick="location.href='reservations.php'">Book a Table</button>
  </div>
</section>

<section class="features">
  <div class="container">
    <h2>Why Choose Us?</h2>
    <div class="feature-grid">
      <div class="feature">
        <h3>🍽 Fresh Food</h3>
        <p>Daily fresh ingredients</p>
      </div>
      <div class="feature">
        <h3>⭐ Best Quality</h3>
        <p>Premium quality dishes</p>
      </div>
      <div class="feature">
        <h3>🚚 Fast Delivery</h3>
        <p>Quick home delivery</p>
      </div>
    </div>
  </div>
</section>

<footer>
  <p>&copy; <?= date('Y'); ?> Fusion of Flavours. All rights reserved.</p>
</footer>

<script src="js/script.js"></script>
</body>
</html>
