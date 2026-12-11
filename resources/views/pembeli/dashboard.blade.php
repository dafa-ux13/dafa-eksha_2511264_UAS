<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Produk - KopiNusantara Roastery</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-dark text-light py-4">
    <div class="container">
        {{-- Header & Navigasi Pembeli --}}
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
            <div>
                <h1 class="h3 fw-bold text-warning mb-1">Katalog Produk</h1>
                <div class="text-secondary small">Halo, {{ auth()->user()->name ?? 'Pembeli' }}</div>
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ url('/cart') }}" class="btn btn-outline-warning btn-sm">
                    Keranjang ({{ count(session('cart', [])) }})
                </a>
                <a href="{{ url('/my-orders') }}" class="btn btn-outline-warning btn-sm">
                    Pesanan Saya
                </a>
                <a href="{{ route('profile.edit') }}" class="btn btn-outline-warning btn-sm">
                    Edit Profil
                </a>
                <form method="POST" action="{{ url('/logout') }}" class="d-inline mb-0">
                    @csrf
                    <button type="submit" class="btn btn-outline-secondary btn-sm">Logout</button>
                </form>
            </div>
        </div>

        {{-- Alert Notifikasi --}}
        @if (session('success'))
            <div class="alert alert-success py-2 small">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger py-2 small">{{ session('error') }}</div>
        @endif

        {{-- Form Search Produk --}}
        <form method="GET" action="{{ url('/pembeli/dashboard') }}" class="row g-2 mb-4">
            <div class="col-sm-8 col-md-9">
                <input type="text" name="search" value="{{ request('search') }}"
                    class="form-control bg-dark text-light border-secondary"
                    placeholder="Cari nama produk kopi atau deskripsi...">
            </div>
            <div class="col-sm-4 col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-warning text-dark fw-semibold flex-grow-1">
                    Cari
                </button>
                @if (request()->filled('search'))
                    <a href="{{ url('/pembeli/dashboard') }}" class="btn btn-outline-secondary">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        @if (request()->filled('search'))
            <div class="mb-3 small text-secondary">
                Menampilkan hasil untuk <span class="text-warning fw-semibold">"{{ request('search') }}"</span>
                ({{ $products->count() }} produk)
            </div>
        @endif

        {{-- Grid Card Katalog Produk --}}
        <div class="row g-4">
            @forelse ($products as $product)
                <div class="col-md-4">
                    <div class="card h-100 border-secondary-subtle bg-dark text-light">
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                <h2 class="h6 fw-bold text-light mb-0">{{ $product->name }}</h2>
                                <span class="badge bg-warning text-dark">
                                    Stok: {{ $product->stock ?? 0 }}
                                </span>
                            </div>

                            <p class="small text-secondary flex-grow-1 mb-3">
                                {{ $product->description ?? '' }}
                            </p>

                            <div class="fw-bold text-warning fs-6 mb-3">
                                Rp {{ number_format($product->price ?? 0, 0, ',', '.') }}
                            </div>

                            <div class="d-flex align-items-center gap-2">
                                <form method="POST" action="{{ url('/cart/add/' . $product->id) }}"
                                    class="d-flex align-items-center gap-2 flex-grow-1 mb-0">
                                    @csrf
                                    <input type="number" name="qty" value="1" min="1"
                                        max="{{ max(1, (int) ($product->stock ?? 1)) }}"
                                        class="form-control form-control-sm bg-dark text-light border-secondary text-center"
                                        style="width: 60px;">
                                    <button type="submit" class="btn btn-warning btn-sm text-dark fw-semibold flex-grow-1">
                                        + Keranjang
                                    </button>
                                </form>

                                <a href="{{ url('/checkout?product_id=' . $product->id) }}"
                                    class="btn btn-outline-warning btn-sm">
                                    Checkout
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-secondary text-center mb-0">
                        Produk yang kamu cari tidak ditemukan. Coba kata kunci lain atau klik Reset.
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</body>

</html>