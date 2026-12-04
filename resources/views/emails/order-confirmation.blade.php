@extends('emails.layout')

@section('content')
    <h1 style="font-size:22px;margin:0 0 16px;">Order confirmed! 🎉</h1>
    <p style="font-size:15px;line-height:1.6;color:#475569;margin:0 0 8px;">
        Hi {{ $order->customer_name }}, thanks for your order. Here's your receipt:
    </p>
    <p style="font-size:13px;color:#94a3b8;margin:0 0 20px;">
        Order <strong style="color:#4f46e5;font-family:monospace;">{{ $order->order_number }}</strong> ·
        {{ $order->created_at->format('M j, Y') }} · Payment: <strong>{{ ucfirst($order->payment_status) }}</strong>
    </p>

    <table style="width:100%;border-collapse:collapse;font-size:14px;margin-bottom:20px;">
        <thead>
            <tr style="border-bottom:2px solid #e0e7ff;text-align:left;">
                <th style="padding:8px 4px;color:#64748b;font-size:11px;text-transform:uppercase;">Item</th>
                <th style="padding:8px 4px;color:#64748b;font-size:11px;text-transform:uppercase;text-align:center;">Qty</th>
                <th style="padding:8px 4px;color:#64748b;font-size:11px;text-transform:uppercase;text-align:right;">Price</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($order->items as $item)
                <tr style="border-bottom:1px solid #f1f5f9;">
                    <td style="padding:10px 4px;color:#1e293b;">{{ $item->product_name }}</td>
                    <td style="padding:10px 4px;color:#475569;text-align:center;">{{ $item->quantity }}</td>
                    <td style="padding:10px 4px;color:#1e293b;text-align:right;font-weight:600;">{{ $order->currency }} {{ number_format((float) $item->unit_price * $item->quantity, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table style="width:100%;border-collapse:collapse;font-size:14px;">
        <tr><td style="padding:4px 0;color:#64748b;">Subtotal</td><td style="padding:4px 0;text-align:right;color:#1e293b;">{{ $order->currency }} {{ number_format((float) $order->subtotal, 2) }}</td></tr>
        <tr><td style="padding:4px 0;color:#64748b;">Shipping</td><td style="padding:4px 0;text-align:right;color:#1e293b;">{{ $order->currency }} {{ number_format((float) $order->shipping_fee, 2) }}</td></tr>
        <tr><td style="padding:8px 0;border-top:2px solid #e0e7ff;color:#0f172a;font-weight:700;font-size:16px;">Total</td><td style="padding:8px 0;border-top:2px solid #e0e7ff;text-align:right;color:#0f172a;font-weight:700;font-size:16px;">{{ $order->currency }} {{ number_format((float) $order->total, 2) }}</td></tr>
    </table>

    <div style="margin-top:24px;padding:16px;background:#f8fafc;border-radius:10px;font-size:13px;color:#475569;line-height:1.7;">
        <strong style="color:#0f172a;">Delivery to:</strong><br>
        {{ $order->customer_name }}<br>
        {{ $order->address }}@if($order->city), {{ $order->city }}@endif @if($order->state_region), {{ $order->state_region }}@endif @if($order->country), {{ $order->country }}@endif
        @if($order->tracking_number)<br><br><strong style="color:#0f172a;">Tracking number:</strong> <span style="font-family:monospace;">{{ $order->tracking_number }}</span>@endif
    </div>

    <p style="text-align:center;margin-top:24px;">
        <a href="{{ route('marketplace.order', $order->order_number) }}" style="display:inline-block;background:#4f46e5;color:#fff;text-decoration:none;font-weight:600;padding:12px 28px;border-radius:10px;">View order status</a>
    </p>
@endsection
