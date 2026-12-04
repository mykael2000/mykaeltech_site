@extends('admin.layout')

@section('title', 'Site Settings')

@section('content')
    <h1 class="text-2xl font-bold text-white">⚙️ Site settings</h1>
    <p class="mt-1 text-sm text-slate-400">Key/value settings stored in the <code class="text-indigo-300">site_settings</code> table. Changes apply across the public site.</p>

    <form method="POST" action="{{ route('admin.settings.update') }}" class="mt-6 space-y-8">
        @csrf
        @method('PUT')

        @forelse ($groups as $group => $items)
            <div class="rounded-2xl border border-white/10 bg-white/5 p-6">
                <h2 class="text-sm font-bold uppercase tracking-wider text-indigo-300">{{ str($group)->replace(['_', '-'], ' ')->headline() }}</h2>
                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    @foreach ($items as $setting)
                        <div class="sm:{{ strlen($setting->key) > 40 ? 'col-span-2' : '' }}">
                            <label for="settings_{{ md5($setting->key) }}" class="mb-1 block text-xs font-medium text-slate-400">
                                {{ str($setting->key)->after('.')->replace(['_', '-'], ' ')->headline() }}
                                <span class="text-slate-600">({{ $setting->key }})</span>
                            </label>
                            @if (strlen((string) $setting->value) > 120)
                                <textarea id="settings_{{ md5($setting->key) }}" name="settings[{{ $setting->key }}]" rows="3"
                                          class="w-full rounded-xl border border-white/10 bg-black/40 px-4 py-2.5 text-sm text-white focus:border-indigo-400 focus:outline-none">{{ old('settings.'.$setting->key, $setting->value) }}</textarea>
                            @else
                                <input type="text" id="settings_{{ md5($setting->key) }}" name="settings[{{ $setting->key }}]" value="{{ old('settings.'.$setting->key, $setting->value) }}"
                                       class="w-full rounded-xl border border-white/10 bg-black/40 px-4 py-2.5 text-sm text-white focus:border-indigo-400 focus:outline-none">
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @empty
            <div class="rounded-2xl border border-white/10 bg-white/5 p-6 text-sm text-slate-400">No settings yet — add one below.</div>
        @endforelse

        <div class="rounded-2xl border border-dashed border-white/15 bg-white/[0.03] p-6">
            <h2 class="text-sm font-bold uppercase tracking-wider text-slate-300">Add a new setting</h2>
            <div class="mt-4 grid gap-4 sm:grid-cols-3">
                <input type="text" name="new_key" placeholder="key (e.g. general.hero_title)" value="{{ old('new_key') }}"
                       class="rounded-xl border border-white/10 bg-black/40 px-4 py-2.5 text-sm text-white placeholder:text-slate-600 focus:border-indigo-400 focus:outline-none">
                <input type="text" name="new_group" placeholder="group (e.g. general)" value="{{ old('new_group', 'general') }}"
                       class="rounded-xl border border-white/10 bg-black/40 px-4 py-2.5 text-sm text-white placeholder:text-slate-600 focus:border-indigo-400 focus:outline-none">
                <input type="text" name="new_value" placeholder="value" value="{{ old('new_value') }}"
                       class="rounded-xl border border-white/10 bg-black/40 px-4 py-2.5 text-sm text-white placeholder:text-slate-600 focus:border-indigo-400 focus:outline-none">
            </div>
        </div>

        <button type="submit" class="rounded-xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-indigo-500">Save settings</button>
    </form>
@endsection
