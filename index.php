<?php
session_start();

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <title>SATS - Home</title>
  <meta charset="utf-8">
  <!-- used to import the space mono font used in the whole website-->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Space+Mono&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <div id="header">
    <h1>Super Awesome Tech Store</h1>

    <!-- links in the header-->
    <div id="navlinks">
      <a href="index.php">Home</a>
      <a href="store.php">Store</a>
      <!-- check if user logged in. if yes, show the view account and logout button. if not, show the login button.-->
      <!-- BUT if user is an admin, show the admin panel link -->
      <?php if (isset($_SESSION["useremail"])): ?>
        <a href="account.php">View Account</a>
        <?php if (($_SESSION["adminlevel"] ?? 0) >= 1): ?>
          <a href="adminpanel.php">Admin Panel</a>
        <?php endif; ?>
        <a href="logout.php">Logout</a>
      <?php else: ?>
        <a href="login.html">Login</a>
      <?php endif; ?>
      <a href="cart.php">Cart</a>
    </div>
  </div>
  <div id="herosection">
    <p>Welcome to Super Awesome Tech Store!</p>
  </div>
  <div id="aboutsection">

    <p class="about-intro">
      At Super Awesome Tech Store (or for short, SATS), we go beyond simply selling products.
      We are fully committed to providing our customers with quality products and an excellent shopping experience.
    </p>

    <div class="about-grid">

      <div class="about-card">
        <img src="images/mark.png" alt="Authentic products">
        <h3>Guaranteed Authentic</h3>
        <p>
          It starts from the manufacturers and suppliers. Every product we offer is verified for authenticity,
          and comes with a certificate of authenticity for your peace of mind.
        </p>
      </div>

      <div class="about-card">
        <img src="images/delivered.png" alt="Careful delivery">
        <h3>Careful Delivery</h3>
        <p>
          Our couriers are trained to handle every product with care, regardless of the item's value or
          size. Whether it's a brand new TV or a handheld fan, we ensure that your product gets to you
          safely and in excellent condition.
        </p>
      </div>

      <div class="about-card">
        <img src="images/return.png" alt="Return guarantee">
        <h3>Return Guarantee</h3>
        <p>
          Not a fan of your purchase? We offer a guaranteed refund for unsatisfactory products
          within 90 days of purchase.
        </p>
      </div>

    </div>
  </div>
  <footer>
    <small><i>Copyright &copy; 2026 Super Awesome Tech Store</i></small><br>
    <a href="contact@sats.com">contact@sats.com</a>
  </footer>
  </div>
</body>

</html>