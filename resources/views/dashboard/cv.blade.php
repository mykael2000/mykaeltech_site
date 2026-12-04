<x-app-layout>
    <x-slot name="title">CV Builder</x-slot>

    <section class="bg-glow">
        <div class="mx-auto max-w-4xl px-4 py-14 sm:px-6 lg:px-8">
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center" data-reveal>
                <div>
                    <h1 class="text-3xl font-extrabold text-white">CV builder</h1>
                    <p class="mt-1 text-slate-400">Fill it once — your CV lives at a shareable link and downloads as PDF.</p>
                </div>
                <div class="flex gap-3">
                    <a href="{{ route('dashboard.cv.preview') }}" target="_blank" rel="noopener" class="rounded-xl border border-white/15 bg-white/5 px-6 py-3 text-sm font-semibold text-white transition hover:bg-white/10">
                        👁 View CV
                    </a>
                    <a href="{{ route('dashboard.cv.download') }}" class="rounded-xl bg-gradient-to-r from-brand-500 to-violet-600 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-brand-500/25 transition hover:from-brand-400 hover:to-violet-500">
                        ⬇ Download my CV
                    </a>
                </div>
            </div>

            {{-- Experience --}}
            <div class="glass mt-10 rounded-3xl p-8" data-reveal>
                <h2 class="text-xl font-bold text-white">💼 Work experience</h2>
                <div class="mt-4 space-y-3">
                    @forelse ($member->experiences as $exp)
                        <div class="flex items-start justify-between gap-4 rounded-xl border border-white/10 bg-ink-800/60 p-4">
                            <div>
                                <p class="font-semibold text-white">{{ $exp->position }} · {{ $exp->company }}</p>
                                <p class="mt-0.5 text-xs text-slate-500">
                                    {{ optional($exp->start_date)->format('M Y') ?? '?' }} –
                                    {{ $exp->is_current ? 'Present' : (optional($exp->end_date)->format('M Y') ?? '?') }}
                                </p>
                                @if ($exp->is_current)<p class="mt-0.5 text-xs font-semibold text-emerald-400">● Current</p>@endif
                                @if ($exp->description)<p class="mt-2 text-sm text-slate-400">{{ Str::limit($exp->description, 180) }}</p>@endif
                            </div>
                            <form method="POST" action="{{ route('dashboard.cv.experience.delete', $exp) }}">
                                @csrf
                                @method('DELETE')
                                <button class="text-sm text-slate-500 transition hover:text-rose-400">Delete</button>
                            </form>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500">No experience yet — add your first below.</p>
                    @endforelse
                </div>

                <form method="POST" action="{{ route('dashboard.cv.experience') }}" class="mt-6 grid gap-4 sm:grid-cols-2">
                    @csrf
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
            {{-- Education --}}
            <div class="glass mt-6 rounded-3xl p-8" data-reveal>
                <h2 class="text-xl font-bold text-white">🎓 Education</h2>
                <div class="mt-4 space-y-3">
                    @forelse ($member->educations as $edu)
                        <div class="flex items-start justify-between gap-4 rounded-xl border border-white/10 bg-ink-800/60 p-4">
                            <div>
                                <p class="font-semibold text-white">{{ $edu->degree ?? 'Study' }} @if($edu->field)· {{ $edu->field }} @endif</p>
                                <p class="mt-0.5 text-xs text-slate-500">{{ $edu->institution }} · {{ $edu->start_year ?? '?' }}–{{ $edu->is_current ? 'Present' : ($edu->end_year ?? '?') }}</p>
                                @if ($edu->description)<p class="mt-2 text-sm text-slate-400">{{ Str::limit($edu->description, 160) }}</p>@endif
                            </div>
                            <form method="POST" action="{{ route('dashboard.cv.education.delete', $edu) }}">
                                @csrf
                                @method('DELETE')
                                <button class="text-sm text-slate-500 transition hover:text-rose-400">Delete</button>
                            </form>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500">No education entries yet.</p>
                    @endforelse
                </div>

                <form method="POST" action="{{ route('dashboard.cv.education') }}" class="mt-6 grid gap-4 sm:grid-cols-2">
                    @csrf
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
            {{-- Certifications --}}
            <div class="glass mt-6 rounded-3xl p-8" data-reveal>
                <h2 class="text-xl font-bold text-white">🏅 Certifications</h2>
                <div class="mt-4 space-y-3">
                    @forelse ($member->certifications as $cert)
                        <div class="flex items-start justify-between gap-4 rounded-xl border border-white/10 bg-ink-800/60 p-4">
                            <div>
                                <p class="font-semibold text-white">{{ $cert->name }}</p>
                                <p class="mt-0.5 text-xs text-slate-500">
                                    {{ $cert->issuer }} @if($cert->issue_date)· {{ optional($cert->issue_date)->format('M Y') }}@endif
                                </p>
                                @if ($cert->credential_url)<a href="{{ $cert->credential_url }}" target="_blank" rel="noopener" class="mt-1 inline-block text-xs font-semibold text-brand-300 hover:underline">Verify credential ↗</a>@endif
                            </div>
                            <form method="POST" action="{{ route('dashboard.cv.certification.delete', $cert) }}">
                                @csrf
                                @method('DELETE')
                                <button class="text-sm text-slate-500 transition hover:text-rose-400">Delete</button>
                            </form>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500">No certifications yet.</p>
                    @endforelse
                </div>

                <form method="POST" action="{{ route('dashboard.cv.certification') }}" class="mt-6 grid gap-4 sm:grid-cols-2">
                    @csrf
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

            {{-- Skills --}}
            @php
                $currentSkills = collect($member->skills ?? [])->map(fn ($s) => trim((string) $s))->filter()->values();
                $presetValues = collect($presetSkills)->flatten();
                $customOnly = $currentSkills->reject(fn ($s) => $presetValues->contains($s))->implode(', ');
            @endphp
            <div class="glass mt-6 rounded-3xl p-8" data-reveal>
                <h2 class="text-xl font-bold text-white">🛠 Skills</h2>
                <p class="mt-1 text-sm text-slate-400">Tick the skills you have, or type your own below. Shown on your CV and profile.</p>

                <form method="POST" action="{{ route('dashboard.cv.skills') }}" class="mt-5">
                    @csrf
                    @method('PUT')
                    <div class="space-y-5">
                        @foreach ($presetSkills as $group => $skills)
                            <div>
                                <p class="mb-2 text-xs font-bold uppercase tracking-wider text-slate-500">{{ $group }}</p>
                                <div class="flex flex-wrap gap-2">
                                    @foreach ($skills as $skill)
                                        <label class="cursor-pointer">
                                            <input type="checkbox" name="skills[]" value="{{ $skill }}"
                                                   @checked($currentSkills->contains($skill)) class="peer sr-only">
                                            <span class="inline-block rounded-full border border-white/10 bg-ink-800/60 px-3.5 py-1.5 text-sm text-slate-300 transition peer-checked:border-brand-400 peer-checked:bg-brand-500/20 peer-checked:text-brand-200 peer-checked:font-semibold hover:border-white/25">
                                                {{ $skill }}
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-6">
                        <label for="custom_skills" class="mb-1.5 block text-sm font-medium text-slate-300">Add your own <span class="text-slate-500">(comma separated — anything not listed above)</span></label>
                        <input type="text" id="custom_skills" name="custom_skills" value="{{ old('custom_skills', $customOnly) }}" maxlength="500"
                               placeholder="e.g. Odoo, SAP, Custom CRM development"
                               class="w-full rounded-xl border border-white/10 bg-ink-800 px-4 py-3 text-white placeholder:text-slate-500 focus:border-brand-400 focus:outline-none">
                    </div>

                    <button class="mt-5 rounded-xl bg-brand-600 px-6 py-2.5 text-sm font-semibold text-white hover:bg-brand-500">Save skills</button>
                </form>
            </div>
        </div>
    </section>

    @push('scripts')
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
                    const res = await fetch('{{ route('dashboard.cv.ai') }}', {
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
    @endpush
</x-app-layout>
