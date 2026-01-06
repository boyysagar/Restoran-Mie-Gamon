<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mie Gamon - Pedasnya Bikin Susah Move On</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Outfit', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#fef2f2',
                            100: '#fee2e2',
                            500: '#ef4444',
                            600: '#dc2626',
                            700: '#b91c1c',
                            800: '#991b1b',
                            900: '#7f1d1d',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Outfit', sans-serif;
        }

        @media print {

            nav,
            footer,
            .no-print {
                display: none !important;
            }

            main {
                padding: 0;
            }

            body {
                background-color: white;
            }
        }
    </style>
</head>

<body class="bg-gray-50 text-gray-800 min-h-screen flex flex-col">
    <nav class="bg-white shadow-md text-gray-800 sticky top-0 z-50 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center space-x-8">
                    <div class="shrink-0 flex items-center gap-2">
                        <!-- Logo Image -->
                        <a href="<?php echo e(url('/')); ?>"
                            class="h-10 w-10 flex items-center justify-center overflow-hidden transition-transform transform hover:scale-105">
                            <img src="<?php echo e(asset('images/logo.png')); ?>" alt="Logo" class="w-full h-full object-contain">
                        </a>
                        <span class="text-xl font-bold tracking-tight text-gray-900">Mie Gamon</span>
                    </div>

                    <?php if(auth()->guard()->check()): ?>
                        <div class="hidden sm:flex space-x-2">
                            <?php if(auth()->user()->role === 'admin'): ?>
                                <a href="<?php echo e(route('dashboard')); ?>"
                                    class="px-4 py-2 rounded-full text-sm font-medium transition-all <?php echo e(request()->routeIs('dashboard') ? 'bg-red-50 text-brand-600 font-bold' : 'text-gray-600 hover:text-brand-600 hover:bg-gray-50'); ?>">
                                    Dashboard
                                </a>
                                <a href="<?php echo e(route('products.index')); ?>"
                                    class="px-4 py-2 rounded-full text-sm font-medium transition-all <?php echo e(request()->routeIs('products.*') ? 'bg-red-50 text-brand-600 font-bold' : 'text-gray-600 hover:text-brand-600 hover:bg-gray-50'); ?>">
                                    Produk
                                </a>
                            <?php endif; ?>
                            <?php if(auth()->user()->role === 'kasir'): ?>
                                <a href="<?php echo e(route('transactions.index')); ?>"
                                    class="px-4 py-2 rounded-full text-sm font-medium transition-all <?php echo e(request()->routeIs('transactions.index') ? 'bg-red-50 text-brand-600 font-bold' : 'text-gray-600 hover:text-brand-600 hover:bg-gray-50'); ?>">
                                    Transaksi
                                </a>
                                <a href="<?php echo e(route('transactions.history')); ?>"
                                    class="px-4 py-2 rounded-full text-sm font-medium transition-all <?php echo e(request()->routeIs('transactions.history') ? 'bg-red-50 text-brand-600 font-bold' : 'text-gray-600 hover:text-brand-600 hover:bg-gray-50'); ?>">
                                    Riwayat
                                </a>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <?php if(auth()->guard()->check()): ?>
                    <div class="flex items-center gap-4">
                        <div class="hidden sm:flex flex-col items-end mr-2">
                            <span class="text-sm font-bold text-gray-900"><?php echo e(Auth::user()->name); ?></span>
                            <span
                                class="text-[10px] text-brand-600 bg-red-50 px-2 py-0.5 rounded-full uppercase tracking-wider border border-red-100"><?php echo e(Auth::user()->role); ?></span>
                        </div>
                        <form method="POST" action="<?php echo e(route('logout')); ?>">
                            <?php echo csrf_field(); ?>
                            <button type="submit"
                                class="p-2 rounded-full text-gray-400 hover:text-red-600 hover:bg-red-50 focus:outline-none transition-all transform hover:rotate-180"
                                title="Keluar Aplikasi">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                </svg>
                            </button>
                        </form>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <main class="flex-grow py-8 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <?php if(session('success')): ?>
                <div class="no-print mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded-r shadow-sm flex items-start">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm leading-5 text-green-700">
                            <?php echo session('success'); ?>

                        </p>
                    </div>
                </div>
            <?php endif; ?>

            <?php if($errors->any()): ?>
                <div class="no-print mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-r shadow-sm">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                    clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm leading-5 font-medium text-red-800">
                                Terdapat beberapa kesalahan
                            </h3>
                            <ul class="mt-2 text-sm leading-5 text-red-700 list-disc list-inside">
                                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li><?php echo e($error); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <?php echo $__env->yieldContent('content'); ?>
        </div>
    </main>

    <footer class="bg-white border-t border-gray-100 py-8 mt-auto">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <p class="text-gray-400 text-sm font-medium">&copy; <?php echo e(date('Y')); ?> Mie Gamon. Dibuat dengan <span
                    class="text-red-500">♥</span> dari rasa pedas yang membekas.</p>
        </div>
    </footer>
</body>

</html><?php /**PATH C:\Restoran\Restoran\resources\views/layouts/app.blade.php ENDPATH**/ ?>