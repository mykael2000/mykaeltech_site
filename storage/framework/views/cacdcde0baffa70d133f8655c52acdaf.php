

<?php $__env->startSection('title', 'Marketplace Products'); ?>

<?php $__env->startSection('content'); ?>
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-white">📦 Products</h1>
        <a href="<?php echo e(route('admin.marketplace.dashboard')); ?>" class="text-sm text-slate-400 hover:text-white">← Marketplace</a>
    </div>

    
    <details class="mt-6 rounded-2xl border border-indigo-500/30 bg-indigo-500/5">
        <summary class="cursor-pointer px-6 py-4 text-sm font-bold text-indigo-300">+ Add new product</summary>
        <form method="POST" action="<?php echo e(route('admin.marketplace.products.store')); ?>" enctype="multipart/form-data" class="grid gap-4 border-t border-white/10 p-6 sm:grid-cols-2">
            <?php echo csrf_field(); ?>
            <input type="text" name="name" placeholder="Product name *" required maxlength="160" class="rounded-xl border border-white/10 bg-black/40 px-4 py-2.5 text-sm text-white focus:border-indigo-400 focus:outline-none">
            <select name="category_id" class="rounded-xl border border-white/10 bg-black/40 px-4 py-2.5 text-sm text-white focus:border-indigo-400 focus:outline-none">
                <option value="">No category</option>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($cat->id); ?>"><?php echo e($cat->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </select>
            <input type="text" name="slug" placeholder="Slug (auto if blank)" maxlength="180" class="rounded-xl border border-white/10 bg-black/40 px-4 py-2.5 text-sm text-white focus:border-indigo-400 focus:outline-none">
            <input type="text" name="short_description" placeholder="Short description" maxlength="500" class="rounded-xl border border-white/10 bg-black/40 px-4 py-2.5 text-sm text-white focus:border-indigo-400 focus:outline-none">
            <div class="grid grid-cols-3 gap-3">
                <input type="number" name="price" placeholder="Price *" step="0.01" min="0" required class="rounded-xl border border-white/10 bg-black/40 px-4 py-2.5 text-sm text-white focus:border-indigo-400 focus:outline-none">
                <input type="number" name="compare_price" placeholder="Was price" step="0.01" min="0" class="rounded-xl border border-white/10 bg-black/40 px-4 py-2.5 text-sm text-white focus:border-indigo-400 focus:outline-none">
                <input type="text" name="currency" value="NGN" maxlength="3" class="rounded-xl border border-white/10 bg-black/40 px-4 py-2.5 text-sm text-white focus:border-indigo-400 focus:outline-none" title="Currency code">
            </div>
            <input type="number" name="stock_qty" placeholder="Stock qty (blank = unlimited)" min="0" class="rounded-xl border border-white/10 bg-black/40 px-4 py-2.5 text-sm text-white focus:border-indigo-400 focus:outline-none">
            <textarea name="description" rows="3" placeholder="Full description" maxlength="10000" class="rounded-xl border border-white/10 bg-black/40 px-4 py-2.5 text-sm text-white focus:border-indigo-400 focus:outline-none sm:col-span-2"></textarea>
            <div>
                <label class="mb-1 block text-xs text-slate-400">Image</label>
                <input type="file" name="image" accept="image/*" class="w-full text-sm text-slate-400 file:mr-3 file:rounded-lg file:border-0 file:bg-indigo-600 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white hover:file:bg-indigo-500">
            </div>
            <div class="flex items-end gap-5 pb-1">
                <label class="flex items-center gap-2 text-sm text-slate-300"><input type="checkbox" name="is_active" value="1" checked class="text-indigo-500"> Active</label>
                <label class="flex items-center gap-2 text-sm text-slate-300"><input type="checkbox" name="is_featured" value="1" class="text-indigo-500"> Featured</label>
            </div>
            <button class="rounded-xl bg-indigo-600 px-6 py-2.5 text-sm font-semibold text-white hover:bg-indigo-500 sm:col-span-2 sm:w-fit">Create product</button>
        </form>
    </details>

    
    <div class="mt-6 space-y-3">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <details class="rounded-2xl border border-white/10 bg-white/5">
                <summary class="flex cursor-pointer items-center gap-4 px-5 py-4">
                    <div class="h-12 w-12 shrink-0 rounded-lg bg-ink-800 bg-cover bg-center" style="background-image:url('<?php echo e($product->image_url ?? ''); ?>')"></div>
                    <div class="min-w-0 flex-1">
                        <p class="font-semibold text-white"><?php echo e($product->name); ?></p>
                        <p class="text-xs text-slate-500"><?php echo e($product->category?->name ?? 'No category'); ?> · <?php echo e($product->currency); ?> <?php echo e(number_format((float) $product->price, 2)); ?> · stock: <?php echo e($product->stock_qty ?? '∞'); ?></p>
                    </div>
                    <span class="rounded-full px-2.5 py-1 text-xs font-semibold <?php echo e($product->is_active ? 'bg-emerald-500/15 text-emerald-300' : 'bg-slate-500/15 text-slate-400'); ?>"><?php echo e($product->is_active ? 'Active' : 'Hidden'); ?></span>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($product->is_featured): ?><span class="rounded-full bg-amber-500/15 px-2.5 py-1 text-xs font-semibold text-amber-300">Featured</span><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </summary>

                <form method="POST" action="<?php echo e(route('admin.marketplace.products.update', $product)); ?>" enctype="multipart/form-data" class="grid gap-4 border-t border-white/10 p-5 sm:grid-cols-2">
                    <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                    <input type="text" name="name" value="<?php echo e($product->name); ?>" required maxlength="160" class="rounded-xl border border-white/10 bg-black/40 px-4 py-2.5 text-sm text-white focus:border-indigo-400 focus:outline-none">
                    <select name="category_id" class="rounded-xl border border-white/10 bg-black/40 px-4 py-2.5 text-sm text-white focus:border-indigo-400 focus:outline-none">
                        <option value="">No category</option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($cat->id); ?>" <?php if($product->category_id === $cat->id): echo 'selected'; endif; ?>><?php echo e($cat->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </select>
                    <input type="text" name="slug" value="<?php echo e($product->slug); ?>" maxlength="180" class="rounded-xl border border-white/10 bg-black/40 px-4 py-2.5 text-sm text-white focus:border-indigo-400 focus:outline-none">
                    <input type="text" name="short_description" value="<?php echo e($product->short_description); ?>" maxlength="500" class="rounded-xl border border-white/10 bg-black/40 px-4 py-2.5 text-sm text-white focus:border-indigo-400 focus:outline-none">
                    <div class="grid grid-cols-3 gap-3">
                        <input type="number" name="price" value="<?php echo e($product->price); ?>" step="0.01" min="0" required class="rounded-xl border border-white/10 bg-black/40 px-4 py-2.5 text-sm text-white focus:border-indigo-400 focus:outline-none">
                        <input type="number" name="compare_price" value="<?php echo e($product->compare_price); ?>" step="0.01" min="0" class="rounded-xl border border-white/10 bg-black/40 px-4 py-2.5 text-sm text-white focus:border-indigo-400 focus:outline-none">
                        <input type="text" name="currency" value="<?php echo e($product->currency); ?>" maxlength="3" class="rounded-xl border border-white/10 bg-black/40 px-4 py-2.5 text-sm text-white focus:border-indigo-400 focus:outline-none">
                    </div>
                    <input type="number" name="stock_qty" value="<?php echo e($product->stock_qty); ?>" min="0" class="rounded-xl border border-white/10 bg-black/40 px-4 py-2.5 text-sm text-white focus:border-indigo-400 focus:outline-none" placeholder="Stock (blank = unlimited)">
                    <textarea name="description" rows="3" maxlength="10000" class="rounded-xl border border-white/10 bg-black/40 px-4 py-2.5 text-sm text-white focus:border-indigo-400 focus:outline-none sm:col-span-2"><?php echo e($product->description); ?></textarea>
                    <div>
                        <label class="mb-1 block text-xs text-slate-400">Replace image</label>
                        <input type="file" name="image" accept="image/*" class="w-full text-sm text-slate-400 file:mr-3 file:rounded-lg file:border-0 file:bg-indigo-600 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white hover:file:bg-indigo-500">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($product->image): ?>
                            <label class="mt-2 flex items-center gap-2 text-xs text-rose-300"><input type="checkbox" name="remove_image" value="1" class="text-rose-500"> Remove current image</label>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                    <div class="flex items-end gap-5 pb-1">
                        <label class="flex items-center gap-2 text-sm text-slate-300"><input type="checkbox" name="is_active" value="1" <?php if($product->is_active): echo 'checked'; endif; ?> class="text-indigo-500"> Active</label>
                        <label class="flex items-center gap-2 text-sm text-slate-300"><input type="checkbox" name="is_featured" value="1" <?php if($product->is_featured): echo 'checked'; endif; ?> class="text-indigo-500"> Featured</label>
                    </div>
                    <div class="flex gap-3 sm:col-span-2">
                        <button class="rounded-xl bg-indigo-600 px-6 py-2.5 text-sm font-semibold text-white hover:bg-indigo-500">Save changes</button>
                        <a href="<?php echo e(route('marketplace.product', $product->slug)); ?>" target="_blank" class="rounded-xl border border-white/15 px-6 py-2.5 text-sm font-semibold text-white hover:bg-white/5">View ↗</a>
                    </div>
                </form>

                <div class="border-t border-white/10 px-5 py-3">
                    <form method="POST" action="<?php echo e(route('admin.marketplace.products.destroy', $product)); ?>" onsubmit="return confirm('Delete <?php echo e(addslashes($product->name)); ?>? This cannot be undone.')">
                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                        <button class="text-xs text-rose-400 hover:underline">Delete product</button>
                    </form>
                </div>
            </details>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="rounded-2xl border border-white/10 bg-white/5 p-10 text-center text-slate-500">No products yet — add your first above.</div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    <div class="mt-6"><?php echo e($products->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\mykaeltech_site\resources\views\admin\marketplace\products.blade.php ENDPATH**/ ?>