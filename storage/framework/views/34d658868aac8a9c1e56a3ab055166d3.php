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
     <?php $__env->slot('title', null, []); ?> CV Builder <?php $__env->endSlot(); ?>

    <section class="bg-glow">
        <div class="mx-auto max-w-4xl px-4 py-14 sm:px-6 lg:px-8">
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center" data-reveal>
                <div>
                    <h1 class="text-3xl font-extrabold text-white">CV builder</h1>
                    <p class="mt-1 text-slate-400">Fill it once — your CV lives at a shareable link and downloads as PDF.</p>
                </div>
                <div class="flex gap-3">
                    <a href="<?php echo e(route('dashboard.cv.preview')); ?>" target="_blank" rel="noopener" class="rounded-xl border border-white/15 bg-white/5 px-6 py-3 text-sm font-semibold text-white transition hover:bg-white/10">
                        👁 View CV
                    </a>
                    <a href="<?php echo e(route('dashboard.cv.download')); ?>" class="rounded-xl bg-gradient-to-r from-brand-500 to-violet-600 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-brand-500/25 transition hover:from-brand-400 hover:to-violet-500">
                        ⬇ Download my CV
                    </a>
                </div>
            </div>

            
            <div class="glass mt-10 rounded-3xl p-8" data-reveal>
                <h2 class="text-xl font-bold text-white">💼 Work experience</h2>
                <div class="mt-4 space-y-3">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $member->experiences; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $exp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="flex items-start justify-between gap-4 rounded-xl border border-white/10 bg-ink-800/60 p-4">
                            <div>
                                <p class="font-semibold text-white"><?php echo e($exp->position); ?> · <?php echo e($exp->company); ?></p>
                                <p class="mt-0.5 text-xs text-slate-500">
                                    <?php echo e(optional($exp->start_date)->format('M Y') ?? '?'); ?> –
                                    <?php echo e($exp->is_current ? 'Present' : (optional($exp->end_date)->format('M Y') ?? '?')); ?>

                                </p>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($exp->is_current): ?><p class="mt-0.5 text-xs font-semibold text-emerald-400">● Current</p><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($exp->description): ?><p class="mt-2 text-sm text-slate-400"><?php echo e(Str::limit($exp->description, 180)); ?></p><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                            <form method="POST" action="<?php echo e(route('dashboard.cv.experience.delete', $exp)); ?>">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button class="text-sm text-slate-500 transition hover:text-rose-400">Delete</button>
                            </form>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <p class="text-sm text-slate-500">No experience yet — add your first below.</p>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <form method="POST" action="<?php echo e(route('dashboard.cv.experience')); ?>" class="mt-6 grid gap-4 sm:grid-cols-2">
                    <?php echo csrf_field(); ?>
                    <input type="text" name="company" placeholder="Company *" required maxlength="120"
                           class="rounded-xl border border-white/10 bg-ink-800 px-4 py-2.5 text-white placeholder:text-slate-500 focus:border-brand-400 focus:outline-none">
                    <input type="text" name="position" placeholder="Position *" required maxlength="120"
                           class="rounded-xl border border-white/10 bg-ink-800 px-4 py-2.5 text-white placeholder:text-slate-500 focus:border-brand-400 focus:outline-none">
                    <input type="date" name="start_date" placeholder="Start"
                           class="rounded-xl border border-white/10 bg-ink-800 px-4 py-2.5 text-white focus:border-brand-400 focus:outline-none">
                    <input type="date" name="end_date"
                           class="rounded-xl border border-white/10 bg-ink-800 px-4 py-2.5 text-white focus:border-brand-400 focus:outline-none">
                    <div class="sm:col-span-2">
                        <div class="mb-2 flex items-center justify-between">
                            <label class="text-sm font-medium text-slate-300">What did you build / achieve?</label>
                            <button type="button" id="ai-toggle" class="text-xs font-semibold text-brand-300 hover:text-brand-200">✨ AI assist</button>
                        </div>
                        <div id="ai-panel" class="mb-3 hidden rounded-xl border border-brand-500/30 bg-brand-500/10 p-4">
                            <p class="text-xs text-slate-400">Describe the role in plain words — e.g. <em>"support engineer at a bank, fixed APIs and trained staff"</em> — and we'll draft a polished CV description for you.</p>
                            <textarea id="ai-prompt" rows="2" maxlength="1000" placeholder="e.g. Junior developer at Acme — built REST APIs in Laravel, deployed to AWS, mentored two interns"
                                      class="mt-2 w-full rounded-xl border border-white/10 bg-ink-800 px-4 py-2.5 text-sm text-white placeholder:text-slate-500 focus:border-brand-400 focus:outline-none"></textarea>
                            <div class="mt-2 flex items-center gap-3">
                                <button type="button" id="ai-generate" class="rounded-lg bg-brand-600 px-4 py-2 text-xs font-semibold text-white hover:bg-brand-500">Generate description</button>
                                <span id="ai-status" class="text-xs text-slate-400"></span>
                            </div>
                        </div>
                        <textarea id="exp-description" name="description" rows="2" maxlength="2000"
                                  class="w-full rounded-xl border border-white/10 bg-ink-800 px-4 py-2.5 text-white placeholder:text-slate-500 focus:border-brand-400 focus:outline-none"></textarea>
                    </div>
                    <label class="flex items-center gap-2 text-sm text-slate-400 sm:col-span-2">
                        <input type="checkbox" name="is_current" value="1" class="h-4 w-4 rounded border-white/20 bg-ink-800 text-brand-500">
                        I currently work here
                    </label>
                    <button class="rounded-xl bg-brand-600 px-6 py-2.5 text-sm font-semibold text-white hover:bg-brand-500 sm:w-fit">+ Add experience</button>
                </form>
            </div>
            
            <div class="glass mt-6 rounded-3xl p-8" data-reveal>
                <h2 class="text-xl font-bold text-white">🎓 Education</h2>
                <div class="mt-4 space-y-3">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $member->educations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $edu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="flex items-start justify-between gap-4 rounded-xl border border-white/10 bg-ink-800/60 p-4">
                            <div>
                                <p class="font-semibold text-white"><?php echo e($edu->degree ?? 'Study'); ?> <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($edu->field): ?>· <?php echo e($edu->field); ?> <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></p>
                                <p class="mt-0.5 text-xs text-slate-500"><?php echo e($edu->institution); ?> · <?php echo e($edu->start_year ?? '?'); ?>–<?php echo e($edu->is_current ? 'Present' : ($edu->end_year ?? '?')); ?></p>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($edu->description): ?><p class="mt-2 text-sm text-slate-400"><?php echo e(Str::limit($edu->description, 160)); ?></p><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                            <form method="POST" action="<?php echo e(route('dashboard.cv.education.delete', $edu)); ?>">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button class="text-sm text-slate-500 transition hover:text-rose-400">Delete</button>
                            </form>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <p class="text-sm text-slate-500">No education entries yet.</p>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <form method="POST" action="<?php echo e(route('dashboard.cv.education')); ?>" class="mt-6 grid gap-4 sm:grid-cols-2">
                    <?php echo csrf_field(); ?>
                    <input type="text" name="institution" placeholder="Institution *" required maxlength="160"
                           class="rounded-xl border border-white/10 bg-ink-800 px-4 py-2.5 text-white placeholder:text-slate-500 focus:border-brand-400 focus:outline-none">
                    <input type="text" name="degree" placeholder="Degree / diploma" maxlength="160"
                           class="rounded-xl border border-white/10 bg-ink-800 px-4 py-2.5 text-white placeholder:text-slate-500 focus:border-brand-400 focus:outline-none">
                    <input type="text" name="field" placeholder="Field of study" maxlength="160"
                           class="rounded-xl border border-white/10 bg-ink-800 px-4 py-2.5 text-white placeholder:text-slate-500 focus:border-brand-400 focus:outline-none">
                    <div class="grid grid-cols-2 gap-3">
                        <input type="number" name="start_year" placeholder="From (year)" min="1950" max="2100"
                               class="rounded-xl border border-white/10 bg-ink-800 px-4 py-2.5 text-white placeholder:text-slate-500 focus:border-brand-400 focus:outline-none">
                        <input type="number" name="end_year" placeholder="To (year)" min="1950" max="2100"
                               class="rounded-xl border border-white/10 bg-ink-800 px-4 py-2.5 text-white placeholder:text-slate-500 focus:border-brand-400 focus:outline-none">
                    </div>
                    <label class="flex items-center gap-2 text-sm text-slate-400 sm:col-span-2">
                        <input type="checkbox" name="is_current" value="1" class="h-4 w-4 rounded border-white/20 bg-ink-800 text-brand-500">
                        I currently study here
                    </label>
                    <button class="rounded-xl bg-brand-600 px-6 py-2.5 text-sm font-semibold text-white hover:bg-brand-500 sm:w-fit">+ Add education</button>
                </form>
            </div>
            
            <div class="glass mt-6 rounded-3xl p-8" data-reveal>
                <h2 class="text-xl font-bold text-white">🏅 Certifications</h2>
                <div class="mt-4 space-y-3">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $member->certifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cert): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="flex items-start justify-between gap-4 rounded-xl border border-white/10 bg-ink-800/60 p-4">
                            <div>
                                <p class="font-semibold text-white"><?php echo e($cert->name); ?></p>
                                <p class="mt-0.5 text-xs text-slate-500">
                                    <?php echo e($cert->issuer); ?> <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($cert->issue_date): ?>· <?php echo e(optional($cert->issue_date)->format('M Y')); ?><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </p>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($cert->credential_url): ?><a href="<?php echo e($cert->credential_url); ?>" target="_blank" rel="noopener" class="mt-1 inline-block text-xs font-semibold text-brand-300 hover:underline">Verify credential ↗</a><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                            <form method="POST" action="<?php echo e(route('dashboard.cv.certification.delete', $cert)); ?>">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button class="text-sm text-slate-500 transition hover:text-rose-400">Delete</button>
                            </form>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <p class="text-sm text-slate-500">No certifications yet.</p>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <form method="POST" action="<?php echo e(route('dashboard.cv.certification')); ?>" class="mt-6 grid gap-4 sm:grid-cols-2">
                    <?php echo csrf_field(); ?>
                    <input type="text" name="name" placeholder="Certification name *" required maxlength="160"
                           class="rounded-xl border border-white/10 bg-ink-800 px-4 py-2.5 text-white placeholder:text-slate-500 focus:border-brand-400 focus:outline-none">
                    <input type="text" name="issuer" placeholder="Issuer" maxlength="160"
                           class="rounded-xl border border-white/10 bg-ink-800 px-4 py-2.5 text-white placeholder:text-slate-500 focus:border-brand-400 focus:outline-none">
                    <input type="date" name="issue_date"
                           class="rounded-xl border border-white/10 bg-ink-800 px-4 py-2.5 text-white focus:border-brand-400 focus:outline-none">
                    <input type="url" name="credential_url" placeholder="Credential URL"
                           class="rounded-xl border border-white/10 bg-ink-800 px-4 py-2.5 text-white placeholder:text-slate-500 focus:border-brand-400 focus:outline-none">
                    <button class="rounded-xl bg-brand-600 px-6 py-2.5 text-sm font-semibold text-white hover:bg-brand-500 sm:w-fit">+ Add certification</button>
                </form>
            </div>

            
            <?php
                $currentSkills = collect($member->skills ?? [])->map(fn ($s) => trim((string) $s))->filter()->values();
                $presetValues = collect($presetSkills)->flatten();
                $customOnly = $currentSkills->reject(fn ($s) => $presetValues->contains($s))->implode(', ');
            ?>
            <div class="glass mt-6 rounded-3xl p-8" data-reveal>
                <h2 class="text-xl font-bold text-white">🛠 Skills</h2>
                <p class="mt-1 text-sm text-slate-400">Tick the skills you have, or type your own below. Shown on your CV and profile.</p>

                <form method="POST" action="<?php echo e(route('dashboard.cv.skills')); ?>" class="mt-5">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>
                    <div class="space-y-5">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $presetSkills; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $group => $skills): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div>
                                <p class="mb-2 text-xs font-bold uppercase tracking-wider text-slate-500"><?php echo e($group); ?></p>
                                <div class="flex flex-wrap gap-2">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $skills; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $skill): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <label class="cursor-pointer">
                                            <input type="checkbox" name="skills[]" value="<?php echo e($skill); ?>"
                                                   <?php if($currentSkills->contains($skill)): echo 'checked'; endif; ?> class="peer sr-only">
                                            <span class="inline-block rounded-full border border-white/10 bg-ink-800/60 px-3.5 py-1.5 text-sm text-slate-300 transition peer-checked:border-brand-400 peer-checked:bg-brand-500/20 peer-checked:text-brand-200 peer-checked:font-semibold hover:border-white/25">
                                                <?php echo e($skill); ?>

                                            </span>
                                        </label>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <div class="mt-6">
                        <label for="custom_skills" class="mb-1.5 block text-sm font-medium text-slate-300">Add your own <span class="text-slate-500">(comma separated — anything not listed above)</span></label>
                        <input type="text" id="custom_skills" name="custom_skills" value="<?php echo e(old('custom_skills', $customOnly)); ?>" maxlength="500"
                               placeholder="e.g. Odoo, SAP, Custom CRM development"
                               class="w-full rounded-xl border border-white/10 bg-ink-800 px-4 py-3 text-white placeholder:text-slate-500 focus:border-brand-400 focus:outline-none">
                    </div>

                    <button class="mt-5 rounded-xl bg-brand-600 px-6 py-2.5 text-sm font-semibold text-white hover:bg-brand-500">Save skills</button>
                </form>
            </div>
        </div>
    </section>

    <?php $__env->startPush('scripts'); ?>
    <script>
        (function () {
            const toggle = document.getElementById('ai-toggle');
            const panel = document.getElementById('ai-panel');
            const btn = document.getElementById('ai-generate');
            const prompt = document.getElementById('ai-prompt');
            const status = document.getElementById('ai-status');
            const output = document.getElementById('exp-description');
            const company = document.querySelector('input[name="company"]');
            const position = document.querySelector('input[name="position"]');
            if (!toggle || !btn) return;

            toggle.addEventListener('click', () => panel.classList.toggle('hidden'));

            btn.addEventListener('click', async () => {
                btn.disabled = true;
                status.textContent = 'Generating…';
                try {
                    const res = await fetch('<?php echo e(route('dashboard.cv.ai')); ?>', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        },
                        body: JSON.stringify({
                            prompt: prompt.value,
                            company: company ? company.value : '',
                            position: position ? position.value : '',
                        }),
                    });
                    const data = await res.json();
                    if (!res.ok || !data.description) {
                        status.textContent = data.message || 'Generation failed — try again.';
                    } else {
                        output.value = data.description;
                        status.textContent = 'Done — edit freely before saving.';
                    }
                } catch (e) {
                    status.textContent = 'Network error — try again.';
                } finally {
                    btn.disabled = false;
                }
            });
        })();
    </script>
    <?php $__env->stopPush(); ?>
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
<?php /**PATH C:\xampp\htdocs\mykaeltech_site\resources\views\dashboard\cv.blade.php ENDPATH**/ ?>