<x-app-layout>
    <x-slot name="title">{{ $product->name }}</x-slot>

    <section class="bg-glow">
        <div class="page-shell page-section">
            <a href="{{ route('marketplace') }}" class="text-sm text-slate-400 transition hover:text-white">&larr; Back to marketplace</a>

            <div class="mt-6 grid gap-10 lg:grid-cols-2">
                {{-- Image --}}
                <div class="glass overflow-hidden rounded-3xl">
                    <div class="aspect-square bg-ink-800 bg-cover bg-center" style="background-image:url('{{ $product->image_url ?? '' }}')"></div>
                </div>

                {{-- Details --}}
                <div>
                    <p class="text-sm font-semibold uppercase tracking-wider text-brand-400">{{ $product->category?->name ?? 'General' }}</p>
                    <h1 class="mt-2 text-3xl font-extrabold text-white">{{ $product->name }}</h1>

                    <div class="mt-4 flex items-baseline gap-3">
                        <span class="text-3xl font-extrabold text-white">{{ $product->currency }} {{ number_format((float) $product->price, 2) }}</span>
                        @if ($product->compare_price)
                            <span class="text-lg text-slate-500 line-through">{{ $product->currency }} {{ number_format((float) $product->compare_price, 2) }}</span>
                            @php $pct = round((1 - $product->price / $product->compare_price) * 100); @endphp
                            <span class="rounded-full bg-rose-500/20 px-2.5 py-1 text-xs font-bold text-rose-300">-{{ $pct }}%</span>
                        @endif
                    </div>

                    <p class="mt-2 text-sm {{ $product->stock_qty !== null && $product->stock_qty <= 5 ? 'text-amber-400' : 'text-emerald-400' }}">
                        {{ $product->stock_qty === null ? 'In stock' : ($product->stock_qty > 0 ? $product->stock_qty.' in stock' : 'Out of stock') }}
                    </p>

                    @if ($product->short_description)
                        <p class="mt-4 text-slate-300">{{ $product->short_description }}</p>
                    @endif
                    @if ($product->description)
                        <div class="prose prose-invert mt-4 max-w-none text-sm text-slate-400">{!! nl2br(e($product->description)) !!}</div>
                    @endif

                    <form method="POST" action="{{ route('marketplace.cart.add') }}" class="mt-8 flex items-center gap-3">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="number" name="qty" value="1" min="1" max="{{ $product->stock_qty ?? 99 }}"
                               class="input w-24 text-center">
                        <button class="btn btn-primary flex-1">Add to cart</button>
                        <a href="{{ route('marketplace.cart') }}" class="rounded-xl border border-white/15 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/5">View cart</a>
                    </form>
                </div>
            </div>

            @if ($related->isNotEmpty())
                <div class="mt-16">
                    <h2 class="text-xl font-bold text-white">You may also like</h2>
                    <div class="page-grid mt-4 sm:grid-cols-2 lg:grid-cols-4">
                        @foreach ($related as $p)
                            <a href="{{ route('marketplace.product', $p->slug) }}" class="card-hover group glass overflow-hidden rounded-2xl">
                                <div class="aspect-[4/3] bg-ink-800 bg-cover bg-center" style="background-image:url('{{ $p->image_url ?? '' }}')"></div>
                                <div class="p-4">
                                    <h3 class="font-bold text-white group-hover:text-brand-300">{{ $p->name }}</h3>
                                    <p class="mt-1 font-semibold text-brand-300">{{ $p->currency }} {{ number_format((float) $p->price, 2) }}</p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
</x-app-layout>
