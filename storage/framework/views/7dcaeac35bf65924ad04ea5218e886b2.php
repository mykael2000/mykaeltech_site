

<?php $__env->startSection('title', $res['label']); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-6xl">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-white"><?php echo e($res['icon']); ?> <?php echo e($res['label']); ?></h1>
            <p class="mt-1 text-sm text-slate-400"><?php echo e($items->total()); ?> item(s)</p>
        </div>
        <a href="<?php echo e(route('admin.resource.create', $resource)); ?>" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">+ Add new</a>
    </div>

    <div class="overflow-hidden rounded-xl border border-white/10 bg-white/5">
        <table class="w-full text-sm">
            <thead class="border-b border-white/10 bg-white/5 text-left text-xs uppercase tracking-wide text-slate-400">
                <tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $res['columns']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $col): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <th class="px-4 py-3 font-semibold"><?php echo e(str_replace('_', ' ', $col)); ?></th>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <th class="px-4 py-3 text-right font-semibold">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-white/5">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $res['columns']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $col): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $cell = $item->{$col} ?? null;
                                if ($col === 'is_active' || $col === 'is_published') {
                                    $display = $cell ? 'Yes' : 'No';
                                } elseif (in_array($col, ['starts_at', 'published_at'], true) && $cell) {
                                    $display = $cell->format('M j, Y');
                                } elseif ($col === 'rating' && $cell !== null) {
                                    $display = $cell.'★';
                                } elseif ($col === 'starting_price' && $cell !== null) {
                                    $display = '$'.$cell;
                                } else {
                                    $display = \Illuminate\Support\Str::limit((string) ($cell ?? '—'), 60);
                                }
                            ?>
                            <td class="max-w-[220px] truncate px-4 py-3 text-slate-300">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($col === 'is_active' || $col === 'is_published'): ?>
                                    <span class="rounded-full px-2 py-0.5 text-xs <?php echo e($cell ? 'bg-emerald-500/15 text-emerald-300' : 'bg-slate-500/15 text-slate-400'); ?>"><?php echo e($display); ?></span>
                                <?php else: ?>
                                    <?php echo e($display); ?>

                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </td>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <td class="px-4 py-3 text-right">
                            <a href="<?php echo e(route('admin.resource.edit', [$resource, $item->id])); ?>" class="mr-3 text-indigo-400 hover:text-indigo-300">Edit</a>
                            <form method="POST" action="<?php echo e(route('admin.resource.destroy', [$resource, $item->id])); ?>" class="inline" onsubmit="return confirm('Delete this item?')">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button class="text-red-400 hover:text-red-300">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="<?php echo e(count($res['columns']) + 1); ?>" class="px-4 py-10 text-center text-slate-500">Nothing here yet — click "Add new" to create the first <?php echo e(\Illuminate\Support\Str::singular(strtolower($res['label']))); ?>.</td></tr>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="mt-4"><?php echo e($items->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\mykaeltech_site\resources\views\admin\content\index.blade.php ENDPATH**/ ?>