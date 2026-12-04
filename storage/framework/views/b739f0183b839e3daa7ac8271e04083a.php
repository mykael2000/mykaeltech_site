

<?php $__env->startSection('title', 'Shipping Rates'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-4xl">
    <h1 class="text-2xl font-bold text-slate-800 mb-2">🚚 Shipping Rates</h1>
    <p class="text-sm text-slate-500 mb-6">Fees are matched by delivery state first, then country. Unmatched orders use the default rate (or free shipping if none is set).</p>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
        <div class="mb-4 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm px-4 py-3"><?php echo e(session('success')); ?></div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden mb-8">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-500 text-xs uppercase">
                <tr>
                    <th class="px-4 py-3 text-left">Zone</th>
                    <th class="px-4 py-3 text-left">Matches state</th>
                    <th class="px-4 py-3 text-left">Matches country</th>
                    <th class="px-4 py-3 text-right">Fee (NGN)</th>
                    <th class="px-4 py-3 text-center">Status</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $rates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rate): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="<?php echo e($rate->is_active ? '' : 'opacity-50'); ?>">
                        <td class="px-4 py-3 font-semibold text-slate-800">
                            <?php echo e($rate->name); ?>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($rate->is_default): ?><span class="ml-1 text-[10px] bg-indigo-100 text-indigo-700 px-1.5 py-0.5 rounded">DEFAULT</span><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </td>
                        <td class="px-4 py-3 text-slate-600"><?php echo e($rate->match_state ?: '—'); ?></td>
                        <td class="px-4 py-3 text-slate-600"><?php echo e($rate->match_country ?: '—'); ?></td>
                        <td class="px-4 py-3 text-right font-semibold text-slate-800"><?php echo e(number_format((float) $rate->fee, 2)); ?></td>
                        <td class="px-4 py-3 text-center">
                            <form method="POST" action="<?php echo e(route('admin.marketplace.shipping.update', $rate)); ?>" class="inline">
                                <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                                <input type="hidden" name="name" value="<?php echo e($rate->name); ?>">
                                <input type="hidden" name="match_state" value="<?php echo e($rate->match_state); ?>">
                                <input type="hidden" name="match_country" value="<?php echo e($rate->match_country); ?>">
                                <input type="hidden" name="fee" value="<?php echo e($rate->fee); ?>">
                                <input type="hidden" name="is_default" value="<?php echo e($rate->is_default ? 1 : 0); ?>">
                                <button name="is_active" value="<?php echo e($rate->is_active ? 0 : 1); ?>" class="text-xs px-2 py-1 rounded <?php echo e($rate->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-500'); ?>">
                                    <?php echo e($rate->is_active ? 'Active' : 'Inactive'); ?>

                                </button>
                            </form>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <form method="POST" action="<?php echo e(route('admin.marketplace.shipping.destroy', $rate)); ?>" class="inline" onsubmit="return confirm('Delete this rate?')">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button class="text-xs text-red-600 hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="6" class="px-4 py-8 text-center text-slate-400">No shipping rates yet — orders currently get free shipping.</td></tr>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
        <h2 class="font-bold text-slate-800 mb-4">Add shipping rate</h2>
        <form method="POST" action="<?php echo e(route('admin.marketplace.shipping.store')); ?>" class="grid md:grid-cols-3 gap-4">
            <?php echo csrf_field(); ?>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Zone name *</label>
                <input name="name" required placeholder="e.g. Lagos" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Match state</label>
                <input name="match_state" placeholder="e.g. Lagos" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Match country</label>
                <input name="match_country" placeholder="e.g. Nigeria" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Fee (NGN) *</label>
                <input name="fee" type="number" step="0.01" min="0" required placeholder="2500" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <label class="flex items-center gap-2 text-sm text-slate-700 mt-6">
                <input type="checkbox" name="is_default" value="1" class="rounded border-slate-300"> Default rate (fallback)
            </label>
            <div class="flex items-end">
                <button class="bg-indigo-600 text-white text-sm font-semibold px-5 py-2 rounded-lg hover:bg-indigo-700">Add rate</button>
            </div>
        </form>
        <p class="text-xs text-slate-400 mt-3">Tip: leave match fields empty and tick "default" to set a catch-all rate.</p>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\mykaeltech_site\resources\views\admin\marketplace\shipping.blade.php ENDPATH**/ ?>