<?php

namespace App\Http\Controllers;

use App\Mail\OrderConfirmation;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ShippingRate;
use App\Services\Paystack;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MarketplaceController extends Controller
{
    public function index(Request $request): View
    {
        $query = Product::active()->inStock()->with('category')->latest();

        if ($request->filled('q')) {
            $q = $request->string('q')->trim()->toString();
            $query->where(fn ($w) => $w->where('name', 'like', "%{$q}%")->orWhere('short_description', 'like', "%{$q}%"));
        }

        if ($request->filled('category')) {
            $query->whereHas('category', fn ($c) => $c->where('slug', $request->string('category')));
        }

        return view('pages.marketplace.index', [
            'products' => $query->paginate(12)->withQueryString(),
            'categories' => Category::active()->get(),
            'featured' => Product::active()->inStock()->where('is_featured', true)->with('category')->take(4)->get(),
        ]);
    }

    public function product(string $slug): View
    {
        $product = Product::active()->inStock()->where('slug', $slug)->with('category')->firstOrFail();

        return view('pages.marketplace.product', [
            'product' => $product,
            'related' => Product::active()->inStock()
                ->where('category_id', $product->category_id)->where('id', '!=', $product->id)
                ->take(4)->get(),
        ]);
    }

    // ---------- Cart (session based, guests allowed) ----------

    private function rawCart(): array
    {
        return session('cart', []);
    }

    private function cartDetails(): array
    {
        $cart = $this->rawCart();
        if (empty($cart)) {
            return ['items' => collect(), 'subtotal' => 0, 'count' => 0];
        }

        $products = Product::whereIn('id', array_keys($cart))->get()->keyBy('id');
        $items = collect();
        $subtotal = 0;
        $count = 0;

        foreach ($cart as $id => $qty) {
            $p = $products->get($id);
            if (! $p || ! $p->is_active) {
                continue;
            }
            $line = $p->price * $qty;
            $subtotal += $line;
            $count += $qty;
            $items->push(['product' => $p, 'qty' => $qty, 'line_total' => $line]);
        }

        return ['items' => $items, 'subtotal' => $subtotal, 'count' => $count];
    }

    public function cart(): View
    {
        return view('pages.marketplace.cart', $this->cartDetails() + ['cart' => $this->rawCart()]);
    }

    public function addToCart(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'qty' => ['nullable', 'integer', 'min:1', 'max:99'],
        ]);

        $product = Product::active()->inStock()->findOrFail($validated['product_id']);
        $qty = $validated['qty'] ?? 1;

        if ($product->stock_qty !== null && $qty > $product->stock_qty) {
            return back()->withErrors(['qty' => 'Only '.$product->stock_qty.' in stock.']);
        }

        $cart = $this->rawCart();
        $cart[$product->id] = min(99, ($cart[$product->id] ?? 0) + $qty);
        session(['cart' => $cart]);

        return redirect()->route('marketplace.cart')->with('success', $product->name.' added to cart.');
    }

    public function updateCart(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'qty' => ['nullable', 'array'],
            'qty.*' => ['nullable', 'integer', 'min:0', 'max:99'],
        ]);

        $cart = $this->rawCart();
        foreach ($validated['qty'] ?? [] as $id => $qty) {
            $qty = (int) $qty;
            if ($qty <= 0) {
                unset($cart[$id]);
            } else {
                $cart[$id] = $qty;
            }
        }
        session(['cart' => $cart]);

        return redirect()->route('marketplace.cart');
    }

    public function removeFromCart(int $productId): RedirectResponse
    {
        $cart = $this->rawCart();
        unset($cart[$productId]);
        session(['cart' => $cart]);

        return redirect()->route('marketplace.cart')->with('success', 'Item removed.');
    }

    // ---------- Checkout ----------

    public function checkout(): View|RedirectResponse
    {
        $details = $this->cartDetails();
        if ($details['items']->isEmpty()) {
            return redirect()->route('marketplace')->withErrors(['cart' => 'Your cart is empty.']);
        }

        return view('pages.marketplace.checkout', $details + [
            'user' => auth()->user(),
            'paystackReady' => Paystack::isConfigured(),
        ]);
    }

    public function placeOrder(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:120'],
            'customer_email' => ['required', 'email', 'max:190'],
            'customer_phone' => ['nullable', 'string', 'max:50'],
            'address' => ['required', 'string', 'max:1000'],
            'city' => ['nullable', 'string', 'max:120'],
            'state_region' => ['nullable', 'string', 'max:120'],
            'country' => ['nullable', 'string', 'max:120'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $details = $this->cartDetails();
        if ($details['items']->isEmpty()) {
            return redirect()->route('marketplace.cart')->withErrors(['cart' => 'Your cart is empty.']);
        }

        // stock check
        foreach ($details['items'] as $item) {
            $p = $item['product'];
            if ($p->stock_qty !== null && $item['qty'] > $p->stock_qty) {
                return back()->withErrors(['stock' => "{$p->name}: only {$p->stock_qty} left in stock."])->withInput();
            }
        }

        $currency = config('services.paystack.currency', 'NGN');
        $shippingFee = ShippingRate::feeFor($validated['state_region'] ?? null, $validated['country'] ?? null);
        $total = $details['subtotal'] + $shippingFee;

        $order = DB::transaction(function () use ($validated, $details, $currency, $shippingFee, $total) {
            $order = Order::create([
                'order_number' => 'MT-'.strtoupper(Str::random(10)),
                'user_id' => auth()->id(),
                'customer_name' => $validated['customer_name'],
                'customer_email' => $validated['customer_email'],
                'customer_phone' => $validated['customer_phone'] ?? null,
                'address' => $validated['address'],
                'city' => $validated['city'] ?? null,
                'state_region' => $validated['state_region'] ?? null,
                'country' => $validated['country'] ?? null,
                'notes' => $validated['notes'] ?? null,
                'subtotal' => $details['subtotal'],
                'shipping_fee' => $shippingFee,
                'total' => $total,
                'currency' => $currency,
                'payment_status' => 'pending',
                'status' => 'pending',
            ]);

            foreach ($details['items'] as $item) {
                $p = $item['product'];
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $p->id,
                    'product_name' => $p->name,
                    'product_image' => $p->image,
                    'unit_price' => $p->price,
                    'quantity' => $item['qty'],
                ]);

                if ($p->stock_qty !== null) {
                    $p->decrement('stock_qty', $item['qty']);
                }
            }

            return $order;
        });

        session()->forget('cart');

        if (! Paystack::isConfigured()) {
            // Dev mode: no keys — mark paid so the flow is testable end-to-end.
            $order->update(['payment_status' => 'paid', 'status' => 'processing', 'paystack_reference' => 'TEST-'.Str::random(8)]);
            $this->sendOrderConfirmation($order);

            return redirect()->route('marketplace.order', $order->order_number)
                ->with('success', 'Order placed (test mode — Paystack keys not configured).');
        }

        try {
            $init = Paystack::initialize([
                'email' => $validated['customer_email'],
                'amount' => (int) round($total * 100), // kobo/centesimal
                'currency' => $currency,
                'reference' => $order->order_number.'-'.Str::upper(Str::random(6)),
                'callback_url' => route('marketplace.paystack.callback'),
                'metadata' => ['order_id' => $order->id, 'order_number' => $order->order_number],
            ]);

            $order->update(['paystack_reference' => $init['reference']]);

            return redirect()->away($init['authorization_url']);
        } catch (\Throwable $e) {
            report($e);

            return redirect()->route('marketplace.order', $order->order_number)
                ->withErrors(['payment' => 'Could not start payment: '.$e->getMessage().' — your order was saved as pending.']);
        }
    }

    public function paystackCallback(Request $request): RedirectResponse
    {
        $reference = $request->query('reference');
        $trxref = $request->query('trxref');

        $order = Order::where('paystack_reference', $reference)->first();
        if (! $order && $trxref) {
            $order = Order::where('paystack_reference', 'like', $trxref.'%')->first();
        }

        if (! $order) {
            return redirect()->route('marketplace')->withErrors(['payment' => 'Order not found for this payment.']);
        }

        try {
            $trx = Paystack::verify($reference);
            $paid = ($trx['status'] ?? '') === 'success'
                && (float) $trx['amount'] / 100 >= (float) $order->total - 0.01;

            if ($paid && $order->payment_status !== 'paid') {
                $order->update(['payment_status' => 'paid', 'status' => 'processing']);
                $this->sendOrderConfirmation($order);
            } elseif (! $paid) {
                $order->update(['payment_status' => 'failed']);
            }
        } catch (\Throwable $e) {
            report($e);
        }

        return redirect()->route('marketplace.order', $order->order_number);
    }

    /**
     * Paystack webhook — server-to-server payment notifications.
     * Verifies the x-paystack-signature HMAC before trusting the payload.
     */
    public function paystackWebhook(Request $request): \Illuminate\Http\Response
    {
        $secret = Paystack::secretKey();
        $signature = $request->header('x-paystack-signature', '');

        if ($secret === '' || ! hash_equals(hash_hmac('sha512', $request->getContent(), $secret), $signature)) {
            return response('Invalid signature', 401);
        }

        $payload = $request->json()->all();

        if (($payload['event'] ?? null) === 'charge.success') {
            $data = $payload['data'] ?? [];
            $reference = $data['reference'] ?? null;
            $order = $reference ? Order::where('paystack_reference', $reference)->first() : null;

            if ($order && $order->payment_status !== 'paid') {
                $paid = ($data['status'] ?? '') === 'success'
                    && (float) ($data['amount'] ?? 0) / 100 >= (float) $order->total - 0.01;

                if ($paid) {
                    $order->update(['payment_status' => 'paid', 'status' => 'processing']);
                    $this->sendOrderConfirmation($order);
                }
            }
        }

        return response('OK', 200);
    }

    private function sendOrderConfirmation(Order $order): void
    {
        try {
            Mail::to($order->customer_email)->send(new OrderConfirmation($order->load('items')));
        } catch (\Throwable $e) {
            report($e);
        }
    }

    public function order(string $orderNumber): View
    {
        $order = Order::with('items')->where('order_number', $orderNumber)->firstOrFail();

        return view('pages.marketplace.order', ['order' => $order]);
    }
}
