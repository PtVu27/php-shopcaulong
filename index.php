<?php
/**
 * Index.php - Router chính của website
 * Xử lý tất cả các request GET và POST
 */

// Load file boot.php để khởi động hệ thống
require_once __DIR__ . '/core/boot.php';

// Lấy trang được yêu cầu từ GET parameter
$page = get('page', 'home');

// Lấy action từ POST/GET để xử lý các hành động
$action = get('action', post('action', ''));

// Xử lý các POST request
if (isPost()) {
    switch ($action) {
        case 'login':
            // Xử lý đăng nhập
            $email = post('email');
            $password = post('password');
            $result = auth_login($email, $password);

            if ($result['success']) {
                setFlash('success', $result['message']);
                // Redirect về trang trước đó nếu có
                $redirectUrl = $_SESSION['redirect_after_login'] ?? 'index.php';
                unset($_SESSION['redirect_after_login']);
                redirect($redirectUrl);
            } else {
                setFlash('error', $result['message']);
                redirect('index.php?page=login');
            }
            break;

        case 'logout':
            // Xử lý đăng xuất
            $result = auth_logout();
            setFlash('success', $result['message']);
            redirect('index.php');
            break;

        case 'register':
            // Xử lý đăng ký
            $email = post('email');
            $password = post('password');
            $name = post('name', '');
            $result = auth_register($email, $password, $name);

            if ($result['success']) {
                setFlash('success', $result['message']);
                redirect('index.php?page=login');
            } else {
                setFlash('error', $result['message']);
                redirect('index.php?page=register');
            }
            break;

        case 'add_category':
            // Xử lý thêm danh mục
            auth_requireLogin();
            $name = post('name');
            $description = post('description', '');
            $image = post('image', '');
            $result = category_create($name, $description, $image);

            if ($result['success']) {
                setFlash('success', $result['message']);
            } else {
                setFlash('error', $result['message']);
            }
            redirect('index.php?page=categories');
            break;

        case 'update_category':
            // Xử lý cập nhật danh mục
            auth_requireLogin();
            $id = post('id');
            $name = post('name');
            $description = post('description', '');
            $image = post('image', '');
            $result = category_update($id, $name, $description, $image);

            if ($result['success']) {
                setFlash('success', $result['message']);
            } else {
                setFlash('error', $result['message']);
            }
            redirect('index.php?page=category&id=' . $id);
            break;

        case 'delete_category':
            // Xử lý xóa danh mục
            auth_requireLogin();
            $id = post('id');
            $result = category_delete($id);

            if ($result['success']) {
                setFlash('success', $result['message']);
            } else {
                setFlash('error', $result['message']);
            }
            redirect('index.php?page=categories');
            break;

        // === CART ACTIONS ===
        case 'add_cart':
            // Thêm sản phẩm vào giỏ hàng
            $productId = post('product_id');
            $quantity = post('quantity', 1);
            $result = cart_add($productId, $quantity);

            if (isAjax()) {
                $result['cart_count'] = cart_getCount();
                $result['cart_total'] = cart_getTotal();
                jsonResponse($result);
            }

            if ($result['success']) {
                setFlash('success', $result['message']);
            } else {
                setFlash('error', $result['message']);
            }
            redirect($_SERVER['HTTP_REFERER'] ?? 'index.php');
            break;

        case 'update_cart':
            // Cập nhật số lượng sản phẩm trong giỏ
            $productId = post('product_id');
            $quantity = post('quantity');
            $result = cart_update($productId, $quantity);

            if (isAjax()) {
                $result['data'] = [
                    'count' => cart_getCount(),
                    'total' => cart_getTotal(),
                    'final_total' => cart_getFinalTotal() + cart_getShippingFee()
                ];
                $result['cart_count'] = cart_getCount();
                jsonResponse($result);
            }

            if ($result['success']) {
                setFlash('success', $result['message']);
            } else {
                setFlash('error', $result['message']);
            }
            redirect('index.php?page=cart');
            break;

        case 'remove_cart':
            // Xóa sản phẩm khỏi giỏ hàng
            $productId = post('product_id');
            $result = cart_remove($productId);

            if (isAjax()) {
                $result['data'] = [
                    'count' => cart_getCount(),
                    'total' => cart_getTotal(),
                    'final_total' => cart_getFinalTotal() + cart_getShippingFee()
                ];
                $result['cart_count'] = cart_getCount();
                jsonResponse($result);
            }

            if ($result['success']) {
                setFlash('success', $result['message']);
            } else {
                setFlash('error', $result['message']);
            }
            redirect('index.php?page=cart');
            break;

        case 'clear_cart':
            // Xóa toàn bộ giỏ hàng
            $result = cart_clear();

            if (isAjax()) {
                $result['cart_count'] = 0;
                jsonResponse($result);
            }

            if ($result['success']) {
                setFlash('success', $result['message']);
            } else {
                setFlash('error', $result['message']);
            }
            redirect('index.php?page=cart');
            break;

        case 'apply_coupon':
            // Áp dụng mã giảm giá
            $couponCode = post('coupon_code');
            $result = cart_applyCoupon($couponCode);

            if ($result['success']) {
                setFlash('success', $result['message']);
            } else {
                setFlash('error', $result['message']);
            }
            redirect('index.php?page=cart');
            break;

        case 'remove_coupon':
            // Xóa mã giảm giá
            $result = cart_removeCoupon();
            setFlash('success', $result['message']);
            redirect('index.php?page=cart');
            break;

        case 'place_order':
            // Xử lý đặt hàng
            $name = post('name');
            $email = post('email');
            $phone = post('phone');
            $address = post('address');
            $city = post('city');
            $note = post('note', '');
            $paymentMethod = post('payment_method', 'cod');

            // Validate dữ liệu
            if (empty($name) || empty($email) || empty($phone) || empty($address)) {
                setFlash('error', 'Vui lòng điền đầy đủ thông tin!');
                redirect('index.php?page=checkout');
                break;
            }

            // Kiểm tra giỏ hàng
            if (cart_isEmpty()) {
                setFlash('error', 'Giỏ hàng trống!');
                redirect('index.php?page=cart');
                break;
            }

            // Tạo đơn hàng
            $items = cart_getCartDataForOrder();
            $orderData = [
                'user_id' => auth_getUserId(),
                'customer_name' => $name,
                'customer_email' => $email,
                'customer_phone' => $phone,
                'shipping_address' => $address . ', ' . $city,
                'note' => $note,
                'payment_method' => $paymentMethod,
                'shipping_fee' => cart_getShippingFee(),
                'subtotal' => cart_getTotal(),
                'total' => cart_getFinalTotal() + cart_getShippingFee()
            ];

            $result = order_create($orderData, $items);

            if ($result['success']) {
                cart_clear();
                setFlash('success', 'Đặt hàng thành công! Mã đơn hàng: #' . $result['order_id']);
                redirect('index.php?page=profile');
            } else {
                setFlash('error', $result['message']);
                redirect('index.php?page=checkout');
            }
            break;

        default:
            // Action không xác định
            setFlash('error', 'Hành động không hợp lệ!');
            redirect('index.php');
            break;
    }
    exit;
}

