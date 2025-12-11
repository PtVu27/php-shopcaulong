<?php
/**
 * OrderDB.php - Xử lý database liên quan đến đơn hàng
 * Converted from class to functions
 */

// Các trạng thái đơn hàng
define('ORDER_STATUS_PENDING', 'pending');           // Chờ xử lý
define('ORDER_STATUS_CONFIRMED', 'confirmed');       // Đã xác nhận
define('ORDER_STATUS_PROCESSING', 'processing');     // Đang xử lý
define('ORDER_STATUS_SHIPPING', 'shipping');         // Đang giao hàng
define('ORDER_STATUS_DELIVERED', 'delivered');       // Đã giao hàng
define('ORDER_STATUS_COMPLETED', 'completed');       // Hoàn thành
define('ORDER_STATUS_CANCELLED', 'cancelled');       // Đã hủy
define('ORDER_STATUS_REFUNDED', 'refunded');         // Đã hoàn tiền

// Các phương thức thanh toán
define('PAYMENT_COD', 'cod');                  // Thanh toán khi nhận hàng
define('PAYMENT_BANKING', 'banking');          // Chuyển khoản ngân hàng
define('PAYMENT_MOMO', 'momo');                // Ví MoMo
define('PAYMENT_VNPAY', 'vnpay');              // VNPay
define('PAYMENT_ZALOPAY', 'zalopay');          // ZaloPay

/**
 * Lấy tất cả đơn hàng
 * @param int $limit
 * @return array
 */
function order_getAll($limit = 0)
{
    global $pdo;
    $sql = "SELECT o.*, u.email as user_email, u.name as user_name 
            FROM orders o 
            LEFT JOIN users u ON o.user_id = u.id 
            ORDER BY o.created_at DESC";

    if ($limit > 0) {
        $sql .= " LIMIT " . (int) $limit;
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll();
}

/**
 * Lấy đơn hàng theo ID
 * @param int $id
 * @return array|null
 */
function order_getById($id)
{
    global $pdo;
    $sql = "SELECT o.*, u.email as user_email, u.name as user_name 
            FROM orders o 
            LEFT JOIN users u ON o.user_id = u.id 
            WHERE o.id = :id 
            LIMIT 1";

    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $id]);
    return $stmt->fetch() ?: null;
}

/**
 * Lấy đơn hàng theo mã đơn hàng
 * @param string $orderCode
 * @return array|null
 */
function order_getByCode($orderCode)
{
    global $pdo;
    $sql = "SELECT o.*, u.email as user_email, u.name as user_name 
            FROM orders o 
            LEFT JOIN users u ON o.user_id = u.id 
            WHERE o.order_code = :order_code 
            LIMIT 1";

    $stmt = $pdo->prepare($sql);
    $stmt->execute(['order_code' => $orderCode]);
    return $stmt->fetch() ?: null;
}

/**
 * Lấy đơn hàng theo user
 * @param int $userId
 * @param int $limit
 * @return array
 */
