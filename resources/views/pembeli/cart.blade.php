<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang - KopiNusantara Roastery</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-light py-4">
    <div class="container" style="max-width: 820px;">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h4 fw-bold text-warning mb-0">Keranjang Belanja</h1>
            <a href="{{ url('/pembeli/dashboard') }}" class="btn btn-outline-secondary btn-sm">Lanjut Belanja</a>
        </div>

        @if (session('success'))
            <div class="alert alert-success py-2 small">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger py-2 small">{{ session('error') }}</div>
        @endif

        @if (empty($cart))
            <div class="card border-secondary-subtle">
                <div class="card-body text-center py-5">
                    <p class="text-secondary mb-3">Keranjang kamu masih kosong.</p>
                    <a href="{{ url('/pembeli/dashboard') }}" class="btn btn-warning text-dark fw-semibold">Pilih Produk</a>
                </div>
            </div>
        @else
            <form method="POST" action="{{ url('/checkout/from-cart') }}" id="checkout-selected-form">
                @csrf
                <div class="card border-secondary-subtle mb-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center pb-2 mb-2 border-bottom border-secondary-subtle">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="check-all" checked>
                                <label class="form-check-label small fw-semibold" for="check-all">
                                    Pilih Semua Item
                                </label>
                            </div>
                            <span class="small text-secondary">Centang produk yang ingin di-checkout</span>
                        </div>

                        @php $grandTotal = 0; @endphp
                        @foreach ($cart as $item)
                            @php
                                $id = $item['id'] ?? null;
                                $qty = (int) ($item['qty'] ?? 1);
                                $price = (float) ($item['price'] ?? 0);
                                $subtotal = $qty * $price;
                                $grandTotal += $subtotal;
                            @endphp
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 py-3 border-bottom border-secondary-subtle">
                                <div class="d-flex align-items-center gap-3">
                                    @if ($id)
                                        <input
                                            type="checkbox"
                                            name="selected_ids[]"
                                            value="{{ $id }}"
                                            class="form-check-input item-checkbox"
                                            checked
                                        >
                                    @endif
                                    <div>
                                        <div class="fw-semibold">{{ $item['name'] ?? 'Produk' }}</div>
                                        <small class="text-secondary">Rp {{ number_format($price, 0, ',', '.') }}</small>
                                    </div>
                                </div>

                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge bg-secondary">Qty: {{ $qty }}</span>
                                    <div class="fw-semibold ms-2 text-warning">Rp {{ number_format($subtotal, 0, ',', '.') }}</div>
                                </div>
                            </div>
                        @endforeach

                        <div class="d-flex justify-content-between align-items-center pt-3">
                            <span class="fw-bold">Total Seluruh Keranjang</span>
                            <span class="h5 fw-bold text-warning mb-0">Rp {{ number_format($grandTotal, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-warning text-dark fw-semibold w-100 py-2">
                    Checkout Item Terpilih
                </button>
            </form>

            {{-- Form update & hapus diletakkan terpisah di luar form checkout agar tidak bersarang --}}
            <div class="mt-3">
                @foreach ($cart as $item)
                    @php
                        $id = $item['id'] ?? null;
                        $qty = (int) ($item['qty'] ?? 1);
                    @endphp
                    @if ($id)
                        <div class="d-flex justify-content-between align-items-center py-2 px-3 mb-2 rounded bg-body-tertiary border border-secondary-subtle small">
                            <span class="fw-semibold">{{ $item['name'] ?? 'Produk' }}</span>
                            <div class="d-flex align-items-center gap-2">
                                <form method="POST" action="{{ url('/cart/update/' . $id) }}" class="d-flex align-items-center gap-1 mb-0">
                                    @csrf
                                    @method('PATCH')
                                    <input type="number" name="qty" min="1" value="{{ $qty }}" class="form-control form-control-sm" style="width: 68px;">
                                    <button type="submit" class="btn btn-outline-warning btn-sm">Update</button>
                                </form>
                                <form method="POST" action="{{ url('/cart/remove/' . $id) }}" class="mb-0">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                                </form>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        @endif
    </div>

    <script>
        const checkAll = document.getElementById('check-all');
        const itemChecks = document.querySelectorAll('.item-checkbox');
        if (checkAll && itemChecks.length > 0) {
            checkAll.addEventListener('change', function () {
                itemChecks.forEach(cb => cb.checked = this.checked);
            });
        }
    </script>
</body>
</html>