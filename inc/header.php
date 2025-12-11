<?php
// Kết nối database nếu chưa có
if (!isset($pdo)) {
    require_once __DIR__ . '/../db/pdo.php';
}

// Load các file core nếu chưa có (trường hợp gọi trực tiếp không qua index.php)
if (!function_exists('auth_isLoggedIn')) {
    require_once __DIR__ . '/../core/auth.php';
}
if (!function_exists('category_getForHeader')) {
    require_once __DIR__ . '/../core/category_db.php';
}
if (!function_exists('product_getById')) {
    require_once __DIR__ . '/../core/product_db.php';
}

// Lấy 5 categories cho dropdown kèm số lượng sản phẩm
$header_categories = category_getForHeader(5);

// Lấy 5 products mới nhất cho dropdown Shop
$sql_products = "SELECT p.*, c.name as category_name 
                 FROM products p 
                 LEFT JOIN categories c ON p.category_id = c.id 
                 ORDER BY p.id DESC 
                 LIMIT 5";
$stmt_prod = $pdo->prepare($sql_products);
$stmt_prod->execute();
$header_products = $stmt_prod->fetchAll();

// Lấy thông báo flash nếu có
$flash = isset($_SESSION['flash']) ? $_SESSION['flash'] : null;
if ($flash) {
    unset($_SESSION['flash']);
}
?>

<!-- Global Dependencies (Tailwind, Fonts) included here for simplicity across legacy pages -->
<!-- Google Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Syncopate:wght@400;700&display=swap" rel="stylesheet">

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />

