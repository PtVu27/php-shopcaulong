<?php
require_once 'db/pdo.php';

try {
    $stmt = $pdo->query("SELECT * FROM categories");
    $cats = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "Categories:\n";
    foreach ($cats as $c) {
        echo "ID: " . $c['id'] . " - Name: " . $c['name'] . "\n";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
