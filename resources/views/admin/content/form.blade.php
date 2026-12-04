@extends('admin.layout')

@section('title', ($item ? 'Edit' : 'New').' '.$res['label'])

@section('content')
@php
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
@endphp

<div class="max-w-3xl">
    <h1 class="mb-6 text-2xl font-bold text-white">{{ $item ? 'Edit' : 'New' }} {{ \Illuminate\Support\Str::singular($res['label']) }}</h1>

    <form method="POST" action="{{ $item ? route('admin.resource.update', [$resource, $item->id]) : route('admin.resource.store', $resource) }}" enctype="multipart/form-data" class="space-y-5 rounded-xl border border-white/10 bg-white/5 p-6">
        @csrf
        @if ($item) @method('PUT') @endif

        <div class="grid gap-5 md:grid-cols-2">
            @foreach ($res['fields'] as $field)
                @php $name = $field['name']; $type = $field['type']; $val = $value($name); @endphp

                @if ($type === 'checkbox')
                    <label class="flex items-center gap-3 rounded-lg border border-white/10 px-4 py-3 md:col-span-2">
                        <input type="hidden" name="{{ $name }}" value="0">
                        <input type="checkbox" name="{{ $name }}" value="1" {{ $val ? 'checked' : '' }} class="h-4 w-4 rounded border-slate-500">
                        <span class="text-sm text-slate-300">{{ $field['label'] }}</span>
                    </label>
                @elseif ($type === 'textarea')
                    <div class="{{ ($field['rows'] ?? 3) >= 5 ? 'md:col-span-2' : '' }}">
                        <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-400">{{ $field['label'] }} @if($field['required'] ?? false)<span class="text-red-400">*</span>@endif</label>
                        <textarea name="{{ $name }}" rows="{{ $field['rows'] ?? 3 }}" {{ ($field['required'] ?? false) ? 'required' : '' }} class="w-full rounded-lg border border-white/10 bg-black/30 px-3 py-2 text-sm text-white placeholder-slate-500 focus:border-indigo-500 focus:outline-none">{{ $val }}</textarea>
                    </div>
                @elseif ($type === 'select')
                    <div>
                        <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-400">{{ $field['label'] }}</label>
                        <select name="{{ $name }}" class="w-full rounded-lg border border-white/10 bg-black/30 px-3 py-2 text-sm text-white focus:border-indigo-500 focus:outline-none">
                            <option value="">—</option>
                            @foreach ($field['options'] as $optVal => $optLabel)
                                @php $optVal = is_int($optVal) ? $optLabel : $optVal; @endphp
                                <option value="{{ $optVal }}" {{ (string) $val === (string) $optVal ? 'selected' : '' }}>{{ $optLabel }}</option>
                            @endforeach
                        </select>
                    </div>
                @elseif ($type === 'image')
                    <div class="md:col-span-2">
                        <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-400">{{ $field['label'] }}</label>
                        @if ($item && $val)
                            <div class="mb-2 flex items-center gap-3">
                                <img src="{{ str_starts_with($val, 'http') ? $val : asset(ltrim($val, '/')) }}" class="h-16 w-16 rounded-lg border border-white/10 object-cover" alt="">
                                <span class="text-xs text-slate-500">Current image — upload a new file or paste a URL/path below to replace</span>
                            </div>
                        @endif
                        <input type="file" name="{{ $name }}" accept="image/*" class="mb-2 block w-full text-sm text-slate-400 file:mr-4 file:rounded-lg file:border-0 file:bg-indigo-600 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white hover:file:bg-indigo-500">
                        <input type="text" name="{{ $name }}_url" value="{{ old($name.'_url', $item ? '' : $val) }}" placeholder="…or image URL / path (https://… or /uploads/…)" class="w-full rounded-lg border border-white/10 bg-black/30 px-3 py-2 text-sm text-white placeholder-slate-500 focus:border-indigo-500 focus:outline-none">
                        @if (isset($field['help']))<p class="mt-1 text-xs text-slate-500">{{ $field['help'] }}</p>@endif
                    </div>
                @else
                    <div>
                        <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-400">{{ $field['label'] }} @if($field['required'] ?? false)<span class="text-red-400">*</span>@endif</label>
                        <input type="{{ $type === 'number' ? 'number' : ($type === 'email' ? 'email' : ($type === 'url' ? 'url' : ($type === 'date' ? 'date' : ($type === 'datetime' ? 'datetime-local' : 'text')))) }}"
                               name="{{ $name }}" value="{{ $val }}" {{ ($field['required'] ?? false) ? 'required' : '' }}
                               class="w-full rounded-lg border border-white/10 bg-black/30 px-3 py-2 text-sm text-white placeholder-slate-500 focus:border-indigo-500 focus:outline-none">
                        @if (isset($field['help']))<p class="mt-1 text-xs text-slate-500">{{ $field['help'] }}</p>@endif
                    </div>
                @endif
            @endforeach
        </div>

        <div class="flex gap-3 border-t border-white/10 pt-5">
            <button type="submit" class="rounded-lg bg-indigo-600 px-6 py-2.5 text-sm font-semibold text-white hover:bg-indigo-500">{{ $item ? 'Save changes' : 'Create' }}</button>
            <a href="{{ route('admin.resource.index', $resource) }}" class="rounded-lg border border-white/10 px-6 py-2.5 text-sm font-medium text-slate-300 hover:bg-white/5">Cancel</a>
        </div>
    </form>
</div>
@endsection
