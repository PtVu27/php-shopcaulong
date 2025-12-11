<?php
/**
 * Admin Login Page
 * Trang đăng nhập admin
 */
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>S.Sport Admin</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <!-- Icons -->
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

<body
    class="bg-slate-900 font-sans text-slate-100 antialiased flex items-center justify-center min-h-screen relative overflow-hidden">

    <!-- Background Decoration -->
    <div class="absolute inset-0 z-0">
        <div class="absolute top-0 right-0 -mr-20 -mt-20 w-96 h-96 rounded-full bg-brand-600 blur-[100px] opacity-20">
        </div>
        <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-96 h-96 rounded-full bg-blue-600 blur-[100px] opacity-20">
        </div>
    </div>

    <!-- Login Container -->
    <div class="w-full max-w-md p-8 relative z-10">
        <div class="bg-slate-800/50 backdrop-blur-xl border border-slate-700/50 rounded-3xl shadow-2xl p-8 sm:p-10">

            <div class="text-center mb-10">
                <div
                    class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-gradient-to-tr from-brand-600 to-blue-600 shadow-lg shadow-brand-500/30 mb-6">
                    <i class="fas fa-shield-alt text-3xl text-white"></i>
                </div>
                <h1 class="text-2xl font-bold text-white tracking-tight">Admin Portal</h1>
                <p class="text-slate-400 text-sm mt-2">S.Sport Management System</p>
            </div>

            <form method="POST" action="" class="space-y-6">
                <?php if (isset($loginError)): ?>
                    <div
                        class="bg-red-500/10 border border-red-500/20 text-red-200 px-4 py-3 rounded-xl flex items-center gap-3 text-sm">
                        <i class="fas fa-circle-exclamation text-red-500"></i>
                        <?php echo htmlspecialchars($loginError); ?>
                    </div>
                <?php endif; ?>

                <div class="space-y-4">
                    <div>
                        <label for="email" class="block text-sm font-medium text-slate-400 mb-1">Email</label>
                        <div class="relative group">
                            <div
                                class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-500 group-focus-within:text-brand-500 transition-colors">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <input type="email" id="email" name="email" required placeholder="admin@gmail.com"
                                class="block w-full pl-11 pr-4 py-3 bg-slate-900/50 border border-slate-700 rounded-xl text-slate-200 placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-transparent transition-all">
                        </div>
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-slate-400 mb-1">Password</label>
                        <div class="relative group">
                            <div
                                class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-500 group-focus-within:text-brand-500 transition-colors">
                                <i class="fas fa-lock"></i>
                            </div>
                            <input type="password" id="password" name="password" required placeholder="••••••••"
                                class="block w-full pl-11 pr-12 py-3 bg-slate-900/50 border border-slate-700 rounded-xl text-slate-200 placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-transparent transition-all">
                            <button type="button" onclick="togglePassword()"
                                class="absolute inset-y-0 right-0 pr-4 flex items-center text-slate-500 hover:text-brand-500 transition-colors">
                                <i id="toggleIcon" class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-between text-sm">
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox"
                            class="w-4 h-4 rounded bg-slate-700 border-slate-600 text-brand-600 focus:ring-brand-500">
                        <span class="ml-2 text-slate-400">Remember me</span>
                    </label>
                </div>

                <button type="submit" name="admin_login"
                    class="w-full bg-gradient-to-r from-brand-600 to-brand-500 text-white font-bold py-3.5 rounded-xl shadow-lg shadow-brand-500/20 hover:shadow-brand-500/40 hover:-translate-y-0.5 transition-all duration-300">
                    Sign In <i class="fas fa-arrow-right ml-2 opacity-70"></i>
                </button>
            </form>

            <div class="mt-8 text-center border-t border-slate-700/50 pt-6">
                <a href="../index.php"
                    class="inline-flex items-center gap-2 text-sm text-slate-500 hover:text-white transition-colors">
                    <i class="fas fa-arrow-left"></i> Back to Website
                </a>
            </div>

            <div
                class="mt-6 bg-slate-900/60 rounded-lg p-3 text-xs text-slate-500 border border-slate-700/50 text-center">
                Demo: <code>admin@gmail.com</code> / <code>admin123</code>
            </div>
        </div>

        <p class="text-center text-slate-600 text-xs mt-6">&copy; <?php echo date('Y'); ?> S.Sport. All rights reserved.
        </p>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }
    </script>
</body>

</html>