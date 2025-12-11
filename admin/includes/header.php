<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>S.Sport Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Outfit', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#e5f9f8',
                            100: '#ccefed',
                            200: '#99dcd7',
                            300: '#66c9c1',
                            400: '#33b6ab',
                            500: '#00a395',
                            600: '#008277',
                            700: '#006259',
                            800: '#00413c',
                            900: '#00211e',
                        },
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-slate-50 font-sans text-slate-800 antialiased flex h-screen overflow-hidden">

    <!-- Sidebar -->
    <aside class="flex-shrink-0 w-64 bg-slate-900 border-r border-slate-800 flex flex-col transition-all duration-300 transform -translate-x-full md:translate-x-0 fixed md:relative z-30 h-full" id="sidebar">
        <div class="h-16 flex items-center px-6 border-b border-slate-800">
            <div class="flex items-center gap-3 font-bold text-white text-xl tracking-tight">
                <i class="fas fa-shield-alt text-brand-500"></i>
                <span>S.Sport Admin</span>
            </div>
            <button class="md:hidden ml-auto text-slate-400 hover:text-white" onclick="document.getElementById('sidebar').classList.add('-translate-x-full')">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <nav class="flex-1 overflow-y-auto py-6 px-3 custom-scrollbar">
            <ul class="space-y-1">
                <li class="px-3 text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Main Menu</li>
                <li>
                    <a href="index.php" class="flex items-center gap-3 px-3 py-2.5 rounded-lg group <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'bg-brand-600 text-white shadow-lg shadow-brand-500/20' : 'text-slate-400 hover:bg-slate-800 hover:text-white transition-colors'; ?>">
                        <i class="fas fa-tachometer-alt w-5 text-center"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                
                <li class="px-3 text-xs font-bold text-slate-500 uppercase tracking-wider mt-6 mb-2">Management</li>
                <li>
                    <a href="products.php" class="flex items-center gap-3 px-3 py-2.5 rounded-lg group <?php echo basename($_SERVER['PHP_SELF']) == 'products.php' ? 'bg-brand-600 text-white shadow-lg shadow-brand-500/20' : 'text-slate-400 hover:bg-slate-800 hover:text-white transition-colors'; ?>">
                        <i class="fas fa-box w-5 text-center"></i>
                        <span>Products</span>
                    </a>
                </li>
                <li>
                    <a href="categories.php" class="flex items-center gap-3 px-3 py-2.5 rounded-lg group <?php echo basename($_SERVER['PHP_SELF']) == 'categories.php' ? 'bg-brand-600 text-white shadow-lg shadow-brand-500/20' : 'text-slate-400 hover:bg-slate-800 hover:text-white transition-colors'; ?>">
                        <i class="fas fa-tags w-5 text-center"></i>
                        <span>Categories</span>
                    </a>
                </li>
                <li>
                    <a href="orders.php" class="flex items-center gap-3 px-3 py-2.5 rounded-lg group <?php echo basename($_SERVER['PHP_SELF']) == 'orders.php' ? 'bg-brand-600 text-white shadow-lg shadow-brand-500/20' : 'text-slate-400 hover:bg-slate-800 hover:text-white transition-colors'; ?>">
                        <i class="fas fa-shopping-cart w-5 text-center"></i>
                        <span>Orders</span>
                    </a>
                </li>
                <li>
                    <a href="users.php" class="flex items-center gap-3 px-3 py-2.5 rounded-lg group <?php echo basename($_SERVER['PHP_SELF']) == 'users.php' ? 'bg-brand-600 text-white shadow-lg shadow-brand-500/20' : 'text-slate-400 hover:bg-slate-800 hover:text-white transition-colors'; ?>">
                        <i class="fas fa-users w-5 text-center"></i>
                        <span>Users</span>
                    </a>
                </li>
                
                <li class="px-3 text-xs font-bold text-slate-500 uppercase tracking-wider mt-6 mb-2">System</li>
                <li>
                    <a href="settings.php" class="flex items-center gap-3 px-3 py-2.5 rounded-lg group <?php echo basename($_SERVER['PHP_SELF']) == 'settings.php' ? 'bg-brand-600 text-white shadow-lg shadow-brand-500/20' : 'text-slate-400 hover:bg-slate-800 hover:text-white transition-colors'; ?>">
                        <i class="fas fa-cog w-5 text-center"></i>
                        <span>Settings</span>
                    </a>
                </li>
            </ul>
        </nav>
        
        <div class="p-4 border-t border-slate-800">
            <a href="?logout=1" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-red-400 hover:bg-red-500/10 hover:text-red-300 transition-colors">
                <i class="fas fa-sign-out-alt w-5 text-center"></i>
                <span>Logout</span>
            </a>
        </div>
    </aside>
