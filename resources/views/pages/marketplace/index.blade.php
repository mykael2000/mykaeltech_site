<x-app-layout>
    <x-slot name="title">Marketplace</x-slot>

    <section class="bg-glow">
        <div class="page-shell page-hero text-center">
            <h1 class="text-4xl font-extrabold text-white sm:text-5xl">Marketplace</h1>
            <p class="mx-auto mt-4 max-w-2xl text-lg text-slate-400">
                Tech gear, books, fashion, home essentials and more — shop from creators you trust.
            </p>
        </div>
    </section>

    <section class="page-shell page-section">
        {{-- Filters --}}
        <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('marketplace') }}" class="rounded-full px-4 py-1.5 text-sm font-semibold transition {{ ! request('category') ? 'bg-brand-600 text-white' : 'bg-white/5 text-slate-300 hover:bg-white/10' }}">All</a>
                @foreach ($categories as $cat)
                    <a href="{{ route('marketplace', ['category' => $cat->slug]) }}" class="rounded-full px-4 py-1.5 text-sm font-semibold transition {{ request('category') === $cat->slug ? 'bg-brand-600 text-white' : 'bg-white/5 text-slate-300 hover:bg-white/10' }}">{{ $cat->name }}</a>
                @endforeach
            </div>
            <form method="GET" action="{{ route('marketplace') }}" class="flex gap-2">
                @if (request('category'))<input type="hidden" name="category" value="{{ request('category') }}">@endif
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Search products…" class="input w-56">
                <button class="btn btn-primary !px-4">Search</button>
            </form>
        </div>

        {{-- Featured --}}
        @if ($featured->isNotEmpty() && ! request('q') && ! request('category'))
            <div class="mb-10">
                <h2 class="text-xl font-bold text-white">Featured</h2>
                <div class="page-grid mt-4 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($featured as $p)
                        <a href="{{ route('marketplace.product', $p->slug) }}" class="card-hover group glass overflow-hidden rounded-2xl">
                            <div class="aspect-[4/3] bg-ink-800 bg-cover bg-center" style="background-image:url('{{ $p->image_url ?? '' }}')"></div>
                            <div class="p-4">
                                <p class="text-xs text-slate-500">{{ $p->category?->name }}</p>
                                <h3 class="mt-1 font-bold text-white group-hover:text-brand-300">{{ $p->name }}</h3>
                                <p class="mt-1 font-semibold text-brand-300">{{ $p->currency }} {{ number_format((float) $p->price, 2) }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Grid --}}
        <div class="page-grid sm:grid-cols-2 lg:grid-cols-4">
            @forelse ($products as $product)
                <div class="card-hover group glass flex flex-col overflow-hidden rounded-2xl" data-reveal>
                    <a href="{{ route('marketplace.product', $product->slug) }}" class="block">
                        <div class="relative aspect-[4/3] bg-ink-800 bg-cover bg-center" style="background-image:url('{{ $product->image_url ?? '' }}')">
                            @if ($product->compare_price)
                                <span class="absolute left-3 top-3 rounded-full bg-rose-500 px-2.5 py-1 text-xs font-bold text-white">SALE</span>
                            @endif
                        </div>
                        <div class="p-4">
                            <p class="text-xs text-slate-500">{{ $product->category?->name ?? 'General' }}</p>
                            <h3 class="mt-1 font-bold text-white group-hover:text-brand-300">{{ $product->name }}</h3>
                            @if ($product->short_description)
                                <p class="mt-1 line-clamp-2 text-xs text-slate-400">{{ $product->short_description }}</p>
                            @endif
                            <div class="mt-2 flex items-baseline gap-2">
                                <span class="font-semibold text-brand-300">{{ $product->currency }} {{ number_format((float) $product->price, 2) }}</span>
                                @if ($product->compare_price)
                                    <span class="text-xs text-slate-500 line-through">{{ number_format((float) $product->compare_price, 2) }}</span>
                                @endif
                            </div>
                        </div>
                    </a>
                    <form method="POST" action="{{ route('marketplace.cart.add') }}" class="px-4 pb-4">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <button class="w-full rounded-xl bg-white/5 px-4 py-2 text-sm font-semibold text-white transition hover:bg-brand-600">+ Add to cart</button>
                    </form>
                </div>
            @empty
                <p class="text-slate-400">No products found{{ request('q') ? ' for “'.request('q').'”' : '' }} yet — check back soon.</p>
            @endforelse
        </div>

        <div class="mt-10">{{ $products->links() }}</div>
    </section>
</x-app-layout>
