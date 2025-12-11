<?php
// Logic đã được xử lý trong controller
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - S.Sport</title>
    <!-- Tailwind injected by header -->
</head>

<body class="font-sans text-slate-800 antialiased bg-white selection:bg-brand-500 selection:text-white">

    <?php include_once INC_PATH . '/header.php' ?>

    <div class="mt-20 min-h-[calc(100vh-80px)] flex">
        <!-- Left: Image (Hidden on mobile) -->
        <div class="hidden lg:block lg:w-1/2 relative overflow-hidden bg-slate-900">
            <img src="./assets/img/login_bg.png"
                class="absolute inset-0 w-full h-full object-cover object-center opacity-60" alt="Login Background">
            <div class="absolute inset-0 bg-gradient-to-r from-slate-900 via-slate-900/50 to-transparent"></div>
            <div class="absolute bottom-10 left-10 text-white max-w-md">
                <h2 class="text-4xl font-bold mb-4">Welcome Back!</h2>
                <p class="text-lg text-slate-200">Get access to your orders, wishlist, and recommendations.</p>
            </div>
        </div>

        <!-- Right: Form -->
        <div class="w-full lg:w-1/2 flex items-center justify-center p-8 lg:p-16">
            <div class="w-full max-w-md space-y-8">
                <div class="text-center">
                    <h2 class="text-3xl font-bold text-slate-900">Sign in to S.Sport</h2>
                    <p class="mt-2 text-slate-500">Don't have an account? <a href="index.php?page=register"
                            class="font-medium text-brand-600 hover:text-brand-500 transition-colors">Sign up for
                            free</a></p>
                </div>

                <?php if ($error): ?>
                    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg flex items-center gap-2">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <span><?php echo htmlspecialchars($error); ?></span>
                    </div>
                <?php endif; ?>

                <?php if ($success): ?>
                    <div
                        class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg flex items-center gap-2">
                        <i class="fa-solid fa-circle-check"></i>
                        <span><?php echo htmlspecialchars($success); ?></span>
                    </div>
                <?php endif; ?>

                <form class="mt-8 space-y-6" action="index.php" method="POST">
                    <input type="hidden" name="action" value="login">

                    <div class="space-y-5">
                        <div class="relative">
                            <label for="email" class="text-sm font-medium text-slate-700 mb-1 block">Email
                                Address</label>
                            <div class="relative">
                                <div
                                    class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                    <i class="fa-solid fa-envelope"></i>
                                </div>
                                <input id="email" name="email" type="email" required
                                    class="appearance-none rounded-lg relative block w-full px-3 py-3 pl-10 border border-slate-300 placeholder-slate-400 text-slate-900 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition-all sm:text-sm"
                                    placeholder="you@example.com"
                                    value="<?php echo htmlspecialchars($_GET['email'] ?? ''); ?>">
                            </div>
                        </div>

                        <div class="relative">
                            <div class="flex items-center justify-between mb-1">
                                <label for="password" class="text-sm font-medium text-slate-700">Password</label>
                                <a href="#" class="text-sm font-medium text-brand-600 hover:text-brand-500">Forgot
                                    password?</a>
                            </div>
                            <div class="relative">
                                <div
                                    class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                    <i class="fa-solid fa-lock"></i>
                                </div>
                                <input id="password" name="password" type="password" required
                                    class="appearance-none rounded-lg relative block w-full px-3 py-3 pl-10 border border-slate-300 placeholder-slate-400 text-slate-900 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition-all sm:text-sm"
                                    placeholder="••••••••">
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center">
                        <input id="remember-me" name="remember-me" type="checkbox"
                            class="h-4 w-4 text-brand-600 focus:ring-brand-500 border-gray-300 rounded">
                        <label for="remember-me" class="ml-2 block text-sm text-slate-900">Remember me</label>
                    </div>

                    <button type="submit"
                        class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-bold rounded-lg text-white bg-brand-600 hover:bg-brand-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-500 shadow-lg shadow-brand-500/30 transition-all transform hover:-translate-y-0.5">
                        <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                            <i class="fa-solid fa-right-to-bracket text-brand-500 group-hover:text-brand-400"></i>
                        </span>
                        Sign in
                    </button>

                    <p class="text-center text-sm text-slate-500 mt-4">
                        <a href="index.php"
                            class="hover:text-brand-600 flex items-center justify-center gap-2 transition-colors">
                            <i class="fa-solid fa-arrow-left"></i> Back to Homepage
                        </a>
                    </p>
                </form>
            </div>
        </div>
    </div>

</body>

</html>