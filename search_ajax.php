<?php
require_once './db/pdo.php';

header('Content-Type: application/json');

$query = isset($_GET['q']) ? trim($_GET['q']) : '';

if (strlen($query) < 2) {
    echo json_encode([]);
    exit;
}

try {
    // Tìm kiếm sản phẩm theo tên, giới hạn 5 kết quả
    $sql = "SELECT id, name, price, image FROM products WHERE name LIKE :query LIMIT 5";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['query' => '%' . $query . '%']);
    $products = $stmt->fetchAll();
    
    echo json_encode($products);
} catch (PDOException $e) {
    echo json_encode(['error' => 'Database error']);
}
?>
