<?php
/**
 * Admin - Orders Management
 */

session_start();
require_once __DIR__ . '/../db/pdo.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: index.php');
    exit;
}

$ordersExist = false;
$orders = [];

try {
    $stmt = $pdo->query("SELECT * FROM orders ORDER BY id DESC LIMIT 50");
    $orders = $stmt->fetchAll();
    $ordersExist = true;
} catch (PDOException $e) {
    $ordersExist = false;
}

include 'includes/header.php';
?>

<!-- Main Content Wrapper -->
<div class="flex-1 flex flex-col h-screen overflow-hidden relative">
    
    <!-- Top Bar -->
    <header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-6 z-20">
        <div class="flex items-center gap-4">
            <button class="md:hidden text-slate-500 hover:text-slate-700 toggle-sidebar">
                <i class="fas fa-bars text-xl"></i>
            </button>
            <div class="hidden md:flex items-center bg-slate-100 rounded-lg px-4 py-2 w-64">
                <i class="fas fa-search text-slate-400 mr-2"></i>
                <input type="text" placeholder="Search orders..." class="bg-transparent border-none focus:outline-none text-sm text-slate-700 w-full">
            </div>
        </div>
        <div class="flex items-center gap-3 pl-4 border-l border-slate-200">
            <div class="h-10 w-10 rounded-full bg-brand-100 flex items-center justify-center text-brand-600 font-bold border border-brand-200">
                <?php echo substr($_SESSION['admin_username'] ?? 'A', 0, 1); ?>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1 overflow-y-auto bg-slate-50 p-6">
        
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-slate-800"><i class="fas fa-shopping-cart mr-2 text-brand-600"></i>Orders</h1>
            <p class="text-slate-500 text-sm"><?php echo count($orders); ?> total orders</p>
        </div>
        
        <?php if (!$ordersExist): ?>
        <div class="mb-6 px-4 py-3 rounded-lg flex items-center gap-3 bg-yellow-50 border border-yellow-200 text-yellow-700">
            <i class="fas fa-exclamation-triangle"></i>
            Orders table does not exist. Please create it to manage orders.
        </div>
        
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="p-6 border-b border-slate-100">
                <h2 class="text-lg font-bold text-slate-800"><i class="fas fa-code mr-2"></i>Create Orders Table</h2>
            </div>
            <div class="p-6">
                <p class="text-slate-600 mb-4">Run this SQL in phpMyAdmin:</p>
                <pre class="bg-slate-900 text-slate-200 p-6 rounded-xl overflow-x-auto text-sm">
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    customer_name VARCHAR(255),
    customer_email VARCHAR(255),
    customer_phone VARCHAR(20),
    customer_address TEXT,
    total_amount DECIMAL(15,2),
    status ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
    payment_method VARCHAR(50),
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT,
    product_id INT,
    product_name VARCHAR(255),
    quantity INT,
    price DECIMAL(15,2),
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
);</pre>
            </div>
        </div>
        <?php else: ?>
        
        <!-- Stats Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-4 gap-4 mb-6">
            <?php
            $pending = array_filter($orders, fn($o) => ($o['status'] ?? '') === 'pending');
            $processing = array_filter($orders, fn($o) => ($o['status'] ?? '') === 'processing');
            $delivered = array_filter($orders, fn($o) => ($o['status'] ?? '') === 'delivered');
            $cancelled = array_filter($orders, fn($o) => ($o['status'] ?? '') === 'cancelled');
            ?>
            <div class="bg-white rounded-xl p-4 shadow-sm border border-slate-100 flex items-center gap-4">
                <div class="h-12 w-12 rounded-xl bg-yellow-50 text-yellow-600 flex items-center justify-center text-xl">
                    <i class="fas fa-clock"></i>
                </div>
                <div>
                    <p class="text-2xl font-bold text-slate-800"><?php echo count($pending); ?></p>
                    <p class="text-sm text-slate-500">Pending</p>
                </div>
            </div>
            <div class="bg-white rounded-xl p-4 shadow-sm border border-slate-100 flex items-center gap-4">
                <div class="h-12 w-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl">
                    <i class="fas fa-spinner"></i>
                </div>
                <div>
                    <p class="text-2xl font-bold text-slate-800"><?php echo count($processing); ?></p>
                    <p class="text-sm text-slate-500">Processing</p>
                </div>
            </div>
            <div class="bg-white rounded-xl p-4 shadow-sm border border-slate-100 flex items-center gap-4">
                <div class="h-12 w-12 rounded-xl bg-green-50 text-green-600 flex items-center justify-center text-xl">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div>
                    <p class="text-2xl font-bold text-slate-800"><?php echo count($delivered); ?></p>
                    <p class="text-sm text-slate-500">Delivered</p>
                </div>
            </div>
            <div class="bg-white rounded-xl p-4 shadow-sm border border-slate-100 flex items-center gap-4">
                <div class="h-12 w-12 rounded-xl bg-red-50 text-red-600 flex items-center justify-center text-xl">
                    <i class="fas fa-times-circle"></i>
                </div>
                <div>
                    <p class="text-2xl font-bold text-slate-800"><?php echo count($cancelled); ?></p>
                    <p class="text-sm text-slate-500">Cancelled</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-slate-50 text-xs text-slate-500 uppercase tracking-wider">
                            <th class="p-4 font-semibold">Order ID</th>
                            <th class="p-4 font-semibold">Customer</th>
                            <th class="p-4 font-semibold">Total</th>
                            <th class="p-4 font-semibold">Status</th>
                            <th class="p-4 font-semibold">Date</th>
                            <th class="p-4 font-semibold text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php foreach ($orders as $order): ?>
                        <?php
                        $statusStyles = [
                            'pending' => ['Pending', 'bg-yellow-50 text-yellow-700'],
                            'processing' => ['Processing', 'bg-blue-50 text-blue-700'],
                            'shipped' => ['Shipped', 'bg-purple-50 text-purple-700'],
                            'delivered' => ['Delivered', 'bg-green-50 text-green-700'],
                            'cancelled' => ['Cancelled', 'bg-red-50 text-red-700']
                        ];
                        $status = $order['status'] ?? 'pending';
                        $style = $statusStyles[$status] ?? ['Unknown', 'bg-slate-100 text-slate-500'];
                        ?>
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="p-4 font-bold text-slate-800">#<?php echo $order['id']; ?></td>
                            <td class="p-4">
                                <p class="font-medium text-slate-800"><?php echo htmlspecialchars($order['customer_name'] ?? $order['customer_email'] ?? 'N/A'); ?></p>
                                <p class="text-xs text-slate-400"><?php echo htmlspecialchars($order['customer_phone'] ?? ''); ?></p>
                            </td>
                            <td class="p-4 font-bold text-brand-600">$<?php echo number_format($order['total_amount'] ?? 0, 2); ?></td>
                            <td class="p-4">
                                <span class="text-xs font-bold px-2.5 py-1 rounded-full <?php echo $style[1]; ?>"><?php echo $style[0]; ?></span>
                            </td>
                            <td class="p-4 text-slate-500 text-sm"><?php echo date('M d, Y H:i', strtotime($order['created_at'])); ?></td>
                            <td class="p-4 text-right">
                                <a href="order_detail.php?id=<?php echo $order['id']; ?>" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-slate-400 hover:text-brand-600 hover:bg-brand-50 transition-all" title="View Details">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($orders)): ?>
                        <tr>
                            <td colspan="6" class="p-12 text-center">
                                <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-slate-100 text-slate-300 mb-4">
                                    <i class="fas fa-shopping-basket text-3xl"></i>
                                </div>
                                <p class="text-slate-500">No orders yet</p>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>

    </main>
</div>

<?php include 'includes/footer.php'; ?>
