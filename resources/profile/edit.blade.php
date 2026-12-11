<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - KopiNusantara Roastery</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-dark text-light py-4">
    <div class="container" style="max-width: 640px;">
        @php
            $backUrl = ($user->role ?? null) === 'admin'
                ? url('/admin/dashboard')
                : url('/pembeli/dashboard');
        @endphp

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <div>
                <h1 class="h4 fw-bold text-warning mb-0">Profil Pengguna</h1>
                <small class="text-secondary">Role aktif: {{ $user->role ?? 'customer' }}</small>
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

        <div class="card border-secondary-subtle bg-dark text-light">
            <div class="card-body p-4">
                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="name" class="form-label small text-secondary">Nama Lengkap</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}"
                            class="form-control bg-dark text-light border-secondary @error('name') is-invalid @enderror"
                            required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label small text-secondary">Alamat Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}"
                            class="form-control bg-dark text-light border-secondary @error('email') is-invalid @enderror"
                            required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <hr class="border-secondary my-4">
                    <div class="small text-warning fw-semibold mb-2">Ganti Password (Opsional)</div>

                    <div class="mb-3">
                        <label for="password" class="form-label small text-secondary">Password Baru</label>
                        <input type="password" id="password" name="password"
                            class="form-control bg-dark text-light border-secondary @error('password') is-invalid @enderror"
                            placeholder="Kosongkan jika tidak ingin mengganti password">
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label small text-secondary">Konfirmasi Password
                            Baru</label>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                            class="form-control bg-dark text-light border-secondary" placeholder="Ulangi password baru">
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