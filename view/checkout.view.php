<?php
/**
 * checkout.view.php - View cho trang thanh toán
 */
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - S.Sport</title>
    <!-- Tailwind injected by header -->
</head>

<body class="bg-gray-50 font-sans text-slate-800 antialiased selection:bg-brand-500 selection:text-white">

    <?php include_once INC_PATH . '/header.php'; ?>

    <!-- Page Header -->
    <section class="bg-slate-900 py-12 mt-20">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 text-center text-white">
            <h1 class="text-3xl font-bold mb-2">Checkout</h1>
            <p class="text-slate-400 flex items-center justify-center gap-2">
                <a href="index.php?page=cart" class="hover:text-white transition-colors">Cart</a>
                <span>/</span>
                <span>Checkout</span>
            </p>
        </div>
    </section>

    <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <form action="index.php" method="POST" id="checkout-form">
            <input type="hidden" name="action" value="place_order">

            <div class="flex flex-col lg:flex-row gap-12">
                <!-- Left: Shipping Info -->
                <div class="lg:w-2/3 space-y-8">
                    <!-- Shipping Address -->
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-8">
                        <h2 class="text-xl font-bold text-slate-800 mb-6 flex items-center gap-3">
                            <span
                                class="flex items-center justify-center w-8 h-8 rounded-full bg-brand-100 text-brand-600 text-sm">1</span>
                            Shipping Information
                        </h2>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="text-sm font-medium text-slate-700">Full Name</label>
                                <input type="text" name="name"
                                    value="<?php echo htmlspecialchars($currentUser['name'] ?? ''); ?>" required
                                    class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition-all">
                            </div>
                            <div class="space-y-2">
                                <label class="text-sm font-medium text-slate-700">Phone Number</label>
                                <input type="tel" name="phone"
                                    value="<?php echo htmlspecialchars($currentUser['phone'] ?? ''); ?>" required
                                    class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition-all">
                            </div>
                            <div class="space-y-2 md:col-span-2">
                                <label class="text-sm font-medium text-slate-700">Email Address</label>
                                <input type="email" name="email"
                                    value="<?php echo htmlspecialchars($currentUser['email'] ?? ''); ?>" required
                                    class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition-all">
                            </div>
                            <div class="space-y-2 md:col-span-2">
                                <label class="text-sm font-medium text-slate-700">Delivery Address</label>
                                <input type="text" name="address"
                                    value="<?php echo htmlspecialchars($currentUser['address'] ?? ''); ?>" required
                                    placeholder="Street address, Apartment, etc."
                                    class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition-all">
                            </div>
                            <div class="space-y-2">
                                <label class="text-sm font-medium text-slate-700">City</label>
                                <select name="city"
                                    class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition-all">
                                    <option value="">Select City</option>
                                    <option value="Hanoi">Hanoi</option>
                                    <option value="HCMC">Ho Chi Minh City</option>
                                    <option value="Danang">Danang</option>
                                </select>
                            </div>
                            <div class="space-y-2">
                                <label class="text-sm font-medium text-slate-700">Order Notes (Optional)</label>
                                <textarea name="note" rows="1"
                                    class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition-all"></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Method -->
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-8">
                        <h2 class="text-xl font-bold text-slate-800 mb-6 flex items-center gap-3">
                            <span
                                class="flex items-center justify-center w-8 h-8 rounded-full bg-brand-100 text-brand-600 text-sm">2</span>
                            Payment Method
                        </h2>

                        <div class="space-y-4">
                            <label
                                class="flex items-center p-4 border border-brand-500 bg-brand-50 rounded-xl cursor-pointer transition-all">
                                <input type="radio" name="payment_method" value="cod" checked
                                    class="w-5 h-5 text-brand-600 border-gray-300 focus:ring-brand-500">
                                <span class="ml-3 font-medium text-slate-800">Cash on Delivery (COD)</span>
                                <i class="fas fa-money-bill-wave ml-auto text-brand-500"></i>
                            </label>

                            <label
                                class="flex items-center p-4 border border-slate-200 rounded-xl cursor-pointer hover:border-brand-200 hover:bg-slate-50 transition-all">
                                <input type="radio" name="payment_method" value="bank"
                                    class="w-5 h-5 text-brand-600 border-gray-300 focus:ring-brand-500">
                                <span class="ml-3 font-medium text-slate-800">Bank Transfer</span>
                                <i class="fas fa-university ml-auto text-slate-400"></i>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Right: Order Summary -->
                <div class="lg:w-1/3">
                    <div class="bg-white rounded-2xl shadow-lg border border-slate-100 p-8 sticky top-24">
                        <h3 class="text-lg font-bold text-slate-800 mb-6">Order Summary</h3>

                        <div class="space-y-4 mb-6 max-h-60 overflow-y-auto pr-2 custom-scrollbar">
                            <?php foreach ($cartItems as $item): ?>
                                <div class="flex gap-4">
                                    <div
                                        class="h-16 w-16 rounded bg-slate-100 overflow-hidden border border-slate-200 flex-shrink-0">
                                        <img src="<?php echo e($item['image'] ?? 'assets/img/products/default.jpg'); ?>"
                                            class="h-full w-full object-cover">
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <h4 class="text-sm font-bold text-slate-800 truncate">
                                            <?php echo e($item['name']); ?>
                                        </h4>
                                        <p class="text-xs text-slate-500">Size: <?php echo $item['size'] ?? 'M'; ?> x
                                            <?php echo $item['cart_quantity']; ?>
                                        </p>
                                        <p class="text-sm font-medium text-brand-600">
                                            <?php echo formatMoney($item['subtotal']); ?>
                                        </p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <div class="border-t border-slate-100 pt-4 space-y-3 mb-6">
                            <div class="flex justify-between text-sm text-slate-600">
                                <span>Subtotal</span>
                                <span class="font-medium"><?php echo formatMoney($cartTotal); ?></span>
                            </div>
                            <?php if ($coupon): ?>
                                <div class="flex justify-between text-sm text-green-600">
                                    <span>Discount</span>
                                    <span class="font-medium">-<?php echo formatMoney($coupon['discount']); ?></span>
                                </div>
                            <?php endif; ?>
                            <div class="flex justify-between text-sm text-slate-600">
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

                        <div class="border-t border-slate-100 pt-4 mb-8">
                            <div class="flex justify-between items-end">
                                <span class="font-bold text-slate-800">Total</span>
                                <span
                                    class="text-2xl font-extrabold text-brand-600"><?php echo formatMoney($finalTotal); ?></span>
                            </div>
                        </div>

                        <button type="submit"
                            class="w-full bg-brand-600 text-white font-bold py-4 rounded-xl shadow-lg shadow-brand-500/30 hover:bg-brand-500 hover:shadow-brand-500/50 hover:-translate-y-1 transition-all duration-300">
                            Place Order
                        </button>

                        <p class="text-xs text-slate-400 text-center mt-4">
                            By placing your order, you agree to our <a href="#"
                                class="underline hover:text-brand-500">Terms of Service</a>.
                        </p>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <?php include_once INC_PATH . '/footer.php'; ?>
</body>

</html>