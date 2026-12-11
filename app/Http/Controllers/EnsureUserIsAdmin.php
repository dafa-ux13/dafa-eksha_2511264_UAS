<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->user()) {
            return redirect()->route('login')
                ->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman Admin.');
        }

        if ($request->user()->role !== 'admin') {
            return redirect()->route('home')
                ->with('error', 'Akses ditolak! Halaman tersebut khusus untuk Admin.');
        }

        return $next($request);
    }
}