<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - KopiNusantara Roastery</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-light d-flex align-items-center min-vh-100 py-4">
    <div class="container" style="max-width: 460px;">
        <div class="card border-secondary-subtle">
            <div class="card-body p-4">
                <h1 class="h4 fw-bold text-warning mb-1">Register Akun</h1>
                <p class="text-secondary small mb-4">Pilih peran akun pembeli atau admin</p>

                @if ($errors->any())
                    <div class="alert alert-danger py-2 small">{{ $errors->first() }}</div>
                @endif

                <form method="POST" action="{{ url('/register') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="role" class="form-label">Daftar Sebagai</label>
                        <select id="role" name="role" class="form-select" required>
                            <option value="pembeli" {{ old('role', 'pembeli') === 'pembeli' ? 'selected' : '' }}>
                                Pembeli
                            </option>
                            <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>
                                Admin
                            </option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Lengkap</label>
                        <input id="name" type="text" name="name" class="form-control"
                            value="{{ old('name') }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input id="email" type="email" name="email" class="form-control"
                            value="{{ old('email') }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input id="password" type="password" name="password" class="form-control" required>
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                        <input id="password_confirmation" type="password" name="password_confirmation"
                            class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-warning fw-semibold text-dark w-100 mb-3">
                        Daftar Akun
                    </button>

                    <div class="text-center small text-secondary">
                        Sudah punya akun? <a href="{{ url('/login') }}" class="text-warning">Login di sini</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>