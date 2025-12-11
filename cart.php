<?php
/**
 * Cart.php - Controller trang giỏ hàng
 */

// Đảm bảo file được gọi qua index.php
if (!defined('ROOT_PATH')) {
    header("Location: index.php?page=cart");
    exit;
}

// Lấy dữ liệu giỏ hàng
$pageTitle = "Cart";
$cartItems = cart_getAll();
$cartTotal = cart_getTotal();
$cartCount = cart_getCount();
$coupon = cart_getCoupon();
$shippingFee = cart_getShippingFee();
$finalTotal = cart_getFinalTotal() + $shippingFee;

// Load view
include VIEW_PATH . '/cart.view.php';
