<?php
require_once 'db/pdo.php';

// Exact product name to image file mapping
$productImageMap = [
    // Rackets
    'Vợt Yonex Astrox 99 Pro' => 'yonex_astrox99_pro.png',
    'Vợt Yonex Nanoflare 700' => 'yonex_nanoflare_700.png',
    'Yonex Astrox 88D Pro' => 'yonex_astrox88d_pro.png',

    // Shoes
    'Giày Yonex Power Cushion 65Z3' => 'yonex_65z3.png',
    'Yonex Power Cushion 65Z3' => 'yonex_65z3.png',
    'Giày Yonex Aerus Z' => 'yonex_aerus_z.png',

    // Shuttlecocks
    'Cầu Yonex Aerosensa 50' => 'yonex_aerosensa50.png',
    'Yonex Aerosensa 50 (Tube)' => 'yonex_aerosensa50.png',

    // Bags
    'Túi Vợt Yonex Pro 6R BAG2222' => 'yonex_bag2222.png',
    'Yonex Pro Tournament Bag' => 'yonex_bag2222.png',

    // Accessories
    'Quấn Cán Yonex AC102EX' => 'yonex_ac102ex.png',
    'Dây Căng Vợt Yonex BG65' => 'yonex_bg65.png',
];

$stmt = $pdo->prepare("UPDATE products SET image = :image WHERE name = :name");

$updated = 0;
foreach ($productImageMap as $productName => $imageFile) {
    $imagePath = 'assets/img/products/' . $imageFile;

    // Check if file exists
    if (file_exists(__DIR__ . '/' . $imagePath)) {
        $stmt->execute(['image' => $imagePath, 'name' => $productName]);
        if ($stmt->rowCount() > 0) {
            echo "✓ Updated: $productName -> $imageFile\n";
            $updated++;
        } else {
            echo "? Not found in DB: $productName\n";
        }
    } else {
        echo "✗ Image missing: $imageFile\n";
    }
}

echo "\nTotal updated: $updated products with specific images.";
