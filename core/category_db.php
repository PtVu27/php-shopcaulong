<?php
/**
 * CategoryDB.php - Xử lý database liên quan đến danh mục sản phẩm
 * Converted from class to functions
 */

/**
 * Lấy tất cả danh mục
 * @param int $limit Giới hạn số lượng (0 = không giới hạn)
 * @return array
 */
function category_getAll($limit = 0)
{
    global $pdo;
    $sql = "SELECT c.*, COUNT(p.id) as product_count 
            FROM categories c 
            LEFT JOIN products p ON c.id = p.category_id 
            GROUP BY c.id 
            ORDER BY c.name ASC";

    if ($limit > 0) {
        $sql .= " LIMIT " . (int) $limit;
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll();
}

/**
 * Lấy danh mục theo ID
 * @param int $id
 * @return array|null
 */
function category_getById($id)
{
    global $pdo;
    $sql = "SELECT c.*, COUNT(p.id) as product_count 
            FROM categories c 
            LEFT JOIN products p ON c.id = p.category_id 
            WHERE c.id = :id 
            GROUP BY c.id 
            LIMIT 1";

    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $id]);
    return $stmt->fetch() ?: null;
}

/**
 * Lấy danh mục theo slug
 * @param string $slug
 * @return array|null
 */
function category_getBySlug($slug)
{
    global $pdo;
    $sql = "SELECT c.*, COUNT(p.id) as product_count 
            FROM categories c 
            LEFT JOIN products p ON c.id = p.category_id 
            WHERE c.slug = :slug 
            GROUP BY c.id 
            LIMIT 1";

    $stmt = $pdo->prepare($sql);
    $stmt->execute(['slug' => $slug]);
    return $stmt->fetch() ?: null;
}

/**
 * Lấy sản phẩm theo danh mục
 * @param int $categoryId
 * @param int $limit
 * @param int $offset
 * @return array
 */
function category_getProducts($categoryId, $limit = 0, $offset = 0)
{
    global $pdo;
    $sql = "SELECT p.*, c.name as category_name 
            FROM products p 
            LEFT JOIN categories c ON p.category_id = c.id 
            WHERE p.category_id = :category_id 
            ORDER BY p.id DESC";

    if ($limit > 0) {
        $sql .= " LIMIT " . (int) $offset . ", " . (int) $limit;
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute(['category_id' => $categoryId]);
    return $stmt->fetchAll();
}

/**
 * Đếm số sản phẩm trong danh mục
 * @param int $categoryId
 * @return int
 */
function category_countProducts($categoryId)
{
    global $pdo;
    $sql = "SELECT COUNT(*) as total FROM products WHERE category_id = :category_id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['category_id' => $categoryId]);
    $result = $stmt->fetch();
    return $result['total'] ?? 0;
}

/**
 * Thêm danh mục mới
 * @param string $name
 * @param string $description
 * @param string $image
 * @return array
 */
function category_create($name, $description = '', $image = '')
{
    global $pdo;
    if (empty($name)) {
        return [
            'success' => false,
            'message' => 'Tên danh mục không được để trống!'
        ];
    }

    try {
        // Tạo slug từ tên
        $slug = category_createSlug($name);

        $sql = "INSERT INTO categories (name, slug, description, image) 
                VALUES (:name, :slug, :description, :image)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'name' => $name,
            'slug' => $slug,
            'description' => $description,
            'image' => $image
        ]);

        return [
            'success' => true,
            'message' => 'Thêm danh mục thành công!',
            'id' => $pdo->lastInsertId()
        ];

    } catch (PDOException $e) {
        return [
            'success' => false,
            'message' => 'Lỗi: ' . $e->getMessage()
        ];
    }
}

/**
 * Cập nhật danh mục
 * @param int $id
 * @param string $name
 * @param string $description
 * @param string $image
 * @return array
 */
function category_update($id, $name, $description = '', $image = '')
{
    global $pdo;
    if (empty($name)) {
        return [
            'success' => false,
            'message' => 'Tên danh mục không được để trống!'
        ];
    }

    try {
        $slug = category_createSlug($name);

        $sql = "UPDATE categories SET name = :name, slug = :slug, 
                description = :description, image = :image 
                WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'id' => $id,
            'name' => $name,
            'slug' => $slug,
            'description' => $description,
            'image' => $image
        ]);

        return [
            'success' => true,
            'message' => 'Cập nhật danh mục thành công!'
        ];

    } catch (PDOException $e) {
        return [
            'success' => false,
            'message' => 'Lỗi: ' . $e->getMessage()
        ];
    }
}

/**
 * Xóa danh mục
 * @param int $id
 * @return array
 */