function order_getByUser($userId, $limit = 0)
{
    global $pdo;
    $sql = "SELECT * FROM orders WHERE user_id = :user_id ORDER BY created_at DESC";

    if ($limit > 0) {
        $sql .= " LIMIT " . (int) $limit;
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute(['user_id' => $userId]);
    return $stmt->fetchAll();
}

/**
 * Lấy đơn hàng theo trạng thái
 * @param string $status
 * @param int $limit
 * @return array
 */
function order_getByStatus($status, $limit = 0)
{
    global $pdo;
    $sql = "SELECT o.*, u.email as user_email, u.name as user_name 
            FROM orders o 
            LEFT JOIN users u ON o.user_id = u.id 
            WHERE o.status = :status 
            ORDER BY o.created_at DESC";

    if ($limit > 0) {
        $sql .= " LIMIT " . (int) $limit;
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute(['status' => $status]);
    return $stmt->fetchAll();
}

/**
 * Tạo đơn hàng mới
 * @param array $orderData
 * @param array $items - Mảng các sản phẩm trong đơn hàng
 * @return array
 */
function order_create($orderData, $items)
{
    global $pdo;
    try {
        $pdo->beginTransaction();

        // Tạo mã đơn hàng nếu chưa có
        if (empty($orderData['order_code'])) {
            $orderData['order_code'] = order_generateCode();
        }

        // Tính tổng tiền
        $subtotal = 0;
        foreach ($items as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        $shipping_fee = $orderData['shipping_fee'] ?? 0;
        $discount = $orderData['discount'] ?? 0;
        $total = $subtotal + $shipping_fee - $discount;

        // Thêm đơn hàng
        $sql = "INSERT INTO orders (order_code, user_id, customer_name, customer_email, 
                customer_phone, shipping_address, subtotal, shipping_fee, discount, 
                total, payment_method, status, note, created_at) 
                VALUES (:order_code, :user_id, :customer_name, :customer_email, 
                :customer_phone, :shipping_address, :subtotal, :shipping_fee, :discount, 
                :total, :payment_method, :status, :note, NOW())";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'order_code' => $orderData['order_code'],
            'user_id' => $orderData['user_id'] ?? null,
            'customer_name' => $orderData['customer_name'],
            'customer_email' => $orderData['customer_email'],
            'customer_phone' => $orderData['customer_phone'],
            'shipping_address' => $orderData['shipping_address'],
            'subtotal' => $subtotal,
            'shipping_fee' => $shipping_fee,
            'discount' => $discount,
            'total' => $total,
            'payment_method' => $orderData['payment_method'] ?? PAYMENT_COD,
            'status' => ORDER_STATUS_PENDING,
            'note' => $orderData['note'] ?? ''
        ]);

        $orderId = $pdo->lastInsertId();

        // Thêm chi tiết đơn hàng
        $sqlItem = "INSERT INTO order_items (order_id, product_id, product_name, 
                    product_image, price, quantity, subtotal) 
                    VALUES (:order_id, :product_id, :product_name, :product_image, 
                    :price, :quantity, :subtotal)";
        $stmtItem = $pdo->prepare($sqlItem);

        foreach ($items as $item) {
            $stmtItem->execute([
                'order_id' => $orderId,
                'product_id' => $item['product_id'],
                'product_name' => $item['product_name'],
                'product_image' => $item['product_image'] ?? '',
                'price' => $item['price'],
                'quantity' => $item['quantity'],
                'subtotal' => $item['price'] * $item['quantity']
            ]);
        }

        $pdo->commit();

        return [
            'success' => true,
            'message' => 'Đặt hàng thành công!',
            'order_id' => $orderId,
            'order_code' => $orderData['order_code']
        ];

    } catch (PDOException $e) {
        $pdo->rollBack();
        return [
            'success' => false,
            'message' => 'Lỗi đặt hàng: ' . $e->getMessage()
        ];
    }
}

/**
 * Cập nhật trạng thái đơn hàng
 * @param int $orderId
 * @param string $status
 * @return array
 */
function order_updateStatus($orderId, $status)
{
    global $pdo;
    $validStatuses = [
        ORDER_STATUS_PENDING,
        ORDER_STATUS_CONFIRMED,
        ORDER_STATUS_PROCESSING,
        ORDER_STATUS_SHIPPING,
        ORDER_STATUS_DELIVERED,
        ORDER_STATUS_COMPLETED,
        ORDER_STATUS_CANCELLED,
        ORDER_STATUS_REFUNDED
    ];

    if (!in_array($status, $validStatuses)) {
        return [
            'success' => false,
            'message' => 'Trạng thái không hợp lệ!'
        ];
    }

    try {
        $sql = "UPDATE orders SET status = :status, updated_at = NOW() WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['status' => $status, 'id' => $orderId]);

        return [
            'success' => true,
            'message' => 'Cập nhật trạng thái thành công!'
        ];

    } catch (PDOException $e) {
        return [
            'success' => false,
            'message' => 'Lỗi: ' . $e->getMessage()
        ];
    }
}

