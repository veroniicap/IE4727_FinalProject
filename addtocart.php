<?php
session_start();
require "db.php";

// must be logged in to have a cart
if (!isset($_SESSION["useremail"])) {
    header("Location: login.html");
    exit;
}

// only accept the form from the store page
if ($_SERVER["REQUEST_METHOD"] !== "POST" || !isset($_POST["productid"])) {
    header("Location: store.php");
    exit;
}

$productid = (int)$_POST["productid"];

// the session only holds the email, so look up the user's id
$stmt = $pdo->prepare("SELECT userid FROM users WHERE useremail = ?");
$stmt->execute([$_SESSION["useremail"]]);
$userid = $stmt->fetchColumn();

if (!$userid) {
    header("Location: logout.php");   // session points to a user that no longer exists
    exit;
}

// make sure the product existsss
$stmt = $pdo->prepare("SELECT id FROM productdetails WHERE id = ?");
$stmt->execute([$productid]);
if (!$stmt->fetchColumn()) {
    header("Location: store.php");
    exit;
}

// add one to the cart; if it's already there, increase the quantity instead
$stmt = $pdo->prepare(
    "INSERT INTO shoppingcart (userid, productid, quantity)
     VALUES (?, ?, 1)
     ON DUPLICATE KEY UPDATE quantity = quantity + 1"
);
$stmt->execute([$userid, $productid]);

header("Location: store.php?added=1");
exit;