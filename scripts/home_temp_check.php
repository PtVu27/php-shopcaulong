<?php
/**
 * Home.php - Trang chủ của website
 */

// Đảm bảo file được gọi qua index.php
if (!defined('ROOT_PATH')) {
    header("Location: index.php");
    exit;
}

// Lấy danh sách sản phẩm
$sql = "SELECT * FROM products ORDER BY id DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$products = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<!-- Head is included in header.php, but if this is included inside body of index, we don't need it. 
     However, looking at index.php structure (implied), this file is included.
     Wait, the previous home.php had <html> tag. 
     If index.php simply includes home.php, then home.php needs the structure.
     BUT standard practice in this repo seems to be index.php > routing > include page.
     Let's check index.php first to be sure about the structure.
-->
<?php 
// Checking index.php structure via memory or quick read would be good, 
// but assuming previous home.php was standalone-ish (contained html/head), 
// I will keep the structure but relying on header.php for the actual <head> and opening <body>.
// WAIT. The existing header.php opens <html> and <body>?
// NO. The existing header.php (my new one) opens <html>, <head>, and <body>.
// So home.php should NOT open them again.
// The previous home.php DID open them. This implies index.php might NOT be including header.
// Let's check index.php.
?>
<?php 
// I'll pause the write to check index.php to ensure I don't break the layout structure.
?>
