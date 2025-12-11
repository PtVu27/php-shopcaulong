<?php
/**
 * Products.php - Controller trang danh sách sản phẩm
 */

if (!defined('ROOT_PATH')) {
    header("Location: index.php");
    exit;
}

// Lấy tham số phân trang
$p = get('p', 1);
$perPage = 12;

// Lấy sản phẩm với phân trang
$pagination = product_paginate($p, $perPage);
$products = $pagination['data'];
$total = $pagination['total'];
$totalPages = $pagination['totalPages'];

// Load view
include VIEW_PATH . '/products.view.php';