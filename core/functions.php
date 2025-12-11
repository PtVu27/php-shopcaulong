<?php
/**
 * Functions.php - Các hàm tiện ích chung cho toàn bộ ứng dụng
 */

/**
 * Tạo slug từ chuỗi tiếng Việt
 * @param string $str
 * @return string
 */
function createSlug($str) {
    // Chuyển sang chữ thường
    $str = mb_strtolower($str, 'UTF-8');
    
    // Chuyển đổi tiếng Việt
    $vietnamese = [
        'à','á','ạ','ả','ã','â','ầ','ấ','ậ','ẩ','ẫ','ă','ằ','ắ','ặ','ẳ','ẵ',
        'è','é','ẹ','ẻ','ẽ','ê','ề','ế','ệ','ể','ễ',
        'ì','í','ị','ỉ','ĩ',
        'ò','ó','ọ','ỏ','õ','ô','ồ','ố','ộ','ổ','ỗ','ơ','ờ','ớ','ợ','ở','ỡ',
        'ù','ú','ụ','ủ','ũ','ư','ừ','ứ','ự','ử','ữ',
        'ỳ','ý','ỵ','ỷ','ỹ',
        'đ'
    ];
    
    $replacements = [
        'a','a','a','a','a','a','a','a','a','a','a','a','a','a','a','a','a',
        'e','e','e','e','e','e','e','e','e','e','e',
        'i','i','i','i','i',
        'o','o','o','o','o','o','o','o','o','o','o','o','o','o','o','o','o',
        'u','u','u','u','u','u','u','u','u','u','u',
        'y','y','y','y','y',
        'd'
    ];
    
    $str = str_replace($vietnamese, $replacements, $str);
    
    // Loại bỏ ký tự đặc biệt
    $str = preg_replace('/[^a-z0-9\s-]/', '', $str);
    
    // Thay thế khoảng trắng và dấu gạch ngang liên tiếp bằng một dấu gạch ngang
    $str = preg_replace('/[\s-]+/', '-', $str);
    
    // Loại bỏ dấu gạch ngang ở đầu và cuối
    $str = trim($str, '-');
    
    return $str;
}

/**
 * Format tiền tệ
 * @param float $amount
 * @param string $currency
 * @return string
 */
function formatMoney($amount, $currency = 'VND') {
    if ($currency === 'VND') {
        return number_format($amount, 0, ',', '.') . ' ₫';
    } else if ($currency === 'USD') {
        return '$' . number_format($amount, 2, '.', ',');
    }
    return number_format($amount, 2);
}

/**
 * Format ngày tháng
 * @param string $date
 * @param string $format
 * @return string
 */
function formatDate($date, $format = 'd/m/Y H:i') {
    if (empty($date)) return '';
    $dateTime = new DateTime($date);
    return $dateTime->format($format);
}

/**
 * Cắt ngắn chuỗi
 * @param string $str
 * @param int $length
 * @param string $suffix
 * @return string
 */
function truncate($str, $length = 100, $suffix = '...') {
    if (mb_strlen($str, 'UTF-8') <= $length) {
        return $str;
    }
    return mb_substr($str, 0, $length, 'UTF-8') . $suffix;
}

/**
 * Kiểm tra chuỗi có phải email hợp lệ không
 * @param string $email
 * @return bool
 */
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Kiểm tra chuỗi có phải số điện thoại VN hợp lệ không
 * @param string $phone
 * @return bool
 */
function isValidPhone($phone) {
    // Loại bỏ khoảng trắng và dấu gạch ngang
    $phone = preg_replace('/[\s-]/', '', $phone);
    // Kiểm tra format số điện thoại VN
    return preg_match('/^(0|\+84)(3|5|7|8|9)[0-9]{8}$/', $phone);
}

/**
 * Tạo mã ngẫu nhiên
 * @param int $length
 * @return string
 */
function generateCode($length = 8) {
    $characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $code = '';
    for ($i = 0; $i < $length; $i++) {
        $code .= $characters[random_int(0, strlen($characters) - 1)];
    }
    return $code;
}

/**
 * Tạo mã đơn hàng
 * @return string
 */
function generateOrderCode() {
    return 'ORD' . date('Ymd') . generateCode(6);
}

/**
 * Upload file
 * @param array $file - $_FILES['input_name']
 * @param string $uploadDir - Thư mục upload
 * @param array $allowedTypes - Các loại file được phép
 * @param int $maxSize - Kích thước tối đa (bytes)
 * @return array ['success' => bool, 'message' => string, 'filename' => string]
 */
function uploadFile($file, $uploadDir, $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'], $maxSize = 5242880) {
    // Kiểm tra lỗi upload
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errorMessages = [
            UPLOAD_ERR_INI_SIZE => 'File vượt quá kích thước cho phép trong php.ini',
            UPLOAD_ERR_FORM_SIZE => 'File vượt quá kích thước cho phép trong form',
            UPLOAD_ERR_PARTIAL => 'File chỉ được upload một phần',
            UPLOAD_ERR_NO_FILE => 'Không có file nào được upload',
            UPLOAD_ERR_NO_TMP_DIR => 'Thiếu thư mục tạm',
            UPLOAD_ERR_CANT_WRITE => 'Không thể ghi file lên đĩa',
            UPLOAD_ERR_EXTENSION => 'Upload bị dừng bởi extension'
        ];
        return [
            'success' => false,
            'message' => $errorMessages[$file['error']] ?? 'Lỗi không xác định',
            'filename' => ''
        ];
    }
    
    // Kiểm tra kích thước
    if ($file['size'] > $maxSize) {
        return [
            'success' => false,
            'message' => 'File vượt quá kích thước cho phép (' . ($maxSize / 1024 / 1024) . 'MB)',
            'filename' => ''
        ];
    }
    
    // Lấy phần mở rộng của file
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
    // Kiểm tra loại file
    if (!in_array($ext, $allowedTypes)) {
        return [
            'success' => false,
            'message' => 'Loại file không được phép. Chỉ chấp nhận: ' . implode(', ', $allowedTypes),
            'filename' => ''
        ];
    }
    
    // Tạo tên file mới
    $newFilename = uniqid() . '_' . time() . '.' . $ext;
    
    // Tạo thư mục nếu chưa tồn tại
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    // Upload file
    $destination = rtrim($uploadDir, '/') . '/' . $newFilename;
    if (move_uploaded_file($file['tmp_name'], $destination)) {
        return [
            'success' => true,
            'message' => 'Upload thành công',
            'filename' => $newFilename
        ];
    }
    
    return [
        'success' => false,
        'message' => 'Không thể di chuyển file upload',
        'filename' => ''
    ];
}

