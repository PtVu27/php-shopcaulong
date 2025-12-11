<?php
/**
 * Category.php - Controller trang chi tiết danh mục
 */

// Đảm bảo file được gọi qua index.php
if (!defined('ROOT_PATH')) {
    header("Location: index.php");
    exit;
}

// Logic: Validation ID
if (!isset($_GET['id'])) {
    redirect('index.php?page=categories');
}

$category_id = get('id');
$category = category_getById($category_id);

if (!$category) {
    redirect('index.php?page=categories');
}

$category_name = $category['name'];
$products = category_getProducts($category_id);

// Load view
include VIEW_PATH . '/category.view.php';