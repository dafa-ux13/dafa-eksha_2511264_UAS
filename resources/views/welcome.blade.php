<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KopiNusantara Roastery</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-dark text-light d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-lg bg-body-tertiary border-bottom border-secondary-subtle">
        <div class="container">
            <a class="navbar-brand fw-bold text-warning" href="{{ url('/') }}">
                KopiNusantara Roastery
            </a>
            <div class="d-flex align-items-center gap-2">
                @auth
                    <span class="text-secondary small me-2">Halo, {{ auth()->user()->name }}</span>
                    @if ((auth()->user()->role ?? null) === 'admin' || (auth()->user()->is_admin ?? false))
                        <a href="{{ url('/admin/dashboard') }}" class="btn btn-warning btn-sm fw-semibold text-dark">
                            Dashboard Admin
                        </a>
                    @endif
                    <form method="POST" action="{{ url('/logout') }}" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm">Logout</button>
                    </form>
                @else
                    <a href="{{ url('/login') }}" class="btn btn-outline-warning btn-sm fw-semibold">
                        Login
                    </a>
                    <a href="{{ url('/register') }}" class="btn btn-warning btn-sm fw-semibold text-dark">
                        Daftar Akun
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="container my-auto py-5 text-center" style="max-width: 680px;">
        @if (session('success'))
            <div class="alert alert-success py-2 mb-4">
                {{ session('success') }}
            </div>
        @endif

        <span class="badge text-bg-warning text-dark mb-3 px-3 py-2">Specialty Indonesian Coffee</span>
        <h1 class="display-5 fw-bold mb-3">Selamat Datang di <span class="text-warning">KopiNusantara Roastery</span>
        </h1>
        <p class="text-secondary lead mb-4">
            Biji kopi pilihan dari berbagai daerah di Nusantara, dipanggang segar untuk cita rasa terbaik.
        </p>

        <div class="d-flex justify-content-center gap-3 flex-wrap">
            @auth
                @if ((auth()->user()->role ?? null) === 'admin' || (auth()->user()->is_admin ?? false))
                    <a href="{{ url('/admin/dashboard') }}" class="btn btn-warning btn-lg fw-semibold text-dark px-4">
                        Masuk ke Dashboard Admin
                    </a>
                @else
                    <a href="{{ url('/my-orders') }}" class="btn btn-warning btn-lg fw-semibold text-dark px-4">
                        Pesanan Saya
                    </a>
                @endif
            @else
                <a href="{{ url('/login') }}" class="btn btn-warning btn-lg fw-semibold text-dark px-4">
                    Login Sekarang
                </a>
                <a href="{{ url('/register') }}" class="btn btn-outline-light btn-lg px-4">
                    Daftar Akun Baru
                </a>
            @endauth
        </div>
    </main>

    <footer class="border-top border-secondary-subtle py-3 text-center text-secondary small">
        &copy; {{ date('Y') }} KopiNusantara Roastery
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>