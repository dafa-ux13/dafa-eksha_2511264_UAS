<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil & Edit Akun - KopiNusantara Roastery</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-light py-4">
    <div class="container" style="max-width: 720px;">
        @php
            $backUrl = ($user->role ?? null) === 'admin'
                ? url('/admin/dashboard')
                : url('/pembeli/dashboard');
        @endphp

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <div>
                <h1 class="h4 fw-bold text-warning mb-0">Informasi & Edit Profil</h1>
                <small class="text-secondary">Kelola data diri dan keamanan akun kamu</small>
            </div>

            <div class="d-flex align-items-center gap-2">
                <a href="{{ $backUrl }}" class="btn btn-outline-warning btn-sm">Kembali ke Dashboard</a>
                <form method="POST" action="{{ url('/logout') }}" class="d-inline mb-0">
                    @csrf
                    <button type="submit" class="btn btn-outline-secondary btn-sm">Logout</button>
                </form>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success py-2 small">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger py-2 small">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Kartu Ringkasan Informasi Akun Saat Ini --}}
        <div class="card border-secondary-subtle bg-dark text-light mb-4">
            <div class="card-header border-secondary-subtle">
                <h2 class="h6 fw-bold text-warning mb-0">Informasi Akun Saat Ini</h2>
            </div>
            <div class="card-body">
                <div class="row g-3 small">
                    <div class="col-sm-6">
                        <div class="text-secondary">Nama Lengkap</div>
                        <div class="fw-semibold fs-6">{{ $user->name }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-secondary">Email Terdaftar</div>
                        <div class="fw-semibold fs-6">{{ $user->email }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-secondary">Role Pengguna</div>
                        <div>
                            <span class="badge bg-warning text-dark text-uppercase">{{ $user->role ?? 'customer' }}</span>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-secondary">Terdaftar Sejak</div>
                        <div class="fw-semibold">{{ $user->created_at ? $user->created_at->format('d M Y, H:i') : '-' }}</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Form Pembaruan Data Profil --}}
        <div class="card border-secondary-subtle bg-dark text-light">
            <div class="card-header border-secondary-subtle">
                <h2 class="h6 fw-bold text-warning mb-0">Perbarui Data Profil</h2>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="name" class="form-label small text-secondary">Nama Lengkap</label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name', $user->name) }}"
                            class="form-control bg-dark text-light border-secondary @error('name') is-invalid @enderror"
                            required
                        >
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label small text-secondary">Alamat Email</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email', $user->email) }}"
                            class="form-control bg-dark text-light border-secondary @error('email') is-invalid @enderror"
                            required
                        >
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <hr class="border-secondary my-4">
                    <div class="small text-warning fw-semibold mb-2">Ganti Password (Opsional)</div>

                    <div class="mb-3">
                        <label for="password" class="form-label small text-secondary">Password Baru</label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-control bg-dark text-light border-secondary @error('password') is-invalid @enderror"
                            placeholder="Kosongkan jika tidak ingin mengganti password"
                        >
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label small text-secondary">Konfirmasi Password Baru</label>
                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            class="form-control bg-dark text-light border-secondary"
                            placeholder="Ulangi password baru"
                        >
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ $backUrl }}" class="btn btn-outline-secondary btn-sm">Batal</a>
                        <button type="submit" class="btn btn-warning btn-sm text-dark fw-semibold px-4">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>