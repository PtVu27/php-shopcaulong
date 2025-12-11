<?php
/**
 * Admin - Products Management
 */

session_start();
require_once __DIR__ . '/../db/pdo.php';

// Check login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: index.php');
    exit;
}

$message = '';
$messageType = '';
$action = $_GET['action'] ?? 'list';
$productId = $_GET['id'] ?? null;

// Get categories for dropdown
$stmtCat = $pdo->query("SELECT * FROM categories ORDER BY name");
$categories = $stmtCat->fetchAll();

// Process actions
switch ($action) {
    case 'add':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $price = floatval($_POST['price'] ?? 0);
            $description = trim($_POST['description'] ?? '');
            $category_id = intval($_POST['category_id'] ?? 0);
            $quantity = intval($_POST['quantity'] ?? 0);
            
            $image = 'assets/img/products/default.jpg';
            if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
                $uploadDir = __DIR__ . '/../assets/img/products/';
                if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
                $fileName = time() . '_' . basename($_FILES['image']['name']);
                $uploadPath = $uploadDir . $fileName;
                if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {
                    $image = 'assets/img/products/' . $fileName;
                }
            }
            
            if (empty($name)) {
                $message = 'Please enter product name!';
                $messageType = 'error';
            } else {
                try {
                    $sql = "INSERT INTO products (name, price, description, category_id, quantity, image) 
                            VALUES (:name, :price, :description, :category_id, :quantity, :image)";
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute([
                        'name' => $name, 'price' => $price, 'description' => $description,
                        'category_id' => $category_id ?: null, 'quantity' => $quantity, 'image' => $image
                    ]);
                    header('Location: products.php?msg=added');
                    exit;
                } catch (PDOException $e) {
                    $message = 'Error: ' . $e->getMessage();
                    $messageType = 'error';
                }
            }
        }
        break;
        
    case 'edit':
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$productId]);
        $product = $stmt->fetch();
        
        if (!$product) { header('Location: products.php'); exit; }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $price = floatval($_POST['price'] ?? 0);
            $description = trim($_POST['description'] ?? '');
            $category_id = intval($_POST['category_id'] ?? 0);
            $quantity = intval($_POST['quantity'] ?? 0);
            
            $image = $product['image'];
            if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
                $uploadDir = __DIR__ . '/../assets/img/products/';
                $fileName = time() . '_' . basename($_FILES['image']['name']);
                $uploadPath = $uploadDir . $fileName;
                if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {
                    $image = 'assets/img/products/' . $fileName;
                }
            }
            
            if (empty($name)) {
                $message = 'Please enter product name!';
                $messageType = 'error';
            } else {
                try {
                    $sql = "UPDATE products SET name = :name, price = :price, description = :description, 
                            category_id = :category_id, quantity = :quantity, image = :image WHERE id = :id";
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute([
                        'name' => $name, 'price' => $price, 'description' => $description,
                        'category_id' => $category_id ?: null, 'quantity' => $quantity, 'image' => $image, 'id' => $productId
                    ]);
                    $message = 'Product updated successfully!';
                    $messageType = 'success';
                    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
                    $stmt->execute([$productId]);
                    $product = $stmt->fetch();
                } catch (PDOException $e) {
                    $message = 'Error: ' . $e->getMessage();
                    $messageType = 'error';
                }
            }
        }
        break;
        
    case 'delete':
        if ($productId) {
            try {
                $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
                $stmt->execute([$productId]);
                header('Location: products.php?msg=deleted');
                exit;
            } catch (PDOException $e) {
                $message = 'Error: ' . $e->getMessage();
                $messageType = 'error';
            }
        }
        break;
}

// Pagination
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$limit = 10;
$offset = ($page - 1) * $limit;
$search = $_GET['search'] ?? '';
$searchCondition = $search ? "WHERE name LIKE :search OR description LIKE :search" : '';
$searchParams = $search ? ['search' => "%$search%"] : [];

$totalProducts = $pdo->prepare("SELECT COUNT(*) FROM products $searchCondition");
$totalProducts->execute($searchParams);
$totalProducts = $totalProducts->fetchColumn();
$totalPages = ceil($totalProducts / $limit);

$sql = "SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id $searchCondition ORDER BY p.id DESC LIMIT $limit OFFSET $offset";
$stmt = $pdo->prepare($sql);
$stmt->execute($searchParams);
$products = $stmt->fetchAll();

