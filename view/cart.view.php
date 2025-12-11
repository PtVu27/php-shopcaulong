<?php
/**
 * cart.view.php - View cho trang giỏ hàng
 */
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> - S.Sport</title>
    <!-- Tailwind injected by header -->
</head>

<body class="bg-gray-50 font-sans text-slate-800 antialiased selection:bg-brand-500 selection:text-white">

    <?php include_once INC_PATH . '/header.php'; ?>

    <!-- Page Header -->
    <section class="bg-gradient-to-r from-brand-600 to-teal-500 py-12 mt-20">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 text-center text-white">
            <h1 class="text-3xl font-bold mb-2">Shopping Cart</h1>
            <p class="text-brand-100 flex items-center justify-center gap-2">
                <a href="index.php" class="hover:text-white transition-colors">Home</a>
                <span>/</span>
                <span>Cart</span>
            </p>
        </div>
    </section>

    <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <?php if (cart_isEmpty()): ?>
            <!-- Empty State -->
            <div class="text-center py-20 bg-white rounded-3xl shadow-sm border border-slate-100">
                <div
                    class="inline-flex items-center justify-center w-24 h-24 rounded-full bg-slate-100 text-slate-400 mb-6">
                    <i class="fas fa-shopping-cart text-4xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-slate-800 mb-2">Your cart is empty</h3>
                <p class="text-slate-500 mb-8 max-w-md mx-auto">Looks like you haven't added any items to your cart yet.
                    Browse our products and find something you love!</p>
                <a href="index.php?page=products"
                    class="inline-flex items-center gap-2 bg-brand-600 text-white px-8 py-3 rounded-full font-bold shadow-lg shadow-brand-500/30 hover:bg-brand-500 hover:shadow-brand-500/50 hover:-translate-y-1 transition-all">
                    <i class="fas fa-arrow-left"></i> Continue Shopping
                </a>
            </div>
        <?php else: ?>
            <div class="flex flex-col lg:flex-row gap-8">
                <!-- Cart Items -->
                <div class="lg:w-2/3">
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr
                                        class="bg-slate-50 border-b border-slate-100 text-slate-500 text-sm uppercase tracking-wide">
                                        <th class="p-4 font-semibold">Product</th>
                                        <th class="p-4 font-semibold">Price</th>
                                        <th class="p-4 font-semibold">Quantity</th>
                                        <th class="p-4 font-semibold">Subtotal</th>
                                        <th class="p-4 font-semibold"></th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    <?php foreach ($cartItems as $item): ?>
                                        <tr class="group hover:bg-slate-50/50 transition-colors">
                                            <td class="p-4">
                                                <div class="flex items-center gap-4">
                                                    <div
                                                        class="h-16 w-16 rounded-lg bg-slate-100 overflow-hidden border border-slate-200 flex-shrink-0">
                                                        <img src="<?php echo e($item['image'] ?? 'assets/img/products/default.jpg'); ?>"
                                                            alt="<?php echo e($item['name']); ?>"
                                                            class="h-full w-full object-cover">
                                                    </div>
                                                    <div>
                                                        <a href="index.php?page=product&id=<?php echo $item['id']; ?>"
                                                            class="font-bold text-slate-800 hover:text-brand-500 transition-colors line-clamp-1">
                                                            <?php echo e($item['name']); ?>
                                                        </a>
                                                        <span class="text-xs text-slate-400">Size:
                                                            <?php echo $item['size'] ?? 'M'; ?></span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="p-4 text-slate-600 font-medium">
                                                <?php echo formatMoney($item['price']); ?>
                                            </td>
                                            <td class="p-4">
                                                <form action="index.php" method="POST" class="flex items-center"
                                                    data-ajax="update-cart">
                                                    <input type="hidden" name="action" value="update_cart">
                                                    <input type="hidden" name="product_id" value="<?php echo $item['id']; ?>">
                                                    <div
                                                        class="flex items-center border border-slate-200 rounded-lg overflow-hidden h-9 w-24">
                                                        <button type="button"
                                                            class="w-8 h-full bg-slate-50 hover:bg-slate-100 text-slate-600 transition-colors btn-qty-minus">-</button>
                                                        <input type="number" name="quantity"
                                                            class="w-full h-full text-center text-sm font-medium text-slate-800 focus:outline-none qty-input border-x border-slate-200"
                                                            value="<?php echo $item['cart_quantity']; ?>" min="1" max="99">
                                                        <button type="button"
                                                            class="w-8 h-full bg-slate-50 hover:bg-slate-100 text-slate-600 transition-colors btn-qty-plus">+</button>
                                                    </div>
                                                </form>
                                            </td>
                                            <td class="p-4 text-brand-600 font-bold item-subtotal">
                                                <?php echo formatMoney($item['subtotal']); ?>
                                            </td>
                                            <td class="p-4 text-right">
                                                <form action="index.php" method="POST" class="inline" data-ajax="remove-cart">
                                                    <input type="hidden" name="action" value="remove_cart">
                                                    <input type="hidden" name="product_id" value="<?php echo $item['id']; ?>">
                                                    <button type="button"
                                                        class="text-slate-400 hover:text-red-500 transition-colors p-2 btn-remove-cart">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="p-4 border-t border-slate-100 bg-slate-50 flex justify-between items-center">
                            <a href="index.php?page=products"
                                class="text-sm font-medium text-slate-500 hover:text-brand-500 transition-colors flex items-center gap-1">
                                <i class="fas fa-arrow-left"></i> Continue Shopping
                            </a>
                            <button type="button"
                                class="text-sm font-medium text-red-500 hover:text-red-600 transition-colors flex items-center gap-1 btn-clear-cart">
                                <i class="fas fa-trash"></i> Clear Cart
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Summary -->
                <div class="lg:w-1/3 space-y-6">
                    <!-- Coupon -->
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
                        <h5 class="font-bold text-slate-800 mb-4 flex items-center gap-2">
                            <i class="fas fa-tag text-brand-500"></i> Coupon Code
                        </h5>
                        <?php if ($coupon): ?>
                            <div class="bg-green-50 border border-green-100 rounded-lg p-3 flex justify-between items-center">
                                <div>
                                    <p class="text-sm font-bold text-green-700"><?php echo e($coupon['code']); ?></p>
                                    <p class="text-xs text-green-600">-<?php echo formatMoney($coupon['discount']); ?></p>
                                </div>
                                <form action="index.php" method="POST">
                                    <input type="hidden" name="action" value="remove_coupon">
                                    <button type="submit"
                                        class="text-green-500 hover:text-red-500 transition-colors bg-white rounded-full p-1 h-6 w-6 flex items-center justify-center shadow-sm">
                                        <i class="fas fa-times text-xs"></i>
                                    </button>
                                </form>
                            </div>
                        <?php else: ?>
                            <form action="index.php" method="POST" class="flex gap-2">
                                <input type="hidden" name="action" value="apply_coupon">
                                <input type="text" name="coupon_code"
                                    class="flex-1 bg-slate-50 border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-brand-500 uppercase placeholder-slate-400"
                                    placeholder="Enter code" required>
                                <button type="submit"
                                    class="bg-slate-800 text-white px-4 py-2.5 rounded-lg text-sm font-bold hover:bg-brand-500 transition-colors">
                                    Apply
                                </button>
                            </form>
                            <p class="text-xs text-slate-400 mt-2">Try codes like: <span
                                    class="font-mono bg-slate-100 px-1 rounded">SALE10</span></p>
                        <?php endif; ?>
                    </div>

                    <!-- Totals -->
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
                        <h5 class="font-bold text-slate-800 mb-6 flex items-center gap-2">
                            <i class="fas fa-receipt text-brand-500"></i> Order Summary
                        </h5>

                        <div class="space-y-3 mb-6">
                            <div class="flex justify-between text-slate-600 text-sm">
                                <span>Subtotal</span>
                                <span class="font-medium cart-total"><?php echo formatMoney($cartTotal); ?></span>
                            </div>

                            <?php if ($coupon): ?>
                                <div class="flex justify-between text-green-600 text-sm">
                                    <span>Discount</span>
                                    <span class="font-medium">-<?php echo formatMoney($coupon['discount']); ?></span>
                                </div>
                            <?php endif; ?>

                            <div class="flex justify-between text-slate-600 text-sm">
                                <span>Shipping</span>
                                <span class="font-medium">
                                    <?php if ($shippingFee == 0): ?>
                                        <span class="text-green-600">Free</span>
                                    <?php else: ?>
                                        <?php echo formatMoney($shippingFee); ?>
                                    <?php endif; ?>
                                </span>
                            </div>
                        </div>

                        <div class="border-t border-slate-100 pt-4 mb-6">
                            <div class="flex justify-between items-end">
                                <span class="text-slate-800 font-bold">Total</span>
                                <span
                                    class="text-2xl font-extrabold text-brand-600 cart-final-total"><?php echo formatMoney($finalTotal); ?></span>
                            </div>
                        </div>

                        <?php if ($cartTotal < 500000): ?>
                            <div class="bg-blue-50 border border-blue-100 rounded-lg p-3 mb-4 flex gap-3">
                                <i class="fas fa-info-circle text-blue-500 mt-0.5"></i>
                                <p class="text-xs text-blue-700">Add
                                    <strong><?php echo formatMoney(500000 - $cartTotal); ?></strong> more to get <span
                                        class="font-bold">Free Shipping</span>!</p>
                            </div>
                        <?php endif; ?>

                        <a href="index.php?page=checkout"
                            class="w-full bg-brand-600 text-white font-bold py-3.5 rounded-xl shadow-lg shadow-brand-500/30 hover:bg-brand-500 hover:shadow-brand-500/50 hover:-translate-y-1 transition-all duration-300 flex items-center justify-center gap-2">
                            Proceed to Checkout <i class="fas fa-arrow-right"></i>
                        </a>

                        <div class="mt-6 flex flex-col gap-3">
                            <div class="flex items-center gap-2 text-xs text-slate-400">
                                <i class="fas fa-shield-alt text-brand-500"></i> Secure Checkout
                            </div>
                            <div class="flex gap-2">
                                <img src="./assets/img/pay/pay.png" class="h-5 opacity-60" alt="">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <script src="./assets/javascript/cart.js"></script>

    <?php include_once INC_PATH . '/footer.php'; ?>
</body>

</html>