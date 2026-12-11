<?php

namespace App\Http\Controllers\Pembeli;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $categoryId = $request->query('category_id');

        $productsQuery = Product::query();
        $productTable = (new Product())->getTable();

        $hasCategoryId = Schema::hasColumn($productTable, 'category_id');
        $hasDescription = Schema::hasColumn($productTable, 'description');
        $hasCreatedAt = Schema::hasColumn($productTable, 'created_at');

        if ($hasCategoryId && class_exists(Category::class) && method_exists(Product::class, 'category')) {
            $productsQuery->with('category');
        }

        if ($search !== '') {
            $productsQuery->where(function ($query) use ($search, $hasDescription) {
                $query->where('name', 'like', '%' . $search . '%');

                if ($hasDescription) {
                    $query->orWhere('description', 'like', '%' . $search . '%');
                }
            });
        }

        if ($hasCategoryId && !empty($categoryId)) {
            $productsQuery->where('category_id', $categoryId);
        }

        if ($hasCreatedAt) {
            $productsQuery->latest();
        } else {
            $productsQuery->orderByDesc('id');
        }

        $products = $productsQuery->get();

        $categories = ($hasCategoryId && class_exists(Category::class))
            ? Category::orderBy('name')->get()
            : collect();

        return view('pembeli.dashboard', compact('products', 'categories', 'search', 'categoryId'));
    }
}