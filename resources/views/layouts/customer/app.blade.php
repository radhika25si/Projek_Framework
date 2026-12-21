<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>@yield('title', 'Berkah Kue - Pemesanan Online')</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <link href="{{ asset('assets/images/Mentahan logo .jpeg') }}" rel="icon">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <link href="{{ asset('assets-guest/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets-guest/css/style.css') }}" rel="stylesheet">

    <style>
        .customer-navbar .navbar-nav .nav-link {
            padding: 22px 14px;
        }
        @media (max-width: 991.98px) {
            .customer-navbar .navbar-nav .nav-link {
                padding: 10px 0;
            }
        }
        .wabi-surface-card {
            background-color: #FFFFFF;
            border: 1px solid var(--border-ceramic);
            border-radius: 16px;
        }
        .badge-ready-stock {
            background-color: var(--matcha-tint);
            color: var(--matcha);
            border: 1px solid var(--matcha);
        }
        .badge-preorder {
            background-color: var(--kinako-tint);
            color: var(--primary-accessible);
            border: 1px solid var(--primary-accessible);
        }
    </style>
    @stack('styles')
</head>

<body class="bg-light d-flex flex-column min-vh-100">
    @php
        $cartCount = app(\App\Services\CartService::class)->totalQuantity();
    @endphp

    <div class="container-fluid top-bar bg-dark text-light px-0">
        <div class="row gx-0 align-items-center d-none d-lg-flex">
            <div class="col-lg-7 px-5 text-start">
                <span class="small text-light">
                    <i class="far fa-clock text-primary me-2" aria-hidden="true"></i>
                    Buka Setiap Hari: {{ config('toko.jam_buka') }} &nbsp;|&nbsp; Pesan Online &amp; Pengiriman Same-Day
                </span>
            </div>
            <div class="col-lg-5 px-5 text-end">
                <small class="me-2">Hubungi kami:</small>
                <div class="h-100 d-inline-flex align-items-center">
                    <a class="btn-lg-square text-primary pe-0" href="https://wa.me/{{ config('toko.no_wa') }}" target="_blank" rel="noopener" aria-label="WhatsApp {{ config('toko.nama') }}">
                        <i class="fab fa-whatsapp" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top py-lg-0 px-lg-4 shadow-sm customer-navbar">
        <a href="{{ route('beranda') }}" class="navbar-brand ms-3 ms-lg-0 d-flex align-items-center flex-shrink-0">
            <img src="{{ asset('assets/images/Mentahan logo .jpeg') }}" alt="Logo {{ config('toko.nama') }}" width="40" height="40" style="width: 40px; height: 40px; object-fit: contain; border-radius: 50%; margin-right: 8px;">
            <span class="text-primary m-0 fs-4 fw-bold" style="font-family: 'Playfair Display', serif;">{{ config('toko.nama') }}</span>
        </a>
        <button type="button" class="navbar-toggler me-4" data-bs-toggle="collapse" data-bs-target="#customerNavbarCollapse" aria-label="Buka navigasi menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="customerNavbarCollapse">
            <div class="navbar-nav mx-auto p-4 p-lg-0">
                <a href="{{ route('beranda') }}" class="nav-item nav-link text-nowrap px-2">Beranda</a>
                <a href="{{ route('beranda') }}#produk" class="nav-item nav-link text-nowrap px-2">Katalog</a>
                <a href="{{ route('keranjang.index') }}" class="nav-item nav-link text-nowrap px-2 {{ request()->routeIs('keranjang.*', 'checkout.*') ? 'active' : '' }}">
                    <i class="fa fa-shopping-basket me-1" aria-hidden="true"></i>Keranjang
                    <span class="badge rounded-pill bg-primary text-dark ms-1">{{ $cartCount }}</span>
                </a>
                <a href="{{ route('pesanan-saya.index') }}" class="nav-item nav-link text-nowrap px-2 {{ request()->routeIs('pesanan-saya.*', 'pesanan.nota') ? 'active' : '' }}">
                    <i class="fa fa-receipt me-1" aria-hidden="true"></i>Pesanan Saya
                </a>
            </div>
            <div class="d-flex flex-column flex-lg-row align-items-lg-center gap-2 pb-3 pb-lg-0 flex-shrink-0">
                @auth
                    <a href="{{ route('profile.edit') }}" class="d-flex align-items-center gap-2 px-2 py-1 rounded-pill bg-dark bg-opacity-50 border border-light border-opacity-25 text-decoration-none" title="Profil Saya">
                        <img src="{{ Auth::user()->profile_picture_url }}" alt="{{ Auth::user()->name }}" style="width: 28px; height: 28px; border-radius: 50%; object-fit: cover; border: 1.5px solid #EAA636;">
                        <span class="text-light small fw-semibold text-nowrap">{{ Auth::user()->name }}</span>
                        <span class="badge bg-primary text-dark rounded-pill" style="font-size: 10px;">{{ Auth::user()->role }}</span>
                    </a>
                    @if (Auth::user()->role === 'Admin')
                        <a href="{{ route('dashboard') }}" class="btn btn-primary btn-sm rounded-pill py-2 px-3 shadow-sm text-nowrap">
                            <i class="fa fa-tachometer-alt me-1" aria-hidden="true"></i> Dashboard
                        </a>
                    @endif
                    <form method="POST" action="{{ route('auth.logout') }}" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-outline-light btn-sm rounded-pill py-2 px-3 text-nowrap">
                            <i class="fa fa-sign-out-alt me-1" aria-hidden="true"></i> Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary rounded-pill py-2 px-4 shadow-sm">
                        <i class="fa fa-sign-in-alt me-1" aria-hidden="true"></i> Masuk
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-outline-light rounded-pill py-2 px-4">
                        <i class="fa fa-user-plus me-1" aria-hidden="true"></i> Daftar
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="flex-grow-1 py-4 py-md-5">
        <div class="container">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 rounded-3 shadow-sm mb-4" role="status">
                    <i class="fa fa-check-circle flex-shrink-0" aria-hidden="true"></i>
                    <div class="flex-grow-1">{{ session('success') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup notifikasi"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 rounded-3 shadow-sm mb-4" role="alert">
                    <i class="fa fa-exclamation-circle flex-shrink-0" aria-hidden="true"></i>
                    <div class="flex-grow-1">{{ session('error') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup notifikasi"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm mb-4" role="alert">
                    <div class="d-flex align-items-start gap-2">
                        <i class="fa fa-exclamation-triangle mt-1 flex-shrink-0" aria-hidden="true"></i>
                        <div class="flex-grow-1">
                            <strong class="d-block mb-1">Periksa kembali data Anda:</strong>
                            <ul class="mb-0 ps-3 small">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup notifikasi"></button>
                    </div>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <footer class="container-fluid bg-dark text-light footer mt-auto py-4">
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-md-7">
                    <h5 class="text-light mb-2">{{ config('toko.nama') }}</h5>
                    <p class="small mb-1 text-light">
                        <i class="fa fa-map-marker-alt text-primary me-2" aria-hidden="true"></i>{{ config('toko.alamat') }}
                    </p>
                    <p class="small mb-0 text-light">
                        <i class="fa fa-phone-alt text-primary me-2" aria-hidden="true"></i>{{ config('toko.no_wa_tampil') }}
                        &nbsp;&middot;&nbsp;
                        <i class="fa fa-envelope text-primary me-1" aria-hidden="true"></i>{{ config('toko.email') }}
                    </p>
                </div>
                <div class="col-md-5 text-md-end">
                    <a href="https://wa.me/{{ config('toko.no_wa') }}" target="_blank" rel="noopener" class="btn btn-primary rounded-pill px-4 py-2 me-2 mb-2 mb-md-0">
                        <i class="fab fa-whatsapp me-1" aria-hidden="true"></i> Chat WhatsApp
                    </a>
                    <a href="{{ config('toko.maps_url') }}" target="_blank" rel="noopener" class="btn btn-outline-light rounded-pill px-3 py-2">
                        <i class="fa fa-map-marked-alt me-1" aria-hidden="true"></i> Lokasi Toko
                    </a>
                </div>
            </div>
        </div>
    </footer>

    <div class="container-fluid copyright text-light py-3">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 small">
            <span>&copy; {{ date('Y') }} <a href="{{ route('beranda') }}">{{ config('toko.nama') }}</a>, Semua Hak Dilindungi.</span>
            <span>Buka Setiap Hari: {{ config('toko.jam_buka') }}</span>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>

</html>
