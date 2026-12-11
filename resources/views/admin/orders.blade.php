<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Transaksi - KopiNusantara Roastery</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-dark text-light py-4">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <div>
                <h1 class="h4 fw-bold text-warning mb-0">Kelola Transaksi Penjualan</h1>
                <small class="text-secondary">Login sebagai: {{ auth()->user()->name ?? 'Admin' }}</small>
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ url('/admin/dashboard') }}" class="btn btn-outline-warning btn-sm">Dashboard</a>
                <a href="{{ url('/admin/categories') }}" class="btn btn-outline-warning btn-sm">Kategori</a>
                <a href="{{ url('/admin/products') }}" class="btn btn-outline-warning btn-sm">Produk</a>
                <form method="POST" action="{{ url('/logout') }}" class="d-inline mb-0">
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
        @if ($errors->any())
            <div class="alert alert-danger py-2 small">{{ $errors->first() }}</div>
        @endif

        <div class="card border-secondary-subtle bg-dark text-light">
            <div
                class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2 border-secondary-subtle">
                <h2 class="h6 fw-bold text-warning mb-0">Tabel Penjualan</h2>

                <form method="GET" action="{{ url('/admin/orders') }}" class="d-flex align-items-center gap-2 mb-0">
                    @php $filterStatus = strtoupper(request('status', 'ALL')); @endphp
                    <select name="status" class="form-select form-select-sm bg-dark text-light border-secondary"
                        onchange="this.form.submit()">
                        <option value="ALL" {{ $filterStatus === 'ALL' ? 'selected' : '' }}>Semua Status</option>
                        <option value="PENDING" {{ $filterStatus === 'PENDING' ? 'selected' : '' }}>PENDING</option>
                        <option value="PROCESSING" {{ $filterStatus === 'PROCESSING' ? 'selected' : '' }}>PROCESSING
                        </option>
                        <option value="COMPLETED" {{ $filterStatus === 'COMPLETED' ? 'selected' : '' }}>COMPLETED</option>
                        <option value="CANCELLED" {{ $filterStatus === 'CANCELLED' ? 'selected' : '' }}>CANCELLED</option>
                    </select>
                </form>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-dark table-hover align-middle mb-0">
                        <thead>
                            <tr class="text-secondary small">
                                <th class="ps-3">ID / Invoice</th>
                                <th>Pembeli</th>
                                <th>Total Bayar</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th class="pe-3 text-end">Aksi Edit Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($orders ?? [] as $order)
                                @php
                                    $orderId = $order->id;
                                    $invoiceLabel = $order->invoice ?? $order->invoice_number ?? $order->order_code ?? ('#' . $orderId);
                                    $buyerName = $order->customer_name ?? $order->user_name ?? $order->buyer_name ?? 'Pembeli';
                                    $totalAmount = (float) ($order->total_price ?? $order->total_amount ?? $order->grand_total ?? $order->total ?? 0);
                                    $currentStatus = strtoupper((string) ($order->status ?? 'PENDING'));
                                    $dateLabel = $order->created_at ?? '-';

                                    $badgeClass = match ($currentStatus) {
                                        'COMPLETED', 'PAID', 'DONE', 'SELESAI' => 'bg-success text-light',
                                        'CANCELLED', 'CANCELED', 'FAILED', 'BATAL' => 'bg-danger text-light',
                                        'PROCESSING', 'PROSES' => 'bg-info text-dark',
                                        default => 'bg-secondary text-light',
                                    };
                                @endphp
                                <tr>
                                    <td class="ps-3 fw-semibold text-warning">{{ $invoiceLabel }}</td>
                                    <td>{{ $buyerName }}</td>
                                    <td class="fw-semibold">Rp {{ number_format($totalAmount, 0, ',', '.') }}</td>
                                    <td>
                                        <span class="badge {{ $badgeClass }}">{{ $currentStatus }}</span>
                                    </td>
                                    <td class="text-secondary small">{{ $dateLabel }}</td>
                                    <td class="pe-3 text-end">
                                        <div class="d-inline-flex align-items-center justify-content-end gap-1">
                                            <form method="POST" action="{{ url('/admin/orders/' . $orderId . '/status') }}"
                                                class="d-inline-flex align-items-center gap-1 mb-0">
                                                @csrf
                                                @method('PATCH')

                                                <select name="status"
                                                    class="form-select form-select-sm bg-dark text-light border-secondary"
                                                    style="width: 135px;">
                                                    <option value="PENDING" {{ $currentStatus === 'PENDING' ? 'selected' : '' }}>PENDING</option>
                                                    <option value="PROCESSING" {{ $currentStatus === 'PROCESSING' ? 'selected' : '' }}>PROCESSING</option>
                                                    <option value="COMPLETED" {{ $currentStatus === 'COMPLETED' ? 'selected' : '' }}>COMPLETED</option>
                                                    <option value="CANCELLED" {{ $currentStatus === 'CANCELLED' ? 'selected' : '' }}>CANCELLED</option>
                                                </select>

                                                <button type="submit" class="btn btn-warning btn-sm text-dark fw-semibold">
                                                    Simpan
                                                </button>
                                            </form>

                                            @if (\Illuminate\Support\Facades\Route::has('admin.orders.destroy'))
                                                <form method="POST" action="{{ route('admin.orders.destroy', $orderId) }}"
                                                    class="d-inline mb-0"
                                                    onsubmit="return confirm('Yakin ingin menghapus transaksi ini?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-outline-danger btn-sm">
                                                        Hapus
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-secondary py-4">Belum ada data transaksi.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>