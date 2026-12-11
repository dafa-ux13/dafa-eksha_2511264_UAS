<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\View\View;

class StorefrontController extends Controller
{
    public function index(): View
    {
        $products = Product::orderByDesc('id')->get();

        return view('pembeli.index', compact('products'));
    }

    public function show(Product $product): View
    {
        return view('pembeli.show', compact('product'));
    }
}