/**
 * Xóa file
 * @param string $filepath
 * @return bool
 */
function deleteFile($filepath) {
    if (file_exists($filepath)) {
        return unlink($filepath);
    }
    return false;
}

/**
 * Lấy địa chỉ IP của client
 * @return string
 */
function getClientIP() {
    $ipKeys = ['HTTP_CLIENT_IP', 'HTTP_X_FORWARDED_FOR', 'REMOTE_ADDR'];
    foreach ($ipKeys as $key) {
        if (!empty($_SERVER[$key])) {
            $ip = $_SERVER[$key];
            // Có thể có nhiều IP, lấy IP đầu tiên
            if (strpos($ip, ',') !== false) {
                $ip = explode(',', $ip)[0];
            }
            return trim($ip);
        }
    }
    return 'UNKNOWN';
}

/**
 * Kiểm tra request có phải AJAX không
 * @return bool
 */
function isAjax() {
    return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
           strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
}

/**
 * Trả về JSON response
 * @param array $data
 * @param int $statusCode
 */
function jsonResponse($data, $statusCode = 200) {
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

/**
 * Tính thời gian trước đó
 * @param string $datetime
 * @return string
 */
function timeAgo($datetime) {
    $time = strtotime($datetime);
    $diff = time() - $time;
    
    if ($diff < 60) {
        return 'Vừa xong';
    } elseif ($diff < 3600) {
        $minutes = floor($diff / 60);
        return $minutes . ' phút trước';
    } elseif ($diff < 86400) {
        $hours = floor($diff / 3600);
        return $hours . ' giờ trước';
    } elseif ($diff < 604800) {
        $days = floor($diff / 86400);
        return $days . ' ngày trước';
    } elseif ($diff < 2592000) {
        $weeks = floor($diff / 604800);
        return $weeks . ' tuần trước';
    } elseif ($diff < 31536000) {
        $months = floor($diff / 2592000);
        return $months . ' tháng trước';
    } else {
        $years = floor($diff / 31536000);
        return $years . ' năm trước';
    }
}

/**
 * Tạo phân trang HTML
 * @param int $currentPage
 * @param int $totalPages
 * @param string $baseUrl
 * @return string
 */
function pagination($currentPage, $totalPages, $baseUrl) {
    if ($totalPages <= 1) return '';
    
    $html = '<nav aria-label="Page navigation"><ul class="pagination justify-content-center">';
    
    // Nút Previous
    if ($currentPage > 1) {
        $html .= '<li class="page-item"><a class="page-link" href="' . $baseUrl . '&p=' . ($currentPage - 1) . '">&laquo;</a></li>';
    } else {
        $html .= '<li class="page-item disabled"><span class="page-link">&laquo;</span></li>';
    }
    
    // Các số trang
    $start = max(1, $currentPage - 2);
    $end = min($totalPages, $currentPage + 2);
    
    if ($start > 1) {
        $html .= '<li class="page-item"><a class="page-link" href="' . $baseUrl . '&p=1">1</a></li>';
        if ($start > 2) {
            $html .= '<li class="page-item disabled"><span class="page-link">...</span></li>';
        }
    }
    
    for ($i = $start; $i <= $end; $i++) {
        if ($i == $currentPage) {
            $html .= '<li class="page-item active"><span class="page-link">' . $i . '</span></li>';
        } else {
            $html .= '<li class="page-item"><a class="page-link" href="' . $baseUrl . '&p=' . $i . '">' . $i . '</a></li>';
        }
    }
    
    if ($end < $totalPages) {
        if ($end < $totalPages - 1) {
            $html .= '<li class="page-item disabled"><span class="page-link">...</span></li>';
        }
        $html .= '<li class="page-item"><a class="page-link" href="' . $baseUrl . '&p=' . $totalPages . '">' . $totalPages . '</a></li>';
    }
    
    // Nút Next
    if ($currentPage < $totalPages) {
        $html .= '<li class="page-item"><a class="page-link" href="' . $baseUrl . '&p=' . ($currentPage + 1) . '">&raquo;</a></li>';
    } else {
        $html .= '<li class="page-item disabled"><span class="page-link">&raquo;</span></li>';
    }
    
    $html .= '</ul></nav>';
    
    return $html;
}

/**
 * Sanitize input
 * @param mixed $input
 * @return mixed
 */
function sanitize($input) {
    if (is_array($input)) {
        return array_map('sanitize', $input);
    }
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

/**
 * Debug - in ra dữ liệu và dừng
 * @param mixed $data
 */
function dd($data) {
    echo '<pre>';
    var_dump($data);
    echo '</pre>';
    die();
}

/**
 * Debug - in ra dữ liệu không dừng
 * @param mixed $data
 */
function dump($data) {
    echo '<pre>';
    var_dump($data);
    echo '</pre>';
}
