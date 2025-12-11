<?php
/**
 * product.view.php - View cho trang chi tiết sản phẩm
 */
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['name']); ?> - S.Sport</title>
    <!-- Tailwind and Fonts injected by header.php -->
</head>

<body class="bg-gray-50 font-sans text-slate-800 antialiased selection:bg-brand-500 selection:text-white">

    <!-- Header -->
    <?php include_once INC_PATH . '/header.php' ?>

    <!-- Breadcrumb -->
    <div class="bg-white border-b border-slate-200 mt-20"> <!-- mt-20 to clear fixed header -->
        <div class="container mx-auto px-4 py-4">
            <p class="text-sm text-slate-500">
                <a href="index.php" class="hover:text-brand-500 transition-colors">Home</a>
                <span class="mx-2">/</span>
                <a href="index.php?page=products" class="hover:text-brand-500 transition-colors">Products</a>
                <span class="mx-2">/</span>
                <span class="text-brand-600 font-medium"><?php echo htmlspecialchars($product['name']); ?></span>
            </p>
        </div>
    </div>

    <!-- Product Details Section -->
    <section class="py-12 bg-white">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 lg:gap-16">

                <!-- Left: Images -->
                <div class="space-y-4">
                    <div
                        class="aspect-square bg-slate-100 rounded-2xl overflow-hidden border border-slate-200 shadow-sm relative group">
                        <img src="<?php echo $product['image']; ?>" id="MainImg"
                            class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500"
                            alt="<?php echo htmlspecialchars($product['name']); ?>">
                    </div>
                    <!-- Thumbnails (Placeholder logic) -->
                    <div class="grid grid-cols-4 gap-4">
                        <div
                            class="aspect-square rounded-xl overflow-hidden border border-slate-200 cursor-pointer hover:border-brand-500 transition-colors">
                            <img src="<?php echo $product['image']; ?>" class="w-full h-full object-cover"
                                onclick="document.getElementById('MainImg').src=this.src">
                        </div>
                        <div
                            class="aspect-square rounded-xl overflow-hidden border border-slate-200 cursor-pointer hover:border-brand-500 transition-colors">
                            <img src="./assets/img/products/f1.jpg" class="w-full h-full object-cover"
                                onclick="document.getElementById('MainImg').src=this.src">
                        </div>
                        <div
                            class="aspect-square rounded-xl overflow-hidden border border-slate-200 cursor-pointer hover:border-brand-500 transition-colors">
                            <img src="./assets/img/products/f2.jpg" class="w-full h-full object-cover"
                                onclick="document.getElementById('MainImg').src=this.src">
                        </div>
                        <div
                            class="aspect-square rounded-xl overflow-hidden border border-slate-200 cursor-pointer hover:border-brand-500 transition-colors">
                            <img src="./assets/img/products/f3.jpg" class="w-full h-full object-cover"
                                onclick="document.getElementById('MainImg').src=this.src">
                        </div>
                    </div>
                </div>

                <!-- Right: Info -->
                <div class="flex flex-col">
                    <h6 class="text-brand-500 font-bold uppercase tracking-wide text-sm mb-2">S.Sport Special</h6>
                    <h1 class="text-3xl md:text-4xl font-extrabold text-slate-800 mb-4">
                        <?php echo htmlspecialchars($product['name']); ?></h1>

                    <div class="flex items-center gap-4 mb-6">
                        <h2 class="text-4xl font-bold text-brand-600">$<?php echo $product['price']; ?></h2>
                        <div class="flex text-yellow-400 text-sm">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <span class="ml-2 text-slate-400 text-xs font-normal">(50 Reviews)</span>
                        </div>
                    </div>

                    <div class="prose prose-slate mb-8 text-slate-600">
                        <?php echo isset($product['description']) && $product['description'] ? nl2br(htmlspecialchars($product['description'])) : 'Experience top-tier performance with this premium badminton gear. Designed for professionals and enthusiasts alike.'; ?>
                    </div>

                    <form action="index.php" method="POST" class="add-to-cart-form space-y-6" data-ajax="add-cart">
                        <input type="hidden" name="action" value="add_cart">
                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">

                        <!-- Options -->
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">Size</label>
                                <div class="relative">
                                    <select name="size"
                                        class="w-full appearance-none bg-slate-50 border border-slate-300 rounded-lg py-3 px-4 pr-8 text-slate-700 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-brand-500 font-medium">
                                        <option>Select Size</option>
                                        <option value="S">S</option>
                                        <option value="M">M</option>
                                        <option value="L">L</option>
                                        <option value="XL">XL</option>
                                        <option value="XXL">XXL</option>
                                    </select>
                                    <div
                                        class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-slate-700">
                                        <i class="fa-solid fa-chevron-down text-xs"></i>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">Quantity</label>
                                <input type="number" name="quantity" value="1" min="1" max="99"
                                    class="w-full bg-slate-50 border border-slate-300 rounded-lg py-3 px-4 text-slate-700 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-brand-500 font-medium text-center">
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="flex gap-4 pt-4 border-t border-slate-100">
                            <button type="submit"
                                class="flex-1 bg-brand-600 text-white font-bold py-4 rounded-xl shadow-lg shadow-brand-500/30 hover:bg-brand-500 hover:shadow-brand-500/50 hover:-translate-y-1 transition-all duration-300 flex items-center justify-center gap-2">
                                <i class="fa-solid fa-cart-shopping"></i> Add To Cart
                            </button>
                            <button type="button"
                                class="w-14 bg-slate-100 text-slate-400 rounded-xl flex items-center justify-center hover:bg-red-50 hover:text-red-500 hover:shadow-lg transition-all">
                                <i class="fa-regular fa-heart text-xl"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Related Products -->
    <section id="product1" class="py-16 bg-gray-50 border-t border-slate-200">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-slate-900 mb-8 text-center">New Arrivals</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-8">
                <?php foreach ($relatedProducts as $relProd) { ?>
                    <div
                        class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden hover:shadow-xl hover:border-brand-200 transition-all duration-300 group">
                        <div class="relative aspect-[4/5] bg-slate-100">
                            <a href="index.php?page=product&id=<?php echo $relProd['id']; ?>">
                                <img src="<?php echo $relProd['image']; ?>" alt=""
                                    class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            </a>
                        </div>
                        <div class="p-4">
                            <span class="text-xs text-slate-400 font-bold uppercase mb-1 block">S.Sport</span>
                            <h5 class="text-base font-bold text-slate-800 truncate mb-1">
                                <?php echo htmlspecialchars($relProd['name']); ?></h5>
                            <div class="flex items-center justify-between">
                                <h4 class="text-lg font-bold text-brand-600">$<?php echo $relProd['price']; ?></h4>
                                <div class="flex text-yellow-400 text-xs">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <?php include_once INC_PATH . '/footer.php' ?>

    <!-- Cart AJAX Script -->
    <script src="./assets/javascript/cart.js"></script>

</body>

</html>