<?php
// used in most of the files so that this chunk doesn't need to be repeated in every file. sets up $pdo and connects to the database!
$host = "localhost";
$db   = "SATdatabase";
$user = "root";
$pass = "";

$pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
]);
?>