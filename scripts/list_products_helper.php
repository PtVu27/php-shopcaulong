<?php
require_once 'db/pdo.php';
$stmt = $pdo->query("SELECT name FROM products");
$products = $stmt->fetchAll(PDO::FETCH_COLUMN);
foreach ($products as $name) {
    echo $name . PHP_EOL;
}
