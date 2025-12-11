<?php
/**
 * Product.php - Controller trang chi tiết sản phẩm
 */

// Đảm bảo file được gọi qua index.php
if (!defined('ROOT_PATH')) {
    header("Location: index.php");
    exit;
}

// Kiểm tra ID sản phẩm
if (!isset($_GET['id'])) {
    redirect('index.php');
}

$id = get('id');

// Lấy sản phẩm
$product = product_getById($id);

if (!$product) {
    redirect('index.php');
}

// Lấy sản phẩm liên quan
$relatedProducts = product_getRelated($id, 4);

// Load view
include VIEW_PATH . '/product.view.php';