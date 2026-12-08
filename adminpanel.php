<?php
session_start();
require_once "db.php";

// if admin, pass. if not admin, kick out and send them to home page.
if (!isset($_SESSION["adminlevel"]) || $_SESSION["adminlevel"] < 1) {
  header("Location: index.php");
  exit;
}

// token so only forms from this page can update orders
if (empty($_SESSION["csrf"])) {
  $_SESSION["csrf"] = bin2hex(random_bytes(32));
}

// update an order (form posts here)
if ($_SERVER["REQUEST_METHOD"] === "POST" && ($_POST["form"] ?? "") === "updateorder") {
  if (!hash_equals($_SESSION["csrf"], $_POST["csrf"] ?? "")) {
    http_response_code(403);
    exit("Invalid request.");
  }

  $orderId = (int)($_POST["orderid"] ?? 0);
  $action  = $_POST["action"] ?? "";

  // each step only works if the previous step is done and the order isn't cancelled
  $updates = [
    "paid" =>
    "UPDATE orders SET paiddate = NOW()
       WHERE orderid = ? AND paiddate IS NULL AND cancelleddate IS NULL",
    "dispatch" =>
    "UPDATE orders SET dispatchdate = NOW()
       WHERE orderid = ? AND paiddate IS NOT NULL AND dispatchdate IS NULL AND cancelleddate IS NULL",
    "deliver" =>
    "UPDATE orders SET deliverydate = NOW(), delivered = 1
       WHERE orderid = ? AND dispatchdate IS NOT NULL AND deliverydate IS NULL AND cancelleddate IS NULL",
    "cancel" =>
    "UPDATE orders SET cancelleddate = NOW()
       WHERE orderid = ? AND deliverydate IS NULL AND cancelleddate IS NULL",
  ];

  $result = "invalid";
  if ($orderId > 0 && isset($updates[$action])) {
    $stmt = $pdo->prepare($updates[$action]);
    $stmt->execute([$orderId]);
    $result = ($stmt->rowCount() > 0) ? "ok" : "blocked";
  }

  header("Location: adminpanel.php?orderid=" . $orderId . "&result=" . $result);
  exit;
}

// ---------- Look up an order ----------
$order = null;
$lookedUp = isset($_GET["orderid"]) && $_GET["orderid"] !== "";
if ($lookedUp) {
  $stmt = $pdo->prepare(
  "SELECT o.orderid, o.userid, o.orderdate, o.paiddate, o.dispatchdate,
          o.deliverydate, o.delivered, o.cancelleddate, u.useremail
   FROM orders o
   JOIN users u ON u.userid = o.userid
   WHERE o.orderid = ?"
);
  $stmt->execute([(int)$_GET["orderid"]]);
  $order = $stmt->fetch(PDO::FETCH_ASSOC);
}

// shows "-" for dates that are still null
function showdate($value)
{
  return $value ? htmlspecialchars($value) : "-";
}

// latest status of an order, and the date it happened
function latestStatus($o) {
  if (!empty($o["cancelleddate"]))                          return ["Cancelled",  $o["cancelleddate"]];
  if (!empty($o["delivered"]) || !empty($o["deliverydate"])) return ["Delivered",  $o["deliverydate"]];
  if (!empty($o["dispatchdate"]))                           return ["Dispatched", $o["dispatchdate"]];
  if (!empty($o["paiddate"]))                               return ["Paid",       $o["paiddate"]];
  return ["Pending", $o["orderdate"]];
}

