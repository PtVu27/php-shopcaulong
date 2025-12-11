<?php
/**
 * Admin Panel - Dashboard
 */

session_start();
require_once __DIR__ . '/../db/pdo.php';

// Check login
$isLoggedIn = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;

// Handle Login
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['admin_login'])) {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($email === 'admin@gmail.com' && $password === 'admin123') {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_email'] = $email;
        $_SESSION['admin_username'] = 'Admin';
        header('Location: index.php');
        exit;
    } else {
        $loginError = 'Invalid email or password!';
        include 'login.php';
        exit;
    }
}

// Handle Logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: index.php');
    exit;
}

// If not logged in, show login page
if (!$isLoggedIn) {
    include 'login.php';
    exit;
}

// Stats
$stats = [];
$stats['products'] = $pdo->query("SELECT COUNT(*) as total FROM products")->fetch()['total'] ?? 0;
$stats['categories'] = $pdo->query("SELECT COUNT(*) as total FROM categories")->fetch()['total'] ?? 0;
$stats['users'] = $pdo->query("SELECT COUNT(*) as total FROM users")->fetch()['total'] ?? 0;
try {
    $stats['orders'] = $pdo->query("SELECT COUNT(*) as total FROM orders")->fetch()['total'] ?? 0;
} catch (Exception $e) {
    $stats['orders'] = 0;
}

// Latest Products
$stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC LIMIT 5");
$latestProducts = $stmt->fetchAll();

