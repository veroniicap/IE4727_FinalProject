<?php
session_start();
require "db.php";

// must be logged in to have a cart
if (!isset($_SESSION["useremail"])) {
  header("Location: login.html");
  exit;
}

// retrieve items inside the user's cart, using the sale price when a sale is running
$stmt = $pdo->prepare(
  "SELECT p.id, p.name, p.brand, p.msrp, c.quantity,
          s.discountpercentage,
          ROUND(p.msrp * (1 - s.discountpercentage / 100), 2) AS saleprice,
          COALESCE(ROUND(p.msrp * (1 - s.discountpercentage / 100), 2), p.msrp) AS price,
          COALESCE(ROUND(p.msrp * (1 - s.discountpercentage / 100), 2), p.msrp) * c.quantity AS subtotal
    FROM shoppingcart c
    JOIN users u ON u.userid = c.userid
    JOIN productdetails p ON p.id = c.productid
    LEFT JOIN saleprices s
           ON s.productid = p.id
          AND CURDATE() BETWEEN s.salestartdate AND s.saleenddate
    WHERE u.useremail = ?
    ORDER BY p.name"
);

$stmt->execute([$_SESSION["useremail"]]);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

// add up the totals
$total = 0;
$itemcount = 0;
foreach ($items as $item) {
  $total += $item["subtotal"];
  $itemcount += $item["quantity"];
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <title>SATS - My Cart</title>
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
  <div id="cartsection">
    <h3>Your Cart</h3>
    <!-- check if got items inside, if dun have then show the message.-->
    <?php if (count($items) == 0): ?>
      <p>Your cart is empty. <a href="store.php">Browse the store</a></p>
    <?php else: ?>
      <div class="tablewrapper">
        <table class="carttable">
          <thead>
            <tr>
              <th>Product</th>
              <th>Brand</th>
              <th class="num">Price</th>
              <th class="num">Quantity</th>
              <th class="num">Subtotal</th>
              <th>
                <form action="updatecart.php" method="POST"
                  onsubmit="return confirm('Remove all items from your cart?');">
                  <button type="submit" name="action" value="clear" class="remove-all-btn">Remove all</button>
                </form>
              </th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($items as $item): ?>
              <tr>
                <td><?= htmlspecialchars($item["name"]) ?></td>
                <td><?= htmlspecialchars($item["brand"]) ?></td>
                <td class="num">
                  <?php if ($item["saleprice"] !== null): ?>
                    <!-- on sale: old price struck through, then the new price -->
                    <s class="old-price">$<?= number_format($item["msrp"], 2) ?></s>
                    <span class="sale-price">$<?= number_format($item["saleprice"], 2) ?></span>
                  <?php else: ?>
                    $<?= number_format($item["msrp"], 2) ?>
                  <?php endif; ?>
                </td>
                <td class="num">
                  <form action="updatecart.php" method="POST" class="qty-form">
                    <input type="hidden" name="productid" value="<?= (int)$item["id"] ?>">
                    <button type="submit" name="action" value="minus" aria-label="Decrease quantity" class="qty-form-btn">−</button>
                    <span class="qty"><?= (int)$item["quantity"] ?></span>
                    <button type="submit" name="action" value="plus" aria-label="Increase quantity" class="qty-form-btn">+</button>
                  </form>
                </td>

                <td class="num">$<?= number_format($item["subtotal"], 2) ?></td>

                <td>
                  <form action="updatecart.php" method="POST">
                    <input type="hidden" name="productid" value="<?= (int)$item["id"] ?>">
                    <button type="submit" name="action" value="remove" class="remove-btn">Remove</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
          <tfoot>
            <tr>
              <td colspan="3">Total (<?= $itemcount ?> item<?= $itemcount == 1 ? "" : "s" ?>)</td>
              <td></td>
              <td class="num">$<?= number_format($total, 2) ?></td>
              <td></td>
            </tr>
            <tr>
              <td colspan="6" style="text-align:center;">
                <button type="button" id="checkoutBtn">Checkout</button>
                <p id="checkoutMsg"></p>
              </td>
            </tr>
          </tfoot>
        </table>
      </div>
    <?php endif; ?>
  </div>
  <footer>
    <small><i>Copyright &copy; 2026 Super Awesome Tech Store</i></small><br>
    <a href="mailto:contact@sats.com">contact@sats.com</a>
  </footer>
  <script src="checkout.js"></script>
</body>

</html>