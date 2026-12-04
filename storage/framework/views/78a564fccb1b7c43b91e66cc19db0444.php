

<?php $__env->startSection('title', ($item ? 'Edit' : 'New').' '.$res['label']); ?>

<?php $__env->startSection('content'); ?>
<?php
    $value = function (string $name, $modelVal = null) use ($item) {
        $old = old($name);
        if ($old !== null) return $old;
        if ($item) {
            $v = $item->{$name};
            if ($v instanceof \Illuminate\Support\Carbon) return $v->format('Y-m-d\TH:i');
            if (is_array($v)) return implode(', ', $v);
            return $v;
        }
        return $modelVal;
    };
?>

<div class="max-w-3xl">
    <h1 class="mb-6 text-2xl font-bold text-white"><?php echo e($item ? 'Edit' : 'New'); ?> <?php echo e(\Illuminate\Support\Str::singular($res['label'])); ?></h1>

    <form method="POST" action="<?php echo e($item ? route('admin.resource.update', [$resource, $item->id]) : route('admin.resource.store', $resource)); ?>" enctype="multipart/form-data" class="space-y-5 rounded-xl border border-white/10 bg-white/5 p-6">
        <?php echo csrf_field(); ?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item): ?> <?php echo method_field('PUT'); ?> <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <div class="grid gap-5 md:grid-cols-2">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $res['fields']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $field): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php $name = $field['name']; $type = $field['type']; $val = $value($name); ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($type === 'checkbox'): ?>
                    <label class="flex items-center gap-3 rounded-lg border border-white/10 px-4 py-3 md:col-span-2">
                        <input type="hidden" name="<?php echo e($name); ?>" value="0">
                        <input type="checkbox" name="<?php echo e($name); ?>" value="1" <?php echo e($val ? 'checked' : ''); ?> class="h-4 w-4 rounded border-slate-500">
                        <span class="text-sm text-slate-300"><?php echo e($field['label']); ?></span>
                    </label>
                <?php elseif($type === 'textarea'): ?>
                    <div class="<?php echo e(($field['rows'] ?? 3) >= 5 ? 'md:col-span-2' : ''); ?>">
                        <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-400"><?php echo e($field['label']); ?> <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($field['required'] ?? false): ?><span class="text-red-400">*</span><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></label>
                        <textarea name="<?php echo e($name); ?>" rows="<?php echo e($field['rows'] ?? 3); ?>" <?php echo e(($field['required'] ?? false) ? 'required' : ''); ?> class="w-full rounded-lg border border-white/10 bg-black/30 px-3 py-2 text-sm text-white placeholder-slate-500 focus:border-indigo-500 focus:outline-none"><?php echo e($val); ?></textarea>
                    </div>
                <?php elseif($type === 'select'): ?>
                    <div>
                        <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-400"><?php echo e($field['label']); ?></label>
                        <select name="<?php echo e($name); ?>" class="w-full rounded-lg border border-white/10 bg-black/30 px-3 py-2 text-sm text-white focus:border-indigo-500 focus:outline-none">
                            <option value="">—</option>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $field['options']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $optVal => $optLabel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php $optVal = is_int($optVal) ? $optLabel : $optVal; ?>
                                <option value="<?php echo e($optVal); ?>" <?php echo e((string) $val === (string) $optVal ? 'selected' : ''); ?>><?php echo e($optLabel); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </select>
                    </div>
                <?php elseif($type === 'image'): ?>
                    <div class="md:col-span-2">
                        <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-400"><?php echo e($field['label']); ?></label>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item && $val): ?>
                            <div class="mb-2 flex items-center gap-3">
                                <img src="<?php echo e(str_starts_with($val, 'http') ? $val : asset(ltrim($val, '/'))); ?>" class="h-16 w-16 rounded-lg border border-white/10 object-cover" alt="">
                                <span class="text-xs text-slate-500">Current image — upload a new file or paste a URL/path below to replace</span>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <input type="file" name="<?php echo e($name); ?>" accept="image/*" class="mb-2 block w-full text-sm text-slate-400 file:mr-4 file:rounded-lg file:border-0 file:bg-indigo-600 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white hover:file:bg-indigo-500">
                        <input type="text" name="<?php echo e($name); ?>_url" value="<?php echo e(old($name.'_url', $item ? '' : $val)); ?>" placeholder="…or image URL / path (https://… or /uploads/…)" class="w-full rounded-lg border border-white/10 bg-black/30 px-3 py-2 text-sm text-white placeholder-slate-500 focus:border-indigo-500 focus:outline-none">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($field['help'])): ?><p class="mt-1 text-xs text-slate-500"><?php echo e($field['help']); ?></p><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                <?php else: ?>
                    <div>
                        <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-400"><?php echo e($field['label']); ?> <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($field['required'] ?? false): ?><span class="text-red-400">*</span><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></label>
                        <input type="<?php echo e($type === 'number' ? 'number' : ($type === 'email' ? 'email' : ($type === 'url' ? 'url' : ($type === 'date' ? 'date' : ($type === 'datetime' ? 'datetime-local' : 'text'))))); ?>"
                               name="<?php echo e($name); ?>" value="<?php echo e($val); ?>" <?php echo e(($field['required'] ?? false) ? 'required' : ''); ?>

                               class="w-full rounded-lg border border-white/10 bg-black/30 px-3 py-2 text-sm text-white placeholder-slate-500 focus:border-indigo-500 focus:outline-none">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($field['help'])): ?><p class="mt-1 text-xs text-slate-500"><?php echo e($field['help']); ?></p><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        <div class="flex gap-3 border-t border-white/10 pt-5">
            <button type="submit" class="rounded-lg bg-indigo-600 px-6 py-2.5 text-sm font-semibold text-white hover:bg-indigo-500"><?php echo e($item ? 'Save changes' : 'Create'); ?></button>
            <a href="<?php echo e(route('admin.resource.index', $resource)); ?>" class="rounded-lg border border-white/10 px-6 py-2.5 text-sm font-medium text-slate-300 hover:bg-white/5">Cancel</a>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\mykaeltech_site\resources\views\admin\content\form.blade.php ENDPATH**/ ?>