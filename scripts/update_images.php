<?php
require_once 'db/pdo.php';

$updates = [
    26 => './assets/img/products/vot_yonex_astrox_88d_1765393122080.png',
    28 => './assets/img/products/vot_victor_ryuga_ii_1765393141645.png',
    29 => './assets/img/products/vot_lining_axforce_90_1765393157921.png',
    11 => './assets/img/products/giay_yonex_65z3_white_1765393185560.png',
    13 => './assets/img/products/giay_victor_a970ace_1765393210216.png',
    37 => './assets/img/products/giay_mizuno_wave_claw_2_1765393228563.png',
    50 => './assets/img/products/balo_yonex_2024_1765393245582.png',
    22 => './assets/img/products/ao_yonex_10558_1765393273449.png'
];

try {
    $stmt = $pdo->prepare("UPDATE products SET image = :image WHERE id = :id");
    
    foreach ($updates as $id => $image) {
        $stmt->execute([':image' => $image, ':id' => $id]);
        echo "Updated Product ID $id with image $image\n";
    }
    echo "Update Complete.";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
