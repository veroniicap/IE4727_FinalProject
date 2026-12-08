<?php
session_start();
require "db.php";

if (!isset($_SESSION["useremail"])) {
  header("Location: login.html");
  exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
  header("Location: cart.php");
  exit;
}

// find the logged-in user's id from their email
$stmt = $pdo->prepare("SELECT userid FROM users WHERE useremail = ?");
$stmt->execute([$_SESSION["useremail"]]);
$userId = (int)$stmt->fetchColumn();

$action = $_POST["action"] ?? "";

// remove all items: handled first, needs no product id
if ($userId > 0 && $action === "clear") {
  $stmt = $pdo->prepare("DELETE FROM shoppingcart WHERE userid = ?");
  $stmt->execute([$userId]);
  header("Location: cart.php");
  exit;
}

// everything below needs a product id
$productId = (int)($_POST["productid"] ?? 0);

if ($userId > 0 && $productId > 0) {
  switch ($action) {
    case "plus":
      $stmt = $pdo->prepare(
        "UPDATE shoppingcart SET quantity = quantity + 1
         WHERE userid = ? AND productid = ? AND quantity < 99"
      );
      $stmt->execute([$userId, $productId]);
      break;

    case "minus":
      // decrease if above 1, otherwise remove the row
      $stmt = $pdo->prepare(
        "UPDATE shoppingcart SET quantity = quantity - 1
         WHERE userid = ? AND productid = ? AND quantity > 1"
      );
      $stmt->execute([$userId, $productId]);

      if ($stmt->rowCount() === 0) {
        $stmt = $pdo->prepare(
          "DELETE FROM shoppingcart
           WHERE userid = ? AND productid = ? AND quantity <= 1"
        );
        $stmt->execute([$userId, $productId]);
      }
      break;

    case "remove":
      $stmt = $pdo->prepare(
        "DELETE FROM shoppingcart WHERE userid = ? AND productid = ?"
      );
      $stmt->execute([$userId, $productId]);
      break;
  }
}

header("Location: cart.php");
exit;