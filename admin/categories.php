<?php
/**
 * Admin - Categories Management
 */

session_start();
require_once __DIR__ . '/../db/pdo.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: index.php');
    exit;
}

$message = '';
$messageType = '';
$action = $_GET['action'] ?? 'list';
$categoryId = $_GET['id'] ?? null;

// Process actions
switch ($action) {
    case 'add':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $description = trim($_POST['description'] ?? '');
            
            $image = '';
            if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
                $uploadDir = __DIR__ . '/../assets/img/categories/';
                if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
                $fileName = time() . '_' . basename($_FILES['image']['name']);
                $uploadPath = $uploadDir . $fileName;
                if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {
                    $image = 'assets/img/categories/' . $fileName;
                }
            }
            
            if (empty($name)) {
                $message = 'Please enter category name!';
                $messageType = 'error';
            } else {
                try {
                    $sql = "INSERT INTO categories (name, description, image) VALUES (:name, :description, :image)";
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute(['name' => $name, 'description' => $description, 'image' => $image]);
                    header('Location: categories.php?msg=added');
                    exit;
                } catch (PDOException $e) {
                    $message = 'Error: ' . $e->getMessage();
                    $messageType = 'error';
                }
            }
        }
        break;
        
    case 'edit':
        $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
        $stmt->execute([$categoryId]);
        $category = $stmt->fetch();
        
        if (!$category) { header('Location: categories.php'); exit; }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $description = trim($_POST['description'] ?? '');
            
            $image = $category['image'];
            if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
                $uploadDir = __DIR__ . '/../assets/img/categories/';
                if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
                $fileName = time() . '_' . basename($_FILES['image']['name']);
                $uploadPath = $uploadDir . $fileName;
                if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {
                    $image = 'assets/img/categories/' . $fileName;
                }
            }
            
            if (empty($name)) {
                $message = 'Please enter category name!';
                $messageType = 'error';
            } else {
                try {
                    $sql = "UPDATE categories SET name = :name, description = :description, image = :image WHERE id = :id";
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute(['name' => $name, 'description' => $description, 'image' => $image, 'id' => $categoryId]);
                    $message = 'Category updated successfully!';
                    $messageType = 'success';
                    $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
                    $stmt->execute([$categoryId]);
                    $category = $stmt->fetch();
                } catch (PDOException $e) {
                    $message = 'Error: ' . $e->getMessage();
                    $messageType = 'error';
                }
            }
        }
        break;
        
    case 'delete':
        if ($categoryId) {
            try {
                $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
                $stmt->execute([$categoryId]);
                header('Location: categories.php?msg=deleted');
                exit;
            } catch (PDOException $e) {
                $message = 'Error: ' . $e->getMessage();
                $messageType = 'error';
            }
        }
        break;
}

// Get categories with product count
$sql = "SELECT c.*, COUNT(p.id) as product_count FROM categories c LEFT JOIN products p ON c.id = p.category_id GROUP BY c.id ORDER BY c.id DESC";
$stmt = $pdo->query($sql);
$categories = $stmt->fetchAll();

