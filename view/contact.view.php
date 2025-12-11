<?php
// Logic đã được xử lý trong controller
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - S.Sport</title>
</head>

<body class="bg-dark-950 font-sans text-slate-300 antialiased selection:bg-brand-500 selection:text-white">

    <?php include_once INC_PATH . '/header.php'; ?>

    <!-- Hero Section -->
    <section class="relative py-20 bg-gradient-to-b from-dark-900 to-dark-950 mt-20">
        <div class="container mx-auto px-4 text-center">
            <span class="text-brand-400 font-bold tracking-widest uppercase text-sm mb-4 block">Get In Touch</span>
            <h1 class="text-4xl md:text-5xl font-display font-bold text-white mb-4">Contact Us</h1>
            <p class="text-slate-400 max-w-xl mx-auto">Have questions? We'd love to hear from you. Send us a message and
                we'll respond as soon as possible.</p>
        </div>
    </section>

    <!-- Contact Content -->
    <section class="py-16 bg-dark-950">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-2 gap-12">

                <!-- Contact Form -->
                <div class="bg-dark-900 rounded-2xl border border-white/5 p-8">
                    <h2 class="text-2xl font-bold text-white mb-6">Send us a message</h2>
                    <form action="#" method="POST" class="space-y-6">
                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <label class="text-sm font-medium text-slate-400 mb-2 block">Your Name</label>
                                <input type="text" name="name" required
                                    class="w-full bg-dark-950 border border-white/10 rounded-xl px-4 py-3 text-white placeholder-slate-500 focus:outline-none focus:border-brand-500 transition-colors">
                            </div>
                            <div>
                                <label class="text-sm font-medium text-slate-400 mb-2 block">Email</label>
                                <input type="email" name="email" required
                                    class="w-full bg-dark-950 border border-white/10 rounded-xl px-4 py-3 text-white placeholder-slate-500 focus:outline-none focus:border-brand-500 transition-colors">
                            </div>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-slate-400 mb-2 block">Subject</label>
                            <input type="text" name="subject" required
                                class="w-full bg-dark-950 border border-white/10 rounded-xl px-4 py-3 text-white placeholder-slate-500 focus:outline-none focus:border-brand-500 transition-colors">
                        </div>
                        <div>
                            <label class="text-sm font-medium text-slate-400 mb-2 block">Message</label>
                            <textarea name="message" rows="5" required
                                class="w-full bg-dark-950 border border-white/10 rounded-xl px-4 py-3 text-white placeholder-slate-500 focus:outline-none focus:border-brand-500 transition-colors resize-none"></textarea>
                        </div>
                        <button type="submit"
                            class="w-full py-4 bg-brand-600 hover:bg-brand-500 text-white font-bold rounded-xl shadow-lg shadow-brand-500/25 transition-all hover:-translate-y-1">
                            Send Message <i class="fa-solid fa-paper-plane ml-2"></i>
                        </button>
                    </form>
                </div>

                <!-- Contact Info -->
                <div class="space-y-8">
                    <div class="bg-dark-900 rounded-2xl border border-white/5 p-8">
                        <h3 class="text-xl font-bold text-white mb-6">Contact Information</h3>
                        <div class="space-y-6">
                            <div class="flex items-start gap-4">
                                <div
                                    class="h-12 w-12 rounded-xl bg-brand-500/10 flex items-center justify-center text-brand-400 flex-shrink-0">
                                    <i class="fa-solid fa-location-dot"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-white mb-1">Address</h4>
                                    <p class="text-slate-400">Cao Dang Cong Nghiep - Hue City, Vietnam</p>
                                </div>
                            </div>
                            <div class="flex items-start gap-4">
                                <div
                                    class="h-12 w-12 rounded-xl bg-brand-500/10 flex items-center justify-center text-brand-400 flex-shrink-0">
                                    <i class="fa-solid fa-phone"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-white mb-1">Phone</h4>
                                    <p class="text-slate-400">+84 123 456 789</p>
                                </div>
                            </div>
                            <div class="flex items-start gap-4">
                                <div
                                    class="h-12 w-12 rounded-xl bg-brand-500/10 flex items-center justify-center text-brand-400 flex-shrink-0">
                                    <i class="fa-solid fa-envelope"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-white mb-1">Email</h4>
                                    <p class="text-slate-400">support@ssport.com</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-dark-900 rounded-2xl border border-white/5 p-8">
                        <h3 class="text-xl font-bold text-white mb-4">Business Hours</h3>
                        <div class="space-y-3 text-slate-400">
                            <div class="flex justify-between">
                                <span>Monday - Friday</span>
                                <span class="text-white">8:00 AM - 9:00 PM</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Saturday</span>
                                <span class="text-white">9:00 AM - 6:00 PM</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Sunday</span>
                                <span class="text-brand-400">Closed</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include_once INC_PATH . '/footer.php'; ?>
</body>

</html>