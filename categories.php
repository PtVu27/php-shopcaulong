<?php
/**
 * Categories.php - Controller trang danh sách danh mục
 */

// Đảm bảo file được gọi qua index.php
if (!defined('ROOT_PATH')) {
    header("Location: index.php?page=categories");
    exit;
}

// Logic: Lấy danh sách Categories
$categories = category_getAll();

$default_images = [
    './assets/img/products/f1.jpg',
    './assets/img/products/f2.jpg',
    './assets/img/products/f3.jpg',
    './assets/img/products/f4.jpg',
    './assets/img/products/f5.jpg',
    './assets/img/products/f6.jpg',
];

// Load view
include VIEW_PATH . '/categories.view.php';