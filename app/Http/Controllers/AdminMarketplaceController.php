<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\ShippingRate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminMarketplaceController extends Controller
{
    // ---------- Overview ----------

    public function dashboard(): View
    {
        return view('admin.marketplace.dashboard', [
            'stats' => [
                'products' => Product::count(),
                'categories' => Category::count(),
                'orders' => Order::count(),
                'revenue' => Order::paid()->sum('total'),
                'pendingOrders' => Order::where('status', 'pending')->count(),
            ],
            'recentOrders' => Order::with('items')->latest()->take(8)->get(),
        ]);
    }

    // ---------- Categories ----------

    public function shippingRates(): View
    {
        return view('admin.marketplace.shipping', [
            'rates' => ShippingRate::orderBy('is_default', 'desc')->orderBy('name')->get(),
        ]);
    }

    public function storeShippingRate(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'match_state' => 'nullable|string|max:100',
            'match_country' => 'nullable|string|max:100',
            'fee' => 'required|numeric|min:0',
            'is_default' => 'nullable|boolean',
        ]);

        if ($request->boolean('is_default')) {
            ShippingRate::query()->update(['is_default' => false]);
        }

        ShippingRate::create($validated + ['is_active' => true]);

        return back()->with('success', 'Shipping rate added.');
    }

    public function updateShippingRate(Request $request, ShippingRate $shippingRate): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'match_state' => 'nullable|string|max:100',
            'match_country' => 'nullable|string|max:100',
            'fee' => 'required|numeric|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        if ($request->boolean('is_default')) {
            ShippingRate::where('id', '!=', $shippingRate->id)->update(['is_default' => false]);
        }

        $shippingRate->update($validated + [
            'is_active' => $request->boolean('is_active'),
            'is_default' => $request->boolean('is_default'),
        ]);

        return back()->with('success', 'Shipping rate updated.');
    }

    public function destroyShippingRate(ShippingRate $shippingRate): RedirectResponse
    {
        $shippingRate->delete();

        return back()->with('success', 'Shipping rate deleted.');
    }

    public function categories(): View
    {
        return view('admin.marketplace.categories', [
            'categories' => Category::withCount('products')->orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:2000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);
        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        Category::create($validated);

        return back()->with('success', 'Category created.');
    }

    public function updateCategory(Request $request, Category $category): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:2000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);
        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        $category->update($validated);

        return back()->with('success', 'Category updated.');
    }

    public function destroyCategory(Category $category): RedirectResponse
    {
        $category->delete();

        return back()->with('success', 'Category deleted.');
    }

    // ---------- Products ----------

    public function products(): View
    {
        return view('admin.marketplace.products', [
            'products' => Product::with('category')->latest()->paginate(20),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    private function productRules(): array
    {
        return [
            'category_id' => ['nullable', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:160'],
            'slug' => ['nullable', 'string', 'max:180', 'unique:products,slug'],
            'short_description' => ['nullable', 'string', 'max:500'],
            'description' => ['nullable', 'string', 'max:10000'],
            'price' => ['required', 'numeric', 'min:0', 'max:999999999'],
            'compare_price' => ['nullable', 'numeric', 'min:0', 'max:999999999', 'gte:price'],
            'currency' => ['required', 'string', 'size:3'],
            'stock_qty' => ['nullable', 'integer', 'min:0', 'max:1000000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            'remove_image' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'is_featured' => ['nullable', 'boolean'],
        ];
    }

    private function handleImage(Request $request, ?Product $product = null): ?string
    {
        if ($product && $request->boolean('remove_image') && $product->image) {
            $path = public_path('uploads/products/'.$product->image);
            if (is_file($path)) {
                @unlink($path);
            }
            return null;
        }

        if ($request->hasFile('image')) {
            $dir = public_path('uploads/products');
            if (! is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $file = $request->file('image');
            $name = Str::lower(Str::random(10)).'.'.$file->getClientOriginalExtension();
            $file->move($dir, $name);
            return $name;
        }

        return $product?->image;
    }

    public function storeProduct(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->productRules());
        unset($validated['image'], $validated['remove_image']);
        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['image'] = $this->handleImage($request);

        Product::create($validated);

        return redirect()->route('admin.marketplace.products')->with('success', 'Product created.');
    }

    public function updateProduct(Request $request, Product $product): RedirectResponse
    {
        $rules = $this->productRules();
        $rules['slug'] = ['nullable', 'string', 'max:180', 'unique:products,slug,'.$product->id];
        $validated = $request->validate($rules);
        unset($validated['image'], $validated['remove_image']);
        $validated['is_active'] = $request->boolean('is_active');
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['image'] = $this->handleImage($request, $product);

        $product->update($validated);

        return redirect()->route('admin.marketplace.products')->with('success', 'Product updated.');
    }

    public function destroyProduct(Product $product): RedirectResponse
    {
        if ($product->image) {
            $path = public_path('uploads/products/'.$product->image);
            if (is_file($path)) {
                @unlink($path);
            }
        }
        $product->delete();

        return back()->with('success', 'Product deleted.');
    }

    // ---------- Orders ----------

    public function orders(Request $request): View
    {
        $query = Order::with('items')->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }
        if ($request->filled('payment')) {
            $query->where('payment_status', $request->string('payment'));
        }
        if ($request->filled('q')) {
            $q = '%'.$request->string('q')->trim().'%';
            $query->where(fn ($w) => $w->where('order_number', 'like', $q)
                ->orWhere('customer_name', 'like', $q)
                ->orWhere('customer_email', 'like', $q));
        }

        return view('admin.marketplace.orders', [
            'orders' => $query->paginate(20)->withQueryString(),
        ]);
    }

    public function order(Order $order): View
    {
        return view('admin.marketplace.order', ['order' => $order->load('items.product')]);
    }

    public function updateOrder(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,processing,shipped,delivered,cancelled'],
            'tracking_number' => ['nullable', 'string', 'max:120'],
            'payment_status' => ['nullable', 'in:pending,paid,failed'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $updates = ['status' => $validated['status']];
        if (array_key_exists('tracking_number', $validated)) {
            $updates['tracking_number'] = $validated['tracking_number'] ?: null;
        }
        if (! empty($validated['payment_status'])) {
            $updates['payment_status'] = $validated['payment_status'];
        }
        if (! empty($validated['notes'])) {
            $updates['notes'] = trim(($order->notes ? $order->notes."\n" : '').$validated['notes']);
        }

        $order->update($updates);

        return back()->with('success', 'Order updated.');
    }
}
