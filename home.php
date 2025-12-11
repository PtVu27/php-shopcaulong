<?php
/**
 * Home.php - Controller trang chủ của website
 */

// Đảm bảo file được gọi qua index.php
if (!defined('ROOT_PATH')) {
    header("Location: index.php");
    exit;
}

// Logic: Lấy dữ liệu
$products = product_getLatest(8);
$newArrivals = product_getLatest(4, 8);

// Load view
include VIEW_PATH . '/home.view.php';