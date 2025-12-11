<?php
require_once 'config.php';
global $pdo;
try {
    $dsn = sprintf( "mysql:host=%s;dbname=%s;charset=%s", DB_HOST, DB_NAME, DB_CHARSET);

    $options = [
        // Chế độ báo lỗi: ném ra ngoại lệ
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        // Chế độ tìm nạp mặc định: mảng kết hợp (FETCH_ASSOC)
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        // Tắt chế độ giả lập Prepared Statements
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    // 3. Tạo kết nối PDO sử dụng HẰNG SỐ
    // Lưu ý: Chúng ta dùng DB_USER và DB_PASS thay cho $username và $password
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    
} catch (\PDOException $e) {
    die("Lỗi kết nối PDO: " . $e->getMessage());
}