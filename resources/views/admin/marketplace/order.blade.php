@extends('admin.layout')

@section('title', 'Order '.$order->order_number)

@section('content')
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-white">🧾 {{ $order->order_number }}</h1>
        <a href="{{ route('admin.marketplace.orders') }}" class="text-sm text-slate-400 hover:text-white">← All orders</a>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-3">
        {{-- Items + totals --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="rounded-2xl border border-white/10 bg-white/5 p-6">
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

            {{-- Customer --}}
            <div class="rounded-2xl border border-white/10 bg-white/5 p-6">
                <h2 class="font-bold text-white">Customer & delivery</h2>
                <div class="mt-3 space-y-1 text-sm text-slate-400">
                    <p><span class="text-slate-300">{{ $order->customer_name }}</span> · {{ $order->customer_email }}@if($order->customer_phone) · {{ $order->customer_phone }}@endif</p>
                    <p>{{ $order->address }}@if($order->city), {{ $order->city }}@endif @if($order->state_region), {{ $order->state_region }}@endif @if($order->country), {{ $order->country }}@endif</p>
                    @if ($order->notes)<p class="mt-2 rounded-lg bg-white/5 p-3 text-xs">{{ $order->notes }}</p>@endif
                    @if ($order->user)<p class="mt-1 text-xs text-slate-500">Registered user: {{ $order->user->email }}</p>@endif
                </div>
            </div>
        </div>

        {{-- Manage --}}
        <div class="space-y-6">
            <div class="rounded-2xl border border-white/10 bg-white/5 p-6">
                <h2 class="font-bold text-white">Payment</h2>
                <div class="mt-3 space-y-2 text-sm">
                    <p class="flex justify-between"><span class="text-slate-400">Status</span><span class="font-semibold {{ $order->payment_status === 'paid' ? 'text-emerald-300' : ($order->payment_status === 'failed' ? 'text-rose-300' : 'text-amber-300') }}">{{ ucfirst($order->payment_status) }}</span></p>
                    <p class="flex justify-between"><span class="text-slate-400">Reference</span><span class="font-mono text-xs text-slate-300">{{ $order->paystack_reference ?? '—' }}</span></p>
                    <p class="flex justify-between"><span class="text-slate-400">Placed</span><span class="text-slate-300">{{ $order->created_at->format('M j, Y H:i') }}</span></p>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.marketplace.orders.update', $order) }}" class="rounded-2xl border border-white/10 bg-white/5 p-6">
                @csrf @method('PUT')
                <h2 class="font-bold text-white">Update order</h2>
                <div class="mt-4 space-y-4">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-slate-300">Order status</label>
                        <select name="status" class="w-full rounded-xl border border-white/10 bg-black/40 px-4 py-2.5 text-sm text-white focus:border-indigo-400 focus:outline-none">
                            @foreach (['pending','processing','shipped','delivered','cancelled'] as $s)
                                <option value="{{ $s }}" @selected($order->status === $s)>{{ ucfirst($s) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-slate-300">Tracking number <span class="text-slate-500">(when shipped)</span></label>
                        <input type="text" name="tracking_number" value="{{ $order->tracking_number }}" maxlength="120" class="w-full rounded-xl border border-white/10 bg-black/40 px-4 py-2.5 text-sm text-white focus:border-indigo-400 focus:outline-none">
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-slate-300">Payment status</label>
                        <select name="payment_status" class="w-full rounded-xl border border-white/10 bg-black/40 px-4 py-2.5 text-sm text-white focus:border-indigo-400 focus:outline-none">
                            @foreach (['pending','paid','failed'] as $s)
                                <option value="{{ $s }}" @selected($order->payment_status === $s)>{{ ucfirst($s) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-slate-300">Admin note <span class="text-slate-500">(appended)</span></label>
                        <input type="text" name="notes" maxlength="2000" class="w-full rounded-xl border border-white/10 bg-black/40 px-4 py-2.5 text-sm text-white focus:border-indigo-400 focus:outline-none" placeholder="e.g. Dispatched via GIGL">
                    </div>
                    <button class="w-full rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-500">Save changes</button>
                </div>
            </form>
        </div>
    </div>
@endsection
