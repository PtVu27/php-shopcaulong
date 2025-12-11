<?php
require_once 'db/pdo.php';

$keep_ids = [1, 2, 3, 4, 6, 7, 8, 11, 12, 13, 14, 15, 17, 18, 19, 20, 22, 23, 24, 25];

try {
    $placeholders = implode(',', array_fill(0, count($keep_ids), '?'));

    // Get count before
    $stmt = $pdo->query("SELECT COUNT(*) FROM products");
    $before = $stmt->fetchColumn();

    // Delete
    $stmt = $pdo->prepare("DELETE FROM products WHERE id NOT IN ($placeholders)");
    $stmt->execute($keep_ids);
    $deleted = $stmt->rowCount();

    // Get count after
    $stmt = $pdo->query("SELECT COUNT(*) FROM products");
    $after = $stmt->fetchColumn();

    echo "Before: $before\n";
    echo "Deleted: $deleted\n";
    echo "After: $after\n";
    echo "Kept IDs: " . implode(', ', $keep_ids) . "\n";

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
