<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk (Admin) - KopiNusantara Roastery</title>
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
        $item = $product ?? null;
        $categoryList = $categories ?? collect();
    @endphp

    <div class="container py-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <div>
                <h1 class="h3 fw-bold text-warning mb-1">Edit Produk</h1>
                <p class="text-secondary small mb-0">Perbarui informasi, kategori, stok, dan foto produk</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary btn-sm">&larr; Kembali ke Daftar Produk</a>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-warning btn-sm">Dashboard</a>
            </div>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <div class="fw-semibold mb-1">Periksa kembali inputan kamu:</div>
                <ul class="mb-0 small">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if ($item)
            <div class="card border-secondary-subtle shadow-sm">
                <div class="card-body">
                    <form action="{{ route('admin.products.update', $item) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Produk</label>
                            <input type="text" id="name" name="name"
                                value="{{ old('name', $item->name) }}"
                                class="form-control @error('name') is-invalid @enderror" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <label for="category_id" class="form-label">Kategori</label>
                                <select id="category_id" name="category_id"
                                    class="form-select @error('category_id') is-invalid @enderror">
                                    <option value="">-- Pilih Kategori --</option>
                                    @foreach ($categoryList as $category)
                                        <option value="{{ $category->id }}"
                                            {{ (string) old('category_id', $item->category_id) === (string) $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="price" class="form-label">Harga (Rp)</label>
                                <input type="number" id="price" name="price" min="0" step="1"
                                    value="{{ old('price', $item->price) }}"
                                    class="form-control @error('price') is-invalid @enderror" required>
                                @error('price')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="stock" class="form-label">Stok</label>
                                <input type="number" id="stock" name="stock" min="0" step="1"
                                    value="{{ old('stock', $item->stock) }}"
                                    class="form-control @error('stock') is-invalid @enderror" required>
                                @error('stock')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Deskripsi</label>
                            <textarea id="description" name="description" rows="4"
                                class="form-control @error('description') is-invalid @enderror">{{ old('description', $item->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="image" class="form-label">Foto Produk</label>
                            <input type="file" id="image" name="image" accept="image/*"
                                class="form-control @error('image') is-invalid @enderror" onchange="previewEditImage(event)">
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text text-secondary">Kosongkan jika tidak ingin mengganti foto produk.</div>

                            <div class="d-flex flex-wrap gap-3 mt-3">
                                <div>
                                    <div class="small text-secondary mb-1">Foto Saat Ini</div>
                                    @if (!empty($item->image) && file_exists(storage_path('app/public/' . $item->image)))
                                        <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}"
                                            class="rounded border border-secondary object-fit-cover"
                                            style="width: 96px; height: 96px;">
                                    @else
                                        <span class="badge text-bg-secondary">No Img</span>
                                    @endif
                                </div>

                                <div id="newPreviewWrapper" class="d-none">
                                    <div class="small text-warning mb-1">Preview Foto Baru</div>
                                    <img id="newPreviewImg" src="#" alt="Preview Foto Baru"
                                        class="rounded border border-warning object-fit-cover"
                                        style="width: 96px; height: 96px;">
                                </div>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-warning fw-semibold text-dark">Simpan Perubahan</button>
                            <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        @else
            <div class="alert alert-warning">Data produk tidak ditemukan.</div>
        @endif
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function previewEditImage(event) {
            const file = event.target.files[0];
            const wrapper = document.getElementById('newPreviewWrapper');
            const img = document.getElementById('newPreviewImg');

            if (!file) {
                wrapper.classList.add('d-none');
                img.src = '#';
                return;
            }

            img.src = URL.createObjectURL(file);
            wrapper.classList.remove('d-none');
        }
    </script>
</body>

</html>