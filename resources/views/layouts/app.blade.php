<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SmartLaundry') — Manajemen Laundry & Antar-Jemput</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark sl-navbar sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ route('home') }}">
                <span class="bg-white text-primary rounded-3 px-2 py-1 d-inline-flex align-items-center">
                    <i class="bi bi-droplet-fill"></i>
                </span>
                <span>SmartLaundry</span>
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain" aria-controls="navbarMain" aria-expanded="false" aria-label="Buka navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMain">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-3 gap-1">
                    @auth
                        @if (auth()->user()->isKasir())
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('kasir.dashboard') ? 'active' : '' }}" href="{{ route('kasir.dashboard') }}">
                                    <i class="bi bi-speedometer2 me-1"></i> Dashboard
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('kasir.transactions.*') ? 'active' : '' }}" href="{{ route('kasir.transactions.index') }}">
                                    <i class="bi bi-receipt me-1"></i> Pesanan & Transaksi
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('kasir.packages.*') ? 'active' : '' }}" href="{{ route('kasir.packages.index') }}">
                                    <i class="bi bi-box-seam me-1"></i> Paket Laundry
                                </a>
                            </li>
                        @else
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('pelanggan.dashboard') ? 'active' : '' }}" href="{{ route('pelanggan.dashboard') }}">
                                    <i class="bi bi-house-door me-1"></i> Portal Pelanggan
                                </a>
                            </li>
                        @endif
                    @else
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                                <i class="bi bi-house me-1"></i> Beranda
                            </a>
                        </li>
                    @endauth
                </ul>

                <div class="d-flex align-items-center gap-2">
                    @auth
                        <div class="text-white small me-2 d-flex align-items-center gap-2">
                            <i class="bi bi-person-circle fs-5"></i>
                            <div class="lh-sm">
                                <div class="fw-semibold">{{ auth()->user()->name }}</div>
                                <span class="badge bg-light text-primary" style="font-size: 0.7rem;">
                                    {{ auth()->user()->isKasir() ? 'Kasir / Admin' : 'Pelanggan' }}
                                </span>
                            </div>
                        </div>
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-light btn-sm fw-semibold text-primary">
                                <i class="bi bi-box-arrow-right me-1"></i> Keluar
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm fw-semibold px-3">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="btn btn-light btn-sm fw-semibold text-primary px-3">
                            Daftar Pelanggan
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="py-4">
        <div class="container">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 rounded-3 d-flex align-items-center" role="alert">
                    <i class="bi bi-check-circle-fill me-2 fs-5"></i>
                    <div>{{ session('success') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 rounded-3 d-flex align-items-center" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                    <div>{{ session('error') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <footer class="sl-footer py-3 mt-auto">
        <div class="container text-center text-muted small">
            &copy; {{ date('Y') }} <strong>SmartLaundry</strong> — Sistem Manajemen Laundry &amp; Layanan Antar-Jemput Cucian.
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('form[data-loading-form]').forEach(function (form) {
                form.addEventListener('submit', function (event) {
                    const submitBtn = form.querySelector('button[type="submit"]');
                    if (!submitBtn) {
                        return;
                    }

                    if (submitBtn.dataset.submitting === 'true') {
                        event.preventDefault();
                        return;
                    }

                    submitBtn.dataset.submitting = 'true';
                    submitBtn.dataset.originalHtml = submitBtn.innerHTML;
                    submitBtn.disabled = true;

                    const loadingText = submitBtn.dataset.loadingText || 'Memproses...';
                    submitBtn.innerHTML =
                        '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>' +
                        loadingText;
                });
            });
        });

        window.addEventListener('pageshow', function (event) {
            if (!event.persisted) {
                return;
            }
            document.querySelectorAll('form[data-loading-form] button[type="submit"]').forEach(function (btn) {
                if (btn.dataset.originalHtml) {
                    btn.innerHTML = btn.dataset.originalHtml;
                }
                btn.disabled = false;
                btn.dataset.submitting = 'false';
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