<!-- Tailwind CSS -->
<script src="https://cdn.tailwindcss.com"></script>
<script>
    tailwind.config = {
        darkMode: 'class',
        theme: {
            extend: {
                fontFamily: {
                    sans: ['Outfit', 'sans-serif'],
                    display: ['Syncopate', 'sans-serif'],
                },
                colors: {
                    brand: {
                        50: '#f0fdfa',
                        100: '#ccfbf1',
                        200: '#99f6e4',
                        300: '#5eead4',
                        400: '#2dd4bf',
                        500: '#14b8a6', // Primary Teal
                        600: '#0d9488',
                        700: '#0f766e',
                        800: '#115e59',
                        900: '#134e4a',
                        950: '#042f2e',
                    },
                    accent: {
                        300: '#fdba74', // Orange/Gold for contrast
                        400: '#fb923c',
                        500: '#f97316',
                    },
                    dark: {
                        950: '#020617', // Rich deep blue/black
                        900: '#0f172a',
                        800: '#1e293b',
                        700: '#334155',
                    }
                },
                backgroundImage: {
                    'gradient-radial': 'radial-gradient(var(--tw-gradient-stops))',
                    'hero-pattern': "url('./assets/img/pattern.svg')",
                },
                animation: {
                    'float': 'float 6s ease-in-out infinite',
                    'slideInRight': 'slideInRight 0.5s ease-out',
                    'fadeInUp': 'fadeInUp 0.8s ease-out',
                    'pulse-slow': 'pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                },
                keyframes: {
                    float: {
                        '0%, 100%': { transform: 'translateY(0)' },
                        '50%': { transform: 'translateY(-20px)' },
                    },
                    slideInRight: {
                        '0%': { transform: 'translateX(100%)', opacity: '0' },
                        '100%': { transform: 'translateX(0)', opacity: '1' },
                    },
                    fadeInUp: {
                        '0%': { transform: 'translateY(20px)', opacity: '0' },
                        '100%': { transform: 'translateY(0)', opacity: '1' },
                    }
                }
            }
        }
    }
</script>

<style>
    /* Custom Scrollbar */
    ::-webkit-scrollbar {
        width: 8px;
    }

    ::-webkit-scrollbar-track {
        background: #020617;
    }

    ::-webkit-scrollbar-thumb {
        background: #334155;
        border-radius: 4px;
    }

    ::-webkit-scrollbar-thumb:hover {
        background: #14b8a6;
    }

    .glass-nav {
        background: rgba(2, 6, 23, 0.8);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
    }

    .glass-card {
        background: rgba(30, 41, 59, 0.4);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(148, 163, 184, 0.1);
    }

    .dropdown-menu {
        opacity: 0;
        visibility: hidden;
        transform: translateY(10px) scale(0.95);
        transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .group:hover .dropdown-menu {
        opacity: 1;
        visibility: visible;
        transform: translateY(0) scale(1);
    }

    /* Text Stroke for Headers */
    .text-stroke {
        -webkit-text-stroke: 1px rgba(255, 255, 255, 0.1);
        color: transparent;
    }
</style>

<!-- Header -->
<header id="header" class="fixed w-full top-0 z-50 transition-all duration-300 glass-nav border-b border-white/5">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20">
            <!-- Logo -->
            <div class="flex-shrink-0 group">
                <a href="index.php" class="flex items-center gap-2">
                    <!-- Rotating Logo Placeholder -->
                    <div
                        class="relative h-10 w-10 flex items-center justify-center bg-gradient-to-tr from-brand-400 to-brand-600 rounded-lg shadow-lg group-hover:rotate-12 transition-transform duration-300">
                        <span class="text-white font-display font-bold text-xl">S</span>
                    </div>
                    <span
                        class="text-2xl font-display font-bold text-white tracking-widest group-hover:text-brand-400 transition-colors">SPORT</span>
                </a>
            </div>

            <!-- Main Navigation (Desktop) -->
            <nav class="hidden md:flex items-center gap-10">
                <a href="index.php"
                    class="relative text-sm font-medium text-slate-300 hover:text-brand-400 transition-colors py-2 group/link">
                    Home
                    <span
                        class="absolute bottom-0 left-0 w-0 h-0.5 bg-brand-400 transition-all duration-300 group-hover/link:w-full"></span>
                </a>

                <!-- Shop Dropdown -->
                <div class="relative group h-20 flex items-center">
                    <a href="index.php?page=products"
                        class="flex items-center gap-1 text-sm font-medium text-slate-300 hover:text-brand-400 transition-colors">
                        Shop <i
                            class="fa-solid fa-chevron-down text-[10px] opacity-70 ml-1 group-hover:rotate-180 transition-transform"></i>
                    </a>
                    <div
                        class="dropdown-menu absolute left-1/2 -translate-x-1/2 top-[85%] w-96 glass-card rounded-2xl shadow-2xl overflow-hidden ring-1 ring-white/10 p-4">
                        <div class="grid gap-2">
                            <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2 px-2">New
                                Arrivals</div>
                            <?php foreach ($header_products as $prod) { ?>
                                <a href="index.php?page=product&id=<?php echo $prod['id']; ?>"
                                    class="flex items-center gap-4 p-2 rounded-xl hover:bg-white/5 transition-all group/item">
                                    <div
                                        class="h-12 w-12 rounded-lg bg-slate-800 overflow-hidden relative border border-white/5">
                                        <img src="<?php echo $prod['image']; ?>"
                                            alt="<?php echo htmlspecialchars($prod['name']); ?>"
                                            class="absolute inset-0 h-full w-full object-cover group-hover/item:scale-110 transition-transform duration-500">
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p
                                            class="text-sm font-medium text-slate-200 truncate group-hover/item:text-brand-300 transition-colors">
                                            <?php echo htmlspecialchars($prod['name']); ?>
                                        </p>
                                        <p class="text-xs text-brand-500 font-bold">$<?php echo $prod['price']; ?></p>
                                    </div>
                                </a>
                            <?php } ?>
                            <a href="index.php?page=products"
                                class="mt-2 block w-full text-center py-2 text-xs font-bold text-brand-400 hover:text-brand-300 hover:bg-white/5 rounded-lg transition-colors uppercase tracking-wide">
                                All Products <i class="fa-solid fa-arrow-right-long ml-1"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Categories Dropdown -->
                <div class="relative group h-20 flex items-center">
                    <a href="index.php?page=categories"
                        class="flex items-center gap-1 text-sm font-medium text-slate-300 hover:text-brand-400 transition-colors">
                        Collections <i
                            class="fa-solid fa-chevron-down text-[10px] opacity-70 ml-1 group-hover:rotate-180 transition-transform"></i>
                    </a>
                    <div
                        class="dropdown-menu absolute left-1/2 -translate-x-1/2 top-[85%] w-72 glass-card rounded-2xl shadow-2xl overflow-hidden ring-1 ring-white/10 p-2">
                        <?php foreach ($header_categories as $cat) { ?>
                            <a href="index.php?page=category&id=<?php echo $cat['id']; ?>"
                                class="flex items-center justify-between p-3 rounded-xl hover:bg-white/5 transition-colors group/cat">
                                <span
                                    class="text-sm text-slate-300 group-hover/cat:text-white transition-colors"><?php echo htmlspecialchars($cat['name']); ?></span>
                                <span
                                    class="text-[10px] font-bold py-0.5 px-2 bg-white/5 text-slate-400 rounded-full group-hover/cat:bg-brand-500/20 group-hover/cat:text-brand-300 transition-colors"><?php echo $cat['product_count']; ?></span>
                            </a>
                        <?php } ?>
                    </div>
                </div>

                <a href="index.php?page=about"
                    class="relative text-sm font-medium text-slate-300 hover:text-brand-400 transition-colors py-2 group/link">
                    About
                    <span
                        class="absolute bottom-0 left-0 w-0 h-0.5 bg-brand-400 transition-all duration-300 group-hover/link:w-full"></span>
                </a>
                <a href="index.php?page=contact"
                    class="relative text-sm font-medium text-slate-300 hover:text-brand-400 transition-colors py-2 group/link">
                    Contact
                    <span
                        class="absolute bottom-0 left-0 w-0 h-0.5 bg-brand-400 transition-all duration-300 group-hover/link:w-full"></span>
                </a>
            </nav>

            <!-- Right Actions -->
            <div class="flex items-center gap-5">
                <!-- Search Trigger -->
                <div class="relative">
                    <form action="index.php" method="GET" class="relative group">
                        <input type="hidden" name="page" value="search">
                        <input type="text" name="q" id="search-input"
                            class="bg-slate-800/50 border border-slate-700/50 text-slate-200 text-sm rounded-full focus:ring-2 focus:ring-brand-500/50 focus:border-brand-500/50 block w-10 focus:w-64 pl-10 p-2.5 transition-all duration-500 placeholder-transparent focus:placeholder-slate-500 cursor-pointer focus:cursor-text"
                            autocomplete="off">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none">
                            <i
                                class="fa-solid fa-search text-slate-400 group-hover:text-brand-400 transition-colors"></i>
                        </div>
                        <!-- Live Search Results -->
                        <div id="search-results"
                            class="hidden absolute right-0 mt-4 w-80 glass-card rounded-2xl shadow-xl overflow-hidden z-50 p-2">
                        </div>
                    </form>
                </div>

                <!-- Cart -->
                <a href="index.php?page=cart"
                    class="relative text-slate-300 hover:text-brand-400 transition-colors p-2 hover:bg-white/5 rounded-full">
                    <i class="fa-solid fa-bag-shopping text-xl"></i>
                    <!-- Add badge logic here if needed -->
                    <span class="absolute top-1 right-0 h-2 w-2 rounded-full bg-brand-500 animate-pulse"></span>
                </a>

                <!-- User Auth -->
                <?php if (auth_isLoggedIn()): ?>
                    <?php $currentUser = auth_getCurrentUser(); ?>
                    <div class="relative group">
                        <button
                            class="flex items-center gap-2 outline-none group-hover:ring-2 ring-brand-500/50 rounded-full transition-all">
                            <div
                                class="h-9 w-9 rounded-full bg-gradient-to-tr from-brand-400 to-brand-600 flex items-center justify-center text-white text-sm font-bold shadow-lg shadow-brand-500/20">
                                <?php echo strtoupper(substr($currentUser['email'], 0, 1)); ?>
                            </div>
                        </button>
                        <div
                            class="dropdown-menu absolute right-0 top-full mt-4 w-56 glass-card rounded-2xl shadow-xl py-2">
                            <div class="px-4 py-3 border-b border-white/5">
                                <p class="text-xs text-slate-400">Signed in as</p>
                                <p class="text-sm font-semibold text-white truncate">
                                    <?php echo htmlspecialchars($currentUser['email']); ?>
                                </p>
                            </div>
                            <?php if (auth_isAdmin()): ?>
                                <a href="admin/index.php"
                                    class="flex items-center gap-2 px-4 py-2.5 text-sm text-slate-300 hover:bg-brand-500/10 hover:text-brand-400 transition-colors">
                                    <i class="fa-solid fa-gauge-high w-4"></i> Dashboard
                                </a>
                            <?php endif; ?>
                            <a href="index.php?page=profile"
                                class="flex items-center gap-2 px-4 py-2.5 text-sm text-slate-300 hover:bg-brand-500/10 hover:text-brand-400 transition-colors">
                                <i class="fa-regular fa-user w-4"></i> Profile
                            </a>
                            <div class="border-t border-white/5 my-1"></div>
                            <a href="index.php?page=logout"
                                class="flex items-center gap-2 px-4 py-2.5 text-sm text-red-400 hover:bg-red-500/10 hover:text-red-300 transition-colors">
                                <i class="fa-solid fa-arrow-right-from-bracket w-4"></i> Sign out
                            </a>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="index.php?page=login"
                        class="hidden sm:flex items-center gap-2 text-sm font-bold text-slate-900 bg-brand-400 hover:bg-brand-300 px-6 py-2.5 rounded-full transition-all shadow-lg shadow-brand-500/20 hover:shadow-brand-500/40 transform hover:-translate-y-0.5">
                        Log In <i class="fa-solid fa-arrow-right"></i>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</header>
<div class="h-20"></div> <!-- Spacer for fixed header -->

<!-- Flash Messages Overlay -->
<?php if ($flash): ?>
    <div class="fixed top-24 right-5 z-[9999] max-w-sm animate-[slideIn_0.3s_ease-out]">
        <div class="flex items-center p-4 mb-4 text-sm rounded-lg shadow-lg border-l-4 <?php echo $flash['type'] === 'success' ? 'text-green-800 border-green-500 bg-green-50' : 'text-red-800 border-red-500 bg-red-50'; ?>"
            role="alert">
            <i
                class="fa-solid <?php echo $flash['type'] === 'success' ? 'fa-circle-check' : 'fa-circle-exclamation'; ?> mr-2 text-lg"></i>
            <div>
                <span class="font-medium"><?php echo $flash['type'] === 'success' ? 'Success!' : 'Error!'; ?></span>
                <?php echo htmlspecialchars($flash['message']); ?>
            </div>
        </div>
    </div>
<?php endif; ?>

<script>
    // Search Logic (Preserved and updated classes)
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('search-input');
        const searchResults = document.getElementById('search-results');
        let searchTimeout;

        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);
            const query = this.value.trim();

            if (query.length < 2) {
                searchResults.style.display = 'none';
                return;
            }

            searchTimeout = setTimeout(function () {
                fetch('search_ajax.php?q=' + encodeURIComponent(query))
                    .then(response => response.json())
                    .then(data => {
                        if (data.length > 0) {
                            let html = '';
                            data.forEach(function (product) {
                                html += `
                                <a href="product.php?id=${product.id}" class="flex items-center gap-3 p-3 hover:bg-slate-700/50 transition-colors border-b border-slate-700 last:border-0 text-left">
                                    <div class="h-10 w-10 rounded bg-slate-700 overflow-hidden flex-shrink-0 relative">
                                        <img src="${product.image}" alt="${product.name}" class="absolute inset-0 h-full w-full object-cover">
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-medium text-slate-200 truncate">${product.name}</p>
                                        <p class="text-xs text-brand-400">$${product.price}</p>
                                    </div>
                                </a>
                            `;
                            });
                            searchResults.innerHTML = html;
                            searchResults.style.display = 'block';
                        } else {
                            searchResults.innerHTML = '<div class="p-4 text-sm text-slate-400 text-center">No products found</div>';
                            searchResults.style.display = 'block';
                        }
                    })
                    .catch(error => console.error('Error:', error));
            }, 300);
        });

        document.addEventListener('click', function (e) {
            if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
                searchResults.style.display = 'none';
            }
        });

        // Auto-hide alerts
        setTimeout(() => {
            const alerts = document.querySelectorAll('[role="alert"]').forEach(alert => {
                alert.parentElement.style.opacity = '0';
                setTimeout(() => alert.parentElement.remove(), 300);
            });
        }, 4000);
    });
</script>