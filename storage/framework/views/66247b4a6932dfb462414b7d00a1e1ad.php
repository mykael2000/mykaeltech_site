

<?php $__env->startSection('title', 'Marketplace'); ?>

<?php $__env->startSection('content'); ?>
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-white">🛒 Marketplace</h1>
        <div class="flex gap-2 text-sm">
            <a href="<?php echo e(route('admin.marketplace.categories')); ?>" class="rounded-xl border border-white/10 px-4 py-2 text-slate-300 hover:bg-white/5">Categories</a>
            <a href="<?php echo e(route('admin.marketplace.products')); ?>" class="rounded-xl border border-white/10 px-4 py-2 text-slate-300 hover:bg-white/5">Products</a>
            <a href="<?php echo e(route('admin.marketplace.shipping')); ?>" class="rounded-xl border border-white/10 px-4 py-2 text-slate-300 hover:bg-white/5">Shipping</a>
            <a href="<?php echo e(route('admin.marketplace.orders')); ?>" class="rounded-xl border border-white/10 px-4 py-2 text-slate-300 hover:bg-white/5">Orders</a>
            <a href="<?php echo e(route('marketplace')); ?>" target="_blank" class="rounded-xl bg-indigo-600 px-4 py-2 font-semibold text-white hover:bg-indigo-500">View store ↗</a>
        </div>
    </div>

    <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $stats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                <div class="text-2xl font-extrabold text-white"><?php echo e(is_numeric($value) && $key === 'revenue' ? number_format((float) $value, 2) : $value); ?></div>
                <div class="mt-1 text-sm capitalize text-slate-400"><?php echo e(str($key)->replace('_', ' ')); ?></div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    <h2 class="mt-10 text-lg font-bold text-white">Recent orders</h2>
    <div class="mt-4 overflow-x-auto rounded-2xl border border-white/10 bg-white/5">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-white/10 text-xs uppercase tracking-wider text-slate-500">
                <tr><th class="px-4 py-3">Order</th><th class="px-4 py-3">Customer</th><th class="px-4 py-3">Total</th><th class="px-4 py-3">Payment</th><th class="px-4 py-3">Status</th><th class="px-4 py-3"></th></tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $recentOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-white/5">
                        <td class="px-4 py-3 font-mono text-xs text-slate-300"><?php echo e($order->order_number); ?></td>
                        <td class="px-4 py-3 text-slate-300"><?php echo e($order->customer_name); ?><br><span class="text-xs text-slate-500"><?php echo e($order->customer_email); ?></span></td>
                        <td class="px-4 py-3 font-semibold text-white"><?php echo e($order->currency); ?> <?php echo e(number_format((float) $order->total, 2)); ?></td>
                        <td class="px-4 py-3"><span class="rounded-full px-2 py-0.5 text-xs font-semibold <?php echo e($order->payment_status === 'paid' ? 'bg-emerald-500/15 text-emerald-300' : ($order->payment_status === 'failed' ? 'bg-rose-500/15 text-rose-300' : 'bg-amber-500/15 text-amber-300')); ?>"><?php echo e(ucfirst($order->payment_status)); ?></span></td>
                        <td class="px-4 py-3 text-slate-300"><?php echo e(ucfirst($order->status)); ?></td>
                        <td class="px-4 py-3 text-right"><a href="<?php echo e(route('admin.marketplace.orders.show', $order)); ?>" class="text-indigo-300 hover:underline">Manage</a></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="6" class="px-4 py-6 text-center text-slate-500">No orders yet.</td></tr>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </tbody>
        </table>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\mykaeltech_site\resources\views\admin\marketplace\dashboard.blade.php ENDPATH**/ ?>