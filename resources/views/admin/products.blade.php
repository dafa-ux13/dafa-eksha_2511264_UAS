<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Produk - KopiNusantara Roastery</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-dark text-light">
    <nav class="navbar navbar-expand-lg bg-body-tertiary border-bottom border-secondary-subtle">
        <div class="container">
            <a class="navbar-brand fw-bold text-warning" href="{{ url('/admin/dashboard') }}">
                KopiNusantara Roastery
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="adminNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/admin/dashboard') }}">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ url('/admin/products') }}">Produk</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/admin/orders') }}">Transaksi</a>
                    </li>
                </ul>
                <form method="POST" action="{{ url('/logout') }}" class="d-flex m-0">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <main class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 fw-bold mb-1">Kelola Produk</h1>
                <p class="text-secondary mb-0">Daftar produk kopi & perlengkapan roastery</p>
            </div>
            <a href="{{ url('/admin/dashboard') }}" class="btn btn-outline-warning btn-sm fw-semibold">
                &larr; Kembali ke Dashboard
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success py-2">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger py-2">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="card border-secondary-subtle">
            <div class="card-header fw-semibold">Daftar Produk</div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Produk</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse(($products ?? []) as $product)
                            <tr>
                                <td>{{ $product->id }}</td>
                                <td>{{ $product->name ?? $product->title ?? '-' }}</td>
                                <td>Rp {{ number_format((float) ($product->price ?? 0), 0, ',', '.') }}</td>
                                <td>
                                    <span class="badge text-bg-warning text-dark">
                                        {{ $product->stock ?? $product->qty ?? $product->quantity ?? 0 }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <a href="{{ url('/admin/products/' . $product->id . '/edit') }}"
                                        class="btn btn-sm btn-outline-warning">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ url('/admin/products/' . $product->id) }}"
                                        class="d-inline" onsubmit="return confirm('Hapus produk ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-secondary py-4">Belum ada data produk.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>