

<?php $__env->startSection('title', 'Marketplace Categories'); ?>

<?php $__env->startSection('content'); ?>
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-white">🏷️ Categories</h1>
        <a href="<?php echo e(route('admin.marketplace.dashboard')); ?>" class="text-sm text-slate-400 hover:text-white">← Marketplace</a>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-3">
        <div class="rounded-2xl border border-white/10 bg-white/5 p-6">
            <h2 class="font-bold text-white">New category</h2>
            <form method="POST" action="<?php echo e(route('admin.marketplace.categories.store')); ?>" class="mt-4 space-y-3">
                <?php echo csrf_field(); ?>
                <input type="text" name="name" placeholder="Name (e.g. Phones)" required maxlength="120" class="w-full rounded-xl border border-white/10 bg-black/40 px-4 py-2.5 text-sm text-white focus:border-indigo-400 focus:outline-none">
                <textarea name="description" rows="2" placeholder="Description (optional)" maxlength="2000" class="w-full rounded-xl border border-white/10 bg-black/40 px-4 py-2.5 text-sm text-white focus:border-indigo-400 focus:outline-none"></textarea>
                <input type="number" name="sort_order" placeholder="Sort order" min="0" value="0" class="w-full rounded-xl border border-white/10 bg-black/40 px-4 py-2.5 text-sm text-white focus:border-indigo-400 focus:outline-none">
                <label class="flex items-center gap-2 text-sm text-slate-300"><input type="checkbox" name="is_active" value="1" checked class="text-indigo-500"> Active</label>
                <button class="w-full rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-500">Create</button>
            </form>
        </div>

        <div class="lg:col-span-2">
            <div class="overflow-x-auto rounded-2xl border border-white/10 bg-white/5">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-white/10 text-xs uppercase tracking-wider text-slate-500">
                        <tr><th class="px-4 py-3">Name</th><th class="px-4 py-3">Slug</th><th class="px-4 py-3">Products</th><th class="px-4 py-3">Order</th><th class="px-4 py-3">Status</th><th class="px-4 py-3"></th></tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="hover:bg-white/5">
                                <td class="px-4 py-3">
                                    <form method="POST" action="<?php echo e(route('admin.marketplace.categories.update', $cat)); ?>" class="flex items-center gap-2">
                                        <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                                        <input type="text" name="name" value="<?php echo e($cat->name); ?>" class="w-36 rounded-lg border border-white/10 bg-black/40 px-2 py-1.5 text-sm text-white">
                                        <input type="hidden" name="sort_order" value="<?php echo e($cat->sort_order); ?>">
                                        <input type="hidden" name="is_active" value="<?php echo e($cat->is_active ? 1 : 0); ?>">
                                        <button class="text-xs text-indigo-300 hover:underline">Save</button>
                                    </form>
                                </td>
                                <td class="px-4 py-3 font-mono text-xs text-slate-500"><?php echo e($cat->slug); ?></td>
                                <td class="px-4 py-3 text-slate-300"><?php echo e($cat->products_count); ?></td>
                                <td class="px-4 py-3 text-slate-500"><?php echo e($cat->sort_order); ?></td>
                                <td class="px-4 py-3">
                                    <form method="POST" action="<?php echo e(route('admin.marketplace.categories.update', $cat)); ?>">
                                        <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                                        <input type="hidden" name="name" value="<?php echo e($cat->name); ?>">
                                        <input type="hidden" name="sort_order" value="<?php echo e($cat->sort_order); ?>">
                                        <input type="hidden" name="is_active" value="<?php echo e($cat->is_active ? 0 : 1); ?>">
                                        <button class="rounded-full px-2.5 py-1 text-xs font-semibold <?php echo e($cat->is_active ? 'bg-emerald-500/15 text-emerald-300' : 'bg-slate-500/15 text-slate-400'); ?>"><?php echo e($cat->is_active ? 'Active' : 'Hidden'); ?></button>
                                    </form>
                                </td>
                                <td class="px-4 py-3">
                                    <form method="POST" action="<?php echo e(route('admin.marketplace.categories.destroy', $cat)); ?>" onsubmit="return confirm('Delete this category? Products will be uncategorized.')">
                                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                        <button class="text-xs text-rose-400 hover:underline">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr><td colspan="6" class="px-4 py-6 text-center text-slate-500">No categories yet.</td></tr>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\mykaeltech_site\resources\views\admin\marketplace\categories.blade.php ENDPATH**/ ?>