if (isset($_GET['msg'])) {
    $message = $_GET['msg'] === 'added' ? 'Product added successfully!' : ($_GET['msg'] === 'deleted' ? 'Product deleted!' : '');
    $messageType = 'success';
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
            <form action="" method="GET" class="hidden md:flex items-center bg-slate-100 rounded-lg px-4 py-2 w-64">
                <i class="fas fa-search text-slate-400 mr-2"></i>
                <input type="text" name="search" placeholder="Search products..." value="<?php echo htmlspecialchars($search); ?>" class="bg-transparent border-none focus:outline-none text-sm text-slate-700 w-full">
            </form>
        </div>
        <div class="flex items-center gap-3 pl-4 border-l border-slate-200">
            <div class="h-10 w-10 rounded-full bg-brand-100 flex items-center justify-center text-brand-600 font-bold border border-brand-200">
                <?php echo substr($_SESSION['admin_username'] ?? 'A', 0, 1); ?>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1 overflow-y-auto bg-slate-50 p-6">
        
        <?php if ($action === 'list'): ?>
        <!-- Products List -->
        <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-800"><i class="fas fa-box mr-2 text-brand-600"></i>Products</h1>
                <p class="text-slate-500 text-sm"><?php echo $totalProducts; ?> total products</p>
            </div>
            <a href="products.php?action=add" class="inline-flex items-center gap-2 px-4 py-2.5 bg-brand-600 text-white rounded-lg font-bold hover:bg-brand-500 transition-colors shadow-lg shadow-brand-500/20">
                <i class="fas fa-plus"></i> Add Product
            </a>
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
                            <th class="p-4 font-semibold">Image</th>
                            <th class="p-4 font-semibold">Product Name</th>
                            <th class="p-4 font-semibold">Category</th>
                            <th class="p-4 font-semibold">Price</th>
                            <th class="p-4 font-semibold">Qty</th>
                            <th class="p-4 font-semibold text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php foreach ($products as $prod): ?>
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="p-4 text-slate-500 font-mono text-sm">#<?php echo $prod['id']; ?></td>
                            <td class="p-4">
                                <div class="h-12 w-12 rounded-lg bg-slate-100 border border-slate-200 overflow-hidden">
                                    <img src="../<?php echo htmlspecialchars($prod['image'] ?? 'assets/img/products/default.jpg'); ?>" class="h-full w-full object-cover">
                                </div>
                            </td>
                            <td class="p-4 font-medium text-slate-800"><?php echo htmlspecialchars($prod['name']); ?></td>
                            <td class="p-4">
                                <?php if ($prod['category_name']): ?>
                                <span class="text-xs font-bold bg-brand-50 text-brand-700 px-2 py-1 rounded-full"><?php echo htmlspecialchars($prod['category_name']); ?></span>
                                <?php else: ?>
                                <span class="text-xs font-bold bg-slate-100 text-slate-500 px-2 py-1 rounded-full">Uncategorized</span>
                                <?php endif; ?>
                            </td>
                            <td class="p-4 font-bold text-brand-600">$<?php echo $prod['price']; ?></td>
                            <td class="p-4">
                                <?php if (($prod['quantity'] ?? 0) > 0): ?>
                                <span class="text-xs font-bold bg-green-50 text-green-700 px-2 py-1 rounded-full"><?php echo $prod['quantity']; ?></span>
                                <?php else: ?>
                                <span class="text-xs font-bold bg-red-50 text-red-600 px-2 py-1 rounded-full">Out</span>
                                <?php endif; ?>
                            </td>
                            <td class="p-4 text-right">
                                <a href="products.php?action=edit&id=<?php echo $prod['id']; ?>" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-slate-400 hover:text-blue-600 hover:bg-blue-50 transition-all" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="products.php?action=delete&id=<?php echo $prod['id']; ?>" onclick="return confirm('Delete this product?')" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 transition-all" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($products)): ?>
                        <tr>
                            <td colspan="7" class="p-12 text-center">
                                <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-slate-100 text-slate-300 mb-4">
                                    <i class="fas fa-box-open text-3xl"></i>
                                </div>
                                <p class="text-slate-500 mb-4">No products found</p>
                                <a href="products.php?action=add" class="text-brand-600 font-bold hover:text-brand-500">Add your first product</a>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <?php if ($totalPages > 1): ?>
        <div class="flex justify-center mt-6 gap-2">
            <?php if ($page > 1): ?>
            <a href="?page=<?php echo $page - 1; ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?>" class="w-10 h-10 rounded-lg border border-slate-200 flex items-center justify-center text-slate-500 hover:bg-brand-50 hover:text-brand-600 transition-all">
                <i class="fas fa-chevron-left"></i>
            </a>
            <?php endif; ?>
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <a href="?page=<?php echo $i; ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?>" class="w-10 h-10 rounded-lg flex items-center justify-center font-bold <?php echo $i === $page ? 'bg-brand-600 text-white shadow-lg shadow-brand-500/30' : 'border border-slate-200 text-slate-600 hover:bg-brand-50 hover:text-brand-600'; ?> transition-all">
                <?php echo $i; ?>
            </a>
            <?php endfor; ?>
            <?php if ($page < $totalPages): ?>
            <a href="?page=<?php echo $page + 1; ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?>" class="w-10 h-10 rounded-lg border border-slate-200 flex items-center justify-center text-slate-500 hover:bg-brand-50 hover:text-brand-600 transition-all">
                <i class="fas fa-chevron-right"></i>
            </a>
            <?php endif; ?>
        </div>
        <?php endif; ?>
        
        <?php elseif ($action === 'add' || $action === 'edit'): ?>
        <!-- Add/Edit Form -->
        <div class="mb-6">
            <a href="products.php" class="inline-flex items-center gap-2 text-sm text-slate-500 hover:text-brand-600 transition-colors mb-4">
                <i class="fas fa-arrow-left"></i> Back to list
            </a>
            <h1 class="text-2xl font-bold text-slate-800">
                <i class="fas <?php echo $action === 'add' ? 'fa-plus-circle' : 'fa-edit'; ?> mr-2 text-brand-600"></i>
                <?php echo $action === 'add' ? 'Add New Product' : 'Edit Product'; ?>
            </h1>
        </div>
        
        <?php if ($message): ?>
        <div class="mb-6 px-4 py-3 rounded-lg flex items-center gap-3 <?php echo $messageType === 'success' ? 'bg-green-50 border border-green-200 text-green-700' : 'bg-red-50 border border-red-200 text-red-700'; ?>">
            <i class="fas <?php echo $messageType === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'; ?>"></i>
            <?php echo $message; ?>
        </div>
        <?php endif; ?>
        
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-8">
            <form method="POST" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div class="lg:col-span-2 space-y-6">
                    <div>
                        <label for="name" class="block text-sm font-bold text-slate-700 mb-2">Product Name <span class="text-red-500">*</span></label>
                        <input type="text" id="name" name="name" required value="<?php echo htmlspecialchars($product['name'] ?? ''); ?>" 
                               class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition-all">
                    </div>
                    <div>
                        <label for="description" class="block text-sm font-bold text-slate-700 mb-2">Description</label>
                        <textarea id="description" name="description" rows="5" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition-all resize-none"><?php echo htmlspecialchars($product['description'] ?? ''); ?></textarea>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label for="price" class="block text-sm font-bold text-slate-700 mb-2">Price ($) <span class="text-red-500">*</span></label>
                            <input type="number" id="price" name="price" required min="0" value="<?php echo $product['price'] ?? 0; ?>" 
                                   class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition-all">
                        </div>
                        <div>
                            <label for="quantity" class="block text-sm font-bold text-slate-700 mb-2">Quantity</label>
                            <input type="number" id="quantity" name="quantity" min="0" value="<?php echo $product['quantity'] ?? 0; ?>" 
                                   class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition-all">
                        </div>
                        <div>
                            <label for="category_id" class="block text-sm font-bold text-slate-700 mb-2">Category</label>
                            <select id="category_id" name="category_id" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition-all">
                                <option value="">-- Select --</option>
                                <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo $cat['id']; ?>" <?php echo ($product['category_id'] ?? '') == $cat['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($cat['name']); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Product Image</label>
                    <div class="border-2 border-dashed border-slate-300 rounded-2xl p-6 text-center hover:border-brand-400 transition-colors">
                        <img id="imagePreview" src="<?php echo isset($product['image']) ? '../' . $product['image'] : ''; ?>" 
                             class="max-w-full max-h-48 mx-auto mb-4 rounded-lg <?php echo isset($product['image']) ? '' : 'hidden'; ?>">
                        <input type="file" id="image" name="image" accept="image/*" class="hidden" onchange="previewImage(this)">
                        <label for="image" class="inline-flex items-center gap-2 px-4 py-2 bg-slate-100 text-slate-700 rounded-lg font-bold hover:bg-slate-200 cursor-pointer transition-colors">
                            <i class="fas fa-upload"></i> Choose Image
                        </label>
                        <p class="mt-3 text-xs text-slate-400">JPG, PNG, GIF - Max 2MB</p>
                    </div>
                </div>
                
                <div class="lg:col-span-3 flex gap-4 pt-4 border-t border-slate-100">
                    <button type="submit" class="inline-flex items-center gap-2 px-6 py-3 bg-brand-600 text-white rounded-xl font-bold hover:bg-brand-500 transition-colors shadow-lg shadow-brand-500/20">
                        <i class="fas fa-save"></i> <?php echo $action === 'add' ? 'Add Product' : 'Update'; ?>
                    </button>
                    <a href="products.php" class="inline-flex items-center gap-2 px-6 py-3 bg-slate-100 text-slate-700 rounded-xl font-bold hover:bg-slate-200 transition-colors">
                        <i class="fas fa-times"></i> Cancel
                    </a>
                </div>
            </form>
        </div>
        <?php endif; ?>

    </main>
</div>

<script>
function previewImage(input) {
    const preview = document.getElementById('imagePreview');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.classList.remove('hidden');
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>

<?php include 'includes/footer.php'; ?>
