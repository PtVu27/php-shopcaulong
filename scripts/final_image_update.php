<?php
require_once 'db/pdo.php';

// Comprehensive product name to image file mapping using existing good images
$productImageMap = [
    // === RACKETS (Category 1) ===
    'Vợt Yonex Astrox 99 Pro' => 'vot_yonex_astrox99.png',
    'Vợt Yonex Nanoflare 700' => 'vot_yonex_nanoflare700.png',
    'Vợt Lining Axforce 80' => 'vot_lining_axforce80.png',
    'Vợt Victor Thruster K Falcon' => 'vot_victor_thruster.png',
    'Vợt Lining Turbo Charging 75' => 'vot_lining_axforce_90_1765393157921.png',
    'Yonex Astrox 88D Pro' => 'vot_yonex_astrox_88d_1765393122080.png',
    'Lining Halberd 9000' => 'vot_lining_axforce80.png',

    // === SHUTTLECOCKS (Category 2) ===
    'Cầu Yonex Aerosensa 50' => 'cau_yonex_aerosensa.png',
    'Cầu Victor Master Ace' => 'cau_yonex_aerosensa.png',
    'Yonex Aerosensa 50 (Tube)' => 'cau_yonex_aerosensa.png',

    // === SHOES (Category 3) ===
    'Giày Yonex Power Cushion 65Z3' => 'giay_yonex_65z3.png',
    'Giày Yonex Aerus Z' => 'giay_yonex_65z3_white_1765393185560.png',
    'Giày Victor A970ACE' => 'giay_victor_a970ace_1765393210216.png',
    'Giày Lining Saga Lite III' => 'giay_mizuno_wave_claw_2_1765393228563.png',
    'Yonex Power Cushion 65Z3' => 'giay_yonex_65z3.png',
    'Victor A970Ace' => 'giay_victor_a970ace_1765393210216.png',

    // === BAGS (Category 4) ===
    'Túi Vợt Yonex Pro 6R BAG2222' => 'tui_vot_yonex_bag2222.png',
    'Balo Lining ABSR308' => 'balo_lining_absr308.png',
    'Yonex Pro Tournament Bag' => 'tui_vot_yonex_bag2222.png',

    // === ACCESSORIES (Category 5) ===
    'Quấn Cán Yonex AC102EX' => 'badminton_racket.jpg',
    'Dây Căng Vợt Yonex BG65' => 'badminton_racket2.jpg',
    'Băng Cổ Tay Yonex AC489' => 'badminton_shoes.jpg',

    // === APPAREL (Category 6) ===
    'Victor Tournament Shirt' => 'ao_victor_t40010.png',
];

$stmt = $pdo->prepare("UPDATE products SET image = :image WHERE name = :name");

$updated = 0;
$missing = 0;
foreach ($productImageMap as $productName => $imageFile) {
    $imagePath = 'assets/img/products/' . $imageFile;

    // Check if file exists
    if (file_exists(__DIR__ . '/' . $imagePath)) {
        $stmt->execute(['image' => $imagePath, 'name' => $productName]);
        if ($stmt->rowCount() > 0) {
            echo "✓ $productName -> $imageFile\n";
            $updated++;
        } else {
            echo "? Not in DB: $productName\n";
        }
    } else {
        echo "✗ Missing file: $imageFile\n";
        $missing++;
    }
}

echo "\n===================\n";
echo "Updated: $updated products\n";
echo "Missing files: $missing";
