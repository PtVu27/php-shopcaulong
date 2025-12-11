<?php
require_once 'db/pdo.php';

$updates = [
    'Băng Cổ Tay Yonex AC489' => 'wristband_real.jpg',
    'Dây Căng Vợt Yonex BG65' => 'string_real.jpg',
    'Quấn Cán Yonex AC102EX' => 'grip_real.jpg',
];

$stmt = $pdo->prepare("UPDATE products SET image = :image WHERE name = :name");

foreach ($updates as $name => $image) {
    $imagePath = 'assets/img/products/' . $image;
    $stmt->execute(['image' => $imagePath, 'name' => $name]);
    echo "✓ $name -> $image\n";
}
echo "Done!";
