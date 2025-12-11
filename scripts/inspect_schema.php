<?php
require_once 'db/pdo.php';

try {
    $stmt = $pdo->query("SELECT * FROM products LIMIT 1");
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    
    echo "Columns in products table:\n";
    if ($row) {
        foreach (array_keys($row) as $col) {
            echo "- $col\n";
        }
    } else {
        // Table might be empty, check columns via DESCRIBE or similar if possible, 
        // but PDO doesn't always support metadata easily across drivers.
        // Let's try inserting a dummy to check if 'stock' or 'quantity' errors out 
        // if we can't see columns.
        // But better is to just list columns from schema info if existing row found.
        echo "Table is empty or no rows.\n";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
