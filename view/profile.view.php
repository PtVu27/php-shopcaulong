<?php
// Logic đã được xử lý trong controller
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - S.Sport</title>
</head>

<body class="bg-gray-50 font-sans text-slate-800 antialiased selection:bg-brand-500 selection:text-white">

    <?php include_once INC_PATH . '/header.php'; ?>

    <!-- Page Header -->
    <section class="bg-gradient-to-r from-slate-900 to-slate-800 py-16 mt-20">
        <div class="container mx-auto px-4 text-center">
            <h1 class="text-3xl md:text-4xl font-extrabold text-white mb-2">My Account</h1>
            <p class="text-slate-300 flex items-center justify-center gap-2 text-sm">
                <a href="index.php" class="hover:text-white transition-colors">Home</a>
                <span>/</span>
                <span class="text-brand-400">Profile</span>
            </p>
        </div>
    </section>

    <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">

            <!-- Sidebar -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden sticky top-24">
                    <!-- User Info -->
                    <div class="p-6 bg-gradient-to-br from-brand-500 to-brand-600 text-white text-center">
                        <div
                            class="h-20 w-20 rounded-full bg-white/20 flex items-center justify-center text-3xl font-bold mx-auto mb-3">
                            <?php echo strtoupper(substr($currentUser['email'], 0, 1)); ?>
                        </div>
                        <h2 class="font-bold truncate"><?php echo htmlspecialchars($currentUser['email']); ?></h2>
                        <p class="text-brand-100 text-sm">Member</p>
                    </div>

                    <!-- Menu -->
                    <nav class="p-4 space-y-1">
                        <a href="?page=profile&tab=orders"
                            class="flex items-center gap-3 px-4 py-3 rounded-xl font-medium transition-all <?php echo $activeTab == 'orders' ? 'bg-brand-50 text-brand-600' : 'text-slate-600 hover:bg-slate-50'; ?>">
                            <i class="fa-solid fa-box w-5"></i> Đơn hàng của tôi
                        </a>
                        <a href="?page=profile&tab=tracking"
                            class="flex items-center gap-3 px-4 py-3 rounded-xl font-medium transition-all <?php echo $activeTab == 'tracking' ? 'bg-brand-50 text-brand-600' : 'text-slate-600 hover:bg-slate-50'; ?>">
                            <i class="fa-solid fa-truck w-5"></i> Theo dõi đơn hàng
                        </a>
                        <a href="?page=profile&tab=settings"
                            class="flex items-center gap-3 px-4 py-3 rounded-xl font-medium transition-all <?php echo $activeTab == 'settings' ? 'bg-brand-50 text-brand-600' : 'text-slate-600 hover:bg-slate-50'; ?>">
                            <i class="fa-solid fa-gear w-5"></i> Cài đặt tài khoản
                        </a>
                        <?php if (auth_isAdmin()): ?>
                            <a href="admin/index.php"
                                class="flex items-center gap-3 px-4 py-3 rounded-xl font-medium text-purple-600 hover:bg-purple-50 transition-all">
                                <i class="fa-solid fa-gauge-high w-5"></i> Admin Panel
                            </a>
                        <?php endif; ?>
                        <hr class="my-2 border-slate-100">
                        <a href="index.php?page=logout"
                            class="flex items-center gap-3 px-4 py-3 rounded-xl font-medium text-red-600 hover:bg-red-50 transition-all">
                            <i class="fa-solid fa-arrow-right-from-bracket w-5"></i> Đăng xuất
                        </a>
                    </nav>
                </div>
            </div>

            <!-- Main Content -->
            <div class="lg:col-span-3">

                <?php if ($activeTab == 'orders'): ?>
                    <!-- Orders Tab -->
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                        <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                            <h3 class="text-lg font-bold text-slate-800">
                                <i class="fa-solid fa-box text-brand-500 mr-2"></i>Đơn hàng của tôi
                            </h3>
                            <span class="text-sm text-slate-500"><?php echo count($userOrders); ?> đơn hàng</span>
                        </div>

                        <?php if (count($userOrders) > 0): ?>
                            <div class="divide-y divide-slate-100">
                                <?php foreach ($userOrders as $order): ?>
                                    <div class="p-6 hover:bg-slate-50 transition-colors">
                                        <div class="flex flex-wrap items-start justify-between gap-4 mb-4">
                                            <div>
                                                <a href="?page=profile&tab=tracking&order_id=<?php echo $order['id']; ?>"
                                                    class="text-sm font-mono font-bold text-brand-600 hover:underline">
                                                    #<?php echo htmlspecialchars($order['order_code']); ?>
                                                </a>
                                                <p class="text-xs text-slate-500 mt-1">
                                                    <i class="fa-regular fa-calendar mr-1"></i>
                                                    <?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?>
                                                </p>
                                            </div>
                                            <span class="px-3 py-1 rounded-full text-xs font-bold 
                                <?php
                                switch ($order['status']) {
                                    case 'pending':
                                        echo 'bg-yellow-100 text-yellow-700';
                                        break;
                                    case 'confirmed':
                                        echo 'bg-blue-100 text-blue-700';
                                        break;
                                    case 'shipping':
                                        echo 'bg-purple-100 text-purple-700';
                                        break;
                                    case 'delivered':
                                        echo 'bg-green-100 text-green-700';
                                        break;
                                    case 'cancelled':
                                        echo 'bg-red-100 text-red-700';
                                        break;
                                    default:
                                        echo 'bg-slate-100 text-slate-700';
                                }
                                ?>">
                                                <?php
                                                $statusNames = [
                                                    'pending' => 'Chờ xác nhận',
                                                    'confirmed' => 'Đã xác nhận',
                                                    'shipping' => 'Đang giao',
                                                    'delivered' => 'Đã giao',
                                                    'cancelled' => 'Đã hủy'
                                                ];
                                                echo $statusNames[$order['status']] ?? ucfirst($order['status']);
                                                ?>
                                            </span>
                                        </div>
                                        <div class="flex items-center justify-between">
                                            <div class="text-sm text-slate-600">
                                                <i class="fa-solid fa-location-dot mr-1"></i>
                                                <?php echo htmlspecialchars(substr($order['shipping_address'] ?? '', 0, 40)); ?>...
                                            </div>
                                            <div class="text-lg font-bold text-slate-800">
                                                <?php echo number_format($order['total'], 0, ',', '.'); ?>đ
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="p-12 text-center">
                                <div
                                    class="h-16 w-16 rounded-full bg-slate-100 flex items-center justify-center text-slate-400 mx-auto mb-4">
                                    <i class="fa-solid fa-shopping-bag text-2xl"></i>
                                </div>
                                <h4 class="text-lg font-bold text-slate-700 mb-2">Chưa có đơn hàng</h4>
                                <p class="text-slate-500 mb-6">Bắt đầu mua sắm để xem lịch sử đơn hàng</p>
                                <a href="index.php?page=products"
                                    class="inline-flex items-center gap-2 px-6 py-3 bg-brand-600 text-white font-bold rounded-xl hover:bg-brand-500 transition-colors">
                                    <i class="fa-solid fa-shopping-cart"></i> Mua sắm ngay
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>

                <?php elseif ($activeTab == 'tracking'): ?>
                    <!-- Order Tracking Tab -->
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                        <div class="p-6 border-b border-slate-100">
                            <h3 class="text-lg font-bold text-slate-800">
                                <i class="fa-solid fa-truck text-brand-500 mr-2"></i>Theo dõi đơn hàng
                            </h3>
                        </div>

                        <?php if ($orderDetail): ?>
                            <!-- Order Detail -->
                            <div class="p-6">
                                <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
                                    <div>
                                        <h4 class="text-xl font-bold text-slate-800">Đơn hàng
                                            #<?php echo htmlspecialchars($orderDetail['order_code']); ?></h4>
                                        <p class="text-sm text-slate-500">Đặt ngày
                                            <?php echo date('d/m/Y H:i', strtotime($orderDetail['created_at'])); ?>
                                        </p>
                                    </div>
                                    <a href="?page=profile&tab=orders" class="text-brand-600 hover:underline text-sm">
                                        <i class="fa-solid fa-arrow-left mr-1"></i> Quay lại
                                    </a>
                                </div>

                                <!-- Status Timeline -->
                                <div class="mb-8">
                                    <div class="flex items-center justify-between relative">
                                        <?php
                                        $statuses = ['pending', 'confirmed', 'shipping', 'delivered'];
                                        $currentIndex = array_search($orderDetail['status'], $statuses);
                                        if ($currentIndex === false)
                                            $currentIndex = -1;
                                        ?>
                                        <div class="absolute top-5 left-0 right-0 h-1 bg-slate-200 z-0"></div>
                                        <div class="absolute top-5 left-0 h-1 bg-brand-500 z-0"
                                            style="width: <?php echo max(0, ($currentIndex / 3) * 100); ?>%"></div>

                                        <?php foreach ($statuses as $index => $status): ?>
                                            <div class="relative z-10 flex flex-col items-center">
                                                <div
                                                    class="h-10 w-10 rounded-full flex items-center justify-center text-sm font-bold
                                    <?php echo $index <= $currentIndex ? 'bg-brand-500 text-white' : 'bg-slate-200 text-slate-500'; ?>">
                                                    <?php if ($index < $currentIndex): ?>
                                                        <i class="fa-solid fa-check"></i>
                                                    <?php else: ?>
                                                        <?php echo $index + 1; ?>
                                                    <?php endif; ?>
                                                </div>
                                                <span
                                                    class="text-xs mt-2 text-center <?php echo $index <= $currentIndex ? 'text-brand-600 font-bold' : 'text-slate-500'; ?>">
                                                    <?php
                                                    $names = ['Chờ xác nhận', 'Đã xác nhận', 'Đang giao', 'Đã giao'];
                                                    echo $names[$index];
                                                    ?>
                                                </span>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>

                                <!-- Order Info -->
                                <div class="grid md:grid-cols-2 gap-6 mb-6">
                                    <div class="bg-slate-50 rounded-xl p-4">
                                        <h5 class="font-bold text-slate-800 mb-2"><i
                                                class="fa-solid fa-location-dot mr-2"></i>Địa chỉ giao hàng</h5>
                                        <p class="text-sm text-slate-600">
                                            <?php echo htmlspecialchars($orderDetail['customer_name']); ?>
                                        </p>
                                        <p class="text-sm text-slate-600">
                                            <?php echo htmlspecialchars($orderDetail['customer_phone']); ?>
                                        </p>
                                        <p class="text-sm text-slate-600">
                                            <?php echo htmlspecialchars($orderDetail['shipping_address']); ?>
                                        </p>
                                    </div>
                                    <div class="bg-slate-50 rounded-xl p-4">
                                        <h5 class="font-bold text-slate-800 mb-2"><i
                                                class="fa-solid fa-credit-card mr-2"></i>Thanh toán</h5>
                                        <p class="text-sm text-slate-600">Phương thức:
                                            <?php echo $orderDetail['payment_method'] == 'cod' ? 'Thanh toán khi nhận hàng' : 'Chuyển khoản'; ?>
                                        </p>
                                        <p class="text-sm text-slate-600">Tổng tiền: <span
                                                class="font-bold text-brand-600"><?php echo number_format($orderDetail['total'], 0, ',', '.'); ?>đ</span>
                                        </p>
                                    </div>
                                </div>

                                <!-- Order Items -->
                                <h5 class="font-bold text-slate-800 mb-4"><i class="fa-solid fa-list mr-2"></i>Sản phẩm</h5>
                                <div class="space-y-3">
                                    <?php if (!empty($orderItems)):
                                        foreach ($orderItems as $item): ?>
                                            <div class="flex items-center gap-4 bg-slate-50 rounded-xl p-3">
                                                <div
                                                    class="h-16 w-16 rounded-lg bg-white border border-slate-200 overflow-hidden flex-shrink-0">
                                                    <img src="<?php echo htmlspecialchars($item['product_image'] ?? 'assets/img/products/default.jpg'); ?>"
                                                        class="h-full w-full object-cover">
                                                </div>
                                                <div class="flex-1 min-w-0">
                                                    <h6 class="font-bold text-slate-800 truncate">
                                                        <?php echo htmlspecialchars($item['product_name']); ?>
                                                    </h6>
                                                    <p class="text-sm text-slate-500">Số lượng: <?php echo $item['quantity']; ?></p>
                                                </div>
                                                <div class="text-right">
                                                    <p class="font-bold text-slate-800">
                                                        <?php echo number_format($item['subtotal'], 0, ',', '.'); ?>đ
                                                    </p>
                                                </div>
                                            </div>
                                        <?php endforeach; endif; ?>
                                </div>
                            </div>

                        <?php else: ?>
                            <!-- Search Order -->
                            <div class="p-6">
                                <p class="text-slate-600 mb-4">Nhập mã đơn hàng hoặc chọn từ danh sách đơn hàng</p>
                                <form action="" method="GET" class="flex gap-3 mb-6">
                                    <input type="hidden" name="page" value="profile">
                                    <input type="hidden" name="tab" value="tracking">
                                    <input type="text" name="order_code" placeholder="Nhập mã đơn hàng (VD: ORD...)"
                                        class="flex-1 px-4 py-3 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand-500">
                                    <button type="submit"
                                        class="px-6 py-3 bg-brand-600 text-white font-bold rounded-xl hover:bg-brand-500 transition-colors">
                                        <i class="fa-solid fa-search mr-2"></i>Tìm
                                    </button>
                                </form>

                                <?php if (count($userOrders) > 0): ?>
                                    <h5 class="font-bold text-slate-700 mb-3">Đơn hàng gần đây</h5>
                                    <div class="space-y-2">
                                        <?php foreach (array_slice($userOrders, 0, 5) as $order): ?>
                                            <a href="?page=profile&tab=tracking&order_id=<?php echo $order['id']; ?>"
                                                class="flex items-center justify-between p-4 bg-slate-50 rounded-xl hover:bg-slate-100 transition-colors">
                                                <div>
                                                    <span
                                                        class="font-mono font-bold text-brand-600">#<?php echo htmlspecialchars($order['order_code']); ?></span>
                                                    <span
                                                        class="text-sm text-slate-500 ml-2"><?php echo date('d/m/Y', strtotime($order['created_at'])); ?></span>
                                                </div>
                                                <i class="fa-solid fa-chevron-right text-slate-400"></i>
                                            </a>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>

                <?php elseif ($activeTab == 'settings'): ?>
                    <!-- Settings Tab -->
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                        <div class="p-6 border-b border-slate-100">
                            <h3 class="text-lg font-bold text-slate-800">
                                <i class="fa-solid fa-gear text-brand-500 mr-2"></i>Cài đặt tài khoản
                            </h3>
                        </div>

                        <form method="POST" class="p-6 space-y-6">
                            <?php if ($updateMessage): ?>
                                <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl">
                                    <i class="fa-solid fa-check-circle mr-2"></i><?php echo $updateMessage; ?>
                                </div>
                            <?php endif; ?>

                            <div class="grid md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-slate-700 mb-2">Họ và tên</label>
                                    <input type="text" name="name"
                                        value="<?php echo htmlspecialchars($currentUser['name'] ?? ''); ?>"
                                        class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-slate-700 mb-2">Số điện thoại</label>
                                    <input type="tel" name="phone"
                                        value="<?php echo htmlspecialchars($currentUser['phone'] ?? ''); ?>"
                                        class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand-500">
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">Email</label>
                                <input type="email" value="<?php echo htmlspecialchars($currentUser['email']); ?>" disabled
                                    class="w-full px-4 py-3 border border-slate-200 rounded-xl bg-slate-50 text-slate-500">
                                <p class="text-xs text-slate-500 mt-1">Email không thể thay đổi</p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">Địa chỉ mặc định</label>
                                <textarea name="address" rows="3"
                                    class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand-500"><?php echo htmlspecialchars($currentUser['address'] ?? ''); ?></textarea>
                            </div>

                            <hr class="border-slate-200">

                            <h4 class="font-bold text-slate-800">Đổi mật khẩu</h4>
                            <div class="grid md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-slate-700 mb-2">Mật khẩu hiện tại</label>
                                    <input type="password" name="current_password"
                                        class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-slate-700 mb-2">Mật khẩu mới</label>
                                    <input type="password" name="new_password"
                                        class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand-500">
                                </div>
                            </div>

                            <div class="flex justify-end">
                                <button type="submit" name="update_profile"
                                    class="px-8 py-3 bg-brand-600 text-white font-bold rounded-xl hover:bg-brand-500 transition-colors">
                                    <i class="fa-solid fa-save mr-2"></i>Lưu thay đổi
                                </button>
                            </div>
                        </form>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </div>

    <?php include_once INC_PATH . '/footer.php'; ?>
</body>

</html>