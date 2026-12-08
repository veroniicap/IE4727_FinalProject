<?php
session_start();
require "db.php";

header("Content-Type: application/json");

// helper: send a JSON reply and stop
function reply($ok, $message, $code = 200, $extra = []) {
    http_response_code($code);
    echo json_encode(array_merge(["ok" => $ok, "message" => $message], $extra));
    exit;
}

if (!isset($_SESSION["useremail"])) {
    reply(false, "Please log in to check out.", 401);
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    reply(false, "Invalid request.", 405);
}

try {
    // everything below happens together or not at all
    $pdo->beginTransaction();

    // checks who is checking out based on who is logged in
    $stmt = $pdo->prepare("SELECT userid FROM users WHERE useremail = ?");
    $stmt->execute([$_SESSION["useremail"]]);
    $userid = $stmt->fetchColumn();

    if (!$userid) {
        $pdo->rollBack();
        reply(false, "Account not found. Please log in again.", 401);
    }

    // get the cart, with prices worked out by the database:
    // the sale price if a sale is running today, otherwise the normal price
    $stmt = $pdo->prepare(
        "SELECT c.productid, c.quantity,
                COALESCE(ROUND(p.msrp * (1 - s.discountpercentage / 100), 2), p.msrp) AS price
         FROM shoppingcart c
         JOIN productdetails p ON p.id = c.productid
         LEFT JOIN saleprices s
                ON s.productid = p.id
               AND CURDATE() BETWEEN s.salestartdate AND s.saleenddate
         WHERE c.userid = ?"
    );
    $stmt->execute([$userid]);
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (count($items) === 0) {
        $pdo->rollBack();
        reply(false, "Your cart is empty.", 400);
    }

    // 1. create the order, paiddate is set to today
    $stmt = $pdo->prepare(
        "INSERT INTO orders (userid, orderdate, paiddate) VALUES (?, NOW(), NOW())"
    );
    $stmt->execute([$userid]);
    $orderid = $pdo->lastInsertId();

    // 2. copy each cart item into orderdetails, saving the price paid today
    $stmt = $pdo->prepare(
        "INSERT INTO orderdetails (orderid, productid, quantity, priceatpurchase)
         VALUES (?, ?, ?, ?)"
    );
    foreach ($items as $item) {
        $stmt->execute([$orderid, $item["productid"], $item["quantity"], $item["price"]]);
    }

    // 3. empty the cart
    $stmt = $pdo->prepare("DELETE FROM shoppingcart WHERE userid = ?");
    $stmt->execute([$userid]);

    $pdo->commit();

    reply(true, "Order #" . $orderid . " placed! Thank you for shopping with us.", 200, ["orderid" => (int)$orderid]);

} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    reply(false, "Sorry, something went wrong placing your order.", 500);
}