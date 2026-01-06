<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mie Gamon - Pedasnya Bikin Susah Move On</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Outfit', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            500: '#ef4444',
                            600: '#dc2626',
                            700: '#b91c1c',
                        }
                    }
                }
            }
        }
    </script>
</head>

<body class="antialiased bg-gray-50 text-gray-800">
    <!-- Navbar -->
    <nav class="absolute top-0 left-0 w-full z-50 py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <div
                    class="h-12 w-12 bg-white rounded-full p-1 shadow-md flex items-center justify-center overflow-hidden">
                    <img src="<?php echo e(asset('images/logo.png')); ?>" alt="Logo" class="w-full h-full object-contain">
                </div>
                <span class="text-2xl font-bold text-gray-900 tracking-tight">Mie Gamon</span>
            </div>
            <div class="flex items-center gap-4">
                <?php if(auth()->guard()->check()): ?>
                    <?php if(auth()->user()->role === 'admin'): ?>
                        <a href="<?php echo e(route('dashboard')); ?>" class="px-5 py-2.5 bg-gray-900 text-white font-bold rounded-full shadow-lg hover:bg-gray-800 transition-transform active:scale-95 text-sm">Dashboard</a>
                    <?php else: ?>
                        <a href="<?php echo e(route('transactions.index')); ?>" class="px-5 py-2.5 bg-brand-600 text-white font-bold rounded-full shadow-lg hover:bg-brand-700 transition-transform active:scale-95 text-sm">Pesanan Baru</a>
                    <?php endif; ?>
                    
                    <form method="POST" action="<?php echo e(route('logout')); ?>" class="inline">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="text-sm font-bold text-gray-500 hover:text-red-600 transition-colors">Keluar</button>
                    </form>
                <?php else: ?>
                    <a href="<?php echo e(route('login')); ?>" class="inline-block px-5 py-2.5 bg-brand-600 text-white font-bold rounded-full shadow-lg hover:bg-brand-700 transition-transform active:scale-95">Masuk Akun</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative pt-32 pb-20 overflow-hidden">
        <div class="absolute -top-24 -right-24 w-96 h-96 bg-orange-200 rounded-full blur-3xl opacity-50"></div>
        <div class="absolute top-48 -left-24 w-72 h-72 bg-red-200 rounded-full blur-3xl opacity-50"></div>

        <div
            class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
            <div>
                <span class="inline-block py-1 px-3 rounded-full bg-red-100 text-red-600 text-sm font-bold mb-6">🔥
                    Pedasnya Nampol!</span>
                <h1 class="text-5xl md:text-7xl font-extrabold text-gray-900 leading-tight mb-6">
                    Rasakan <span class="text-brand-600">Sensasi Pedas</span> yang Bikin Nagih
                </h1>
                <p class="text-lg text-gray-600 mb-8 leading-relaxed max-w-lg">
                    Mie Gamon hadir dengan resep rahasia yang memadukan pedas cabai pilihan dengan gurihnya bumbu
                    spesial. Siap bikin kamu gagal move on dari rasanya!
                </p>
                <div class="flex gap-4">
                    <a href="#menu"
                        class="px-8 py-4 bg-gray-900 text-white font-bold rounded-xl shadow-xl hover:bg-gray-800 transition-colors">Lihat
                        Menu</a>
                    <a href="<?php echo e(route('login')); ?>"
                        class="px-8 py-4 bg-white text-gray-900 border border-gray-200 font-bold rounded-xl hover:bg-gray-50 transition-colors">Pesan
                        Sekarang</a>
                </div>
            </div>

            <div class="relative">
                <div
                    class="relative z-10 bg-gradient-to-tr from-brand-500 to-orange-400 rounded-[2rem] p-2 rotate-3 shadow-2xl">
                    <div class="bg-white rounded-[1.8rem] overflow-hidden">
                        <!-- Placeholder Hero Image -->
                        <div
                            class="h-96 w-full bg-gray-200 flex items-center justify-center bg-[url('https://images.unsplash.com/photo-1585032226651-759b368d7246?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80')] bg-cover bg-center">
                            <div class="bg-black/20 inset-0 absolute"></div>
                        </div>
                    </div>
                </div>
                <!-- Decorative Elements -->
                <div
                    class="absolute -bottom-10 -left-10 bg-white p-4 rounded-xl shadow-lg z-20 animate-bounce cursor-default">
                    <span class="text-3xl">🌶️</span>
                    <span class="font-bold text-gray-800 ml-2">Level 1-5</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Menu -->
    <section id="menu" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Menu Favorit</h2>
                <p class="text-gray-500">Pilihan terbaik untuk memanjakan lidahmu</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <?php $__empty_1 = true; $__currentLoopData = $featuredProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div
                        class="bg-gray-50 rounded-2xl p-6 group hover:bg-white hover:shadow-xl border border-transparent hover:border-gray-100 transition-all duration-300">
                        <div class="h-48 rounded-xl bg-orange-100 mb-6 overflow-hidden relative">
                            <?php if($product->image): ?>
                                <img src="<?php echo e(asset('storage/' . $product->image)); ?>"
                                    class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            <?php else: ?>
                                <div class="w-full h-full flex items-center justify-center">
                                    <span class="text-6xl font-black text-orange-200"><?php echo e(substr($product->name, 0, 1)); ?></span>
                                </div>
                            <?php endif; ?>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2"><?php echo e($product->name); ?></h3>
                        <div class="flex justify-between items-center">
                            <span class="text-brand-600 font-bold text-lg">Rp
                                <?php echo e(number_format($product->price, 0, ',', '.')); ?></span>
                            <span class="text-xs font-semibold bg-gray-200 text-gray-600 px-2 py-1 rounded">Stok:
                                <?php echo e($product->stock); ?></span>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="col-span-3 text-center py-10">
                        <p class="text-gray-400">Belum ada menu yang tersedia.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <footer class="bg-gray-900 text-white py-12 border-t border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row justify-between items-center">
            <div class="flex items-center gap-3 mb-4 md:mb-0">
                <div class="h-10 w-10 bg-white rounded-full p-1 flex items-center justify-center overflow-hidden">
                    <img src="<?php echo e(asset('images/logo.png')); ?>" alt="Logo" class="w-full h-full object-contain">
                </div>
                <span class="text-xl font-bold">Mie Gamon</span>
            </div>
            <div class="text-gray-400 text-sm">
                &copy; <?php echo e(date('Y')); ?> Mie Gamon. All rights reserved.
            </div>
        </div>
    </footer>
</body>

</html><?php /**PATH C:\Restoran\Restoran\resources\views/welcome.blade.php ENDPATH**/ ?>