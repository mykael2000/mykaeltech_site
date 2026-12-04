@extends('admin.layout')

@section('title', $res['label'])

@section('content')
<div class="max-w-6xl">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-white">{{ $res['icon'] }} {{ $res['label'] }}</h1>
            <p class="mt-1 text-sm text-slate-400">{{ $items->total() }} item(s)</p>
        </div>
        <a href="{{ route('admin.resource.create', $resource) }}" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">+ Add new</a>
    </div>

    <div class="overflow-hidden rounded-xl border border-white/10 bg-white/5">
        <table class="w-full text-sm">
            <thead class="border-b border-white/10 bg-white/5 text-left text-xs uppercase tracking-wide text-slate-400">
                <tr>
                    @foreach ($res['columns'] as $col)
                        <th class="px-4 py-3 font-semibold">{{ str_replace('_', ' ', $col) }}</th>
                    @endforeach
                    <th class="px-4 py-3 text-right font-semibold">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @forelse ($items as $item)
                    <tr class="hover:bg-white/5">
                        @foreach ($res['columns'] as $col)
                            @php
                                $cell = $item->{$col} ?? null;
                                if ($col === 'is_active' || $col === 'is_published') {
                                    $display = $cell ? 'Yes' : 'No';
                                } elseif (in_array($col, ['starts_at', 'published_at'], true) && $cell) {
                                    $display = $cell->format('M j, Y');
                                } elseif ($col === 'rating' && $cell !== null) {
                                    $display = $cell.'★';
                                } elseif ($col === 'starting_price' && $cell !== null) {
                                    $display = '$'.$cell;
                                } else {
                                    $display = \Illuminate\Support\Str::limit((string) ($cell ?? '—'), 60);
                                }
                            @endphp
                            <td class="max-w-[220px] truncate px-4 py-3 text-slate-300">
                                @if ($col === 'is_active' || $col === 'is_published')
                                    <span class="rounded-full px-2 py-0.5 text-xs {{ $cell ? 'bg-emerald-500/15 text-emerald-300' : 'bg-slate-500/15 text-slate-400' }}">{{ $display }}</span>
                                @else
                                    {{ $display }}
                                @endif
                            </td>
                        @endforeach
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.resource.edit', [$resource, $item->id]) }}" class="mr-3 text-indigo-400 hover:text-indigo-300">Edit</a>
                            <form method="POST" action="{{ route('admin.resource.destroy', [$resource, $item->id]) }}" class="inline" onsubmit="return confirm('Delete this item?')">
                                @csrf @method('DELETE')
                                <button class="text-red-400 hover:text-red-300">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="{{ count($res['columns']) + 1 }}" class="px-4 py-10 text-center text-slate-500">Nothing here yet — click "Add new" to create the first {{ \Illuminate\Support\Str::singular(strtolower($res['label'])) }}.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $items->links() }}</div>
</div>
@endsection
