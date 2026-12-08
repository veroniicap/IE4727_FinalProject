<?php
session_start();
require "db.php";

// must be logged in to see an account page
if (!isset($_SESSION["useremail"])) {
  header("Location: login.html");
  exit;
}

// get every item in every order this user has placed
$stmt = $pdo->prepare(
  "SELECT o.orderid, o.orderdate, o.paiddate, o.dispatchdate,
            o.deliverydate, o.cancelleddate, o.delivered,
            p.name, od.quantity, od.priceatpurchase,
            (od.quantity * od.priceatpurchase) AS subtotal
     FROM orders o
     JOIN users u ON u.userid = o.userid
     JOIN orderdetails od ON od.orderid = o.orderid
     JOIN productdetails p ON p.id = od.productid
     WHERE u.useremail = ?
     ORDER BY o.orderdate DESC, o.orderid DESC, p.name"
);
$stmt->execute([$_SESSION["useremail"]]);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

// work out a readable status from the date columns
function orderStatus($r)
{
  if (!empty($r["cancelleddate"])) return "Cancelled";
  if (!empty($r["delivered"]))     return "Delivered";
  if (!empty($r["dispatchdate"]))  return "Dispatched";
  if (!empty($r["paiddate"]))      return "Paid";
  return "Pending";
}

// build the timeline from the steps that have actually happened
function orderTimeline($r)
{
  $steps = [
    ["label" => "Ordered",    "date" => $r["orderdate"],    "done" => !empty($r["orderdate"])],
    ["label" => "Paid",       "date" => $r["paiddate"],     "done" => !empty($r["paiddate"])],
    ["label" => "Dispatched", "date" => $r["dispatchdate"], "done" => !empty($r["dispatchdate"])],
    ["label" => "Delivered",  "date" => $r["deliverydate"], "done" => !empty($r["deliverydate"]) || !empty($r["delivered"])],
    ["label" => "Cancelled",  "date" => $r["cancelleddate"], "done" => !empty($r["cancelleddate"])],
  ];

  // keep only the steps that have happened, in this set order
  return array_values(array_filter($steps, fn($s) => $s["done"]));
}

// the query returns one row per item, so group the rows into orders
$orders = [];
foreach ($rows as $r) {
  $id = $r["orderid"];
  if (!isset($orders[$id])) {
    $orders[$id] = [
      "date"     => $r["orderdate"],
      "status"   => orderStatus($r),
      "timeline" => orderTimeline($r),
      "items"    => [],
      "total"    => 0
    ];
  }
  $orders[$id]["items"][] = $r;
  $orders[$id]["total"] += $r["subtotal"];
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <title>SATS - My Account</title>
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
  <div id="accountsection">
    <section class="account-info">
      <h3>Account Information:</h3>
      <p>Account Email: <?php echo htmlspecialchars($_SESSION["useremail"]); ?></p>
    </section>
    <section class="changepassword">
      <h3>Change Password:</h3>
      <form id="changePasswordForm" action=changepassword.php method="POST" onsubmit="return validateForm()">
        <label>Type in your current password:</label>
        <input type="password" name="currentpassword" id="password" placeholder="Enter Current Password" required> <br>
        <label>Enter a secure password:</label>
        <input type="password" name="newPassword" placeholder="Enter New Password" id="newPassword" required> <br>
        <label>Re-enter your password:</label>
        <input type="password" name="confirm_newPassword" placeholder="Enter Password" id="confirm_newPassword" required> <br>
        <p id="registerError" style="color:red; clear:both;"></p>
        <button type="submit">Change Password</button>
      </form>
    </section>
    <section class="orderhistorysection">
      <h3>Order History:</h3>
      <div id="orderhistory">

        <!-- check if the user has placed any orders. if not, show a message. if yes, show the order history -->
        <?php if (count($orders) === 0): ?>
          <p>You haven't placed any orders yet.</p>
        <?php else: ?>
          <?php foreach ($orders as $orderid => $order): ?>
            <div class="order">
              <div class="order-header">
                <strong>Order #<?= (int)$orderid ?></strong>
                <br>
                <span class="order-status">Current Status: <?= htmlspecialchars($order["status"]) ?></span>

                <ul class="timeline">
                  <?php foreach ($order["timeline"] as $step): ?>
                    <li class="<?= $step["label"] === "Cancelled" ? "cancelled" : "done" ?>">
                      <span class="step-label"><?= htmlspecialchars($step["label"]) ?></span>
                      <?php if ($step["date"]): ?>
                        <span class="step-date"><?= date("j M Y, g:i A", strtotime($step["date"])) ?></span>
                      <?php endif; ?>
                    </li>
                  <?php endforeach; ?>
                </ul>
              </div>

              <div class="tablewrapper">
                <table class="orderhistorytable">
                  <thead>
                    <tr>
                      <th>Product</th>
                      <th class="num">Price</th>
                      <th class="num">Qty</th>
                      <th class="num">Subtotal</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach ($order["items"] as $item): ?>
                      <tr>
                        <td><?= htmlspecialchars($item["name"]) ?></td>
                        <td class="num">$<?= number_format($item["priceatpurchase"], 2) ?></td>
                        <td class="num"><?= (int)$item["quantity"] ?></td>
                        <td class="num">$<?= number_format($item["subtotal"], 2) ?></td>
                      </tr>
                    <?php endforeach; ?>
                  </tbody>
                  <tfoot>
                    <tr>
                      <td colspan="3">Order total</td>
                      <td class="num">$<?= number_format($order["total"], 2) ?></td>
                    </tr>
                  </tfoot>
                </table>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
  </div>
  </section>
  <footer>
    <small><i>Copyright &copy; 2026 Super Awesome Tech Store</i></small><br>
    <a href="contact@sats.com">contact@sats.com</a>
  </footer>

  <script src="changepassword.js"></script>
</body>

</html>