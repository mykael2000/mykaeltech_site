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
     <?php $__env->slot('title', null, []); ?> Your Cart <?php $__env->endSlot(); ?>

    <section class="bg-glow">
        <div class="page-shell page-section max-w-4xl">
            <h1 class="text-3xl font-extrabold text-white">Your cart</h1>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($items->isEmpty()): ?>
                <div class="glass mt-8 rounded-3xl p-10 text-center">
                    <p class="text-lg text-slate-400">Your cart is empty.</p>
                    <a href="<?php echo e(route('marketplace')); ?>" class="btn btn-primary mt-6 inline-block">Browse marketplace</a>
                </div>
            <?php else: ?>
                <form method="POST" action="<?php echo e(route('marketplace.cart.update')); ?>" class="mt-6">
                    <?php echo csrf_field(); ?>
                    <div class="glass divide-y divide-white/5 rounded-3xl">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php $p = $item['product']; ?>
                            <div class="flex items-center gap-4 p-5">
                                <div class="h-20 w-20 shrink-0 rounded-xl bg-ink-800 bg-cover bg-center" style="background-image:url('<?php echo e($p->image_url ?? ''); ?>')"></div>
                                <div class="min-w-0 flex-1">
                                    <a href="<?php echo e(route('marketplace.product', $p->slug)); ?>" class="font-semibold text-white hover:text-brand-300"><?php echo e($p->name); ?></a>
                                    <p class="mt-0.5 text-sm text-slate-400"><?php echo e($p->currency); ?> <?php echo e(number_format((float) $p->price, 2)); ?> each</p>
                                </div>
                                <input type="number" name="qty[<?php echo e($p->id); ?>]" value="<?php echo e($item['qty']); ?>" min="0" max="<?php echo e($p->stock_qty ?? 99); ?>"
                                       class="input w-20 text-center">
                                <span class="w-28 text-right font-semibold text-white"><?php echo e($p->currency); ?> <?php echo e(number_format($item['line_total'], 2)); ?></span>
                                <button form="rm-<?php echo e($p->id); ?>" class="text-slate-500 transition hover:text-rose-400" title="Remove">✕</button>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <div class="mt-6 flex flex-col items-end gap-4">
                        <div class="glass w-full max-w-xs rounded-2xl p-5">
                            <div class="flex justify-between text-sm text-slate-400"><span>Subtotal</span><span><?php echo e($items->first()->product->currency); ?> <?php echo e(number_format($subtotal, 2)); ?></span></div>
                            <div class="mt-1 flex justify-between text-sm text-slate-400"><span>Shipping</span><span>Calculated at checkout</span></div>
                            <div class="mt-3 flex justify-between border-t border-white/10 pt-3 text-lg font-bold text-white"><span>Total</span><span><?php echo e($items->first()->product->currency); ?> <?php echo e(number_format($subtotal, 2)); ?></span></div>
                        </div>
                        <div class="flex gap-3">
                            <button class="rounded-xl border border-white/15 px-6 py-3 text-sm font-semibold text-white transition hover:bg-white/5">Update quantities</button>
                            <a href="<?php echo e(route('marketplace.checkout')); ?>" class="btn btn-primary px-8">Checkout</a>
                        </div>
                    </div>
                </form>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <form id="rm-<?php echo e($item['product']->id); ?>" method="POST" action="<?php echo e(route('marketplace.cart.remove', $item['product']->id)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?></form>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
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
<?php /**PATH C:\xampp\htdocs\mykaeltech_site\resources\views\pages\marketplace\cart.blade.php ENDPATH**/ ?>