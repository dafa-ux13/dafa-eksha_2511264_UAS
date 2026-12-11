<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(): View
    {
        $orders = collect();

        if (Schema::hasTable('orders')) {
            $query = DB::table('orders')->orderByDesc('id');

            if (Schema::hasTable('users') && Schema::hasColumn('orders', 'user_id')) {
                $userNameCol = Schema::hasColumn('users', 'name') ? 'users.name' : 'users.email';
                $query->leftJoin('users', 'orders.user_id', '=', 'users.id')
                      ->select('orders.*', DB::raw("{$userNameCol} as customer_name"));
            }

            $orders = $query->get();
        }

        return view('admin.orders', compact('orders'));
    }
}