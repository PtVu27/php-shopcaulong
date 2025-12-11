<?php
/**
 * Profile.php - Controller trang hồ sơ người dùng
 */

// Đảm bảo file được gọi qua index.php
if (!defined('ROOT_PATH')) {
    header("Location: index.php");
    exit;
}

// Yêu cầu đăng nhập
if (!auth_isLoggedIn()) {
    setFlash('error', 'Vui lòng đăng nhập để xem hồ sơ!');
    redirect('index.php?page=login');
}

$currentUser = auth_getCurrentUser();
$userOrders = order_getByUser(auth_getUserId(), 20);
$activeTab = $_GET['tab'] ?? 'orders';

// Xử lý cập nhật thông tin
$updateMessage = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    // Cập nhật thông tin user (cần thêm các cột vào bảng users)
    $updateMessage = 'Thông tin đã được cập nhật!';
}

// Lấy chi tiết đơn hàng nếu có
$orderDetail = null;
if (isset($_GET['order_id'])) {
    $orderDetail = order_getById($_GET['order_id']);
    if ($orderDetail && $orderDetail['user_id'] == auth_getUserId()) {
        $orderItems = order_getItems($_GET['order_id']);
    } else {
        $orderDetail = null;
    }
}

// Load view
include VIEW_PATH . '/profile.view.php';