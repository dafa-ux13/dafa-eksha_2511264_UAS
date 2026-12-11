<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Barang #{{ $product->id }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-dark text-light d-flex align-items-center min-vh-100 py-4">
    <div class="container" style="max-width: 540px;">
        @if ($errors->any())
            <div class="alert alert-danger py-2">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="card border-secondary-subtle">
            <div class="card-body p-4">
                <form method="POST" action="{{ url('/admin/products/' . $product->id) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Barang</label>
                        <input id="name" type="text" name="name" class="form-control"
                            value="{{ old('name', $product->name ?? $product->title ?? '') }}" required>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label for="price" class="form-label">Harga</label>
                            <input id="price" type="number" step="any" min="0" name="price" class="form-control"
                                value="{{ old('price', $product->price ?? 0) }}" required>
                        </div>

                        <div class="col-6">
                            <label for="stock" class="form-label">Stok</label>
                            <input id="stock" type="number" min="0" name="stock" class="form-control"
                                value="{{ old('stock', $product->stock ?? $product->qty ?? $product->quantity ?? 0) }}"
                                required>
                        </div>
                    </div>

                    @if (($categories ?? collect())->count() > 0)
                        <div class="mb-3">
                            <label for="category_id" class="form-label">Kategori</label>
                            <select id="category_id" name="category_id" class="form-select">
                                <option value="">-- Pilih Kategori --</option>
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat->id }}" @selected(old('category_id', $product->category_id ?? '') == $cat->id)>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    <div class="mb-4">
                        <label for="description" class="form-label">Deskripsi</label>
                        <input id="description" type="text" name="description" class="form-control"
                            value="{{ old('description', $product->description ?? '') }}">
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-warning fw-semibold text-dark">Simpan</button>
                        <a href="{{ url('/admin/products') }}" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>