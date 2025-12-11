<?php
require_once 'db/pdo.php';

// Map downloaded images to product categories/names
$imageMapping = [
    // Rackets (category 1)
    'badminton_racket.jpg' => ['category' => 1, 'keywords' => ['astrox', 'nanoflare', 'axforce', 'thruster', 'turbo', 'halberd']],
    'badminton_racket2.jpg' => ['category' => 1, 'keywords' => ['lining', 'victor', 'falcon']],

    // Shoes (category 3)
    'badminton_shoes.jpg' => ['category' => 3, 'keywords' => ['giày', 'shoes', 'cushion', 'aerus', 'saga']],

    // Shuttlecocks (category 2)
    'shuttlecock2.jpg' => ['category' => 2, 'keywords' => ['cầu', 'aerosensa', 'master', 'shuttlecock']],

    // Bags (category 4)
    'sports_bag.jpg' => ['category' => 4, 'keywords' => ['túi', 'bag', 'balo']],

    // Apparel (category 6)
    'sports_shirt.jpg' => ['category' => 6, 'keywords' => ['quần', 'áo', 'shirt', 'tournament']]
];

// Get all products
$stmt = $pdo->query("SELECT id, name, category_id FROM products ORDER BY id");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

$updated = 0;

foreach ($products as $product) {
    $productName = strtolower($product['name']);
    $catId = $product['category_id'];

    foreach ($imageMapping as $imageName => $config) {
        // Check if category matches or keywords match
        $matched = false;

        if ($config['category'] == $catId) {
            // Category match - check keywords
            foreach ($config['keywords'] as $kw) {
                if (strpos($productName, strtolower($kw)) !== false) {
                    $matched = true;
                    break;
                }
            }
        }

        if ($matched) {
            $imagePath = 'assets/img/products/' . $imageName;
            $updateStmt = $pdo->prepare("UPDATE products SET image = :img WHERE id = :id");
            $updateStmt->execute(['img' => $imagePath, 'id' => $product['id']]);
            echo "Updated {$product['name']} -> $imageName\n";
            $updated++;
            break; // Only assign one image per product
        }
    }
}

echo "\nTotal updated: $updated products";
