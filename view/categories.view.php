<?php
// Logic đã được xử lý trong controller
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories - S.Sport</title>
    <!-- Tailwind injected by header -->
</head>

<body class="bg-gray-50 font-sans text-slate-800 antialiased selection:bg-brand-500 selection:text-white">

    <?php include_once INC_PATH . '/header.php' ?>

    <!-- Page Header -->
    <section class="bg-slate-900 overflow-hidden relative mt-20">
        <div class="absolute inset-0 bg-cover bg-center opacity-40"
            style="background-image: url('./assets/img/banner/b2.jpg');"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-slate-900 to-transparent"></div>
        <div class="container mx-auto px-4 py-20 relative z-10 text-center text-white">
            <h1 class="text-4xl md:text-5xl font-extrabold mb-4 tracking-tight">Explore Categories</h1>
            <p class="text-lg md:text-xl text-slate-300 max-w-2xl mx-auto">Discover our wide range of premium badminton
                gear, arranged for your shopping convenience.</p>
        </div>
    </section>

    <!-- Categories Grid -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach ($categories as $category) {
                    // Sử dụng ảnh từ database, nếu không có thì dùng ảnh mặc định
                    $img = !empty($category['image']) ? $category['image'] : './assets/img/products/default.jpg';
                    ?>
                    <a href="index.php?page=category&id=<?php echo $category['id']; ?>"
                        class="group block relative overflow-hidden rounded-2xl shadow-lg border border-slate-100 h-80 hover:shadow-2xl hover:border-brand-500/50 transition-all duration-500">
                        <img src="<?php echo $img; ?>" alt="<?php echo htmlspecialchars($category['name']); ?>"
                            class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-slate-900 via-slate-900/40 to-transparent opacity-80 group-hover:opacity-90 transition-opacity">
                        </div>

                        <div class="absolute bottom-0 left-0 p-8 w-full">
                            <div class="translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
                                <h3 class="text-2xl font-bold text-white mb-2">
                                    <?php echo htmlspecialchars($category['name']); ?>
                                </h3>
                                <div
                                    class="flex items-center text-brand-400 font-bold opacity-0 group-hover:opacity-100 transition-opacity duration-500 delay-100">
                                    <span>Browse Products</span>
                                    <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
                                </div>
                            </div>
                        </div>
                    </a>
                <?php } ?>
            </div>
        </div>
    </section>

    <!-- Newsletter -->
    <section class="py-16 bg-brand-600 relative overflow-hidden">
        <div class="absolute top-0 right-0 -mr-20 -mt-20 w-80 h-80 rounded-full bg-brand-500 blur-3xl opacity-50"></div>
        <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-80 h-80 rounded-full bg-brand-700 blur-3xl opacity-50">
        </div>

        <div class="container mx-auto px-4 relative z-10 text-center">
            <h2 class="text-3xl font-bold text-white mb-4">Stay in the Loop</h2>
            <p class="text-brand-100 mb-8 max-w-lg mx-auto">Subscribe for exclusive offers, new arrivals, and badminton
                tips.</p>
            <form class="flex flex-col sm:flex-row gap-4 max-w-lg mx-auto">
                <input type="email" placeholder="Your email address"
                    class="flex-1 px-6 py-4 rounded-full border-none focus:ring-2 focus:ring-brand-300 text-slate-800 shadow-lg">
                <button type="button"
                    class="px-8 py-4 bg-slate-900 text-white rounded-full font-bold hover:bg-slate-800 transition-colors shadow-lg">Subscribe</button>
            </form>
        </div>
    </section>

    <?php include_once INC_PATH . '/footer.php' ?>
</body>

</html>