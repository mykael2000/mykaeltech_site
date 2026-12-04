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
     <?php $__env->slot('title', null, []); ?> Marketplace <?php $__env->endSlot(); ?>

    <section class="bg-glow">
        <div class="page-shell page-hero text-center">
            <h1 class="text-4xl font-extrabold text-white sm:text-5xl">Marketplace</h1>
            <p class="mx-auto mt-4 max-w-2xl text-lg text-slate-400">
                Tech gear, books, fashion, home essentials and more — shop from creators you trust.
            </p>
        </div>
    </section>

    <section class="page-shell page-section">
        
        <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex flex-wrap gap-2">
                <a href="<?php echo e(route('marketplace')); ?>" class="rounded-full px-4 py-1.5 text-sm font-semibold transition <?php echo e(! request('category') ? 'bg-brand-600 text-white' : 'bg-white/5 text-slate-300 hover:bg-white/10'); ?>">All</a>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e(route('marketplace', ['category' => $cat->slug])); ?>" class="rounded-full px-4 py-1.5 text-sm font-semibold transition <?php echo e(request('category') === $cat->slug ? 'bg-brand-600 text-white' : 'bg-white/5 text-slate-300 hover:bg-white/10'); ?>"><?php echo e($cat->name); ?></a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
            <form method="GET" action="<?php echo e(route('marketplace')); ?>" class="flex gap-2">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(request('category')): ?><input type="hidden" name="category" value="<?php echo e(request('category')); ?>"><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <input type="text" name="q" value="<?php echo e(request('q')); ?>" placeholder="Search products…" class="input w-56">
                <button class="btn btn-primary !px-4">Search</button>
            </form>
        </div>

        
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($featured->isNotEmpty() && ! request('q') && ! request('category')): ?>
            <div class="mb-10">
                <h2 class="text-xl font-bold text-white">Featured</h2>
                <div class="page-grid mt-4 sm:grid-cols-2 lg:grid-cols-4">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $featured; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e(route('marketplace.product', $p->slug)); ?>" class="card-hover group glass overflow-hidden rounded-2xl">
                            <div class="aspect-[4/3] bg-ink-800 bg-cover bg-center" style="background-image:url('<?php echo e($p->image_url ?? ''); ?>')"></div>
                            <div class="p-4">
                                <p class="text-xs text-slate-500"><?php echo e($p->category?->name); ?></p>
                                <h3 class="mt-1 font-bold text-white group-hover:text-brand-300"><?php echo e($p->name); ?></h3>
                                <p class="mt-1 font-semibold text-brand-300"><?php echo e($p->currency); ?> <?php echo e(number_format((float) $p->price, 2)); ?></p>
                            </div>
                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        
        <div class="page-grid sm:grid-cols-2 lg:grid-cols-4">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="card-hover group glass flex flex-col overflow-hidden rounded-2xl" data-reveal>
                    <a href="<?php echo e(route('marketplace.product', $product->slug)); ?>" class="block">
                        <div class="relative aspect-[4/3] bg-ink-800 bg-cover bg-center" style="background-image:url('<?php echo e($product->image_url ?? ''); ?>')">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($product->compare_price): ?>
                                <span class="absolute left-3 top-3 rounded-full bg-rose-500 px-2.5 py-1 text-xs font-bold text-white">SALE</span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        <div class="p-4">
                            <p class="text-xs text-slate-500"><?php echo e($product->category?->name ?? 'General'); ?></p>
                            <h3 class="mt-1 font-bold text-white group-hover:text-brand-300"><?php echo e($product->name); ?></h3>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($product->short_description): ?>
                                <p class="mt-1 line-clamp-2 text-xs text-slate-400"><?php echo e($product->short_description); ?></p>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <div class="mt-2 flex items-baseline gap-2">
                                <span class="font-semibold text-brand-300"><?php echo e($product->currency); ?> <?php echo e(number_format((float) $product->price, 2)); ?></span>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($product->compare_price): ?>
                                    <span class="text-xs text-slate-500 line-through"><?php echo e(number_format((float) $product->compare_price, 2)); ?></span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        </div>
                    </a>
                    <form method="POST" action="<?php echo e(route('marketplace.cart.add')); ?>" class="px-4 pb-4">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="product_id" value="<?php echo e($product->id); ?>">
                        <button class="w-full rounded-xl bg-white/5 px-4 py-2 text-sm font-semibold text-white transition hover:bg-brand-600">+ Add to cart</button>
                    </form>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="text-slate-400">No products found<?php echo e(request('q') ? ' for “'.request('q').'”' : ''); ?> yet — check back soon.</p>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        <div class="mt-10"><?php echo e($products->links()); ?></div>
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
<?php /**PATH C:\xampp\htdocs\mykaeltech_site\resources\views\pages\marketplace\index.blade.php ENDPATH**/ ?>