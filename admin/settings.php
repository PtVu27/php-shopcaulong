<?php
/**
 * Admin - Settings
 * Cài đặt hệ thống
 */

session_start();
require_once __DIR__ . '/../db/pdo.php';

// Kiểm tra đăng nhập
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: index.php');
    exit;
}

$message = '';
$messageType = '';

// Xử lý đổi mật khẩu admin
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $currentPassword = $_POST['current_password'] ?? '';
    $newPassword = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    
    // Kiểm tra mật khẩu hiện tại (admin123 là mặc định)
    if ($currentPassword !== 'admin123') {
        $message = 'Mật khẩu hiện tại không đúng!';
        $messageType = 'danger';
    } elseif (strlen($newPassword) < 6) {
        $message = 'Mật khẩu mới phải có ít nhất 6 ký tự!';
        $messageType = 'danger';
    } elseif ($newPassword !== $confirmPassword) {
        $message = 'Xác nhận mật khẩu không khớp!';
        $messageType = 'danger';
    } else {
        // Trong thực tế, bạn cần lưu mật khẩu mới vào database
        $message = 'Tính năng đổi mật khẩu cần được cấu hình với database!';
        $messageType = 'warning';
    }
}

include 'includes/header.php';
?>

<!-- Main Content -->
<div class="main-content">
    <!-- Top Bar -->
    <div class="top-bar">
        <div class="toggle-sidebar">
            <i class="fas fa-bars"></i>
        </div>
        <div class="search-box">
            <i class="fas fa-search"></i>
            <input type="text" placeholder="Tìm kiếm...">
        </div>
        <div class="top-bar-right">
            <div class="admin-profile">
                <img src="https://ui-avatars.com/api/?name=Admin&background=667eea&color=fff" alt="Admin">
                <span><?php echo htmlspecialchars($_SESSION['admin_username'] ?? 'Admin'); ?></span>
            </div>
        </div>
    </div>

    <!-- Content -->
    <div class="content-wrapper">
        <div class="page-header">
            <h1><i class="fas fa-cog"></i> Cài đặt hệ thống</h1>
            <p>Quản lý cấu hình website</p>
        </div>
        
        <?php if ($message): ?>
        <div class="alert alert-<?php echo $messageType; ?>">
            <i class="fas fa-<?php echo $messageType === 'success' ? 'check-circle' : ($messageType === 'danger' ? 'exclamation-circle' : 'exclamation-triangle'); ?>"></i>
            <?php echo $message; ?>
        </div>
        <?php endif; ?>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 25px;">
            <!-- Thông tin hệ thống -->
            <div class="dashboard-card">
                <div class="card-header">
                    <h2><i class="fas fa-info-circle"></i> Thông tin hệ thống</h2>
                </div>
                <div class="card-body">
                    <table style="width: 100%;">
                        <tr>
                            <td style="padding: 10px 0; color: #64748b;">PHP Version</td>
                            <td style="padding: 10px 0; text-align: right;"><strong><?php echo phpversion(); ?></strong></td>
                        </tr>
                        <tr>
                            <td style="padding: 10px 0; color: #64748b;">MySQL Version</td>
                            <td style="padding: 10px 0; text-align: right;"><strong><?php echo $pdo->getAttribute(PDO::ATTR_SERVER_VERSION); ?></strong></td>
                        </tr>
                        <tr>
                            <td style="padding: 10px 0; color: #64748b;">Server</td>
                            <td style="padding: 10px 0; text-align: right;"><strong><?php echo $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown'; ?></strong></td>
                        </tr>
                        <tr>
                            <td style="padding: 10px 0; color: #64748b;">Document Root</td>
                            <td style="padding: 10px 0; text-align: right;"><strong><?php echo $_SERVER['DOCUMENT_ROOT']; ?></strong></td>
                        </tr>
                    </table>
                </div>
            </div>
            
            <!-- Đổi mật khẩu -->
            <div class="dashboard-card">
                <div class="card-header">
                    <h2><i class="fas fa-key"></i> Đổi mật khẩu Admin</h2>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="form-group">
                            <label>Mật khẩu hiện tại</label>
                            <input type="password" name="current_password" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Mật khẩu mới</label>
                            <input type="password" name="new_password" class="form-control" required minlength="6">
                        </div>
                        <div class="form-group">
                            <label>Xác nhận mật khẩu mới</label>
                            <input type="password" name="confirm_password" class="form-control" required>
                        </div>
                        <button type="submit" name="change_password" class="btn btn-primary">
                            <i class="fas fa-save"></i> Đổi mật khẩu
                        </button>
                    </form>
                </div>
            </div>
            
            <!-- Database Info -->
            <div class="dashboard-card">
                <div class="card-header">
                    <h2><i class="fas fa-database"></i> Database</h2>
                </div>
                <div class="card-body">
                    <?php
                    // Đếm số bản ghi trong các bảng
                    $tables = ['products', 'categories', 'users'];
                    ?>
                    <table style="width: 100%;">
                        <?php foreach ($tables as $table): ?>
                        <?php
                        try {
                            $count = $pdo->query("SELECT COUNT(*) FROM $table")->fetchColumn();
                        } catch (Exception $e) {
                            $count = 'N/A';
                        }
                        ?>
                        <tr>
                            <td style="padding: 10px 0; color: #64748b; text-transform: capitalize;"><?php echo $table; ?></td>
                            <td style="padding: 10px 0; text-align: right;"><strong><?php echo $count; ?> records</strong></td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
            </div>
            
            <!-- Quick Links -->
            <div class="dashboard-card">
                <div class="card-header">
                    <h2><i class="fas fa-link"></i> Quick Links</h2>
                </div>
                <div class="card-body">
                    <div class="quick-actions">
                        <a href="../index.php" target="_blank" class="quick-action-btn">
                            <i class="fas fa-home"></i>
                            <span>Website</span>
                        </a>
                        <a href="http://localhost/phpmyadmin" target="_blank" class="quick-action-btn">
                            <i class="fas fa-database"></i>
                            <span>phpMyAdmin</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
