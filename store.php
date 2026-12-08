<?php
session_start();
require "db.php";

// categories for the filter checkboxes
$categories = $pdo->query("SELECT categoryid, name FROM categories ORDER BY name")
  ->fetchAll(PDO::FETCH_ASSOC);

// category ids ticked in the filter (cleaned to unique, non-zero integers)
$selected = array_values(array_unique(array_filter(
  array_map('intval', (array)($_GET['categories'] ?? []))
)));

// products, with the sale price when a sale is currently running
$sql = "SELECT p.id, p.name, p.brand, p.description, p.msrp,
               s.discountpercentage,
               ROUND(p.msrp * (1 - s.discountpercentage / 100), 2) AS saleprice
        FROM productdetails p
        LEFT JOIN saleprices s
               ON s.productid = p.id
              AND CURDATE() BETWEEN s.salestartdate AND s.saleenddate";
$params = [];

// only keep products that are in ALL the ticked categories
if ($selected) {
  $placeholders = implode(',', array_fill(0, count($selected), '?'));
  $sql .= " WHERE p.id IN (
                SELECT productid FROM productcategory
                WHERE categoryid IN ($placeholders)
                GROUP BY productid
                HAVING COUNT(DISTINCT categoryid) = ?
              )";
  $params = [...$selected, count($selected)];
}

$sql .= " ORDER BY p.name";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <title>SATS - Store</title>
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
    <p>Browse through our store here!</p>
  </div>

  <div id="shoplayout">
    <!-- category filter -->
    <div id="filtersection">
      <div class="filter-inner">
        <form method="GET">
          <ul class="FiltersBoxes">
            <p><strong>Categories</strong></p>
            <?php foreach ($categories as $cat): ?>
              <li>
                <input type="checkbox" name="categories[]"
                  value="<?= (int)$cat["categoryid"] ?>"
                  id="cat<?= (int)$cat["categoryid"] ?>"
                  <?= in_array((int)$cat["categoryid"], $selected, true) ? 'checked' : '' ?>
                  onchange="this.form.submit()">
                <label for="cat<?= (int)$cat["categoryid"] ?>">
                  <?= htmlspecialchars($cat["name"]) ?>
                </label>
              </li>
            <?php endforeach; ?>
          </ul>
          <a href="?">Clear filters</a>
        </form>
      </div>
    </div>

    <!-- spawn the products -->
    <div id="storesection">
      <?php if (isset($_GET["added"])): ?>
        <p class="cart-message">Added to your cart!</p>
      <?php endif; ?>

      <?php if (empty($products)): ?>
        <p class="no-products">No products currently match your selected filters.</p>
      <?php else: ?>
        <div class="product-grid">
          <!-- for each product, make a product card and populate it with the name and image and description -->
          <?php foreach ($products as $product): ?>
            <div class="product-card">
              <div class="product-image">
                <img src="images/products/<?= rawurlencode($product["name"]) ?>.jpg"
                  alt="<?= htmlspecialchars($product["name"]) ?>"
                  loading="lazy"
                  onerror="this.style.display='none'">
              </div>
              <div class="product-info">
                <span class="product-brand"><?= htmlspecialchars($product["brand"]) ?></span>
                <h3><?= htmlspecialchars($product["name"]) ?></h3>
                <p class="product-description"><?= htmlspecialchars($product["description"]) ?></p>

                <?php if ($product["saleprice"] !== null): ?>
                  <!-- on sale: old price struck through, then the new price is shown in red to highlight the salee -->
                  <span class="product-price">
                    <s class="old-price">$<?= number_format($product["msrp"], 2) ?></s>
                    <span class="sale-price" style="color: red">$<?= number_format($product["saleprice"], 2) ?></span>
                    <span class="sale-badge" style="color: red">-<?= (float)$product["discountpercentage"] ?>%</span>
                  </span>
                <?php else: ?>
                  <span class="product-price">$<?= number_format($product["msrp"], 2) ?></span>
                <?php endif; ?>

                <form action="addtocart.php" method="POST" class="product-form">
                  <input type="hidden" name="productid" value="<?= (int)$product["id"] ?>">
                  <button type="submit" class="product-button">Add to Cart</button>
                </form>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <footer>
    <small><i>Copyright &copy; 2026 Super Awesome Tech Store</i></small><br>
    <a href="mailto:contact@sats.com">contact@sats.com</a>
  </footer>
</body>

</html>