if (isset($_GET['msg'])) {
    $message = $_GET['msg'] === 'added' ? 'Category added successfully!' : ($_GET['msg'] === 'deleted' ? 'Category deleted!' : '');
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
            <div class="hidden md:flex items-center bg-slate-100 rounded-lg px-4 py-2 w-64">
                <i class="fas fa-search text-slate-400 mr-2"></i>
                <input type="text" placeholder="Search categories..." class="bg-transparent border-none focus:outline-none text-sm text-slate-700 w-full">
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
        
        <?php if ($action === 'list'): ?>
        <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-800"><i class="fas fa-tags mr-2 text-brand-600"></i>Categories</h1>
                <p class="text-slate-500 text-sm"><?php echo count($categories); ?> total categories</p>
            </div>
            <a href="categories.php?action=add" class="inline-flex items-center gap-2 px-4 py-2.5 bg-brand-600 text-white rounded-lg font-bold hover:bg-brand-500 transition-colors shadow-lg shadow-brand-500/20">
                <i class="fas fa-plus"></i> Add Category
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
                            <th class="p-4 font-semibold">Name</th>
                            <th class="p-4 font-semibold">Description</th>
                            <th class="p-4 font-semibold">Products</th>
                            <th class="p-4 font-semibold text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php foreach ($categories as $cat): ?>
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="p-4 text-slate-500 font-mono text-sm">#<?php echo $cat['id']; ?></td>
                            <td class="p-4">
                                <?php if ($cat['image']): ?>
                                <div class="h-12 w-12 rounded-lg bg-slate-100 border border-slate-200 overflow-hidden">
                                    <img src="../<?php echo htmlspecialchars($cat['image']); ?>" class="h-full w-full object-cover">
                                </div>
                                <?php else: ?>
                                <div class="h-12 w-12 rounded-lg bg-slate-100 border border-slate-200 flex items-center justify-center text-slate-400">
                                    <i class="fas fa-image"></i>
                                </div>
                                <?php endif; ?>
                            </td>
                            <td class="p-4 font-medium text-slate-800"><?php echo htmlspecialchars($cat['name']); ?></td>
                            <td class="p-4 text-slate-500 text-sm max-w-xs truncate"><?php echo htmlspecialchars($cat['description'] ?? ''); ?></td>
                            <td class="p-4">
                                <span class="text-xs font-bold bg-brand-50 text-brand-700 px-2.5 py-1 rounded-full"><?php echo $cat['product_count']; ?> items</span>
                            </td>
                            <td class="p-4 text-right">
                                <a href="categories.php?action=edit&id=<?php echo $cat['id']; ?>" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-slate-400 hover:text-blue-600 hover:bg-blue-50 transition-all" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="categories.php?action=delete&id=<?php echo $cat['id']; ?>" onclick="return confirm('Delete this category?')" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 transition-all" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($categories)): ?>
                        <tr>
                            <td colspan="6" class="p-12 text-center">
                                <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-slate-100 text-slate-300 mb-4">
                                    <i class="fas fa-folder-open text-3xl"></i>
                                </div>
                                <p class="text-slate-500 mb-4">No categories yet</p>
                                <a href="categories.php?action=add" class="text-brand-600 font-bold hover:text-brand-500">Add your first category</a>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <?php elseif ($action === 'add' || $action === 'edit'): ?>
        <div class="mb-6">
            <a href="categories.php" class="inline-flex items-center gap-2 text-sm text-slate-500 hover:text-brand-600 transition-colors mb-4">
                <i class="fas fa-arrow-left"></i> Back to list
            </a>
            <h1 class="text-2xl font-bold text-slate-800">
                <i class="fas <?php echo $action === 'add' ? 'fa-plus-circle' : 'fa-edit'; ?> mr-2 text-brand-600"></i>
                <?php echo $action === 'add' ? 'Add New Category' : 'Edit Category'; ?>
            </h1>
        </div>
        
        <?php if ($message): ?>
        <div class="mb-6 px-4 py-3 rounded-lg flex items-center gap-3 <?php echo $messageType === 'success' ? 'bg-green-50 border border-green-200 text-green-700' : 'bg-red-50 border border-red-200 text-red-700'; ?>">
            <i class="fas <?php echo $messageType === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'; ?>"></i>
            <?php echo $message; ?>
        </div>
        <?php endif; ?>
        
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-8 max-w-2xl">
            <form method="POST" enctype="multipart/form-data" class="space-y-6">
                <div>
                    <label for="name" class="block text-sm font-bold text-slate-700 mb-2">Category Name <span class="text-red-500">*</span></label>
                    <input type="text" id="name" name="name" required value="<?php echo htmlspecialchars($category['name'] ?? ''); ?>" 
                           class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition-all">
                </div>
                <div>
                    <label for="description" class="block text-sm font-bold text-slate-700 mb-2">Description</label>
                    <textarea id="description" name="description" rows="4" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition-all resize-none"><?php echo htmlspecialchars($category['description'] ?? ''); ?></textarea>
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Category Image</label>
                    <div class="border-2 border-dashed border-slate-300 rounded-2xl p-6 text-center hover:border-brand-400 transition-colors">
                        <img id="imagePreview" src="<?php echo isset($category['image']) && $category['image'] ? '../' . $category['image'] : ''; ?>" 
                             class="max-w-full max-h-32 mx-auto mb-4 rounded-lg <?php echo isset($category['image']) && $category['image'] ? '' : 'hidden'; ?>">
                        <input type="file" id="image" name="image" accept="image/*" class="hidden" onchange="previewImage(this)">
                        <label for="image" class="inline-flex items-center gap-2 px-4 py-2 bg-slate-100 text-slate-700 rounded-lg font-bold hover:bg-slate-200 cursor-pointer transition-colors">
                            <i class="fas fa-upload"></i> Choose Image
                        </label>
                    </div>
                </div>
                
                <div class="flex gap-4 pt-4 border-t border-slate-100">
                    <button type="submit" class="inline-flex items-center gap-2 px-6 py-3 bg-brand-600 text-white rounded-xl font-bold hover:bg-brand-500 transition-colors shadow-lg shadow-brand-500/20">
                        <i class="fas fa-save"></i> <?php echo $action === 'add' ? 'Add Category' : 'Update'; ?>
                    </button>
                    <a href="categories.php" class="inline-flex items-center gap-2 px-6 py-3 bg-slate-100 text-slate-700 rounded-xl font-bold hover:bg-slate-200 transition-colors">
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
