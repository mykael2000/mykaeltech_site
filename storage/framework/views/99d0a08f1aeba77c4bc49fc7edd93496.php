<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('title', null, []); ?> Order <?php echo e($order->order_number); ?> <?php $__env->endSlot(); ?>

    <section class="bg-glow">
        <div class="page-shell page-section max-w-3xl">
            <div class="glass rounded-3xl p-8 text-center">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($order->payment_status === 'paid'): ?>
                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-emerald-500/20 text-3xl">✅</div>
                    <h1 class="mt-4 text-2xl font-extrabold text-white">Payment confirmed!</h1>
                    <p class="mt-2 text-slate-400">Thanks <?php echo e($order->customer_name); ?>, your order is being prepared.</p>
                <?php elseif($order->payment_status === 'failed'): ?>
                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-rose-500/20 text-3xl">❌</div>
                    <h1 class="mt-4 text-2xl font-extrabold text-white">Payment failed</h1>
                    <p class="mt-2 text-slate-400">Your order was saved but payment didn't go through. Contact us if you need help.</p>
                <?php else: ?>
                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-amber-500/20 text-3xl">⏳</div>
                    <h1 class="mt-4 text-2xl font-extrabold text-white">Awaiting payment</h1>
                    <p class="mt-2 text-slate-400">Complete your payment to confirm this order.</p>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <p class="mt-4 font-mono text-sm text-slate-500">Order #<?php echo e($order->order_number); ?></p>

                <div class="mt-6 inline-flex items-center gap-2 rounded-full px-4 py-1.5 text-sm font-semibold <?php echo e($order->payment_status === 'paid' ? 'bg-emerald-500/15 text-emerald-300' : ($order->payment_status === 'failed' ? 'bg-rose-500/15 text-rose-300' : 'bg-amber-500/15 text-amber-300')); ?>">
                    Payment: <?php echo e(ucfirst($order->payment_status)); ?> · Order: <?php echo e(ucfirst($order->status)); ?>

                </div>
            </div>

            <div class="glass mt-6 rounded-3xl p-7">
                <h2 class="font-bold text-white">Items</h2>
                <div class="mt-4 divide-y divide-white/5">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="flex items-center gap-4 py-3">
                            <div class="h-12 w-12 rounded-lg bg-ink-800 bg-cover bg-center" style="background-image:url('<?php echo e($item->product_image ? asset('uploads/products/'.$item->product_image) : ''); ?>')"></div>
                            <div class="flex-1">
                                <p class="font-semibold text-white"><?php echo e($item->product_name); ?></p>
                                <p class="text-xs text-slate-500"><?php echo e($item->quantity); ?> × <?php echo e($order->currency); ?> <?php echo e(number_format((float) $item->unit_price, 2)); ?></p>
                            </div>
                            <span class="font-semibold text-white"><?php echo e($order->currency); ?> <?php echo e(number_format((float) $item->unit_price * $item->quantity, 2)); ?></span>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                <div class="mt-4 space-y-1 border-t border-white/10 pt-4 text-sm">
                    <div class="flex justify-between text-slate-400"><span>Subtotal</span><span><?php echo e($order->currency); ?> <?php echo e(number_format((float) $order->subtotal, 2)); ?></span></div>
                    <div class="flex justify-between text-slate-400"><span>Shipping</span><span><?php echo e($order->currency); ?> <?php echo e(number_format((float) $order->shipping_fee, 2)); ?></span></div>
                    <div class="flex justify-between pt-2 text-lg font-bold text-white"><span>Total</span><span><?php echo e($order->currency); ?> <?php echo e(number_format((float) $order->total, 2)); ?></span></div>
                </div>
            </div>

            <div class="glass mt-6 rounded-3xl p-7">
                <h2 class="font-bold text-white">Delivery to</h2>
                <p class="mt-2 text-sm text-slate-400">
                    <?php echo e($order->customer_name); ?><br>
                    <?php echo e($order->address); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($order->city): ?>, <?php echo e($order->city); ?><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?> <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($order->state_region): ?>, <?php echo e($order->state_region); ?><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?> <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($order->country): ?>, <?php echo e($order->country); ?><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?><br>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($order->customer_phone): ?><?php echo e($order->customer_phone); ?><br><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php echo e($order->customer_email); ?>

                </p>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($order->tracking_number): ?>
                    <p class="mt-3 text-sm"><span class="text-slate-400">Tracking:</span> <span class="font-mono font-semibold text-brand-300"><?php echo e($order->tracking_number); ?></span></p>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <div class="mt-8 text-center">
                <a href="<?php echo e(route('marketplace')); ?>" class="btn btn-primary">Continue shopping</a>
            </div>
        </div>
    </section>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\mykaeltech_site\resources\views\pages\marketplace\order.blade.php ENDPATH**/ ?>