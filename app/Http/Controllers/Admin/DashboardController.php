<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $totalProducts = class_exists(Product::class) ? Product::count() : 0;
        $totalCategories = class_exists(Category::class) ? Category::count() : 0;
        $totalUsers = class_exists(User::class) ? User::count() : 0;

        $products = collect();

        if (class_exists(Product::class)) {
            $products = Product::with('category')
                ->when($search !== '', function ($query) use ($search) {
                    $query->where(function ($q) use ($search) {
                        $q->where('name', 'like', '%' . $search . '%')
                            ->orWhere('description', 'like', '%' . $search . '%')
                            ->orWhereHas('category', function ($catQuery) use ($search) {
                                $catQuery->where('name', 'like', '%' . $search . '%');
                            });
                    });
                })
                ->latest()
                ->get();
        }

        return view('admin.dashboard', compact(
            'totalProducts',
            'totalCategories',
            'totalUsers',
            'products',
            'search'
        ));
    }
}