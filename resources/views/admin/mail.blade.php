@extends('admin.layout')

@section('title', 'Send Mail')

@section('content')
    <h1 class="text-2xl font-bold text-white">📧 Send bulk mail</h1>
    <p class="mt-1 text-sm text-slate-400">Email an audience group. Each recipient gets an individual message.</p>

    <form method="POST" action="{{ route('admin.mail.send') }}" class="mt-6 max-w-2xl space-y-5">
        @csrf

        <div>
            <label class="mb-1.5 block text-sm font-medium text-slate-300">Audience</label>
            <select name="audience" class="w-full rounded-xl border border-white/10 bg-black/40 px-4 py-2.5 text-sm text-white focus:border-indigo-400 focus:outline-none">
                @foreach ($audiences as $key => $label)
                    <option value="{{ $key }}" @selected(old('audience') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            @error('audience')<p class="mt-1 text-sm text-rose-400">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="mb-1.5 block text-sm font-medium text-slate-300">Subject</label>
            <input type="text" name="subject" value="{{ old('subject') }}" required maxlength="190" placeholder="e.g. Join us for this month's community event"
                   class="w-full rounded-xl border border-white/10 bg-black/40 px-4 py-2.5 text-sm text-white placeholder:text-slate-600 focus:border-indigo-400 focus:outline-none">
            @error('subject')<p class="mt-1 text-sm text-rose-400">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="mb-1.5 block text-sm font-medium text-slate-300">Message <span class="text-slate-500">(plain text — line breaks are preserved)</span></label>
            <textarea name="body" rows="10" required maxlength="20000" placeholder="Write your message here…"
                      class="w-full rounded-xl border border-white/10 bg-black/40 px-4 py-2.5 text-sm text-white placeholder:text-slate-600 focus:border-indigo-400 focus:outline-none">{{ old('body') }}</textarea>
            @error('body')<p class="mt-1 text-sm text-rose-400">{{ $message }}</p>@enderror
        </div>

        <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
            <p class="text-sm font-semibold text-white">From address</p>
            <label class="mt-3 flex items-center gap-2 text-sm text-slate-300">
                <input type="radio" name="from_mode" value="default" @checked(old('from_mode', 'default') === 'default') class="text-indigo-500">
                Default — <span class="text-slate-400">{{ $defaultFrom }}</span>
            </label>
            <label class="mt-2 flex items-center gap-2 text-sm text-slate-300">
                <input type="radio" name="from_mode" value="custom" @checked(old('from_mode') === 'custom') class="text-indigo-500">
                Custom sender
            </label>
            <div class="mt-3 grid gap-3 sm:grid-cols-2">
                <input type="email" name="from_email" value="{{ old('from_email') }}" placeholder="sender@example.com"
                       class="rounded-xl border border-white/10 bg-black/40 px-4 py-2.5 text-sm text-white placeholder:text-slate-600 focus:border-indigo-400 focus:outline-none">
                <input type="text" name="from_name" value="{{ old('from_name') }}" placeholder="Sender name (optional)" maxlength="120"
                       class="rounded-xl border border-white/10 bg-black/40 px-4 py-2.5 text-sm text-white placeholder:text-slate-600 focus:border-indigo-400 focus:outline-none">
            </div>
            @error('from_email')<p class="mt-1 text-sm text-rose-400">{{ $message }}</p>@enderror
        </div>

        <button type="submit" class="rounded-xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-indigo-500"
                onclick="return confirm('Send this email to the selected audience now?')">Send mail</button>
    </form>
@endsection