// Xử lý các GET request - Load trang tương ứng
// Danh sách các trang được phép
$allowedPages = [
    'home',
    'login',
    'register',
    'logout',
    'product',
    'products',
    'category',
    'categories',
    'search',
    'cart',
    'checkout',
    'profile',
    'about',
    'contact',
    'blog'
];

// Kiểm tra trang có hợp lệ không
if (!in_array($page, $allowedPages)) {
    $page = '404';
}

// Xử lý logout qua GET
if ($page === 'logout') {
    auth_logout();
    setFlash('success', 'Đăng xuất thành công!');
    redirect('index.php');
}

// Load file trang tương ứng
$pageFile = ROOT_PATH . '/' . $page . '.php';

if (file_exists($pageFile)) {
    include $pageFile;
} else {
    // Nếu không tìm thấy file, hiển thị trang 404
    ?>
    <!DOCTYPE html>
    <html lang="vi">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>404 - Không tìm thấy trang</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="./assets/css/style.css">
    </head>

    <body>
        <?php include_once INC_PATH . '/header.php'; ?>

        <div class="container text-center" style="padding: 100px 0;">
            <h1 style="font-size: 100px; color: #088178;">404</h1>
            <h2>Không tìm thấy trang</h2>
            <p>Trang bạn đang tìm kiếm không tồn tại hoặc đã bị di chuyển.</p>
            <a href="index.php" class="btn btn-primary" style="background: #088178; border: none;">
                Quay về trang chủ
            </a>
        </div>

        <?php include_once INC_PATH . '/footer.php'; ?>
    </body>

    </html>
    <?php
}
?>