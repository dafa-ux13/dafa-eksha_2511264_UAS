<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - KopiNusantara Roastery</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-light py-4">
    <div class="container" style="max-width: 720px;">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h4 fw-bold text-warning mb-0">Checkout</h1>
            <div class="d-flex gap-2">
                <a href="{{ url('/cart') }}" class="btn btn-outline-warning btn-sm">Keranjang</a>
                <a href="{{ url('/pembeli/dashboard') }}" class="btn btn-outline-secondary btn-sm">Dashboard</a>
            </div>
        </div>

        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        @if (empty($cart))
            <div class="alert alert-secondary">Belum ada item untuk di-checkout.</div>
        @else
            <div class="card border-secondary-subtle mb-4">
                <div class="card-body">
                    <h2 class="h6 text-warning mb-3">Ringkasan Item yang Di-checkout</h2>
                    @php $grandTotal = 0; @endphp
                    @foreach ($cart as $item)
                        @php
                            $qty = (int) ($item['qty'] ?? 1);
                            $price = (float) ($item['price'] ?? 0);
                            $subtotal = $qty * $price;
                            $grandTotal += $subtotal;
                        @endphp
                        <div class="d-flex justify-content-between py-2 border-bottom border-secondary-subtle">
                            <div>
                                <div class="fw-semibold">{{ $item['name'] ?? 'Produk' }}</div>
                                <small class="text-secondary">{{ $qty }} x Rp {{ number_format($price, 0, ',', '.') }}</small>
                            </div>
                            <div class="fw-semibold">Rp {{ number_format($subtotal, 0, ',', '.') }}</div>
                        </div>
                    @endforeach
                    <div class="d-flex justify-content-between pt-3 fw-bold text-warning">
                        <span>Total Bayar</span>
                        <span>Rp {{ number_format($grandTotal, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ url('/checkout') }}" class="card border-secondary-subtle">
                @csrf
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Penerima</label>
                        <input type="text" name="customer_name" class="form-control" value="{{ old('customer_name', auth()->user()->name ?? '') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">No. HP / WA</label>
                        <input type="text" name="customer_phone" class="form-control" value="{{ old('customer_phone', auth()->user()->phone ?? '') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Alamat Pengiriman</label>
                        <textarea name="shipping_address" rows="3" class="form-control" required>{{ old('shipping_address', auth()->user()->address ?? '') }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-warning fw-semibold text-dark w-100">Proses Checkout</button>
                </div>
            </form>
        @endif
    </div>
</body>
</html>n