/**
 * Hủy đơn hàng
 * @param int $orderId
 * @param string $reason
 * @return array
 */
function order_cancel($orderId, $reason = '')
{
    global $pdo;
    $order = order_getById($orderId);

    if (!$order) {
        return [
            'success' => false,
            'message' => 'Đơn hàng không tồn tại!'
        ];
    }

    // Chỉ cho phép hủy đơn hàng ở trạng thái pending hoặc confirmed
    if (!in_array($order['status'], [ORDER_STATUS_PENDING, ORDER_STATUS_CONFIRMED])) {
        return [
            'success' => false,
            'message' => 'Không thể hủy đơn hàng ở trạng thái này!'
        ];
    }

    try {
        $sql = "UPDATE orders SET status = :status, cancel_reason = :reason, 
                updated_at = NOW() WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'status' => ORDER_STATUS_CANCELLED,
            'reason' => $reason,
            'id' => $orderId
        ]);

        return [
            'success' => true,
            'message' => 'Hủy đơn hàng thành công!'
        ];

    } catch (PDOException $e) {
        return [
            'success' => false,
            'message' => 'Lỗi: ' . $e->getMessage()
        ];
    }
}

/**
 * Lấy chi tiết đơn hàng (các sản phẩm)
 * @param int $orderId
 * @return array
 */
function order_getItems($orderId)
{
    global $pdo;
    $sql = "SELECT * FROM order_items WHERE order_id = :order_id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['order_id' => $orderId]);
    return $stmt->fetchAll();
}

/**
 * Đếm số đơn hàng theo trạng thái
 * @param string $status
 * @return int
 */
function order_countByStatus($status = null)
{
    global $pdo;
    if ($status) {
        $sql = "SELECT COUNT(*) as total FROM orders WHERE status = :status";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['status' => $status]);
    } else {
        $sql = "SELECT COUNT(*) as total FROM orders";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
    }

    $result = $stmt->fetch();
    return $result['total'] ?? 0;
}

/**
 * Tính tổng doanh thu
 * @param string $startDate
 * @param string $endDate
 * @return float
 */
