<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    /**
     * GET /checkout
     * Jika ada ?product_id=...&qty=..., siapkan item tersebut langsung untuk checkout.
     * Jika tidak, pakai item yang dipilih dari keranjang (session('checkout_items')) atau seluruh cart.
     */
    public function index(Request $request): View|RedirectResponse
    {
        if ($request->filled('product_id')) {
            $product = Product::find($request->integer('product_id'));
            if (!$product) {
                return redirect('/pembeli/dashboard')->with('error', 'Produk tidak ditemukan.');
            }

            $qty = max(1, $request->integer('qty', 1));
            $items = [
                $product->id => [
                    'id' => $product->id,
                    'name' => $product->name,
                    'price' => (float) $product->price,
                    'qty' => $qty,
                    'from_direct' => true,
                ],
            ];

            $request->session()->put('checkout_items', $items);

            return view('pembeli.checkout', ['cart' => $items]);
        }

        $items = $request->session()->get('checkout_items');
        if (empty($items)) {
            $items = $request->session()->get('cart', []);
            $request->session()->put('checkout_items', $items);
        }

        return view('pembeli.checkout', ['cart' => $items]);
    }

    /**
     * POST /checkout/from-cart
     * Mengambil hanya produk yang dicentang (selected_ids[]) dari keranjang.
     */
    public function fromCart(Request $request): RedirectResponse
    {
        $cart = $request->session()->get('cart', []);
        $selectedIds = $request->input('selected_ids', []);

        if (empty($selectedIds) || !is_array($selectedIds)) {
            return redirect('/cart')->with('error', 'Centang minimal satu produk yang ingin di-checkout.');
        }

        $selectedItems = [];
        foreach ($selectedIds as $id) {
            $key = (string) $id;
            if (isset($cart[$key])) {
                $selectedItems[$key] = $cart[$key];
            } elseif (isset($cart[(int) $id])) {
                $selectedItems[(int) $id] = $cart[(int) $id];
            }
        }

        if (empty($selectedItems)) {
            return redirect('/cart')->with('error', 'Produk terpilih tidak ditemukan di keranjang.');
        }

        $request->session()->put('checkout_items', $selectedItems);

        return redirect('/checkout');
    }

    /**
     * POST /checkout
     * Menyimpan pesanan ke tabel orders & order_items, serta mengurangi stok products.
     */
    public function store(Request $request): RedirectResponse
    {
        $items = $request->session()->get('checkout_items');
        if (empty($items)) {
            $items = $request->session()->get('cart', []);
        }

        if (empty($items)) {
            return redirect('/pembeli/dashboard')->with('error', 'Tidak ada item untuk di-checkout.');
        }

        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_phone' => ['required', 'string', 'max:30'],
            'shipping_address' => ['required', 'string'],
        ]);

        try {
            DB::transaction(function () use ($items, $validated) {
                $stockColumn = Schema::hasColumn('products', 'stock')
                    ? 'stock'
                    : (Schema::hasColumn('products', 'qty') ? 'qty' : 'quantity');

                $totalPrice = 0;
                foreach ($items as $item) {
                    $qty = max(1, (int) ($item['qty'] ?? 1));
                    $price = (float) ($item['price'] ?? 0);
                    $totalPrice += $qty * $price;
                }

                $orderPayload = [
                    'total_price' => $totalPrice,
                    'status' => 'pending',
                    'created_at' => now(),
                    'updated_at' => now(),
                ];

                if (Auth::check() && Schema::hasColumn('orders', 'user_id')) {
                    $orderPayload['user_id'] = Auth::id();
                }
                if (Schema::hasColumn('orders', 'customer_name')) {
                    $orderPayload['customer_name'] = $validated['customer_name'];
                }
                if (Schema::hasColumn('orders', 'customer_phone')) {
                    $orderPayload['customer_phone'] = $validated['customer_phone'];
                }
                if (Schema::hasColumn('orders', 'shipping_address')) {
                    $orderPayload['shipping_address'] = $validated['shipping_address'];
                }

                $orderId = DB::table('orders')->insertGetId($orderPayload);

                foreach ($items as $productId => $item) {
                    $id = (int) ($item['id'] ?? $productId);
                    $qty = max(1, (int) ($item['qty'] ?? 1));
                    $price = (float) ($item['price'] ?? 0);

                    /** @var Product $product */
                    $product = Product::lockForUpdate()->findOrFail($id);

                    $currentStock = (int) ($product->{$stockColumn} ?? 0);
                    if ($currentStock < $qty) {
                        throw new \RuntimeException("Stok {$product->name} tidak mencukupi (tersisa {$currentStock}).");
                    }

                    $product->decrement($stockColumn, $qty);

                    if (Schema::hasTable('order_items')) {
                        $itemPayload = [
                            'order_id' => $orderId,
                            'product_id' => $product->id,
                            'qty' => $qty,
                            'price' => $price,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ];

                        if (!Schema::hasColumn('order_items', 'qty') && Schema::hasColumn('order_items', 'quantity')) {
                            unset($itemPayload['qty']);
                            $itemPayload['quantity'] = $qty;
                        }

                        DB::table('order_items')->insert($itemPayload);
                    }
                }
            });
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', 'Gagal memproses checkout: ' . $e->getMessage());
        }

        // Hapus item yang di-checkout dari keranjang (jika berasal dari keranjang)
        $cart = $request->session()->get('cart', []);
        foreach ($items as $productId => $item) {
            $id = (int) ($item['id'] ?? $productId);
            if (empty($item['from_direct'])) {
                unset($cart[$id], $cart[(string) $id]);
            }
        }
        $request->session()->put('cart', $cart);
        $request->session()->forget('checkout_items');

        return redirect('/pembeli/dashboard')->with('success', 'Checkout berhasil diproses. Stok produk sudah berkurang.');
    }

    public function myOrders(): View
    {
        $orders = Auth::check() && Schema::hasColumn('orders', 'user_id')
            ? DB::table('orders')->where('user_id', Auth::id())->orderByDesc('id')->get()
            : DB::table('orders')->orderByDesc('id')->get();

        if (view()->exists('pembeli.orders')) {
            return view('pembeli.orders', compact('orders'));
        }

        return view('pembeli.dashboard', [
            'products' => Product::orderByDesc('id')->get(),
            'orders' => $orders,
        ]);
    }
}