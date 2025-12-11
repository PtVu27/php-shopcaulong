<?php
require_once 'db/pdo.php';

try {
    $stmt = $pdo->query("SELECT id, name, category_id, image FROM products");
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($products, JSON_PRETTY_PRINT);
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
