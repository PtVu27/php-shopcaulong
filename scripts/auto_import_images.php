<?php
require_once 'db/pdo.php';

// Get all products
$stmt = $pdo->query("SELECT id, name FROM products");
$products = $stmt->fetchAll(PDO::FETCH_KEY_PAIR); // id => name

// Get all images in directory
$dir = __DIR__ . '/assets/img/products/';
$files = glob($dir . '*.{jpg,jpeg,png,webp}', GLOB_BRACE);

echo "Found " . count($files) . " images.\n";

$matched = 0;

foreach ($files as $file) {
    $basename = strtolower(basename($file));
    $filenameWithoutExt = pathinfo($basename, PATHINFO_FILENAME);

    // Normalize filename for matching (replace underscores/dashes with spaces)
    $searchKey = str_replace(['_', '-'], ' ', $filenameWithoutExt);

    echo "Processing: $basename (Key: $searchKey)\n";

    foreach ($products as $id => $name) {
        $productName = strtolower($name);

        // Logic: specific keywords or fuzzy match?
        // Simple: if filename contains parts of product name or vice versa
        // Let's split filename into words
        $keywords = explode(' ', $searchKey);
        $matches = 0;
        foreach ($keywords as $kw) {
            if (strlen($kw) > 2 && strpos($productName, $kw) !== false) {
                $matches++;
            }
        }

        // If high match ratio?
        // Or simplification: if the user named the file "halberd.jpg" and product is "Lining Halberd 9000", match!

        if ($matches >= 1 || strpos($productName, $searchKey) !== false) {
            // Update DB
            $relativePath = 'assets/img/products/' . basename($file);
            $update = $pdo->prepare("UPDATE products SET image = :img WHERE id = :id");
            $update->execute(['img' => $relativePath, 'id' => $id]);
            echo "  -> Linked to Product: $name\n";
            $matched++;
            // Break product loop? Maybe one image maps to one product.
            break;
        }
    }
}

echo "\nDone. Linked $matched images to products.";
