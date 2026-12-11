<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - KopiNusantara Roastery</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-light py-4">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <div>
                <h1 class="h4 fw-bold text-warning mb-0">Dashboard Admin</h1>
                <small class="text-secondary">Login sebagai: {{ auth()->user()->name ?? 'Admin' }} ({{ auth()->user()->role ?? 'admin' }})</small>
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ url('/admin/categories') }}" class="btn btn-outline-warning btn-sm">Kategori</a>
                <a href="{{ url('/admin/products') }}" class="btn btn-outline-warning btn-sm">Produk</a>
                <a href="{{ url('/admin/orders') }}" class="btn btn-outline-warning btn-sm">Pesanan</a>
                <form method="POST" action="{{ url('/logout') }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-secondary btn-sm">Logout</button>
                </form>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success py-2 small">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger py-2 small">{{ session('error') }}</div>
        @endif

        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card border-secondary-subtle h-100">
                    <div class="card-body">
                        <div class="small text-secondary">Total Produk</div>
                        <div class="h3 fw-bold text-warning mb-0">{{ $totalProducts ?? 0 }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-secondary-subtle h-100">
                    <div class="card-body">
                        <div class="small text-secondary">Total Kategori</div>
                        <div class="h3 fw-bold text-warning mb-0">{{ $totalCategories ?? 0 }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-secondary-subtle h-100">
                    <div class="card-body">
                        <div class="small text-secondary">Total Pengguna</div>
                        <div class="h3 fw-bold text-warning mb-0">{{ $totalUsers ?? 0 }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-secondary-subtle">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h6 fw-bold text-warning mb-0">Daftar Produk Terbaru</h2>
                    <a href="{{ url('/admin/products/create') }}" class="btn btn-warning btn-sm text-dark fw-semibold">+ Tambah Produk</a>
                </div>

                <div class="table-responsive">
                    <table class="table table-dark table-striped align-middle mb-0 small">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Nama Produk</th>
                                <th>Harga</th>
                                <th>Stok</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($products ?? [] as $index => $product)
                                @php
                                    $stock = (int) ($product->stock ?? $product->qty ?? $product->quantity ?? 0);
                                @endphp
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td class="fw-semibold">{{ $product->name }}</td>
                                    <td class="text-warning">Rp {{ number_format((float) $product->price, 0, ',', '.') }}</td>
                                    <td>{{ $stock }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-secondary py-3">Belum ada data produk.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>