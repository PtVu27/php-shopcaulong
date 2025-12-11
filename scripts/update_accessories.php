<?php
require_once 'db/pdo.php';

$updates = [
    'Băng Cổ Tay Yonex AC489' => 'yonex_wristband_ac489.png',
    'Dây Căng Vợt Yonex BG65' => 'yonex_string_bg65.png',
    'Quấn Cán Yonex AC102EX' => 'yonex_grip_ac102ex.png',
];

$stmt = $pdo->prepare("UPDATE products SET image = :image WHERE name = :name");

foreach ($updates as $name => $image) {
    $imagePath = 'assets/img/products/' . $image;
    if (file_exists(__DIR__ . '/' . $imagePath)) {
        $stmt->execute(['image' => $imagePath, 'name' => $name]);
        echo "✓ $name -> $image\n";
    } else {
        echo "✗ Missing: $image\n";
    }
}
echo "Done!";
