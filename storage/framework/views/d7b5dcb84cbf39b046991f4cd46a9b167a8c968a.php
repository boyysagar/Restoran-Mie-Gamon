

<?php $__env->startSection('content'); ?>
    <!-- Background Decor -->
    <div class="fixed top-0 left-0 w-full h-full overflow-hidden -z-10 pointer-events-none">
        <div class="absolute -top-[20%] -right-[10%] w-[50%] h-[50%] bg-orange-100 rounded-full blur-[100px] opacity-60">
        </div>
        <div class="absolute top-[20%] -left-[10%] w-[40%] h-[40%] bg-red-100 rounded-full blur-[100px] opacity-60"></div>
    </div>

    <div class="flex justify-center items-center h-[calc(100vh-200px)] relative">
        <div class="w-full max-w-md bg-white p-8 rounded-xl shadow-lg border border-gray-100">
            <div class="text-center mb-6">
                <div class="inline-block p-3 rounded-full bg-orange-50 mb-4">
                    <img src="<?php echo e(asset('images/logo.png')); ?>" alt="Logo Mie Gamon"
                        class="h-20 w-auto hover:scale-110 transition-transform duration-300">
                </div>
                <h2 class="text-3xl font-bold text-gray-900">Selamat Datang</h2>
                <p class="text-gray-500 mt-2">Masuk untuk mengelola Mie Gamon</p>
            </div>

            <form method="POST" action="<?php echo e(route('login')); ?>">
                <?php echo csrf_field(); ?>

                <div class="mb-5">
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" name="email" id="email" required
                        class="w-full rounded-lg border-gray-300 focus:border-red-500 focus:ring-red-500 shadow-sm p-2.5 border"
                        placeholder="admin@gmail.com">
                </div>

                <div class="mb-6">
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                    <input type="password" name="password" id="password" required
                        class="w-full rounded-lg border-gray-300 focus:border-red-500 focus:ring-red-500 shadow-sm p-2.5 border"
                        placeholder="••••••••">
                </div>

                <button type="submit"
                    class="w-full flex justify-center py-2.5 px-4 border border-transparent rounded-lg shadow-soft text-sm font-semibold text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-all transform hover:-translate-y-0.5">
                    Masuk
                </button>
            </form>

            <div class="mt-8 pt-6 border-t border-gray-100">
                <div class="bg-gray-50 p-4 rounded-lg text-xs text-gray-500">
                    <p class="font-semibold mb-2">Akun Demo:</p>
                    <div class="flex justify-between mb-1">
                        <span>Admin:</span>
                        <span class="font-mono">admin@gmail.com / password</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Kasir:</span>
                        <span class="font-mono">kasir@gmail.com / password</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Restoran\Restoran\resources\views/auth/login.blade.php ENDPATH**/ ?>