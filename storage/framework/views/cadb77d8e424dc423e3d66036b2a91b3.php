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
     <?php $__env->slot('title', null, []); ?> Checkout <?php $__env->endSlot(); ?>

    <section class="bg-glow">
        <div class="page-shell page-section max-w-5xl">
            <h1 class="text-3xl font-extrabold text-white">Checkout</h1>
            <p class="mt-1 text-slate-400">Pay securely with Paystack — card, bank transfer, USSD & more.</p>

            <form method="POST" action="<?php echo e(route('marketplace.checkout.place')); ?>" class="mt-8 grid gap-8 lg:grid-cols-3">
                <?php echo csrf_field(); ?>

                <div class="glass rounded-3xl p-7 lg:col-span-2">
                    <h2 class="text-lg font-bold text-white">Delivery details</h2>
                    <div class="mt-5 grid gap-4 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <label class="mb-1.5 block text-sm font-medium text-slate-300">Full name *</label>
                            <input type="text" name="customer_name" value="<?php echo e(old('customer_name', $user?->name)); ?>" required maxlength="120"
                                   class="input w-full">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['customer_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="mt-1 text-sm text-rose-400"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-slate-300">Email *</label>
                            <input type="email" name="customer_email" value="<?php echo e(old('customer_email', $user?->email)); ?>" required maxlength="190"
                                   class="input w-full">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['customer_email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="mt-1 text-sm text-rose-400"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-slate-300">Phone</label>
                            <input type="text" name="customer_phone" value="<?php echo e(old('customer_phone')); ?>" maxlength="50"
                                   class="input w-full" placeholder="+234 …">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="mb-1.5 block text-sm font-medium text-slate-300">Delivery address *</label>
                            <textarea name="address" rows="2" required maxlength="1000" class="input w-full" placeholder="Street, building, apartment…"><?php echo e(old('address')); ?></textarea>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="mt-1 text-sm text-rose-400"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-slate-300">City</label>
                            <input type="text" name="city" value="<?php echo e(old('city')); ?>" maxlength="120" class="input w-full">
                        </div>
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-slate-300">State / Region</label>
                            <input type="text" name="state_region" value="<?php echo e(old('state_region')); ?>" maxlength="120" class="input w-full">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="mb-1.5 block text-sm font-medium text-slate-300">Country</label>
                            <input type="text" name="country" value="<?php echo e(old('country', 'Nigeria')); ?>" maxlength="120" class="input w-full">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="mb-1.5 block text-sm font-medium text-slate-300">Order notes <span class="text-slate-500">(optional)</span></label>
                            <textarea name="notes" rows="2" maxlength="2000" class="input w-full" placeholder="Delivery instructions, gift wrap, etc."><?php echo e(old('notes')); ?></textarea>
                        </div>
                    </div>
                </div>

                <div class="space-y-4">
                    <div class="glass rounded-3xl p-6">
                        <h2 class="text-lg font-bold text-white">Order summary</h2>
                        <div class="mt-4 space-y-3">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php $p = $item['product']; ?>
                                <div class="flex items-center gap-3 text-sm">
                                    <div class="relative h-12 w-12 shrink-0 rounded-lg bg-ink-800 bg-cover bg-center" style="background-image:url('<?php echo e($p->image_url ?? ''); ?>')">
                                        <span class="absolute -right-1.5 -top-1.5 flex h-5 w-5 items-center justify-center rounded-full bg-brand-600 text-[10px] font-bold text-white"><?php echo e($item['qty']); ?></span>
                                    </div>
                                    <span class="flex-1 truncate text-slate-300"><?php echo e($p->name); ?></span>
                                    <span class="font-semibold text-white"><?php echo e($p->currency); ?> <?php echo e(number_format($item['line_total'], 2)); ?></span>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        <div class="mt-5 space-y-2 border-t border-white/10 pt-4 text-sm">
                            <div class="flex justify-between text-slate-400"><span>Subtotal</span><span><?php echo e($items->first()->product->currency); ?> <?php echo e(number_format($subtotal, 2)); ?></span></div>
                            <div class="flex justify-between text-slate-400"><span>Shipping</span><span>Based on delivery location</span></div>
                            <div class="flex justify-between border-t border-white/10 pt-3 text-lg font-bold text-white"><span>Total</span><span><?php echo e($items->first()->product->currency); ?> <?php echo e(number_format($subtotal, 2)); ?> <span class="text-xs font-normal text-slate-500">+ shipping</span></span></div>
                        </div>
                    </div>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if (! ($paystackReady)): ?>
                        <div class="rounded-2xl border border-amber-500/30 bg-amber-500/10 p-4 text-sm text-amber-300">
                            Paystack isn't configured on this site yet — orders will be marked paid in <strong>test mode</strong>.
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <button type="submit" class="btn btn-primary w-full py-4 text-base">
                        Pay <?php echo e($items->first()->product->currency); ?> <?php echo e(number_format($subtotal, 2)); ?> securely
                    </button>
                    <p class="text-center text-xs text-slate-500">You'll be redirected to Paystack to complete payment.</p>
                </div>
            </form>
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
<?php /**PATH C:\xampp\htdocs\mykaeltech_site\resources\views\pages\marketplace\checkout.blade.php ENDPATH**/ ?>