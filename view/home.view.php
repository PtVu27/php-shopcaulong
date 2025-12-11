<?php
/**
 * home.view.php - View cho trang chủ
 */
?>

<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>S.Sport - Premium Badminton Equipment</title>
    <!-- Tailwind and Fonts are loaded via header.php inclusion -->
</head>

<body
    class="bg-dark-950 font-sans text-slate-300 antialiased selection:bg-brand-500 selection:text-white overflow-x-hidden">

    <!-- Header -->
    <?php include_once INC_PATH . '/header.php' ?>

    <!-- Hero Section -->
    <section id="hero" class="relative min-h-screen w-full overflow-hidden flex items-center justify-start pt-20">
        <!-- Background Image with Overlay -->
        <div class="absolute inset-0 z-0">
            <!-- Use a placeholder that will be replaced by generated image or existing one -->
            <img src="./assets/img/hero_player.png" alt="Badminton Hero"
                class="w-full h-full object-cover object-center opacity-60 animate-pulse-slow">
            <div class="absolute inset-0 bg-gradient-to-r from-dark-950 via-dark-950/80 to-transparent"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-dark-950 via-transparent to-transparent"></div>
        </div>

        <!-- Decorative Elements -->
        <div class="absolute top-1/4 right-10 w-64 h-64 bg-brand-500/20 rounded-full blur-3xl animate-float"></div>
        <div class="absolute bottom-1/4 left-1/4 w-96 h-96 bg-blue-600/10 rounded-full blur-3xl animate-float"
            style="animation-delay: 2s;"></div>

        <!-- Content -->
        <div class="relative z-10 container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl space-y-6">
                <div
                    class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/5 border border-white/10 backdrop-blur-md animate-[fadeInUp_1s_ease-out]">
                    <span class="w-2 h-2 rounded-full bg-brand-500 animate-pulse"></span>
                    <span class="text-xs uppercase tracking-widest font-bold text-brand-400">New Collection 2025</span>
                </div>

                <h1
                    class="text-5xl md:text-7xl lg:text-8xl font-display font-bold text-white leading-tight animate-[slideInRight_1s_ease-out]">
                    UNLEASH <br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-400 to-brand-600">YOUR
                        POWER</span>
                </h1>

                <p
                    class="text-lg md:text-xl text-slate-400 max-w-xl leading-relaxed animate-[fadeInUp_1s_ease-out_0.5s_both]">
                    Experience the next generation of badminton equipment. Precision engineering meets premium design
                    for the ultimate performance on court.
                </p>

                <div class="flex flex-wrap gap-4 pt-4 animate-[fadeInUp_1s_ease-out_0.8s_both]">
                    <a href="index.php?page=products"
                        class="group relative px-8 py-4 bg-brand-600 hover:bg-brand-500 text-white font-bold rounded-full overflow-hidden transition-all shadow-lg shadow-brand-500/25 hover:shadow-brand-500/50 hover:-translate-y-1">
                        <span class="relative z-10 flex items-center gap-2">Shop Now <i
                                class="fa-solid fa-arrow-right group-hover:translate-x-1 transition-transform"></i></span>
                        <div
                            class="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent -translate-x-full group-hover:animate-[shimmer_1.5s_infinite]">
                        </div>
                    </a>
                    <a href="#featured"
                        class="px-8 py-4 bg-white/5 hover:bg-white/10 border border-white/10 text-white font-bold rounded-full backdrop-blur-sm transition-all hover:-translate-y-1">
                        Explore Collection
                    </a>
                </div>
            </div>
        </div>

        <!-- Scroll Indicator -->
        <div class="absolute bottom-10 left-1/2 -translate-x-1/2 animate-bounce text-slate-500">
            <i class="fa-solid fa-chevron-down"></i>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-20 bg-dark-950 relative">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-6">
                <?php
                $features = [
                    ['icon' => 'fa-truck-fast', 'title' => 'Fast Delivery', 'desc' => 'Global shipping'],
                    ['icon' => 'fa-bag-shopping', 'title' => 'Online Order', 'desc' => 'Easy setup'],
                    ['icon' => 'fa-piggy-bank', 'title' => 'Save Money', 'desc' => 'Best prices'],
                    ['icon' => 'fa-tags', 'title' => 'Promotions', 'desc' => 'Huge discounts'],
                    ['icon' => 'fa-hand-holding-dollar', 'title' => 'Happy Sell', 'desc' => 'Easy returns'],
                    ['icon' => 'fa-headset', 'title' => '24/7 Support', 'desc' => 'Always here'],
                ];
                foreach ($features as $i => $f):
                    ?>
                    <div
                        class="group relative p-6 bg-slate-900/50 border border-white/5 rounded-2xl hover:bg-white/5 transition-all duration-500 hover:-translate-y-2">
                        <div
                            class="absolute inset-0 bg-gradient-to-br from-brand-500/0 to-brand-500/5 opacity-0 group-hover:opacity-100 rounded-2xl transition-opacity">
                        </div>
                        <div class="relative z-10 flex flex-col items-center text-center gap-3">
                            <div
                                class="h-12 w-12 rounded-full bg-brand-500/10 flex items-center justify-center text-brand-400 group-hover:bg-brand-500 group-hover:text-white transition-colors duration-300">
                                <i class="fa-solid <?php echo $f['icon']; ?> text-xl"></i>
                            </div>
                            <div>
                                <h6 class="text-white font-bold text-sm mb-1"><?php echo $f['title']; ?></h6>
                                <p class="text-xs text-slate-500 group-hover:text-slate-400 transition-colors">
                                    <?php echo $f['desc']; ?>
                                </p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Featured Products -->
    <section id="featured" class="py-24 bg-dark-900/50 relative">
        <!-- Background Decor -->
        <div
            class="absolute top-0 right-0 w-1/3 h-full bg-gradient-to-l from-brand-900/5 to-transparent pointer-events-none">
        </div>

        <div class="container mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="mb-16 flex flex-col md:flex-row items-end justify-between gap-6">
                <div>
                    <span class="text-brand-400 font-bold tracking-widest uppercase text-sm mb-2 block">Our Best
                        Sellers</span>
                    <h2 class="text-4xl md:text-5xl font-display font-bold text-white">Featured <span
                            class="text-stroke">Products</span></h2>
                </div>
                <a href="index.php?page=products"
                    class="group flex items-center gap-2 text-slate-400 hover:text-brand-400 transition-colors">
                    View All Products <i
                        class="fa-solid fa-arrow-right-long transition-transform group-hover:translate-x-1"></i>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
                <?php foreach ($products as $product) { ?>
                    <div class="element-item group relative">
                        <!-- Product Card -->
                        <div
                            class="relative bg-slate-900 rounded-2xl border border-white/5 overflow-hidden transition-all duration-500 hover:shadow-2xl hover:shadow-brand-900/20 hover:border-brand-500/30">

                            <!-- Image Container -->
                            <div class="relative aspect-[3/4] overflow-hidden bg-slate-800">
                                <a href="index.php?page=product&id=<?php echo $product['id']; ?>">
                                    <img src="<?php echo $product['image']; ?>"
                                        alt="<?php echo htmlspecialchars($product['name']); ?>"
                                        class="w-full h-full object-cover object-center transition-transform duration-700 group-hover:scale-110">
                                </a>

                                <!-- Badge -->
                                <div class="absolute top-3 left-3">
                                    <span
                                        class="px-2 py-1 bg-brand-500 text-white text-[10px] font-bold uppercase tracking-wider rounded">Hot</span>
                                </div>

                                <!-- Quick Actions Overlay -->
                                <div
                                    class="absolute inset-x-0 bottom-0 p-4 translate-y-full group-hover:translate-y-0 transition-transform duration-300 ease-out bg-gradient-to-t from-dark-950/90 to-transparent flex justify-center gap-3">
                                    <button
                                        class="h-10 w-10 rounded-full bg-white text-dark-950 hover:bg-brand-400 hover:text-white flex items-center justify-center shadow-lg transition-all transform hover:scale-110 btn-add-cart"
                                        data-product-id="<?php echo $product['id']; ?>" data-quantity="1"
                                        title="Add to Cart">
                                        <i class="fa-solid fa-cart-plus"></i>
                                    </button>
                                    <a href="index.php?page=product&id=<?php echo $product['id']; ?>"
                                        class="h-10 w-10 rounded-full bg-dark-800 text-white hover:bg-brand-400 border border-white/10 flex items-center justify-center shadow-lg transition-all transform hover:scale-110"
                                        title="View Details">
                                        <i class="fa-regular fa-eye"></i>
                                    </a>
                                </div>
                            </div>

                            <!-- Content -->
                            <div class="p-5">
                                <div class="mb-2 flex items-center justify-between">
                                    <span
                                        class="text-xs text-brand-400 font-medium uppercase tracking-wider">Badminton</span>
                                    <div class="flex text-yellow-500 text-[10px] gap-0.5">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star-half-stroke"></i>
                                    </div>
                                </div>
                                <h3
                                    class="text-lg font-bold text-white mb-2 truncate group-hover:text-brand-400 transition-colors">
                                    <a href="index.php?page=product&id=<?php echo $product['id']; ?>">
                                        <?php echo htmlspecialchars($product['name']); ?>
                                    </a>
                                </h3>
                                <div class="flex items-center justify-between">
                                    <span
                                        class="text-xl font-bold text-white"><?php echo is_numeric($product['price']) ? '$' . number_format($product['price']) : $product['price']; ?></span>
                                    <!-- Optional: Add old price/discount here -->
                                </div>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
    </section>

    <!-- Banner Selection -->
    <section id="banner" class="relative py-32 bg-fixed bg-cover bg-center overflow-hidden"
        style="background-image: url('./assets/img/banner/b2.jpg');">
        <!-- Overlay -->
        <div class="absolute inset-0 bg-dark-950/70"></div>

        <div class="relative z-10 container mx-auto px-4 text-center">
            <span
                class="text-brand-400 font-bold tracking-[0.2em] uppercase mb-4 block animate-[fadeInUp_1s_ease-out]">Limited
                Time Offer</span>
            <h2 class="text-4xl md:text-6xl font-display font-bold text-white mb-6 uppercase leading-tight">
                Up to <span class="text-brand-500">70% Off</span><br> All Accessories
            </h2>
            <button
                class="px-10 py-4 bg-white text-dark-950 font-bold rounded-full hover:bg-brand-500 hover:text-white transition-all transform hover:scale-105 shadow-2xl">
                Explore Deals
            </button>
        </div>
    </section>

    <!-- Newsletter -->
    <section id="newsletter" class="py-20 relative overflow-hidden bg-brand-900">
        <div class="absolute inset-0 opacity-10 bg-[url('./assets/img/pattern.png')]"></div>

        <div class="container mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div
                class="bg-dark-900/50 backdrop-blur-xl border border-white/10 rounded-3xl p-8 md:p-12 flex flex-col md:flex-row items-center justify-between gap-8">
                <div class="md:w-1/2">
                    <h4 class="text-3xl font-bold text-white mb-3">Join Our Community</h4>
                    <p class="text-slate-300">Get the latest updates, specialized tips, and <span
                            class="text-brand-400 font-bold">exclusive offers</span> directly to your inbox.</p>
                </div>
                <div class="w-full md:w-1/2">
                    <form class="flex gap-2">
                        <input type="email" placeholder="Your email address"
                            class="w-full px-6 py-4 bg-dark-950/50 border border-white/10 rounded-full text-white placeholder-slate-500 focus:outline-none focus:border-brand-500 focus:ring-1 focus:ring-brand-500 transition-all">
                        <button
                            class="bg-brand-500 text-white px-8 py-4 rounded-full font-bold hover:bg-brand-400 transition-colors shadow-lg hover:shadow-brand-500/50 whitespace-nowrap">
                            Subscribe
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <?php include_once INC_PATH . '/footer.php' ?>

    <!-- Cart AJAX Script -->
    <script src="./assets/javascript/cart.js"></script>

    <!-- Global Keyframes for Shimmer etc -->
    <style>
        @keyframes shimmer {
            100% {
                transform: translateX(100%);
            }
        }
    </style>

</body>

</html>