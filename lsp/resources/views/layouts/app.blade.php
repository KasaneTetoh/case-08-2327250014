<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'LSP Futsal')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
          rel="stylesheet">

          <style>
    body {
        background: #f4f7f5;
        color: #202b26;
        font-family: 'Segoe UI', sans-serif;
    }

    .lsp-hero {
        position: relative;
        overflow: hidden;
        min-height: 350px;
        display: flex;
        align-items: center;
        padding: 45px;
        border-radius: 22px;
        color: white;
        background:
            linear-gradient(90deg, rgba(8, 25, 18, .96), rgba(8, 45, 28, .72)),
            url('/images/banner-futsal.jpg') center/cover;
        background-color: #123d2a;
    }

    .lsp-hero-content {
        position: relative;
        z-index: 2;
        max-width: 620px;
    }

    .lsp-eyebrow,
    .lsp-section-label {
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 2px;
        color: #80e6a4;
    }

    .lsp-hero-decoration {
        position: absolute;
        right: 7%;
        font-size: 190px;
        color: rgba(255,255,255,.10);
        transform: rotate(-20deg);
    }

    .lsp-stat-card {
        display: flex;
        align-items: center;
        gap: 16px;
        height: 100%;
        padding: 22px;
        background: white;
        border-radius: 16px;
        border: 1px solid #e9efeb;
        box-shadow: 0 4px 18px rgba(0,0,0,.035);
    }

    .lsp-stat-icon {
        display: flex;
        justify-content: center;
        align-items: center;
        width: 55px;
        height: 55px;
        border-radius: 14px;
        font-size: 25px;
    }

    .lsp-field-card {
        border: 0;
        overflow: hidden;
        border-radius: 16px;
        box-shadow: 0 4px 18px rgba(0,0,0,.05);
        transition: transform .2s, box-shadow .2s;
    }

    .lsp-field-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,.10);
    }

    .lsp-field-card .card-img-top {
        height: 200px;
        object-fit: cover;
    }

    .lsp-image-placeholder {
        height: 200px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        gap: 8px;
        background: #e8eee9;
        color: #64756a;
    }

    .lsp-image-placeholder i {
        font-size: 40px;
    }

    .lsp-video-card {
        overflow: hidden;
        border-radius: 18px;
        background: #15271e;
        min-height: 300px;
    }

    .lsp-video-card video {
        display: block;
        width: 100%;
        max-height: 480px;
        background: #000;
    }

    .lsp-video-placeholder {
        min-height: 300px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 30px;
        color: white;
        background: linear-gradient(135deg, #102c20, #236440);
    }

    .lsp-play-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 65px;
        height: 65px;
        border-radius: 50%;
        background: #198754;
        font-size: 35px;
    }

    @media (max-width: 768px) {
        .lsp-hero {
            min-height: 320px;
            padding: 28px 22px;
        }

        .lsp-hero h1 {
            font-size: 30px;
        }

        .lsp-hero-decoration {
            right: -35px;
            font-size: 120px;
        }
    }
</style>
@stack('styles')
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/">
                LSP FUTSAL
            </a>

            <div class="ms-auto d-flex gap-2">
                @guest
                    <a href="{{ route('login') }}"
                       class="btn btn-outline-light btn-sm">
                        Login
                    </a>

                    <a href="{{ route('register') }}"
                       class="btn btn-success btn-sm">
                        Daftar
                    </a>
                @endguest

                @auth
                    <span class="text-white align-self-center small">
                        {{ Auth::user()->name }}
                    </span>

                    @if (auth()->user()->role === 'admin')
    <a href="{{ route('admin.bookings.index') }}"
       class="btn btn-outline-light btn-sm me-2">
        <i class="bi bi-calendar-check me-1"></i>
        Data Booking
    </a>
@endif

@if (auth()->user()->role === 'admin')
    <a href="{{ route('admin.payments.index') }}"
       class="btn btn-outline-light btn-sm me-2">
        <i class="bi bi-credit-card me-1"></i>
        Data Pembayaran
    </a>
@endif

@if (auth()->user()->role === 'admin')
    <a href="{{ route('admin.users.index') }}"
       class="btn btn-outline-warning btn-sm me-2">
        <i class="bi bi-person-check me-1"></i>
        Verifikasi Pengguna
    </a>
@endif


                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="btn btn-danger btn-sm">
                            Logout
                        </button>
                    </form>
                @endauth
            </div>
        </div>
    </nav>

    <main class="container py-5">

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close"
                        data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="btn-close"
                        data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
        

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')
</body>
</html>
