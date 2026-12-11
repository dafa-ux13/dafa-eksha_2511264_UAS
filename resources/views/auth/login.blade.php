<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - KopiNusantara Roastery</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-light d-flex align-items-center min-vh-100">
    <div class="container" style="max-width: 440px;">
        <div class="card border-secondary-subtle">
            <div class="card-body p-4">
                <h1 class="h4 fw-bold text-warning mb-1">Login Akun</h1>
                <p class="text-secondary small mb-4">KopiNusantara Roastery</p>

                @if (session('success'))
                    <div class="alert alert-success py-2 small">{{ session('success') }}</div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger py-2 small">{{ session('error') }}</div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger py-2 small">{{ $errors->first() }}</div>
                @endif

                <form method="POST" action="{{ url('/login') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="role" class="form-label">Masuk Sebagai</label>
                        <select id="role" name="role" class="form-select" required>
                            <option value="customer" {{ old('role', 'customer') === 'customer' ? 'selected' : '' }}>
                                Pembeli (Dashboard Pembeli)
                            </option>
                            <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>
                                Admin (Dashboard Admin)
                            </option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input id="email" type="email" name="email" class="form-control"
                            value="{{ old('email') }}" required autofocus>
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label">Password</label>
                        <input id="password" type="password" name="password" class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-warning fw-semibold text-dark w-100 mb-3">
                        Login
                    </button>

                    <div class="text-center small text-secondary">
                        Belum punya akun? <a href="{{ url('/register') }}" class="text-warning">Daftar di sini</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.bundle.min.js"></script>
</body>
</html>