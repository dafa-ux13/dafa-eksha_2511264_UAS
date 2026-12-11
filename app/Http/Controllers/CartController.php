<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(Request $request): View
    {
        $cart = $request->session()->get('cart', []);

        if (view()->exists('pembeli.cart')) {
            return view('pembeli.cart', compact('cart'));
        }

        return view('pembeli.dashboard', [
            'products' => Product::orderByDesc('id')->get(),
            'cart' => $cart,
        ]);
    }

    public function add(Request $request, Product $product): RedirectResponse
    {
        $qty = max(1, (int) $request->input('qty', $request->input('quantity', 1)));
        $cart = $request->session()->get('cart', []);
        $id = $product->id;

        if (isset($cart[$id])) {
            $cart[$id]['qty'] = (int) ($cart[$id]['qty'] ?? 0) + $qty;
        } else {
            $cart[$id] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => (float) $product->price,
                'qty' => $qty,
            ];
        }

        $request->session()->put('cart', $cart);

        if ($request->input('redirect_to') === 'checkout') {
            return redirect('/checkout');
        }

        return back()->with('success', "{$product->name} ditambahkan ke keranjang.");
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $qty = (int) $request->input('qty', $request->input('quantity', 1));
        $cart = $request->session()->get('cart', []);
        $id = $product->id;

        if (isset($cart[$id])) {
            if ($qty <= 0) {
                unset($cart[$id]);
            } else {
                $cart[$id]['qty'] = $qty;
            }
            $request->session()->put('cart', $cart);
        }

        return back()->with('success', 'Keranjang diperbarui.');
    }

    public function remove(Request $request, Product $product): RedirectResponse
    {
        $cart = $request->session()->get('cart', []);
        unset($cart[$product->id]);
        $request->session()->put('cart', $cart);

        return back()->with('success', 'Produk dihapus dari keranjang.');
    }
}