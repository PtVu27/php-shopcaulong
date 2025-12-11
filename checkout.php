<?php
/**
 * Checkout.php - Controller trang thanh toán
 */

// Đảm bảo file được gọi qua index.php
if (!defined('ROOT_PATH')) {
    header("Location: index.php?page=cart");
    exit;
}

// Yêu cầu đăng nhập trước khi thanh toán
if (!auth_isLoggedIn()) {
    setFlash('error', 'Vui lòng đăng nhập để thanh toán!');
    $_SESSION['redirect_after_login'] = 'index.php?page=checkout';
    redirect('index.php?page=login');
}

// Redirect if cart is empty
if (cart_isEmpty()) {
    redirect('index.php?page=cart');
}

// Lấy dữ liệu
$pageTitle = "Checkout";
$cartItems = cart_getAll();
$cartTotal = cart_getTotal();
$coupon = cart_getCoupon();
$shippingFee = cart_getShippingFee();
$finalTotal = cart_getFinalTotal() + $shippingFee;
$currentUser = auth_getCurrentUser();

// Load view
include VIEW_PATH . '/checkout.view.php';