<?php
/**
 * Boot.php - File khởi động hệ thống
 * Load tất cả các thành phần cần thiết cho ứng dụng
 */

// Bắt đầu session nếu chưa có
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Định nghĩa các hằng số đường dẫn
define('ROOT_PATH', dirname(__DIR__));
define('CORE_PATH', ROOT_PATH . '/core');
define('DB_PATH', ROOT_PATH . '/db');
define('INC_PATH', ROOT_PATH . '/inc');
define('ASSETS_PATH', ROOT_PATH . '/assets');
define('VIEW_PATH', ROOT_PATH . '/view');

// Base URL cho website
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'];
$script_dir = dirname($_SERVER['SCRIPT_NAME']);
define('BASE_URL', $protocol . '://' . $host . $script_dir);

// Load file kết nối database
require_once DB_PATH . '/pdo.php';

// Load các file core (functions, no classes)
require_once CORE_PATH . '/functions.php';
require_once CORE_PATH . '/auth.php';
require_once CORE_PATH . '/category_db.php';
require_once CORE_PATH . '/product_db.php';
require_once CORE_PATH . '/cart_db.php';
require_once CORE_PATH . '/order_db.php';

// Khởi tạo giỏ hàng
cart_init();

/**
 * Hàm tiện ích để redirect
 */
function redirect($url)
{
    header("Location: " . $url);
    exit;
}

/**
 * Hàm escape output để tránh XSS
 */
function e($string)
{
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

/**
 * Hàm lấy giá trị từ GET request
 */
function get($key, $default = null)
{
    return isset($_GET[$key]) ? trim($_GET[$key]) : $default;
}

/**
 * Hàm lấy giá trị từ POST request
 */
function post($key, $default = null)
{
    return isset($_POST[$key]) ? trim($_POST[$key]) : $default;
}

/**
 * Hàm kiểm tra request method
 */
function isPost()
{
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

function isGet()
{
    return $_SERVER['REQUEST_METHOD'] === 'GET';
}

/**
 * Hàm hiển thị thông báo flash
 */
function setFlash($type, $message)
{
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message
    ];
}

function getFlash()
{
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}
