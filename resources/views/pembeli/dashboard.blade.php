<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pembeli - KopiNusantara Roastery</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-light py-4">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <div>
                <h1 class="h4 fw-bold text-warning mb-0">Katalog Produk</h1>
                <small class="text-secondary">Halo, {{ auth()->user()->name ?? 'Pembeli' }}</small>
            </div>

            <div class="d-flex align-items-center gap-2">
                @php
                    $cartItems = session('cart', []);
                    $totalQty = array_sum(array_map(fn($i) => (int) ($i['qty'] ?? 1), $cartItems));
                @endphp
                <a href="{{ url('/cart') }}" class="btn btn-outline-warning btn-sm">
                    Keranjang ({{ $totalQty }})
                </a>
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

        <div class="row g-3">
            @forelse ($products as $product)
                @php
                    $stock = (int) ($product->stock ?? $product->qty ?? $product->quantity ?? 0);
                    $maxQty = max(1, $stock);
                @endphp
                <div class="col-md-4">
                    <div class="card h-100 border-secondary-subtle">
                        <div class="card-body d-flex flex-column justify-content-between">
                            <div>
                                <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                    <h2 class="h6 fw-bold mb-0">{{ $product->name }}</h2>
                                    <span class="badge bg-warning text-dark">Stok: {{ $stock }}</span>
                                </div>
                                <p class="small text-secondary mb-3">{{ $product->description ?? '' }}</p>
                            </div>

                            <div>
                                <div class="fw-bold text-warning mb-2">
                                    Rp {{ number_format((float) $product->price, 0, ',', '.') }}
                                </div>

                                <div class="d-flex align-items-center gap-2">
                                    <form method="POST" action="{{ url('/cart/add/' . $product->id) }}" class="d-flex align-items-center gap-2 flex-grow-1 mb-0">
                                        @csrf
                                        <input
                                            type="number"
                                            id="qty-{{ $product->id }}"
                                            name="qty"
                                            value="1"
                                            min="1"
                                            max="{{ $maxQty }}"
                                            class="form-control form-control-sm qty-input"
                                            data-product-id="{{ $product->id }}"
                                            style="width: 64px;"
                                            {{ $stock < 1 ? 'disabled' : '' }}
                                        >
                                        <button
                                            type="submit"
                                            class="btn btn-warning btn-sm text-dark fw-semibold flex-grow-1"
                                            {{ $stock < 1 ? 'disabled' : '' }}
                                        >
                                            + Keranjang
                                        </button>
                                    </form>

                                    @if ($stock >= 1)
                                        <a
                                            href="{{ url('/checkout?product_id=' . $product->id . '&qty=1') }}"
                                            data-checkout-link="{{ $product->id }}"
                                            class="btn btn-outline-warning btn-sm fw-semibold"
                                        >
                                            Checkout
                                        </a>
                                    @else
                                        <button type="button" class="btn btn-outline-secondary btn-sm" disabled>
                                            Checkout
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-secondary">Belum ada produk tersedia.</div>
                </div>
            @endforelse
        </div>
    </div>

    <script>
        document.querySelectorAll('.qty-input').forEach(function (input) {
            input.addEventListener('input', function () {
                const productId = this.getAttribute('data-product-id');
                const val = Math.max(1, parseInt(this.value || '1', 10));
                const link = document.querySelector('[data-checkout-link="' + productId + '"]');
                if (link) {
                    link.href = "{{ url('/checkout') }}?product_id=" + productId + "&qty=" + val;
                }
            });
        });
    </script>
</body>
</html>