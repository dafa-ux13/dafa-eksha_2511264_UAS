<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - KopiNusantara Roastery</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-dark text-light">
    <nav class="navbar navbar-expand-lg bg-body-tertiary border-bottom border-secondary-subtle">
        <div class="container">
            <a href="{{ route('admin.dashboard') }}" class="navbar-brand fw-bold text-warning">
                KopiNusantara Roastery
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar"
                aria-controls="adminNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="adminNavbar">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a href="{{ route('admin.dashboard') }}"
                            class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active fw-semibold text-warning' : '' }}">
                            Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.products.index') }}"
                            class="nav-link {{ request()->routeIs('admin.products.*') ? 'active fw-semibold text-warning' : '' }}">
                            Produk
                        </a>
                    </li>
                    @if (\Illuminate\Support\Facades\Route::has('admin.orders.index'))
                        <li class="nav-item">
                            <a href="{{ route('admin.orders.index') }}"
                                class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active fw-semibold text-warning' : '' }}">
                                Transaksi
                            </a>
                        </li>
                    @endif
                </ul>

                @if (\Illuminate\Support\Facades\Route::has('logout'))
                    <form action="{{ route('logout') }}" method="POST" class="d-flex">
                        @csrf
                        <button type="submit" class="btn btn-danger btn-sm fw-semibold">Logout</button>
                    </form>
                @endif
            </div>
        </div>
    </nav>

    @php
        $rawProducts = $products ?? ($latestProducts ?? ($recentProducts ?? []));
        $productList = $rawProducts instanceof \Illuminate\Support\Collection ? $rawProducts : collect($rawProducts);
    @endphp

    <div class="container py-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <div>
                <h1 class="h3 fw-bold text-warning mb-1">Dashboard Admin</h1>
                <p class="text-secondary small mb-0">Ringkasan data katalog dan produk terbaru KopiNusantara Roastery
                </p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.products.index') }}" class="btn btn-outline-warning btn-sm">Kelola Produk</a>
                <a href="{{ route('admin.products.create') }}" class="btn btn-warning btn-sm fw-semibold text-dark">+
                    Tambah Produk</a>
            </div>
        </div>

        <form method="GET" action="{{ route('admin.dashboard') }}" class="row g-2 mb-3">
            <div class="col-md-6">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                    placeholder="Cari nama, kategori, atau deskripsi produk...">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-warning fw-semibold text-dark">Cari</button>
                @if (request('search'))
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">Reset</a>
                @endif
            </div>
        </form>

        <div class="card border-secondary-subtle shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span class="fw-semibold">Daftar Produk Terbaru</span>
                <a href="{{ route('admin.products.index') }}" class="small text-warning text-decoration-none">Lihat
                    semua &rarr;</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Foto</th>
                            <th scope="col">Nama Produk</th>
                            <th scope="col">Kategori</th>
                            <th scope="col">Harga</th>
                            <th scope="col">Stok</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if ($productList->isNotEmpty())
                            @foreach ($productList as $product)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        @if (!empty($product->image) && file_exists(storage_path('app/public/' . $product->image)))
                                            <span class="d-inline-block ratio ratio-1x1 w-25">
                                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                                    class="rounded border border-secondary object-fit-cover">
                                            </span>
                                        @else
                                            <span class="badge text-bg-secondary">No Img</span>
                                        @endif
                                    </td>
                                    <td class="fw-semibold">{{ $product->name }}</td>
                                    <td>{{ $product->category->name ?? '-' }}</td>
                                    <td>Rp {{ number_format((float) $product->price, 0, ',', '.') }}</td>
                                    <td>{{ $product->stock }}</td>
                                    <td>
                                        <a href="{{ route('admin.products.edit', $product) }}"
                                            class="btn btn-warning btn-sm fw-semibold text-dark">Edit</a>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="7" class="text-center py-4 text-secondary">Belum ada data produk.</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>