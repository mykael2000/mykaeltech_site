@extends('admin.layout')

@section('title', 'Marketplace Products')

@section('content')
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-white">📦 Products</h1>
        <a href="{{ route('admin.marketplace.dashboard') }}" class="text-sm text-slate-400 hover:text-white">← Marketplace</a>
    </div>

    {{-- Create --}}
    <details class="mt-6 rounded-2xl border border-indigo-500/30 bg-indigo-500/5">
        <summary class="cursor-pointer px-6 py-4 text-sm font-bold text-indigo-300">+ Add new product</summary>
        <form method="POST" action="{{ route('admin.marketplace.products.store') }}" enctype="multipart/form-data" class="grid gap-4 border-t border-white/10 p-6 sm:grid-cols-2">
            @csrf
            <input type="text" name="name" placeholder="Product name *" required maxlength="160" class="rounded-xl border border-white/10 bg-black/40 px-4 py-2.5 text-sm text-white focus:border-indigo-400 focus:outline-none">
            <select name="category_id" class="rounded-xl border border-white/10 bg-black/40 px-4 py-2.5 text-sm text-white focus:border-indigo-400 focus:outline-none">
                <option value="">No category</option>
                @foreach ($categories as $cat)<option value="{{ $cat->id }}">{{ $cat->name }}</option>@endforeach
            </select>
            <input type="text" name="slug" placeholder="Slug (auto if blank)" maxlength="180" class="rounded-xl border border-white/10 bg-black/40 px-4 py-2.5 text-sm text-white focus:border-indigo-400 focus:outline-none">
            <input type="text" name="short_description" placeholder="Short description" maxlength="500" class="rounded-xl border border-white/10 bg-black/40 px-4 py-2.5 text-sm text-white focus:border-indigo-400 focus:outline-none">
            <div class="grid grid-cols-3 gap-3">
                <input type="number" name="price" placeholder="Price *" step="0.01" min="0" required class="rounded-xl border border-white/10 bg-black/40 px-4 py-2.5 text-sm text-white focus:border-indigo-400 focus:outline-none">
                <input type="number" name="compare_price" placeholder="Was price" step="0.01" min="0" class="rounded-xl border border-white/10 bg-black/40 px-4 py-2.5 text-sm text-white focus:border-indigo-400 focus:outline-none">
                <input type="text" name="currency" value="NGN" maxlength="3" class="rounded-xl border border-white/10 bg-black/40 px-4 py-2.5 text-sm text-white focus:border-indigo-400 focus:outline-none" title="Currency code">
            </div>
            <input type="number" name="stock_qty" placeholder="Stock qty (blank = unlimited)" min="0" class="rounded-xl border border-white/10 bg-black/40 px-4 py-2.5 text-sm text-white focus:border-indigo-400 focus:outline-none">
            <textarea name="description" rows="3" placeholder="Full description" maxlength="10000" class="rounded-xl border border-white/10 bg-black/40 px-4 py-2.5 text-sm text-white focus:border-indigo-400 focus:outline-none sm:col-span-2"></textarea>
            <div>
                <label class="mb-1 block text-xs text-slate-400">Image</label>
                <input type="file" name="image" accept="image/*" class="w-full text-sm text-slate-400 file:mr-3 file:rounded-lg file:border-0 file:bg-indigo-600 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white hover:file:bg-indigo-500">
            </div>
            <div class="flex items-end gap-5 pb-1">
                <label class="flex items-center gap-2 text-sm text-slate-300"><input type="checkbox" name="is_active" value="1" checked class="text-indigo-500"> Active</label>
                <label class="flex items-center gap-2 text-sm text-slate-300"><input type="checkbox" name="is_featured" value="1" class="text-indigo-500"> Featured</label>
            </div>
            <button class="rounded-xl bg-indigo-600 px-6 py-2.5 text-sm font-semibold text-white hover:bg-indigo-500 sm:col-span-2 sm:w-fit">Create product</button>
        </form>
    </details>

    {{-- List --}}
    <div class="mt-6 space-y-3">
        @forelse ($products as $product)
            <details class="rounded-2xl border border-white/10 bg-white/5">
                <summary class="flex cursor-pointer items-center gap-4 px-5 py-4">
                    <div class="h-12 w-12 shrink-0 rounded-lg bg-ink-800 bg-cover bg-center" style="background-image:url('{{ $product->image_url ?? '' }}')"></div>
                    <div class="min-w-0 flex-1">
                        <p class="font-semibold text-white">{{ $product->name }}</p>
                        <p class="text-xs text-slate-500">{{ $product->category?->name ?? 'No category' }} · {{ $product->currency }} {{ number_format((float) $product->price, 2) }} · stock: {{ $product->stock_qty ?? '∞' }}</p>
                    </div>
                    <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $product->is_active ? 'bg-emerald-500/15 text-emerald-300' : 'bg-slate-500/15 text-slate-400' }}">{{ $product->is_active ? 'Active' : 'Hidden' }}</span>
                    @if ($product->is_featured)<span class="rounded-full bg-amber-500/15 px-2.5 py-1 text-xs font-semibold text-amber-300">Featured</span>@endif
                </summary>

                <form method="POST" action="{{ route('admin.marketplace.products.update', $product) }}" enctype="multipart/form-data" class="grid gap-4 border-t border-white/10 p-5 sm:grid-cols-2">
                    @csrf @method('PUT')
                    <input type="text" name="name" value="{{ $product->name }}" required maxlength="160" class="rounded-xl border border-white/10 bg-black/40 px-4 py-2.5 text-sm text-white focus:border-indigo-400 focus:outline-none">
                    <select name="category_id" class="rounded-xl border border-white/10 bg-black/40 px-4 py-2.5 text-sm text-white focus:border-indigo-400 focus:outline-none">
                        <option value="">No category</option>
                        @foreach ($categories as $cat)<option value="{{ $cat->id }}" @selected($product->category_id === $cat->id)>{{ $cat->name }}</option>@endforeach
                    </select>
                    <input type="text" name="slug" value="{{ $product->slug }}" maxlength="180" class="rounded-xl border border-white/10 bg-black/40 px-4 py-2.5 text-sm text-white focus:border-indigo-400 focus:outline-none">
                    <input type="text" name="short_description" value="{{ $product->short_description }}" maxlength="500" class="rounded-xl border border-white/10 bg-black/40 px-4 py-2.5 text-sm text-white focus:border-indigo-400 focus:outline-none">
                    <div class="grid grid-cols-3 gap-3">
                        <input type="number" name="price" value="{{ $product->price }}" step="0.01" min="0" required class="rounded-xl border border-white/10 bg-black/40 px-4 py-2.5 text-sm text-white focus:border-indigo-400 focus:outline-none">
                        <input type="number" name="compare_price" value="{{ $product->compare_price }}" step="0.01" min="0" class="rounded-xl border border-white/10 bg-black/40 px-4 py-2.5 text-sm text-white focus:border-indigo-400 focus:outline-none">
                        <input type="text" name="currency" value="{{ $product->currency }}" maxlength="3" class="rounded-xl border border-white/10 bg-black/40 px-4 py-2.5 text-sm text-white focus:border-indigo-400 focus:outline-none">
                    </div>
                    <input type="number" name="stock_qty" value="{{ $product->stock_qty }}" min="0" class="rounded-xl border border-white/10 bg-black/40 px-4 py-2.5 text-sm text-white focus:border-indigo-400 focus:outline-none" placeholder="Stock (blank = unlimited)">
                    <textarea name="description" rows="3" maxlength="10000" class="rounded-xl border border-white/10 bg-black/40 px-4 py-2.5 text-sm text-white focus:border-indigo-400 focus:outline-none sm:col-span-2">{{ $product->description }}</textarea>
                    <div>
                        <label class="mb-1 block text-xs text-slate-400">Replace image</label>
                        <input type="file" name="image" accept="image/*" class="w-full text-sm text-slate-400 file:mr-3 file:rounded-lg file:border-0 file:bg-indigo-600 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white hover:file:bg-indigo-500">
                        @if ($product->image)
                            <label class="mt-2 flex items-center gap-2 text-xs text-rose-300"><input type="checkbox" name="remove_image" value="1" class="text-rose-500"> Remove current image</label>
                        @endif
                    </div>
                    <div class="flex items-end gap-5 pb-1">
                        <label class="flex items-center gap-2 text-sm text-slate-300"><input type="checkbox" name="is_active" value="1" @checked($product->is_active) class="text-indigo-500"> Active</label>
                        <label class="flex items-center gap-2 text-sm text-slate-300"><input type="checkbox" name="is_featured" value="1" @checked($product->is_featured) class="text-indigo-500"> Featured</label>
                    </div>
                    <div class="flex gap-3 sm:col-span-2">
                        <button class="rounded-xl bg-indigo-600 px-6 py-2.5 text-sm font-semibold text-white hover:bg-indigo-500">Save changes</button>
                        <a href="{{ route('marketplace.product', $product->slug) }}" target="_blank" class="rounded-xl border border-white/15 px-6 py-2.5 text-sm font-semibold text-white hover:bg-white/5">View ↗</a>
                    </div>
                </form>

                <div class="border-t border-white/10 px-5 py-3">
                    <form method="POST" action="{{ route('admin.marketplace.products.destroy', $product) }}" onsubmit="return confirm('Delete {{ addslashes($product->name) }}? This cannot be undone.')">
                        @csrf @method('DELETE')
                        <button class="text-xs text-rose-400 hover:underline">Delete product</button>
                    </form>
                </div>
            </details>
        @empty
            <div class="rounded-2xl border border-white/10 bg-white/5 p-10 text-center text-slate-500">No products yet — add your first above.</div>
        @endforelse
    </div>

    <div class="mt-6">{{ $products->links() }}</div>
@endsection
