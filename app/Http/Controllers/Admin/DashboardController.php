<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalProducts = class_exists(Product::class) ? Product::count() : 0;
        $totalCategories = class_exists(Category::class) ? Category::count() : 0;
        $totalUsers = class_exists(User::class) ? User::count() : 0;
        $products = class_exists(Product::class) ? Product::latest()->get() : collect();

        return view('admin.dashboard', compact('totalProducts', 'totalCategories', 'totalUsers', 'products'));
    }
}