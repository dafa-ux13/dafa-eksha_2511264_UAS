<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $query = DB::table('orders');

        if ($request->filled('status') && $request->input('status') !== 'ALL') {
            $query->whereRaw('LOWER(status) = ?', [strtolower($request->input('status'))]);
        }

        if (Schema::hasTable('users') && Schema::hasColumn('orders', 'user_id')) {
            $query->leftJoin('users', 'orders.user_id', '=', 'users.id');

            $selects = ['orders.*'];
            if (Schema::hasColumn('users', 'name')) {
                $selects[] = DB::raw('users.name as user_name');
            }
            if (Schema::hasColumn('users', 'email')) {
                $selects[] = DB::raw('users.email as user_email');
            }
            $query->select($selects);
        }

        $orders = $query->orderByDesc('orders.id')->get();

        if (view()->exists('admin.orders.index')) {
            return view('admin.orders.index', compact('orders'));
        }

        return view('admin.orders', compact('orders'));
    }

    public function show(int|string $orderId): View|RedirectResponse
    {
        $order = DB::table('orders')->where('id', $orderId)->first();

        if (!$order) {
            return redirect()->route('admin.orders.index')->with('error', 'Transaksi tidak ditemukan.');
        }

        $items = collect();
        if (Schema::hasTable('order_items')) {
            $itemsQuery = DB::table('order_items')->where('order_id', $orderId);
            if (Schema::hasTable('products') && Schema::hasColumn('order_items', 'product_id')) {
                $itemsQuery->leftJoin('products', 'order_items.product_id', '=', 'products.id')
                    ->select('order_items.*', DB::raw('products.name as product_name'));
            }
            $items = $itemsQuery->get();
        }

        if (view()->exists('admin.orders.show')) {
            return view('admin.orders.show', compact('order', 'items'));
        }

        return view('admin.orders', [
            'orders' => DB::table('orders')->orderByDesc('id')->get(),
            'selectedOrder' => $order,
            'items' => $items,
        ]);
    }

    public function updateStatus(Request $request, int|string $orderId): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', 'in:PENDING,PROCESSING,COMPLETED,CANCELLED,pending,processing,completed,cancelled'],
        ]);

        $order = DB::table('orders')->where('id', $orderId)->first();
        if (!$order) {
            return back()->with('error', 'Transaksi tidak ditemukan.');
        }

        // Ikuti format huruf status yang sudah dipakai pada baris transaksi (mis. PENDING / COMPLETED)
        $rawStatus = strtoupper(trim($validated['status']));
        $existingStatus = (string) ($order->status ?? '');
        $finalStatus = ($existingStatus !== '' && ctype_lower($existingStatus))
            ? strtolower($rawStatus)
            : $rawStatus;

        $updateData = ['status' => $finalStatus];
        if (Schema::hasColumn('orders', 'updated_at')) {
            $updateData['updated_at'] = now();
        }

        DB::table('orders')->where('id', $orderId)->update($updateData);

        return back()->with('success', "Status transaksi #{$orderId} berhasil diubah menjadi {$finalStatus}.");
    }

    public function destroy(int|string $orderId): RedirectResponse
    {
        $order = DB::table('orders')->where('id', $orderId)->first();
        if (!$order) {
            return back()->with('error', 'Transaksi tidak ditemukan.');
        }

        DB::transaction(function () use ($orderId) {
            if (Schema::hasTable('order_items') && Schema::hasColumn('order_items', 'order_id')) {
                DB::table('order_items')->where('order_id', $orderId)->delete();
            }
            DB::table('orders')->where('id', $orderId)->delete();
        });

        return back()->with('success', "Transaksi #{$orderId} berhasil dihapus.");
    }
}