// Include Header (Sidebar)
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
                <input type="text" placeholder="Search..."
                    class="bg-transparent border-none focus:outline-none text-sm text-slate-700 w-full">
            </div>
        </div>

        <div class="flex items-center gap-4">
            <button class="relative p-2 text-slate-400 hover:text-brand-600 transition-colors">
                <i class="fas fa-bell text-lg"></i>
                <span class="absolute top-1 right-1 h-2 w-2 bg-red-500 rounded-full border border-white"></span>
            </button>
            <div class="flex items-center gap-3 pl-4 border-l border-slate-200">
                <div class="text-right hidden sm:block">
                    <p class="text-sm font-bold text-slate-700">
                        <?php echo htmlspecialchars($_SESSION['admin_username'] ?? 'Admin'); ?>
                    </p>
                    <p class="text-xs text-slate-400">Super Admin</p>
                </div>
                <div
                    class="h-10 w-10 rounded-full bg-brand-100 flex items-center justify-center text-brand-600 font-bold border border-brand-200">
                    <?php echo substr($_SESSION['admin_username'] ?? 'A', 0, 1); ?>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1 overflow-y-auto bg-slate-50 p-6">

        <div class="mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-800">Dashboard</h1>
                <p class="text-slate-500 text-sm">Overview of your store's performance.</p>
            </div>
            <a href="../index.php" target="_blank"
                class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-slate-200 rounded-lg text-sm font-bold text-slate-600 hover:text-brand-600 hover:border-brand-200 transition-colors shadow-sm">
                <i class="fas fa-external-link-alt"></i> View Website
            </a>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Products -->
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between mb-4">
                    <div class="h-12 w-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl">
                        <i class="fas fa-box"></i>
                    </div>
                    <span class="text-xs font-bold text-green-500 bg-green-50 px-2 py-1 rounded-full">+12%</span>
                </div>
                <h3 class="text-3xl font-bold text-slate-800 mb-1"><?php echo number_format($stats['products']); ?></h3>
                <p class="text-slate-500 text-sm font-medium">Total Products</p>
            </div>

            <!-- Categories -->
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between mb-4">
                    <div
                        class="h-12 w-12 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-xl">
                        <i class="fas fa-tags"></i>
                    </div>
                </div>
                <h3 class="text-3xl font-bold text-slate-800 mb-1"><?php echo number_format($stats['categories']); ?>
                </h3>
                <p class="text-slate-500 text-sm font-medium">Categories</p>
            </div>

            <!-- Users -->
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between mb-4">
                    <div
                        class="h-12 w-12 rounded-xl bg-orange-50 text-orange-600 flex items-center justify-center text-xl">
                        <i class="fas fa-users"></i>
                    </div>
                    <span class="text-xs font-bold text-green-500 bg-green-50 px-2 py-1 rounded-full">+5%</span>
                </div>
                <h3 class="text-3xl font-bold text-slate-800 mb-1"><?php echo number_format($stats['users']); ?></h3>
                <p class="text-slate-500 text-sm font-medium">Registered Users</p>
            </div>

            <!-- Orders -->
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between mb-4">
                    <div
                        class="h-12 w-12 rounded-xl bg-brand-50 text-brand-600 flex items-center justify-center text-xl">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <span class="text-xs font-bold text-green-500 bg-green-50 px-2 py-1 rounded-full">New</span>
                </div>
                <h3 class="text-3xl font-bold text-slate-800 mb-1"><?php echo number_format($stats['orders']); ?></h3>
                <p class="text-slate-500 text-sm font-medium">Total Orders</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Recent Products -->
            <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                    <h2 class="text-lg font-bold text-slate-800">Recent Products</h2>
                    <a href="products.php" class="text-sm font-bold text-brand-600 hover:text-brand-500">View All</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="bg-slate-50 text-xs text-slate-500 uppercase tracking-wider">
                                <th class="p-4 font-semibold">Product</th>
                                <th class="p-4 font-semibold">Price</th>
                                <th class="p-4 font-semibold text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <?php foreach ($latestProducts as $product): ?>
                                <tr class="hover:bg-slate-50/50 transition-colors">
                                    <td class="p-4">
                                        <div class="flex items-center gap-3">
                                            <div
                                                class="h-10 w-10 rounded-lg bg-slate-100 border border-slate-200 overflow-hidden">
                                                <img src="../<?php echo htmlspecialchars($product['image'] ?? 'assets/img/products/default.jpg'); ?>"
                                                    class="h-full w-full object-cover">
                                            </div>
                                            <span
                                                class="font-medium text-slate-800"><?php echo htmlspecialchars($product['name']); ?></span>
                                        </div>
                                    </td>
                                    <td class="p-4 font-bold text-brand-600">$<?php echo $product['price']; ?></td>
                                    <td class="p-4 text-right">
                                        <a href="products.php?action=edit&id=<?php echo $product['id']; ?>"
                                            class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-slate-400 hover:text-brand-600 hover:bg-brand-50 transition-all">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100">
                <div class="p-6 border-b border-slate-100">
                    <h2 class="text-lg font-bold text-slate-800">Quick Actions</h2>
                </div>
                <div class="p-6 space-y-4">
                    <a href="products.php?action=add"
                        class="flex items-center gap-4 p-4 rounded-xl border border-dashed border-slate-300 hover:border-brand-500 hover:bg-brand-50 transition-all group">
                        <div
                            class="h-10 w-10 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center group-hover:bg-blue-600 group-hover:text-white transition-colors">
                            <i class="fas fa-plus"></i>
                        </div>
                        <span class="font-bold text-slate-700 group-hover:text-blue-700">Add New Product</span>
                    </a>
                    <a href="categories.php?action=add"
                        class="flex items-center gap-4 p-4 rounded-xl border border-dashed border-slate-300 hover:border-brand-500 hover:bg-brand-50 transition-all group">
                        <div
                            class="h-10 w-10 rounded-full bg-purple-100 text-purple-600 flex items-center justify-center group-hover:bg-purple-600 group-hover:text-white transition-colors">
                            <i class="fas fa-folder-plus"></i>
                        </div>
                        <span class="font-bold text-slate-700 group-hover:text-purple-700">Add Category</span>
                    </a>
                    <a href="users.php"
                        class="flex items-center gap-4 p-4 rounded-xl border border-dashed border-slate-300 hover:border-brand-500 hover:bg-brand-50 transition-all group">
                        <div
                            class="h-10 w-10 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center group-hover:bg-orange-600 group-hover:text-white transition-colors">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <span class="font-bold text-slate-700 group-hover:text-orange-700">Manage Users</span>
                    </a>
                </div>
            </div>
        </div>

    </main>
</div>

<?php include 'includes/footer.php'; ?>