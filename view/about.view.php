<?php
// Logic đã được xử lý trong controller
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - S.Sport</title>
</head>

<body class="bg-dark-950 font-sans text-slate-300 antialiased selection:bg-brand-500 selection:text-white">

    <?php include_once INC_PATH . '/header.php'; ?>

    <!-- Hero Section -->
    <section class="relative py-24 bg-gradient-to-b from-dark-900 to-dark-950 mt-20 overflow-hidden">
        <div class="absolute inset-0 bg-[url('assets/img/pattern.svg')] opacity-5"></div>
        <div class="container mx-auto px-4 text-center relative z-10">
            <span class="text-brand-400 font-bold tracking-widest uppercase text-sm mb-4 block">Our Story</span>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-display font-bold text-white mb-6">About <span
                    class="text-transparent bg-clip-text bg-gradient-to-r from-brand-400 to-brand-600">S.Sport</span>
            </h1>
            <p class="text-lg text-slate-400 max-w-2xl mx-auto">Premium badminton equipment for champions. Elevating
                your game with world-class products since 2020.</p>
        </div>
    </section>

    <!-- About Content -->
    <section class="py-20 bg-dark-950">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-2 gap-16 items-center">
                <div>
                    <h2 class="text-3xl font-bold text-white mb-6">Our Mission</h2>
                    <p class="text-slate-400 mb-4">At S.Sport, we believe that every player deserves access to
                        professional-grade equipment. Our mission is to provide the highest quality badminton gear at
                        competitive prices.</p>
                    <p class="text-slate-400 mb-6">We partner with top brands like Yonex, Victor, and Li-Ning to bring
                        you authentic products that help you perform at your best.</p>

                    <div class="grid grid-cols-2 gap-6">
                        <div class="text-center p-6 bg-dark-900/50 rounded-2xl border border-white/5">
                            <div class="text-3xl font-bold text-brand-400 mb-2">500+</div>
                            <div class="text-sm text-slate-500">Products</div>
                        </div>
                        <div class="text-center p-6 bg-dark-900/50 rounded-2xl border border-white/5">
                            <div class="text-3xl font-bold text-brand-400 mb-2">10k+</div>
                            <div class="text-sm text-slate-500">Happy Customers</div>
                        </div>
                        <div class="text-center p-6 bg-dark-900/50 rounded-2xl border border-white/5">
                            <div class="text-3xl font-bold text-brand-400 mb-2">50+</div>
                            <div class="text-sm text-slate-500">Provinces Served</div>
                        </div>
                        <div class="text-center p-6 bg-dark-900/50 rounded-2xl border border-white/5">
                            <div class="text-3xl font-bold text-brand-400 mb-2">24/7</div>
                            <div class="text-sm text-slate-500">Support</div>
                        </div>
                    </div>
                </div>
                <div class="relative">
                    <div
                        class="aspect-square bg-gradient-to-br from-brand-500/20 to-transparent rounded-3xl overflow-hidden border border-white/10">
                        <img src="assets/img/hero4.png" alt="About S.Sport"
                            class="w-full h-full object-cover opacity-80">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Values -->
    <section class="py-20 bg-dark-900/50">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-white text-center mb-12">Our Values</h2>
            <div class="grid md:grid-cols-3 gap-8">
                <div class="p-8 bg-dark-900 rounded-2xl border border-white/5 text-center">
                    <div
                        class="h-16 w-16 rounded-full bg-brand-500/10 flex items-center justify-center text-brand-400 mx-auto mb-6">
                        <i class="fa-solid fa-medal text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">Quality First</h3>
                    <p class="text-slate-400">Only authentic, premium products from trusted brands.</p>
                </div>
                <div class="p-8 bg-dark-900 rounded-2xl border border-white/5 text-center">
                    <div
                        class="h-16 w-16 rounded-full bg-brand-500/10 flex items-center justify-center text-brand-400 mx-auto mb-6">
                        <i class="fa-solid fa-heart text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">Customer Love</h3>
                    <p class="text-slate-400">Your satisfaction is our top priority, always.</p>
                </div>
                <div class="p-8 bg-dark-900 rounded-2xl border border-white/5 text-center">
                    <div
                        class="h-16 w-16 rounded-full bg-brand-500/10 flex items-center justify-center text-brand-400 mx-auto mb-6">
                        <i class="fa-solid fa-rocket text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">Fast Delivery</h3>
                    <p class="text-slate-400">Quick and reliable shipping nationwide.</p>
                </div>
            </div>
        </div>
    </section>

    <?php include_once INC_PATH . '/footer.php'; ?>
</body>

</html>