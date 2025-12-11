<?php
/**
 * Admin - Order Detail Page
 */

session_start();
require_once __DIR__ . '/../db/pdo.php';
require_once __DIR__ . '/../core/order_db.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: index.php');
    exit;
}

$orderId = $_GET['id'] ?? 0;
$order = order_getById($orderId);

if (!$order) {
    header('Location: orders.php');
    exit;
}

$orderItems = order_getItems($orderId);

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $newStatus = $_POST['status'] ?? '';
    $validStatuses = ['pending', 'confirmed', 'shipping', 'delivered', 'cancelled'];

    if (in_array($newStatus, $validStatuses)) {
        try {
            $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
            $stmt->execute([$newStatus, $orderId]);
            header("Location: order_detail.php?id=$orderId&success=1");
            exit;
        } catch (PDOException $e) {
            $updateError = $e->getMessage();
        }
    }
}

include 'includes/header.php';

$statusList = [
    'pending' => ['Chờ xác nhận', 'bg-yellow-50 text-yellow-700', 'fa-clock'],
    'confirmed' => ['Đã xác nhận', 'bg-blue-50 text-blue-700', 'fa-check'],
    'shipping' => ['Đang giao', 'bg-purple-50 text-purple-700', 'fa-truck'],
    'delivered' => ['Đã giao', 'bg-green-50 text-green-700', 'fa-check-circle'],
    'cancelled' => ['Đã hủy', 'bg-red-50 text-red-700', 'fa-times-circle']
];
$currentStatus = $order['status'] ?? 'pending';
$statusInfo = $statusList[$currentStatus] ?? ['Unknown', 'bg-slate-100 text-slate-500', 'fa-question'];
?>