// builds the mailto: link with the address, subject and message filled in
function statusMailto($o) {
  [$status, $when] = latestStatus($o);

  $messages = [
    "Pending"    => "We've received your order and will update you once payment is confirmed.",
    "Paid"       => "We've confirmed payment for your order and are getting it ready.",
    "Dispatched" => "Your order has been dispatched and is on its way to you.",
    "Delivered"  => "Your order has been delivered. We hope you enjoy it!",
    "Cancelled"  => "Your order has been cancelled.",
  ];

  $subject = "Super Awesome Tech Store - Order #" . (int)$o["orderid"] . " update: " . $status;

  $body  = "Hi,\r\n\r\n";
  $body .= $messages[$status] . "\r\n\r\n";
  $body .= "Order #" . (int)$o["orderid"] . "\r\n";
  $body .= "Status: " . $status . ($when ? " (" . date("j M Y, g:i A", strtotime($when)) . ")" : "") . "\r\n\r\n";
  $body .= "You can also see this in your account under Order History.\r\n\r\n";
  $body .= "Thank you for shopping with us,\r\nSuper Awesome Tech Store";

  // rawurlencode makes spaces %20 (urlencode would turn them into +, which shows up literally in emails)
  $to = str_replace("%40", "@", rawurlencode($o["useremail"]));

  return "mailto:" . $to
       . "?subject=" . rawurlencode($subject)
       . "&body=" . rawurlencode($body);
}

// report stuff
$report = $_GET["report"] ?? "";
if ($report !== "products" && $report !== "categories") {
  $report = "";
}

$rows = [];
$best = null;

