@extends('admin.layout')

@section('title', 'Marketplace Orders')

@section('content')
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-white">🧾 Orders</h1>
        <a href="{{ route('admin.marketplace.dashboard') }}" class="text-sm text-slate-400 hover:text-white">← Marketplace</a>
    </div>

    <form method="GET" class="mt-6 flex flex-wrap gap-3">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Search order #, name, email…" class="w-64 rounded-xl border border-white/10 bg-black/40 px-4 py-2.5 text-sm text-white focus:border-indigo-400 focus:outline-none">
        <select name="status" class="rounded-xl border border-white/10 bg-black/40 px-4 py-2.5 text-sm text-white focus:border-indigo-400 focus:outline-none">
            <option value="">All statuses</option>
            @foreach (['pending','processing','shipped','delivered','cancelled'] as $s)
                <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
        <select name="payment" class="rounded-xl border border-white/10 bg-black/40 px-4 py-2.5 text-sm text-white focus:border-indigo-400 focus:outline-none">
            <option value="">All payments</option>
            @foreach (['pending','paid','failed'] as $s)
                <option value="{{ $s }}" @selected(request('payment') === $s)>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
        <button class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-500">Filter</button>
    </form>

    <div class="mt-4 overflow-x-auto rounded-2xl border border-white/10 bg-white/5">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-white/10 text-xs uppercase tracking-wider text-slate-500">
                <tr><th class="px-4 py-3">Order</th><th class="px-4 py-3">Customer</th><th class="px-4 py-3">Items</th><th class="px-4 py-3">Total</th><th class="px-4 py-3">Payment</th><th class="px-4 py-3">Status</th><th class="px-4 py-3">Date</th><th class="px-4 py-3"></th></tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @forelse ($orders as $order)
                    <tr class="hover:bg-white/5">
                        <td class="px-4 py-3 font-mono text-xs text-slate-300">{{ $order->order_number }}</td>
                        <td class="px-4 py-3 text-slate-300">{{ $order->customer_name }}<br><span class="text-xs text-slate-500">{{ $order->customer_email }}</span></td>
                        <td class="px-4 py-3 text-slate-400">{{ $order->items->sum('quantity') }}</td>
                        <td class="px-4 py-3 font-semibold text-white">{{ $order->currency }} {{ number_format((float) $order->total, 2) }}</td>
                        <td class="px-4 py-3"><span class="rounded-full px-2 py-0.5 text-xs font-semibold {{ $order->payment_status === 'paid' ? 'bg-emerald-500/15 text-emerald-300' : ($order->payment_status === 'failed' ? 'bg-rose-500/15 text-rose-300' : 'bg-amber-500/15 text-amber-300') }}">{{ ucfirst($order->payment_status) }}</span></td>
                        <td class="px-4 py-3 text-slate-300">{{ ucfirst($order->status) }}</td>
                        <td class="px-4 py-3 text-xs text-slate-500">{{ $order->created_at->format('M j, Y H:i') }}</td>
                        <td class="px-4 py-3 text-right"><a href="{{ route('admin.marketplace.orders.show', $order) }}" class="text-indigo-300 hover:underline">Manage</a></td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="px-4 py-6 text-center text-slate-500">No orders found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $orders->links() }}</div>
@endsection