<!-- Main Content Wrapper -->
<div class="flex-1 flex flex-col h-screen overflow-hidden relative">

    <!-- Top Bar -->
    <header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-6 z-20">
        <div class="flex items-center gap-4">
            <a href="orders.php" class="text-slate-500 hover:text-slate-700">
                <i class="fas fa-arrow-left mr-2"></i>Quay lại
            </a>
        </div>
        <div class="flex items-center gap-3 pl-4 border-l border-slate-200">
            <div
                class="h-10 w-10 rounded-full bg-brand-100 flex items-center justify-center text-brand-600 font-bold border border-brand-200">
                <?php echo substr($_SESSION['admin_username'] ?? 'A', 0, 1); ?>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1 overflow-y-auto bg-slate-50 p-6">

        <?php if (isset($_GET['success'])): ?>
            <div
                class="mb-6 px-4 py-3 rounded-lg flex items-center gap-3 bg-green-50 border border-green-200 text-green-700">
                <i class="fas fa-check-circle"></i>
                Trạng thái đơn hàng đã được cập nhật!
            </div>
        <?php endif; ?>

        <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-800">
                    <i class="fas fa-receipt mr-2 text-brand-600"></i>
                    Đơn hàng #<?php echo htmlspecialchars($order['order_code'] ?? $order['id']); ?>
                </h1>
                <p class="text-slate-500 text-sm">
                    Đặt ngày <?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?>
                </p>
            </div>
            <span class="text-sm font-bold px-4 py-2 rounded-full <?php echo $statusInfo[1]; ?>">
                <i class="fas <?php echo $statusInfo[2]; ?> mr-1"></i>
                <?php echo $statusInfo[0]; ?>
            </span>
        </div>

        <div class="grid lg:grid-cols-3 gap-6">
            <!-- Left Column -->
            <div class="lg:col-span-2 space-y-6">

                <!-- Order Items -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                    <div class="p-6 border-b border-slate-100">
                        <h2 class="text-lg font-bold text-slate-800">
                            <i class="fas fa-box mr-2 text-brand-500"></i>Sản phẩm
                        </h2>
                    </div>
                    <div class="p-6">
                        <div class="space-y-4">
                            <?php if (!empty($orderItems)):
                                foreach ($orderItems as $item): ?>
                                    <div class="flex items-center gap-4 p-4 bg-slate-50 rounded-xl">
                                        <div
                                            class="h-16 w-16 rounded-lg bg-white border border-slate-200 overflow-hidden flex-shrink-0">
                                            <img src="../<?php echo htmlspecialchars($item['product_image'] ?? 'assets/img/products/default.jpg'); ?>"
                                                class="h-full w-full object-cover">
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <h4 class="font-bold text-slate-800">
                                                <?php echo htmlspecialchars($item['product_name']); ?>
                                            </h4>
                                            <p class="text-sm text-slate-500">
                                                <?php echo number_format($item['price'], 0, ',', '.'); ?>đ ×
                                                <?php echo $item['quantity']; ?>
                                            </p>
                                        </div>
                                        <div class="text-right">
                                            <p class="font-bold text-brand-600">
                                                <?php echo number_format($item['subtotal'], 0, ',', '.'); ?>đ
                                            </p>
                                        </div>
                                    </div>
                                <?php endforeach; else: ?>
                                <p class="text-slate-500 text-center py-8">Không có sản phẩm</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                    <div class="p-6 border-b border-slate-100">
                        <h2 class="text-lg font-bold text-slate-800">
                            <i class="fas fa-calculator mr-2 text-brand-500"></i>Tổng kết
                        </h2>
                    </div>
                    <div class="p-6 space-y-3">
                        <div class="flex justify-between text-slate-600">
                            <span>Tạm tính</span>
                            <span><?php echo number_format($order['subtotal'] ?? 0, 0, ',', '.'); ?>đ</span>
                        </div>
                        <div class="flex justify-between text-slate-600">
                            <span>Phí vận chuyển</span>
                            <span><?php echo number_format($order['shipping_fee'] ?? 0, 0, ',', '.'); ?>đ</span>
                        </div>
                        <?php if (!empty($order['discount']) && $order['discount'] > 0): ?>
                            <div class="flex justify-between text-green-600">
                                <span>Giảm giá</span>
                                <span>-<?php echo number_format($order['discount'], 0, ',', '.'); ?>đ</span>
                            </div>
                        <?php endif; ?>
                        <hr class="border-slate-200">
                        <div class="flex justify-between text-xl font-bold text-slate-800">
                            <span>Tổng cộng</span>
                            <span
                                class="text-brand-600"><?php echo number_format($order['total'], 0, ',', '.'); ?>đ</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column -->
            <div class="space-y-6">

                <!-- Update Status -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                    <div class="p-6 border-b border-slate-100">
                        <h2 class="text-lg font-bold text-slate-800">
                            <i class="fas fa-edit mr-2 text-brand-500"></i>Cập nhật trạng thái
                        </h2>
                    </div>
                    <form method="POST" class="p-6">
                        <select name="status"
                            class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand-500 mb-4">
                            <?php foreach ($statusList as $key => $info): ?>
                                <option value="<?php echo $key; ?>" <?php echo $currentStatus == $key ? 'selected' : ''; ?>>
                                    <?php echo $info[0]; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" name="update_status"
                            class="w-full py-3 bg-brand-600 text-white font-bold rounded-xl hover:bg-brand-500 transition-colors">
                            <i class="fas fa-save mr-2"></i>Cập nhật
                        </button>
                    </form>
                </div>

                <!-- Customer Info -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                    <div class="p-6 border-b border-slate-100">
                        <h2 class="text-lg font-bold text-slate-800">
                            <i class="fas fa-user mr-2 text-brand-500"></i>Khách hàng
                        </h2>
                    </div>
                    <div class="p-6 space-y-4">
                        <div>
                            <p class="text-xs text-slate-500 mb-1">Họ tên</p>
                            <p class="font-medium text-slate-800">
                                <?php echo htmlspecialchars($order['customer_name'] ?? 'N/A'); ?>
                            </p>
                        </div>
                        <div>
                            <p class="text-xs text-slate-500 mb-1">Email</p>
                            <p class="font-medium text-slate-800">
                                <?php echo htmlspecialchars($order['customer_email'] ?? 'N/A'); ?>
                            </p>
                        </div>
                        <div>
                            <p class="text-xs text-slate-500 mb-1">Số điện thoại</p>
                            <p class="font-medium text-slate-800">
                                <?php echo htmlspecialchars($order['customer_phone'] ?? 'N/A'); ?>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Shipping Info -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                    <div class="p-6 border-b border-slate-100">
                        <h2 class="text-lg font-bold text-slate-800">
                            <i class="fas fa-truck mr-2 text-brand-500"></i>Giao hàng
                        </h2>
                    </div>
                    <div class="p-6 space-y-4">
                        <div>
                            <p class="text-xs text-slate-500 mb-1">Địa chỉ</p>
                            <p class="font-medium text-slate-800">
                                <?php echo htmlspecialchars($order['shipping_address'] ?? 'N/A'); ?>
                            </p>
                        </div>
                        <div>
                            <p class="text-xs text-slate-500 mb-1">Phương thức thanh toán</p>
                            <p class="font-medium text-slate-800">
                                <?php echo ($order['payment_method'] ?? 'cod') == 'cod' ? 'Thanh toán khi nhận hàng (COD)' : 'Chuyển khoản'; ?>
                            </p>
                        </div>
                        <?php if (!empty($order['note'])): ?>
                            <div>
                                <p class="text-xs text-slate-500 mb-1">Ghi chú</p>
                                <p class="font-medium text-slate-800"><?php echo htmlspecialchars($order['note']); ?></p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

            </div>
        </div>

    </main>
</div>

<?php include 'includes/footer.php'; ?>