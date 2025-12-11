<?php
/**
 * Login.php - Controller trang đăng nhập
 */

if (!defined('ROOT_PATH')) {
    header("Location: index.php?page=login");
    exit;
}

// Nếu đã đăng nhập thì redirect về trang chủ
if (auth_isLoggedIn()) {
    redirect('index.php');
}

// Lấy thông báo flash
$flash = getFlash();
$error = ($flash && $flash['type'] === 'error') ? $flash['message'] : '';
$success = ($flash && $flash['type'] === 'success') ? $flash['message'] : '';

// Load view
include VIEW_PATH . '/login.view.php';