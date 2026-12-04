

<?php $__env->startSection('title', 'Site Settings'); ?>

<?php $__env->startSection('content'); ?>
    <h1 class="text-2xl font-bold text-white">⚙️ Site settings</h1>
    <p class="mt-1 text-sm text-slate-400">Key/value settings stored in the <code class="text-indigo-300">site_settings</code> table. Changes apply across the public site.</p>

    <form method="POST" action="<?php echo e(route('admin.settings.update')); ?>" class="mt-6 space-y-8">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $groups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $group => $items): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="rounded-2xl border border-white/10 bg-white/5 p-6">
                <h2 class="text-sm font-bold uppercase tracking-wider text-indigo-300"><?php echo e(str($group)->replace(['_', '-'], ' ')->headline()); ?></h2>
                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $setting): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="sm:<?php echo e(strlen($setting->key) > 40 ? 'col-span-2' : ''); ?>">
                            <label for="settings_<?php echo e(md5($setting->key)); ?>" class="mb-1 block text-xs font-medium text-slate-400">
                                <?php echo e(str($setting->key)->after('.')->replace(['_', '-'], ' ')->headline()); ?>

                                <span class="text-slate-600">(<?php echo e($setting->key); ?>)</span>
                            </label>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(strlen((string) $setting->value) > 120): ?>
                                <textarea id="settings_<?php echo e(md5($setting->key)); ?>" name="settings[<?php echo e($setting->key); ?>]" rows="3"
                                          class="w-full rounded-xl border border-white/10 bg-black/40 px-4 py-2.5 text-sm text-white focus:border-indigo-400 focus:outline-none"><?php echo e(old('settings.'.$setting->key, $setting->value)); ?></textarea>
                            <?php else: ?>
                                <input type="text" id="settings_<?php echo e(md5($setting->key)); ?>" name="settings[<?php echo e($setting->key); ?>]" value="<?php echo e(old('settings.'.$setting->key, $setting->value)); ?>"
                                       class="w-full rounded-xl border border-white/10 bg-black/40 px-4 py-2.5 text-sm text-white focus:border-indigo-400 focus:outline-none">
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="rounded-2xl border border-white/10 bg-white/5 p-6 text-sm text-slate-400">No settings yet — add one below.</div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <div class="rounded-2xl border border-dashed border-white/15 bg-white/[0.03] p-6">
            <h2 class="text-sm font-bold uppercase tracking-wider text-slate-300">Add a new setting</h2>
            <div class="mt-4 grid gap-4 sm:grid-cols-3">
                <input type="text" name="new_key" placeholder="key (e.g. general.hero_title)" value="<?php echo e(old('new_key')); ?>"
                       class="rounded-xl border border-white/10 bg-black/40 px-4 py-2.5 text-sm text-white placeholder:text-slate-600 focus:border-indigo-400 focus:outline-none">
                <input type="text" name="new_group" placeholder="group (e.g. general)" value="<?php echo e(old('new_group', 'general')); ?>"
                       class="rounded-xl border border-white/10 bg-black/40 px-4 py-2.5 text-sm text-white placeholder:text-slate-600 focus:border-indigo-400 focus:outline-none">
                <input type="text" name="new_value" placeholder="value" value="<?php echo e(old('new_value')); ?>"
                       class="rounded-xl border border-white/10 bg-black/40 px-4 py-2.5 text-sm text-white placeholder:text-slate-600 focus:border-indigo-400 focus:outline-none">
            </div>
        </div>

        <button type="submit" class="rounded-xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-indigo-500">Save settings</button>
    </form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\mykaeltech_site\resources\views\admin\settings.blade.php ENDPATH**/ ?>