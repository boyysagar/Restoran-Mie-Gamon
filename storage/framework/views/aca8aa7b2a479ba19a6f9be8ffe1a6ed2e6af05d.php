

<?php $__env->startSection('content'); ?>
    <div class="max-w-2xl mx-auto">
        <div class="bg-white p-8 rounded-xl shadow-sm border border-gray-100">
            <h2 class="text-2xl font-bold mb-6 text-gray-800">Edit Produk</h2>
            <form action="<?php echo e(route('products.update', $product->id)); ?>" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>

                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="image">
                        Gambar Produk
                    </label>
                    <div class="flex items-center space-x-4">
                        <?php if($product->image): ?>
                            <div class="shrink-0">
                                <img src="<?php echo e(asset('storage/' . $product->image)); ?>" alt="Current Image"
                                    class="h-20 w-20 object-cover rounded-lg">
                            </div>
                        <?php endif; ?>
                        <input
                            class="shadow-sm appearance-none border rounded-lg w-full py-3 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500 bg-white"
                            id="image" type="file" name="image" accept="image/*">
                    </div>
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="name">
                        Nama Produk
                    </label>
                    <input
                        class="shadow-sm appearance-none border rounded-lg w-full py-3 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500"
                        id="name" type="text" name="name" value="<?php echo e($product->name); ?>" required>
                </div>

                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="price">
                            Harga (Rp)
                        </label>
                        <input
                            class="shadow-sm appearance-none border rounded-lg w-full py-3 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500"
                            id="price" type="number" name="price" value="<?php echo e($product->price); ?>" required>
                    </div>

                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="category">
                            Kategori
                        </label>
                        <select
                            class="shadow-sm appearance-none border rounded-lg w-full py-3 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500 bg-white"
                            id="category" name="category" required>
                            <option value="makanan" <?php echo e($product->category == 'makanan' ? 'selected' : ''); ?>>Makanan</option>
                            <option value="minuman" <?php echo e($product->category == 'minuman' ? 'selected' : ''); ?>>Minuman</option>
                            <option value="snack" <?php echo e($product->category == 'snack' ? 'selected' : ''); ?>>Snack</option>
                        </select>
                    </div>
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="stock">
                        Stok
                    </label>
                    <input
                        class="shadow-sm appearance-none border rounded-lg w-full py-3 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500"
                        id="stock" type="number" name="stock" value="<?php echo e($product->stock); ?>" required>
                </div>

                <div class="flex items-center justify-end">
                    <a href="<?php echo e(route('products.index')); ?>"
                        class="text-gray-500 hover:text-gray-700 mr-4 font-medium">Batal</a>
                    <button
                        class="bg-red-600 hover:bg-red-700 text-white font-bold py-2.5 px-6 rounded-lg focus:outline-none focus:shadow-outline transition-colors"
                        type="submit">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Restoran\Restoran\resources\views/products/edit.blade.php ENDPATH**/ ?>