<?php
/**
 * Update category images with real badminton product images
 */
require_once __DIR__ . '/db/pdo.php';

$categoryImages = [
    'Vợt Cầu Lông' => 'assets/img/products/vot_yonex_astrox99.png',
    'Quả Cầu Lông' => 'assets/img/products/cau_yonex_aerosensa.png',
    'Giày Cầu Lông' => 'assets/img/products/giay_yonex_65z3.png',
    'Túi Vợt' => 'assets/img/products/tui_vot_yonex_bag2222.png',
    'Phụ Kiện' => 'assets/img/products/vot_lining_axforce80.png', // Using racket as placeholder
    'Quần Áo' => 'assets/img/products/ao_yonex_2024_team.png'
];

echo "=== Updating Category Images ===\n\n";

$updated = 0;
foreach ($categoryImages as $name => $image) {
    // Check if image exists
    $imagePath = __DIR__ . '/' . $image;
    if (!file_exists($imagePath)) {
        echo "❌ Image not found: $image\n";
        continue;
    }

    $sql = "UPDATE categories SET image = :image WHERE name = :name";
    $stmt = $pdo->prepare($sql);
    $result = $stmt->execute(['image' => $image, 'name' => $name]);
    if ($stmt->rowCount() > 0) {
        echo "✅ Updated: $name\n   => $image\n\n";
        $updated++;
    } else {
        echo "⚠️  Not found in DB: $name\n";
    }
}

echo "======================\n";
echo "Updated $updated categories with badminton images\n";
