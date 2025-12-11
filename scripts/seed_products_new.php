<?php
require_once 'db/pdo.php';

$products = [
    [
        'name' => 'Yonex Astrox 88D Pro',
        'description' => 'Professional badminton racket for dominating power. Used by top doubles players.',
        'price' => 189.00,
        'quantity' => 50,
        'image' => 'assets/img/products/placeholder.svg',
        'category_id' => 1 // Vợt
    ],
    [
        'name' => 'Lining Halberd 9000',
        'description' => 'Premium balanced racket offering speed and control.',
        'price' => 165.00,
        'quantity' => 30,
        'image' => 'assets/img/products/placeholder.svg',
        'category_id' => 1 // Vợt
    ],
    [
        'name' => 'Yonex Power Cushion 65Z3',
        'description' => 'Top-tier badminton shoes providing excellent stability and cushioning.',
        'price' => 110.00,
        'quantity' => 100,
        'image' => 'assets/img/products/placeholder.svg',
        'category_id' => 3 // Giày
    ],
    [
        'name' => 'Victor A970Ace',
        'description' => 'High-performance shoes with enhanced durability and comfort.',
        'price' => 105.00,
        'quantity' => 80,
        'image' => 'assets/img/products/placeholder.svg',
        'category_id' => 3 // Giày
    ],
    [
        'name' => 'Yonex Aerosensa 50 (Tube)',
        'description' => 'Tournament grade shuttlecocks made from premium goose feathers.',
        'price' => 35.00,
        'quantity' => 500,
        'image' => 'assets/img/products/placeholder.svg',
        'category_id' => 2 // Cầu
    ],
    [
        'name' => 'Yonex Pro Tournament Bag',
        'description' => 'Spacious racket bag with thermal lining to protect your gear.',
        'price' => 75.00,
        'quantity' => 20,
        'image' => 'assets/img/products/placeholder.svg',
        'category_id' => 4 // Túi
    ],
    [
        'name' => 'Victor Tournament Shirt',
        'description' => 'Breathable and quick-drying competitive wear.',
        'price' => 25.00,
        'quantity' => 150,
        'image' => 'assets/img/products/placeholder.svg',
        'category_id' => 6 // Quần Áo
    ]
];

try {
    $stmt = $pdo->prepare("INSERT INTO products (name, description, price, quantity, image, category_id) VALUES (:name, :description, :price, :quantity, :image, :category_id)");

    $count = 0;
    foreach ($products as $p) {
        $stmt->execute([
            ':name' => $p['name'],
            ':description' => $p['description'],
            ':price' => $p['price'],
            ':quantity' => $p['quantity'],
            ':image' => $p['image'],
            ':category_id' => $p['category_id']
        ]);
        $count++;
        echo "Inserted: " . $p['name'] . "\n";
    }
    echo "\nSuccess! Inserted $count products.";

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