function order_getTotalRevenue($startDate = null, $endDate = null)
{
    global $pdo;
    $sql = "SELECT SUM(total) as revenue FROM orders WHERE status = :status";
    $params = ['status' => ORDER_STATUS_COMPLETED];

    if ($startDate) {
        $sql .= " AND DATE(created_at) >= :start_date";
        $params['start_date'] = $startDate;
    }

    if ($endDate) {
        $sql .= " AND DATE(created_at) <= :end_date";
        $params['end_date'] = $endDate;
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $result = $stmt->fetch();
    return $result['revenue'] ?? 0;
}

/**
 * Lấy thống kê đơn hàng
 * @return array
 */
function order_getStatistics()
{
    return [
        'pending' => order_countByStatus(ORDER_STATUS_PENDING),
        'confirmed' => order_countByStatus(ORDER_STATUS_CONFIRMED),
        'processing' => order_countByStatus(ORDER_STATUS_PROCESSING),
        'shipping' => order_countByStatus(ORDER_STATUS_SHIPPING),
        'delivered' => order_countByStatus(ORDER_STATUS_DELIVERED),
        'completed' => order_countByStatus(ORDER_STATUS_COMPLETED),
        'cancelled' => order_countByStatus(ORDER_STATUS_CANCELLED),
        'total' => order_countByStatus(),
        'revenue' => order_getTotalRevenue()
    ];
}

/**
 * Tìm kiếm đơn hàng
 * @param string $keyword
 * @return array
 */
function order_search($keyword)
{
    global $pdo;
    $sql = "SELECT o.*, u.email as user_email, u.name as user_name 
            FROM orders o 
            LEFT JOIN users u ON o.user_id = u.id 
            WHERE o.order_code LIKE :keyword 
               OR o.customer_name LIKE :keyword 
               OR o.customer_email LIKE :keyword 
               OR o.customer_phone LIKE :keyword 
            ORDER BY o.created_at DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute(['keyword' => '%' . $keyword . '%']);
    return $stmt->fetchAll();
}

/**
 * Phân trang đơn hàng
 * @param int $page
 * @param int $perPage
 * @param string $status
 * @return array
 */
function order_paginate($page = 1, $perPage = 10, $status = null)
{
    global $pdo;
    $page = max(1, (int) $page);
    $offset = ($page - 1) * $perPage;

    // Đếm tổng
    $total = order_countByStatus($status);
    $totalPages = ceil($total / $perPage);

    // Lấy dữ liệu
    $sql = "SELECT o.*, u.email as user_email, u.name as user_name 
            FROM orders o 
            LEFT JOIN users u ON o.user_id = u.id";

    $params = [];
    if ($status) {
        $sql .= " WHERE o.status = :status";
        $params['status'] = $status;
    }

    $sql .= " ORDER BY o.created_at DESC LIMIT {$offset}, {$perPage}";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    return [
        'data' => $stmt->fetchAll(),
        'total' => $total,
        'totalPages' => $totalPages,
        'currentPage' => $page,
        'perPage' => $perPage
    ];
}

/**
 * Tạo mã đơn hàng duy nhất
 * @return string
 */
function order_generateCode()
{
    do {
        $code = 'ORD' . date('Ymd') . strtoupper(substr(uniqid(), -6));
        $exists = order_getByCode($code);
    } while ($exists);

    return $code;
}

/**
 * Lấy danh sách trạng thái
 * @return array
 */
function order_getStatusList()
{
    return [
        ORDER_STATUS_PENDING => 'Chờ xử lý',
        ORDER_STATUS_CONFIRMED => 'Đã xác nhận',
        ORDER_STATUS_PROCESSING => 'Đang xử lý',
        ORDER_STATUS_SHIPPING => 'Đang giao hàng',
        ORDER_STATUS_DELIVERED => 'Đã giao hàng',
        ORDER_STATUS_COMPLETED => 'Hoàn thành',
        ORDER_STATUS_CANCELLED => 'Đã hủy',
        ORDER_STATUS_REFUNDED => 'Đã hoàn tiền'
    ];
}

/**
 * Lấy danh sách phương thức thanh toán
 * @return array
 */
function order_getPaymentMethods()
{
    return [
        PAYMENT_COD => 'Thanh toán khi nhận hàng (COD)',
        PAYMENT_BANKING => 'Chuyển khoản ngân hàng',
        PAYMENT_MOMO => 'Ví MoMo',
        PAYMENT_VNPAY => 'VNPay',
        PAYMENT_ZALOPAY => 'ZaloPay'
    ];
}

/**
 * Lấy tên trạng thái
 * @param string $status
 * @return string
 */
function order_getStatusName($status)
{
    $list = order_getStatusList();
    return $list[$status] ?? 'Không xác định';
}

/**
 * Lấy class CSS cho badge trạng thái
 * @param string $status
 * @return string
 */
function order_getStatusBadgeClass($status)
{
    $classes = [
        ORDER_STATUS_PENDING => 'bg-warning',
        ORDER_STATUS_CONFIRMED => 'bg-info',
        ORDER_STATUS_PROCESSING => 'bg-primary',
        ORDER_STATUS_SHIPPING => 'bg-primary',
        ORDER_STATUS_DELIVERED => 'bg-success',
        ORDER_STATUS_COMPLETED => 'bg-success',
        ORDER_STATUS_CANCELLED => 'bg-danger',
        ORDER_STATUS_REFUNDED => 'bg-secondary'
    ];

    return $classes[$status] ?? 'bg-secondary';
}
