<?php
/**
 * Search.php - Controller trang tìm kiếm sản phẩm
 */

if (!defined('ROOT_PATH')) {
    header("Location: index.php?page=search");
    exit;
}

// Lấy từ khóa tìm kiếm
$search_query = get('q', '');

// Tìm kiếm sản phẩm sử dụng hàm từ model
$products = [];
if (!empty($search_query)) {
    $products = product_search($search_query);
}

// Load view
include VIEW_PATH . '/search.view.php';
