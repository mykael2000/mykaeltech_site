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
     <?php $__env->slot('title', null, []); ?> <?php echo e($product->name); ?> <?php $__env->endSlot(); ?>

    <section class="bg-glow">
        <div class="page-shell page-section">
            <a href="<?php echo e(route('marketplace')); ?>" class="text-sm text-slate-400 transition hover:text-white">&larr; Back to marketplace</a>

            <div class="mt-6 grid gap-10 lg:grid-cols-2">
                
                <div class="glass overflow-hidden rounded-3xl">
                    <div class="aspect-square bg-ink-800 bg-cover bg-center" style="background-image:url('<?php echo e($product->image_url ?? ''); ?>')"></div>
                </div>

                
                <div>
                    <p class="text-sm font-semibold uppercase tracking-wider text-brand-400"><?php echo e($product->category?->name ?? 'General'); ?></p>
                    <h1 class="mt-2 text-3xl font-extrabold text-white"><?php echo e($product->name); ?></h1>

                    <div class="mt-4 flex items-baseline gap-3">
                        <span class="text-3xl font-extrabold text-white"><?php echo e($product->currency); ?> <?php echo e(number_format((float) $product->price, 2)); ?></span>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($product->compare_price): ?>
                            <span class="text-lg text-slate-500 line-through"><?php echo e($product->currency); ?> <?php echo e(number_format((float) $product->compare_price, 2)); ?></span>
                            <?php $pct = round((1 - $product->price / $product->compare_price) * 100); ?>
                            <span class="rounded-full bg-rose-500/20 px-2.5 py-1 text-xs font-bold text-rose-300">-<?php echo e($pct); ?>%</span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <p class="mt-2 text-sm <?php echo e($product->stock_qty !== null && $product->stock_qty <= 5 ? 'text-amber-400' : 'text-emerald-400'); ?>">
                        <?php echo e($product->stock_qty === null ? 'In stock' : ($product->stock_qty > 0 ? $product->stock_qty.' in stock' : 'Out of stock')); ?>

                    </p>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($product->short_description): ?>
                        <p class="mt-4 text-slate-300"><?php echo e($product->short_description); ?></p>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($product->description): ?>
                        <div class="prose prose-invert mt-4 max-w-none text-sm text-slate-400"><?php echo nl2br(e($product->description)); ?></div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <form method="POST" action="<?php echo e(route('marketplace.cart.add')); ?>" class="mt-8 flex items-center gap-3">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="product_id" value="<?php echo e($product->id); ?>">
                        <input type="number" name="qty" value="1" min="1" max="<?php echo e($product->stock_qty ?? 99); ?>"
                               class="input w-24 text-center">
                        <button class="btn btn-primary flex-1">Add to cart</button>
                        <a href="<?php echo e(route('marketplace.cart')); ?>" class="rounded-xl border border-white/15 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/5">View cart</a>
                    </form>
                </div>
            </div>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($related->isNotEmpty()): ?>
                <div class="mt-16">
                    <h2 class="text-xl font-bold text-white">You may also like</h2>
                    <div class="page-grid mt-4 sm:grid-cols-2 lg:grid-cols-4">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $related; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <a href="<?php echo e(route('marketplace.product', $p->slug)); ?>" class="card-hover group glass overflow-hidden rounded-2xl">
                                <div class="aspect-[4/3] bg-ink-800 bg-cover bg-center" style="background-image:url('<?php echo e($p->image_url ?? ''); ?>')"></div>
                                <div class="p-4">
                                    <h3 class="font-bold text-white group-hover:text-brand-300"><?php echo e($p->name); ?></h3>
                                    <p class="mt-1 font-semibold text-brand-300"><?php echo e($p->currency); ?> <?php echo e(number_format((float) $p->price, 2)); ?></p>
                                </div>
                            </a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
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
<?php /**PATH C:\xampp\htdocs\mykaeltech_site\resources\views\pages\marketplace\product.blade.php ENDPATH**/ ?>