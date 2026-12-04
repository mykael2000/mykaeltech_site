<x-app-layout>
    <x-slot name="title">Your Cart</x-slot>

    <section class="bg-glow">
        <div class="page-shell page-section max-w-4xl">
            <h1 class="text-3xl font-extrabold text-white">Your cart</h1>

            @if ($items->isEmpty())
                <div class="glass mt-8 rounded-3xl p-10 text-center">
                    <p class="text-lg text-slate-400">Your cart is empty.</p>
                    <a href="{{ route('marketplace') }}" class="btn btn-primary mt-6 inline-block">Browse marketplace</a>
                </div>
            @else
                <form method="POST" action="{{ route('marketplace.cart.update') }}" class="mt-6">
                    @csrf
                    <div class="glass divide-y divide-white/5 rounded-3xl">
                        @foreach ($items as $item)
                            @php $p = $item['product']; @endphp
                            <div class="flex items-center gap-4 p-5">
                                <div class="h-20 w-20 shrink-0 rounded-xl bg-ink-800 bg-cover bg-center" style="background-image:url('{{ $p->image_url ?? '' }}')"></div>
                                <div class="min-w-0 flex-1">
                                    <a href="{{ route('marketplace.product', $p->slug) }}" class="font-semibold text-white hover:text-brand-300">{{ $p->name }}</a>
                                    <p class="mt-0.5 text-sm text-slate-400">{{ $p->currency }} {{ number_format((float) $p->price, 2) }} each</p>
                                </div>
                                <input type="number" name="qty[{{ $p->id }}]" value="{{ $item['qty'] }}" min="0" max="{{ $p->stock_qty ?? 99 }}"
                                       class="input w-20 text-center">
                                <span class="w-28 text-right font-semibold text-white">{{ $p->currency }} {{ number_format($item['line_total'], 2) }}</span>
                                <button form="rm-{{ $p->id }}" class="text-slate-500 transition hover:text-rose-400" title="Remove">✕</button>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-6 flex flex-col items-end gap-4">
                        <div class="glass w-full max-w-xs rounded-2xl p-5">
                            <div class="flex justify-between text-sm text-slate-400"><span>Subtotal</span><span>{{ $items->first()->product->currency }} {{ number_format($subtotal, 2) }}</span></div>
                            <div class="mt-1 flex justify-between text-sm text-slate-400"><span>Shipping</span><span>Calculated at checkout</span></div>
                            <div class="mt-3 flex justify-between border-t border-white/10 pt-3 text-lg font-bold text-white"><span>Total</span><span>{{ $items->first()->product->currency }} {{ number_format($subtotal, 2) }}</span></div>
                        </div>
                        <div class="flex gap-3">
                            <button class="rounded-xl border border-white/15 px-6 py-3 text-sm font-semibold text-white transition hover:bg-white/5">Update quantities</button>
                            <a href="{{ route('marketplace.checkout') }}" class="btn btn-primary px-8">Checkout</a>
                        </div>
                    </div>
                </form>
                @foreach ($items as $item)
                    <form id="rm-{{ $item['product']->id }}" method="POST" action="{{ route('marketplace.cart.remove', $item['product']->id) }}">@csrf @method('DELETE')</form>
                @endforeach
            @endif
        </div>
    </section>
</x-app-layout>
