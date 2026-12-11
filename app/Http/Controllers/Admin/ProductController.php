<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $products = Product::latest()->get();
        $categories = class_exists(Category::class) ? Category::orderBy('name')->get() : collect();
        $editingProduct = null;

        if ($request->filled('edit')) {
            $editingProduct = Product::find($request->integer('edit'));
        }

        return view('admin.products', compact('products', 'categories', 'editingProduct'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'category_id' => ['nullable', 'integer'],
            'description' => ['nullable', 'string'],
        ]);

        $data = $this->mapColumns($request, $validated['name'], (float) $validated['price'], (int) $validated['stock'], $validated['description'] ?? null);
        Product::create($data);

        return redirect('/admin/products')->with('success', 'Barang berhasil ditambahkan.');
    }

    public function edit(Product $product): View
    {
        $products = Product::latest()->get();
        $categories = class_exists(Category::class) ? Category::orderBy('name')->get() : collect();
        $editingProduct = $product;

        return view('admin.products', compact('products', 'categories', 'editingProduct'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'category_id' => ['nullable', 'integer'],
            'description' => ['nullable', 'string'],
        ]);

        $data = $this->mapColumns($request, $validated['name'], (float) $validated['price'], (int) $validated['stock'], $validated['description'] ?? null, $product);
        $product->update($data);

        return redirect('/admin/products')->with('success', 'Data & stok barang berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return redirect('/admin/products')->with('success', 'Barang berhasil dihapus.');
    }

    private function mapColumns(Request $request, string $name, float $price, int $stock, ?string $description, ?Product $existing = null): array
    {
        $table = (new Product())->getTable();
        $columns = Schema::getColumnListing($table);
        $payload = [];

        if (in_array('name', $columns, true)) {
            $payload['name'] = $name;
        } elseif (in_array('title', $columns, true)) {
            $payload['title'] = $name;
        }

        if (in_array('slug', $columns, true) && !$existing) {
            $payload['slug'] = Str::slug($name) . '-' . Str::lower(Str::random(5));
        }

        if (in_array('price', $columns, true)) {
            $payload['price'] = $price;
        }

        foreach (['stock', 'qty', 'quantity'] as $stockCol) {
            if (in_array($stockCol, $columns, true)) {
                $payload[$stockCol] = $stock;
                break;
            }
        }

        if (in_array('description', $columns, true)) {
            $payload['description'] = $description ?? '';
        }

        if ($request->filled('category_id') && in_array('category_id', $columns, true)) {
            $payload['category_id'] = $request->integer('category_id');
        }

        return $payload;
    }
}