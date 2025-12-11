<?php
/**
 * Admin - Users Management
 */

session_start();
require_once __DIR__ . '/../db/pdo.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: index.php');
    exit;
}

$message = '';
$messageType = '';

// Handle delete
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    try {
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$_GET['id']]);
        $message = 'User deleted successfully!';
        $messageType = 'success';
    } catch (PDOException $e) {
        $message = 'Error: ' . $e->getMessage();
        $messageType = 'error';
    }
}

// Get users
$stmt = $pdo->query("SELECT * FROM users ORDER BY id DESC");
$users = $stmt->fetchAll();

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
                <input type="text" placeholder="Search users..." class="bg-transparent border-none focus:outline-none text-sm text-slate-700 w-full">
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
            <h1 class="text-2xl font-bold text-slate-800"><i class="fas fa-users mr-2 text-brand-600"></i>Users</h1>
            <p class="text-slate-500 text-sm"><?php echo count($users); ?> registered users</p>
        </div>
        
        <?php if ($message): ?>
        <div class="mb-6 px-4 py-3 rounded-lg flex items-center gap-3 <?php echo $messageType === 'success' ? 'bg-green-50 border border-green-200 text-green-700' : 'bg-red-50 border border-red-200 text-red-700'; ?>">
            <i class="fas <?php echo $messageType === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'; ?>"></i>
            <?php echo $message; ?>
        </div>
        <?php endif; ?>
        
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-slate-50 text-xs text-slate-500 uppercase tracking-wider">
                            <th class="p-4 font-semibold">ID</th>
                            <th class="p-4 font-semibold">User</th>
                            <th class="p-4 font-semibold">Email</th>
                            <th class="p-4 font-semibold">Joined</th>
                            <th class="p-4 font-semibold text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php foreach ($users as $user): ?>
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="p-4 text-slate-500 font-mono text-sm">#<?php echo $user['id']; ?></td>
                            <td class="p-4">
                                <div class="flex items-center gap-3">
                                    <div class="h-10 w-10 rounded-full bg-gradient-to-tr from-brand-400 to-blue-500 flex items-center justify-center text-white text-sm font-bold">
                                        <?php echo strtoupper(substr($user['email'], 0, 1)); ?>
                                    </div>
                                    <div>
                                        <p class="font-medium text-slate-800"><?php echo htmlspecialchars(explode('@', $user['email'])[0]); ?></p>
                                        <p class="text-xs text-slate-400">Customer</p>
                                    </div>
                                </div>
                            </td>
                            <td class="p-4 text-slate-600"><?php echo htmlspecialchars($user['email']); ?></td>
                            <td class="p-4 text-slate-500 text-sm">
                                <?php echo isset($user['created_at']) ? date('M d, Y', strtotime($user['created_at'])) : 'N/A'; ?>
                            </td>
                            <td class="p-4 text-right">
                                <a href="users.php?action=delete&id=<?php echo $user['id']; ?>" onclick="return confirm('Delete this user?')" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 transition-all" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($users)): ?>
                        <tr>
                            <td colspan="5" class="p-12 text-center">
                                <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-slate-100 text-slate-300 mb-4">
                                    <i class="fas fa-users-slash text-3xl"></i>
                                </div>
                                <p class="text-slate-500">No users yet</p>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </main>
</div>

<?php include 'includes/footer.php'; ?>
