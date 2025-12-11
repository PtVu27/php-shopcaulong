<?php
require_once 'db/pdo.php';

$stmt = $pdo->query("SELECT id, name, category_id FROM products ORDER BY id");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($products as $p) {
    echo "ID: {$p['id']} | Cat: {$p['category_id']} | Name: {$p['name']}\n";
}
