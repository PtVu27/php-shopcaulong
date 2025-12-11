<?php
/**
 * Register.php - Controller trang đăng ký tài khoản
 */

if (!defined('ROOT_PATH')) {
    header("Location: index.php?page=register");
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
include VIEW_PATH . '/register.view.php';