function category_delete($id)
{
    global $pdo;
    try {
        // Kiểm tra xem có sản phẩm trong danh mục không
        $productCount = category_countProducts($id);
        if ($productCount > 0) {
            return [
                'success' => false,
                'message' => 'Không thể xóa danh mục có sản phẩm! Vui lòng xóa hoặc di chuyển sản phẩm trước.'
            ];
        }

        $sql = "DELETE FROM categories WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['id' => $id]);

        return [
            'success' => true,
            'message' => 'Xóa danh mục thành công!'
        ];

    } catch (PDOException $e) {
        return [
            'success' => false,
            'message' => 'Lỗi: ' . $e->getMessage()
        ];
    }
}

/**
 * Tạo slug từ chuỗi
 * @param string $str
 * @return string
 */
function category_createSlug($str)
{
    // Chuyển sang chữ thường
    $str = mb_strtolower($str, 'UTF-8');

    // Chuyển đổi tiếng Việt
    $vietnamese = [
        'à',
        'á',
        'ạ',
        'ả',
        'ã',
        'â',
        'ầ',
        'ấ',
        'ậ',
        'ẩ',
        'ẫ',
        'ă',
        'ằ',
        'ắ',
        'ặ',
        'ẳ',
        'ẵ',
        'è',
        'é',
        'ẹ',
        'ẻ',
        'ẽ',
        'ê',
        'ề',
        'ế',
        'ệ',
        'ể',
        'ễ',
        'ì',
        'í',
        'ị',
        'ỉ',
        'ĩ',
        'ò',
        'ó',
        'ọ',
        'ỏ',
        'õ',
        'ô',
        'ồ',
        'ố',
        'ộ',
        'ổ',
        'ỗ',
        'ơ',
        'ờ',
        'ớ',
        'ợ',
        'ở',
        'ỡ',
        'ù',
        'ú',
        'ụ',
        'ủ',
        'ũ',
        'ư',
        'ừ',
        'ứ',
        'ự',
        'ử',
        'ữ',
        'ỳ',
        'ý',
        'ỵ',
        'ỷ',
        'ỹ',
        'đ'
    ];

    $replacements = [
        'a',
        'a',
        'a',
        'a',
        'a',
        'a',
        'a',
        'a',
        'a',
        'a',
        'a',
        'a',
        'a',
        'a',
        'a',
        'a',
        'a',
        'e',
        'e',
        'e',
        'e',
        'e',
        'e',
        'e',
        'e',
        'e',
        'e',
        'e',
        'i',
        'i',
        'i',
        'i',
        'i',
        'o',
        'o',
        'o',
        'o',
        'o',
        'o',
        'o',
        'o',
        'o',
        'o',
        'o',
        'o',
        'o',
        'o',
        'o',
        'o',
        'o',
        'u',
        'u',
        'u',
        'u',
        'u',
        'u',
        'u',
        'u',
        'u',
        'u',
        'u',
        'y',
        'y',
        'y',
        'y',
        'y',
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
 * Tìm kiếm danh mục
 * @param string $keyword
 * @return array
 */
function category_search($keyword)
{
    global $pdo;
    $sql = "SELECT c.*, COUNT(p.id) as product_count 
            FROM categories c 
            LEFT JOIN products p ON c.id = p.category_id 
            WHERE c.name LIKE :keyword 
            GROUP BY c.id 
            ORDER BY c.name ASC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute(['keyword' => '%' . $keyword . '%']);
    return $stmt->fetchAll();
}

/**
 * Lấy danh mục cho header (có giới hạn)
 * @param int $limit
 * @return array
 */
function category_getForHeader($limit = 5)
{
    return category_getAll($limit);
}

/**
 * Phân trang danh mục
 * @param int $page
 * @param int $perPage
 * @return array
 */
function category_paginate($page = 1, $perPage = 10)
{
    global $pdo;
    $page = max(1, (int) $page);
    $offset = ($page - 1) * $perPage;

    // Đếm tổng
    $sqlCount = "SELECT COUNT(*) as total FROM categories";
    $stmtCount = $pdo->prepare($sqlCount);
    $stmtCount->execute();
    $total = $stmtCount->fetch()['total'];
    $totalPages = ceil($total / $perPage);

    // Lấy dữ liệu
    $sql = "SELECT c.*, COUNT(p.id) as product_count 
            FROM categories c 
            LEFT JOIN products p ON c.id = p.category_id 
            GROUP BY c.id 
            ORDER BY c.name ASC 
            LIMIT {$offset}, {$perPage}";

    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    return [
        'data' => $stmt->fetchAll(),
        'total' => $total,
        'totalPages' => $totalPages,
        'currentPage' => $page,
        'perPage' => $perPage
    ];
}
