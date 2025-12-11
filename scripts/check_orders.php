<?php
require_once __DIR__ . '/db/pdo.php';

$stmt = $pdo->query('SELECT id, order_code, status FROM orders ORDER BY id DESC LIMIT 5');
echo "=== Order Status Check ===\n";
foreach ($stmt->fetchAll() as $o) {
    echo $o['id'] . ': ' . $o['order_code'] . ' => ' . $o['status'] . PHP_EOL;
}
