<?php
/**
 * CartDB - Quản lý giỏ hàng (Session-based)
 * Converted from class to functions
 */

/**
 * Khởi tạo giỏ hàng trong session
 */
function cart_init()
{
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
}

/**
 * Lấy toàn bộ giỏ hàng
 */
function cart_getAll()
{
    cart_init();
    $cart = [];
    foreach ($_SESSION['cart'] as $productId => $quantity) {
        $product = product_getById($productId);
        if ($product) {
            $product['cart_quantity'] = $quantity;
            $product['subtotal'] = $product['price'] * $quantity;
            $cart[] = $product;
        }
    }
    return $cart;
}

/**
 * Thêm sản phẩm vào giỏ hàng
 */
function cart_add($productId, $quantity = 1)
{
    cart_init();
    $product = product_getById($productId);
    if (!$product) {
        return [
            'success' => false,
            'message' => 'Sản phẩm không tồn tại!'
        ];
    }

    if ($quantity < 1) {
        return [
            'success' => false,
            'message' => 'Số lượng không hợp lệ!'
        ];
    }

    if (isset($_SESSION['cart'][$productId])) {
        $_SESSION['cart'][$productId] += $quantity;
    } else {
        $_SESSION['cart'][$productId] = $quantity;
    }

    return [
        'success' => true,
        'message' => 'Đã thêm sản phẩm vào giỏ hàng!',
        'cart_count' => cart_getCount(),
        'total' => cart_getTotal()
    ];
}

/**
 * Cập nhật số lượng sản phẩm
 */
function cart_update($productId, $quantity)
{
    cart_init();
    if (!isset($_SESSION['cart'][$productId])) {
        return [
            'success' => false,
            'message' => 'Sản phẩm không có trong giỏ hàng!'
        ];
    }

    if ($quantity < 1) {
        return cart_remove($productId);
    }

    $_SESSION['cart'][$productId] = $quantity;

    return [
        'success' => true,
        'message' => 'Đã cập nhật số lượng!',
        'cart_count' => cart_getCount(),
        'total' => cart_getTotal()
    ];
}

/**
 * Xóa sản phẩm khỏi giỏ hàng
 */
function cart_remove($productId)
{
    cart_init();
    if (isset($_SESSION['cart'][$productId])) {
        unset($_SESSION['cart'][$productId]);
        return [
            'success' => true,
            'message' => 'Đã xóa sản phẩm khỏi giỏ hàng!',
            'cart_count' => cart_getCount(),
            'total' => cart_getTotal()
        ];
    }

    return [
        'success' => false,
        'message' => 'Sản phẩm không có trong giỏ hàng!'
    ];
}

/**
 * Xóa toàn bộ giỏ hàng
 */
function cart_clear()
{
    $_SESSION['cart'] = [];
    return [
        'success' => true,
        'message' => 'Đã xóa toàn bộ giỏ hàng!'
    ];
}

/**
 * Lấy tổng số lượng sản phẩm trong giỏ
 */
function cart_getCount()
{
    cart_init();
    return array_sum($_SESSION['cart']);
}

/**
 * Lấy số loại sản phẩm trong giỏ
 */
function cart_getItemCount()
{
    cart_init();
    return count($_SESSION['cart']);
}

/**
 * Lấy tổng tiền giỏ hàng
 */
function cart_getTotal()
{
    cart_init();
    $total = 0;
    foreach ($_SESSION['cart'] as $productId => $quantity) {
        $product = product_getById($productId);
        if ($product) {
            $total += $product['price'] * $quantity;
        }
    }
    return $total;
}

/**
 * Lấy tổng tiền đã format
 */
function cart_getFormattedTotal()
{
    return formatMoney(cart_getTotal());
}

/**
 * Kiểm tra giỏ hàng có trống không
 */
function cart_isEmpty()
{
    cart_init();
    return empty($_SESSION['cart']);
}

/**
 * Kiểm tra sản phẩm có trong giỏ hàng không
 */
function cart_hasProduct($productId)
{
    cart_init();
    return isset($_SESSION['cart'][$productId]);
}

/**
 * Lấy số lượng của một sản phẩm trong giỏ
 */
function cart_getQuantity($productId)
{
    cart_init();
    return isset($_SESSION['cart'][$productId]) ? $_SESSION['cart'][$productId] : 0;
}

/**
 * Áp dụng mã giảm giá (nếu có)
 */
function cart_applyCoupon($code)
{
    $discount = 0;

    // Ví dụ mã giảm giá cứng
    $coupons = [
        'GIAM10' => ['type' => 'percent', 'value' => 10],
        'GIAM50K' => ['type' => 'fixed', 'value' => 50000],
        'GIAM100K' => ['type' => 'fixed', 'value' => 100000],
        'SALE10' => ['type' => 'percent', 'value' => 10],
    ];

    $code = strtoupper($code);
    if (isset($coupons[$code])) {
        $coupon = $coupons[$code];
        $total = cart_getTotal();

        if ($coupon['type'] === 'percent') {
            $discount = $total * ($coupon['value'] / 100);
        } else {
            $discount = $coupon['value'];
        }

        $_SESSION['coupon'] = [
            'code' => $code,
            'discount' => $discount
        ];

        return [
            'success' => true,
            'message' => 'Đã áp dụng mã giảm giá!',
            'discount' => $discount
        ];
    }

    return [
        'success' => false,
        'message' => 'Mã giảm giá không hợp lệ!'
    ];
}

/**
 * Xóa mã giảm giá
 */
function cart_removeCoupon()
{
    if (isset($_SESSION['coupon'])) {
        unset($_SESSION['coupon']);
    }
    return [
        'success' => true,
        'message' => 'Đã xóa mã giảm giá!'
    ];
}

/**
 * Lấy thông tin mã giảm giá đang áp dụng
 */
function cart_getCoupon()
{
    return isset($_SESSION['coupon']) ? $_SESSION['coupon'] : null;
}

/**
 * Lấy tổng tiền sau giảm giá
 */
function cart_getFinalTotal()
{
    $total = cart_getTotal();
    $coupon = cart_getCoupon();

    if ($coupon) {
        $total -= $coupon['discount'];
    }

    return max(0, $total);
}

/**
 * Tính phí vận chuyển
 */
function cart_getShippingFee($province = '')
{
    $total = cart_getTotal();

    // Miễn phí ship cho đơn hàng trên 500k
    if ($total >= 500000) {
        return 0;
    }

    // Phí ship mặc định
    $fee = 30000;

    // Các tỉnh miền núi phí cao hơn
    $remoteProvinces = ['Hà Giang', 'Cao Bằng', 'Lào Cai', 'Lai Châu', 'Điện Biên', 'Sơn La'];
    if (in_array($province, $remoteProvinces)) {
        $fee = 50000;
    }

    return $fee;
}

/**
 * Lấy dữ liệu giỏ hàng để tạo đơn hàng
 */
function cart_getCartDataForOrder()
{
    cart_init();
    $items = [];
    foreach ($_SESSION['cart'] as $productId => $quantity) {
        $product = product_getById($productId);
        if ($product) {
            $items[] = [
                'product_id' => $productId,
                'product_name' => $product['name'],
                'product_image' => $product['image'] ?? '',
                'price' => $product['price'],
                'quantity' => $quantity,
                'subtotal' => $product['price'] * $quantity
            ];
        }
    }
    return $items;
}
