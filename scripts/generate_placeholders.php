<?php
require_once 'db/pdo.php';

$products = [
    1 => ['name' => 'Yonex Astrox 88D Pro', 'color' => '#e74c3c'],
    2 => ['name' => 'Lining Halberd 9000', 'color' => '#f1c40f'],
    3 => ['name' => 'Yonex Power Cushion 65Z3', 'color' => '#3498db'],
    4 => ['name' => 'Victor A970Ace', 'color' => '#9b59b6'],
    5 => ['name' => 'Yonex Aerosensa 50', 'color' => '#2ecc71'],
    6 => ['name' => 'Yonex Pro Tournament Bag', 'color' => '#34495e'],
    7 => ['name' => 'Victor Tournament Shirt', 'color' => '#e67e22']
];

$stmt = $pdo->prepare("SELECT id, name FROM products");
$stmt->execute();
$dbProducts = $stmt->fetchAll(PDO::FETCH_KEY_PAIR); // id => name

foreach ($dbProducts as $id => $name) {
    // Generate filename
    $filename = 'product_' . $id . '.svg';
    $filepath = __DIR__ . '/assets/img/products/' . $filename;

    // Pick color
    $color = '#95a5a6'; // default
    foreach ($products as $p) {
        if (strpos($name, $p['name']) !== false) {
            $color = $p['color'] ?? '#95a5a6';
            break;
        }
    }

    // Create SVG content
    $svg = '<svg width="400" height="400" xmlns="http://www.w3.org/2000/svg">
    <rect width="100%" height="100%" fill="' . $color . '"/>
    <text x="50%" y="50%" font-family="Arial" font-size="20" fill="white" text-anchor="middle" dy=".3em">' . htmlspecialchars($name) . '</text>
</svg>';

    // Write file
    file_put_contents($filepath, $svg);
    echo "Created $filename for $name\n";

    // Update DB
    $updateStmt = $pdo->prepare("UPDATE products SET image = :image WHERE id = :id");
    $updateStmt->execute(['image' => 'assets/img/products/' . $filename, 'id' => $id]);
}

echo "All images updated.";
