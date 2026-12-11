<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Produk - KopiNusantara Roastery</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-dark text-light d-flex flex-column min-vh-100">
    @php
        $cartCount = collect(session('cart', []))->sum('qty');
    @endphp

    <nav class="navbar navbar-expand-lg bg-body-tertiary border-bottom border-secondary-subtle">
        <div class="container">
            <a class="navbar-brand fw-bold text-warning" href="{{ url('/') }}">
                KopiNusantara Roastery
            </a>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ url('/cart') }}" class="btn btn-outline-warning btn-sm fw-semibold">
                    Keranjang ({{ $cartCount }})
                </a>
                @auth
                    @if ((auth()->user()->role ?? null) === 'admin' || (auth()->user()->is_admin ?? false))
                        <a href="{{ url('/admin/dashboard') }}" class="btn btn-warning btn-sm fw-semibold text-dark">
                            Dashboard Admin
                        </a>
                    @endif
                    <form method="POST" action="{{ url('/logout') }}" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-danger btn-sm">Logout</button>
                    </form>
                @else
                    <a href="{{ url('/login') }}" class="btn btn-warning btn-sm fw-semibold text-dark">Login</a>
                    <a href="{{ url('/register') }}" class="btn btn-outline-light btn-sm">Daftar</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="container py-4">
        <div class="mb-4">
            <h1 class="h3 fw-bold mb-1">Katalog Kopi &amp; Peralatan</h1>
            <p class="text-secondary mb-0">Pilih produk, masukkan ke keranjang, lalu lakukan checkout</p>
        </div>

        @if (session('success'))
            <div class="alert alert-success py-2">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger py-2">{{ session('error') }}</div>
        @endif

        <div class="row g-3">
            @forelse(($products ?? []) as $product)
                @php
                    $stock = (int) ($product->stock ?? $product->qty ?? $product->quantity ?? 0);
                @endphp
                <div class="col-md-4">
                    <div class="card border-secondary-subtle h-100">
                        <div class="card-body d-flex flex-column justify-content-between">
                            <div>
                                <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                    <h2 class="h5 fw-bold mb-0">{{ $product->name ?? $product->title }}</h2>
                                    <span class="badge text-bg-warning text-dark">Stok: {{ $stock }}</span>
                                </div>
                                <p class="text-secondary small mb-3">
                                    {{ \Illuminate\Support\Str::limit($product->description ?? 'Biji kopi pilihan KopiNusantara Roastery.', 90) }}
                                </p>
                            </div>

                            <div>
                                <div class="fs-5 fw-bold text-warning mb-3">
                                    Rp {{ number_format((float) ($product->price ?? 0), 0, ',', '.') }}
                                </div>

                                @if ($stock > 0)
                                    <form method="POST" action="{{ url('/cart/add/' . $product->id) }}" class="d-flex gap-2">
                                        @csrf
                                        <input type="number" name="qty" value="1" min="1" max="{{ $stock }}"
                                            class="form-control form-control-sm" style="width: 75px;">
                                        <button type="submit" class="btn btn-warning btn-sm fw-semibold text-dark flex-grow-1">
                                            + Keranjang
                                        </button>
                                    </form>
                                @else
                                    <button type="button" class="btn btn-secondary btn-sm w-100" disabled>
                                        Stok Habis
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-secondary text-center">Belum ada produk tersedia.</div>
                </div>
            @endforelse
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>