// ---------- Run the report ----------
if ($report === "products") {
  // one row per product
  $stmt = $pdo->query(
    "SELECT p.name,
                SUM(od.quantity) AS qty,
                SUM(od.quantity * od.priceatpurchase) AS dollars
         FROM orderdetails od
         JOIN productdetails p ON p.id = od.productid
         GROUP BY p.id, p.name
         ORDER BY dollars DESC"
  );
  $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
} elseif ($report === "categories") {
  // one row per category, with all its products' sales added up
  $stmt = $pdo->query(
    "SELECT c.name AS name,
            SUM(od.quantity) AS qty,
            SUM(od.quantity * od.priceatpurchase) AS dollars
     FROM orderdetails od
     JOIN productcategory pc ON pc.productid = od.productid
     JOIN categories c ON c.categoryid = pc.categoryid
     GROUP BY c.categoryid, c.name
     ORDER BY dollars DESC"
  );
  $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// ---------- Best selling product overall (by quantity) ----------
if ($report !== "") {
  $stmt = $pdo->query(
    "SELECT p.name, SUM(od.quantity) AS qty
         FROM orderdetails od
         JOIN productdetails p ON p.id = od.productid
         GROUP BY p.id, p.name
         ORDER BY qty DESC
         LIMIT 1"
  );
  $best = $stmt->fetch(PDO::FETCH_ASSOC);
}


// ---------- Save or remove a sale price ----------
if ($_SERVER["REQUEST_METHOD"] === "POST" && ($_POST["form"] ?? "") === "updatesale") {
  if (!hash_equals($_SESSION["csrf"], $_POST["csrf"] ?? "")) {
    http_response_code(403);
    exit("Invalid request.");
  }

  $productId = (int)($_POST["productid"] ?? 0);
  $action    = $_POST["action"] ?? "";
  $saleResult = "invalid";

  // product must exist
  $stmt = $pdo->prepare("SELECT COUNT(*) FROM productdetails WHERE id = ?");
  $stmt->execute([$productId]);
  $productExists = $stmt->fetchColumn() > 0;

  // if the product exists and the user presses remove, delete the sale. otherwise if they press save then
  // check if the sale is valid and then save it.
  if ($productExists && $action === "remove") {
    $stmt = $pdo->prepare("DELETE FROM saleprices WHERE productid = ?");
    $stmt->execute([$productId]);
    $saleResult = "removed";
  } elseif ($productExists && $action === "save") {
    $discount = $_POST["discount"] ?? "";
    $start    = $_POST["start"] ?? "";
    $end      = $_POST["end"] ?? "";

    $startOk = ($d = DateTime::createFromFormat("Y-m-d", $start)) && $d->format("Y-m-d") === $start;
    $endOk   = ($d = DateTime::createFromFormat("Y-m-d", $end))   && $d->format("Y-m-d") === $end;

    if (
      is_numeric($discount) && $discount > 0 && $discount <= 100
      && $startOk && $endOk && $end >= $start
    ) {
      $stmt = $pdo->prepare(
        "INSERT INTO saleprices (productid, discountpercentage, salestartdate, saleenddate)
         VALUES (?, ?, ?, ?)
         ON DUPLICATE KEY UPDATE
           discountpercentage = VALUES(discountpercentage),
           salestartdate      = VALUES(salestartdate),
           saleenddate        = VALUES(saleenddate)"
      );
      $stmt->execute([$productId, $discount, $start, $end]);
      $saleResult = "saved";
    }
  }

  header("Location: adminpanel.php?sale=" . $saleResult);
  exit;
}

// data for the form
$saleProducts = $pdo->query("SELECT id, name FROM productdetails ORDER BY name")
  ->fetchAll(PDO::FETCH_ASSOC);

$currentSales = $pdo->query(
  "SELECT p.id, p.name, s.discountpercentage, s.salestartdate, s.saleenddate
   FROM saleprices s
   JOIN productdetails p ON p.id = s.productid
   ORDER BY p.name"
)->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <title>SATS - Admin Panel</title>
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
  <div id="adminsection">
    <!-- for setting sale prices -->
    <div id="updatesalesection">
      <h3>Update Sale Prices</h3>

      <?php $saleMsg = $_GET["sale"] ?? ""; ?>
      <?php if ($saleMsg === "saved"): ?>
        <p class="cart-message">Sale saved.</p>
      <?php elseif ($saleMsg === "removed"): ?>
        <p class="cart-message">Sale removed.</p>
      <?php elseif ($saleMsg === "invalid"): ?>
        <p class="no-products">Check the details: discount must be above 0 and up to 100, and the end date can't be before the start date.</p>
      <?php endif; ?>

      <form action="adminpanel.php" method="post">
        <input type="hidden" name="form" value="updatesale">
        <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION["csrf"]) ?>">

        <label>Product
          <select name="productid" required>
            <?php foreach ($saleProducts as $sp): ?>
              <option value="<?= (int)$sp["id"] ?>"><?= htmlspecialchars($sp["name"]) ?></option>
            <?php endforeach; ?>
          </select>
        </label><br>

        <label>Discount %
          <input type="number" name="discount" min="0.01" max="100" step="0.01">
        </label><br>

        <label>Start date <input type="date" name="start"></label><br>
        <label>End date <input type="date" name="end"></label><br>

        <button type="submit" name="action" value="save">Save sale</button>
        <button type="submit" name="action" value="remove" class="remove-btn"
          onclick="return confirm('Remove the sale for this product?');">Remove sale</button>
      </form>

      <?php if ($currentSales): ?>
        <div class="tablewrapper">
          <table class="carttable">
            <thead>
              <tr>
                <th>Product</th>
                <th class="num">Discount</th>
                <th>Starts</th>
                <th>Ends</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($currentSales as $s): ?>
                <tr>
                  <td><?= htmlspecialchars($s["name"]) ?></td>
                  <td class="num"><?= number_format($s["discountpercentage"], 2) ?>%</td>
                  <td><?= htmlspecialchars($s["salestartdate"]) ?></td>
                  <td><?= htmlspecialchars($s["saleenddate"]) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>
    <!-- for generating the sales report -->
    <div id="salesreportsection">
      <h3>Generate Sales Report</h3>
      <p>Click on one of the options below to generate a sales report.</p>
      <form id="generateReport" action="adminpanel.php" method="get">
        <label><input type="radio" name="report" value="products"
            <?= ($report !== "categories") ? "checked" : "" ?>> Total dollar and quantity sales by products</label><br>
        <label><input type="radio" name="report" value="categories"
            <?= ($report === "categories") ? "checked" : "" ?>> Total dollar and quantity sales by categories</label><br>
        <input type="submit" value="Generate">
      </form>

      <?php if ($report !== ""): ?>
        <h4>Sales report</h4>
        <?php if (count($rows) === 0): ?>
          <p>No sales recorded yet.</p>
        <?php else: ?>
          <div class="tablewrapper">
            <table class="carttable">
              <thead>
                <tr>
                  <th><?= $report === "categories" ? "Category" : "Product" ?></th>
                  <th class="num">Quantity sold</th>
                  <th class="num">Total sales</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($rows as $r): ?>
                  <tr>
                    <td><?= htmlspecialchars($r["name"]) ?></td>
                    <td class="num"><?= (int)$r["qty"] ?></td>
                    <td class="num">$<?= number_format($r["dollars"], 2) ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>

          <?php if ($best): ?>
            <p><strong>Best selling product:</strong> <?= htmlspecialchars($best["name"]) ?> (<?= (int)$best["qty"] ?> sold)</p>
          <?php endif; ?>
        <?php endif; ?>
      <?php endif; ?>
    </div>
    
    <!-- for updating an order -->
    <div id="updateordersection">
      <h3>Update Orders</h3>
      <p>Enter an order ID to view and update its progress.</p>

      <form action="adminpanel.php" method="get">
        <label>Order ID
          <input type="number" name="orderid" min="1" required
            value="<?= $lookedUp ? (int)$_GET["orderid"] : "" ?>">
        </label>
        <input type="submit" value="Find order">
      </form>

      <?php if (($_GET["result"] ?? "") === "ok"): ?>
        <p class="cart-message">Order updated.</p>
      <?php elseif (($_GET["result"] ?? "") === "blocked"): ?>
        <p class="no-products">That update isn't allowed for this order's current stage.</p>
      <?php endif; ?>

      <?php if ($lookedUp && !$order): ?>
        <p class="no-products">No order found with that ID.</p>
      <?php elseif ($order): ?>
        <div class="tablewrapper">
          <table class="carttable">
            <thead>
              <tr>
                <th>Order ID</th>
                <th>User ID</th>
                <th>Ordered</th>
                <th>Paid</th>
                <th>Dispatched</th>
                <th>Delivered date</th>
                <th>Delivered</th>
                <th>Cancelled</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td><?= (int)$order["orderid"] ?></td>
                <td><?= (int)$order["userid"] ?></td>
                <td><?= showdate($order["orderdate"]) ?></td>
                <td><?= showdate($order["paiddate"]) ?></td>
                <td><?= showdate($order["dispatchdate"]) ?></td>
                <td><?= showdate($order["deliverydate"]) ?></td>
                <td><?= $order["delivered"] ? "Yes" : "No" ?></td>
                <td><?= showdate($order["cancelleddate"]) ?></td>
              </tr>
            </tbody>
          </table>
        </div>

        <?php if ($order["cancelleddate"]): ?>
          <p>This order is cancelled and can't be changed.</p>
        <?php else: ?>
          <form action="adminpanel.php" method="post" class="order-actions">
            <input type="hidden" name="form" value="updateorder">
            <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION["csrf"]) ?>">
            <input type="hidden" name="orderid" value="<?= (int)$order["orderid"] ?>">

            <?php if (!$order["paiddate"]): ?>
              <button type="submit" name="action" value="paid">Mark as paid</button>
            <?php elseif (!$order["dispatchdate"]): ?>
              <button type="submit" name="action" value="dispatch">Mark as dispatched</button>
            <?php elseif (!$order["deliverydate"]): ?>
              <button type="submit" name="action" value="deliver">Mark as delivered</button>
            <?php endif; ?>

            <?php if (!$order["deliverydate"]): ?>
              <button type="submit" name="action" value="cancel" class="remove-btn"
                onclick="return confirm('Cancel this order?');">Cancel order</button>
            <?php endif; ?>
            
          </form>
        <?php endif; ?>
        <p>
  <a class="mail-link" href="<?= htmlspecialchars(statusMailto($order)) ?>">
    <strong>Email <?= htmlspecialchars($order["useremail"]) ?> about this status</strong>
  </a>
</p>
      <?php endif; ?>
    </div>
  </div>
  </div>
  <footer>
    <small><i>Copyright &copy; 2026 Super Awesome Tech Store</i></small><br>
    <a href="contact@sats.com">contact@sats.com</a>
  </footer>
  
</body>

</html>