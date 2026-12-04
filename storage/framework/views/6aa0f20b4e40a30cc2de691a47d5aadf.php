<?php $__env->startSection('title', $config['label']); ?>

<?php $__env->startSection('content'); ?>
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-white"><?php echo e($config['icon']); ?> <?php echo e($config['label']); ?></h1>
        <a href="<?php echo e(route('admin.resource.create', $resource)); ?>"
           class="rounded-xl bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">+ New</a>
    </div>

    <div class="mt-6 overflow-x-auto rounded-2xl border border-white/10 bg-white/5">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-white/10 text-xs uppercase tracking-wider text-slate-500">
                <tr>
                    <th class="px-4 py-3">ID</th>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $config['list']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $col): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <th class="px-4 py-3"><?php echo e(str($col)->replace('_', ' ')); ?></th>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-white/5">
                        <td class="px-4 py-3 text-slate-500"><?php echo e($item->id); ?></td>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $config['list']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $col): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <td class="px-4 py-3">
                                <?php $value = $item->{$col}; ?>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(is_bool($value)): ?>
                                    <span class="<?php echo e($value ? 'text-emerald-400' : 'text-slate-600'); ?>"><?php echo e($value ? '✓ yes' : '✗ no'); ?></span>
                                <?php elseif($value instanceof \Carbon\CarbonInterface): ?>
                                    <?php echo e($value->format('M j, Y H:i')); ?>

                                <?php elseif(is_array($value)): ?>
                                    <?php echo e(implode(', ', array_slice($value, 0, 4)).(count($value) > 4 ? '…' : '')); ?>

                                <?php else: ?>
                                    <?php echo e(Str::limit((string) $value, 60)); ?>

                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </td>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <a href="<?php echo e(route('admin.resource.edit', [$resource, $item->id])); ?>" class="text-indigo-300 hover:text-indigo-200">Edit</a>
                            <form class="inline" method="POST" action="<?php echo e(route('admin.resource.destroy', [$resource, $item->id])); ?>"
                                  onsubmit="return confirm('Delete this item?')">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button class="ml-3 text-rose-400 hover:text-rose-300">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="<?php echo e(count($config['list']) + 2); ?>" class="px-4 py-8 text-center text-slate-500">Nothing here yet — click “+ New”.</td></tr>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="mt-4"><?php echo e($items->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\mykaeltech_site\resources\views\admin\index.blade.php ENDPATH**/ ?>