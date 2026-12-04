<x-app-layout>
    <x-slot name="title">Order {{ $order->order_number }}</x-slot>

    <section class="bg-glow">
        <div class="page-shell page-section max-w-3xl">
            <div class="glass rounded-3xl p-8 text-center">
                @if ($order->payment_status === 'paid')
                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-emerald-500/20 text-3xl">✅</div>
                    <h1 class="mt-4 text-2xl font-extrabold text-white">Payment confirmed!</h1>
                    <p class="mt-2 text-slate-400">Thanks {{ $order->customer_name }}, your order is being prepared.</p>
                @elseif ($order->payment_status === 'failed')
                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-rose-500/20 text-3xl">❌</div>
                    <h1 class="mt-4 text-2xl font-extrabold text-white">Payment failed</h1>
                    <p class="mt-2 text-slate-400">Your order was saved but payment didn't go through. Contact us if you need help.</p>
                @else
                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-amber-500/20 text-3xl">⏳</div>
                    <h1 class="mt-4 text-2xl font-extrabold text-white">Awaiting payment</h1>
                    <p class="mt-2 text-slate-400">Complete your payment to confirm this order.</p>
                @endif

                <p class="mt-4 font-mono text-sm text-slate-500">Order #{{ $order->order_number }}</p>

                <div class="mt-6 inline-flex items-center gap-2 rounded-full px-4 py-1.5 text-sm font-semibold {{ $order->payment_status === 'paid' ? 'bg-emerald-500/15 text-emerald-300' : ($order->payment_status === 'failed' ? 'bg-rose-500/15 text-rose-300' : 'bg-amber-500/15 text-amber-300') }}">
                    Payment: {{ ucfirst($order->payment_status) }} · Order: {{ ucfirst($order->status) }}
                </div>
            </div>

            <div class="glass mt-6 rounded-3xl p-7">
                <h2 class="font-bold text-white">Items</h2>
                <div class="mt-4 divide-y divide-white/5">
                    @foreach ($order->items as $item)
                        <div class="flex items-center gap-4 py-3">
                            <div class="h-12 w-12 rounded-lg bg-ink-800 bg-cover bg-center" style="background-image:url('{{ $item->product_image ? asset('uploads/products/'.$item->product_image) : '' }}')"></div>
                            <div class="flex-1">
                                <p class="font-semibold text-white">{{ $item->product_name }}</p>
                                <p class="text-xs text-slate-500">{{ $item->quantity }} × {{ $order->currency }} {{ number_format((float) $item->unit_price, 2) }}</p>
                            </div>
                            <span class="font-semibold text-white">{{ $order->currency }} {{ number_format((float) $item->unit_price * $item->quantity, 2) }}</span>
                        </div>
                    @endforeach
                </div>
                <div class="mt-4 space-y-1 border-t border-white/10 pt-4 text-sm">
                    <div class="flex justify-between text-slate-400"><span>Subtotal</span><span>{{ $order->currency }} {{ number_format((float) $order->subtotal, 2) }}</span></div>
                    <div class="flex justify-between text-slate-400"><span>Shipping</span><span>{{ $order->currency }} {{ number_format((float) $order->shipping_fee, 2) }}</span></div>
                    <div class="flex justify-between pt-2 text-lg font-bold text-white"><span>Total</span><span>{{ $order->currency }} {{ number_format((float) $order->total, 2) }}</span></div>
                </div>
            </div>

            <div class="glass mt-6 rounded-3xl p-7">
                <h2 class="font-bold text-white">Delivery to</h2>
                <p class="mt-2 text-sm text-slate-400">
                    {{ $order->customer_name }}<br>
                    {{ $order->address }}@if($order->city), {{ $order->city }}@endif @if($order->state_region), {{ $order->state_region }}@endif @if($order->country), {{ $order->country }}@endif<br>
                    @if($order->customer_phone){{ $order->customer_phone }}<br>@endif
                    {{ $order->customer_email }}
                </p>
                @if ($order->tracking_number)
                    <p class="mt-3 text-sm"><span class="text-slate-400">Tracking:</span> <span class="font-mono font-semibold text-brand-300">{{ $order->tracking_number }}</span></p>
                @endif
            </div>

            <div class="mt-8 text-center">
                <a href="{{ route('marketplace') }}" class="btn btn-primary">Continue shopping</a>
            </div>
        </div>
    </section>
</x-app-layout>
