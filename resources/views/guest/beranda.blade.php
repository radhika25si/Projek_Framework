<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Berkah Kue - Toko Roti &amp; Kue Online Terpercaya</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="berkah kue, toko kue online, brownies, bolu gulung, tiramisu, kue ulang tahun" name="keywords">
    <meta content="Berkah Kue - Toko roti dan kue online terpercaya. Menyediakan berbagai kue homemade berkualitas seperti Brownies Fudgy, Bolu Gulung Pandan, Tiramisu Dessert Box, dan Custom Birthday Cake." name="description">

    <!-- Favicon -->
    <link href="{{ asset('assets/images/Mentahan logo .jpeg') }}" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="{{ asset('assets-guest/lib/animate/animate.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets-guest/lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="{{ asset('assets-guest/css/bootstrap.min.css') }}" rel="stylesheet">

    <!-- Berkah Kue v2 Design System Stylesheet -->
    <link href="{{ asset('assets-guest/css/style.css') }}" rel="stylesheet">
</head>

<body>
    @php
        $cartCount = app(\App\Services\CartService::class)->totalQuantity();
    @endphp
    <!-- Spinner Start -->
    <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-grow text-primary" role="status" aria-label="Memuat halaman"></div>
    </div>
    <!-- Spinner End -->


    <!-- Topbar Start (Jam Buka & Sosial Media tanpa URL teknis) -->
    <div class="container-fluid top-bar bg-dark text-light px-0">
        <div class="row gx-0 align-items-center d-none d-lg-flex">
            <div class="col-lg-7 px-5 text-start">
                <span class="small text-light">
                    <i class="far fa-clock text-primary me-2" aria-hidden="true"></i>
                    Buka Setiap Hari: {{ config('toko.jam_buka') }} &nbsp;|&nbsp; Pesan Online &amp; Pengiriman Same-Day
                </span>
            </div>
            <div class="col-lg-5 px-5 text-end">
                <small class="me-2">Ikuti kami:</small>
                <div class="h-100 d-inline-flex align-items-center">
                    <a class="btn-lg-square text-primary border-end rounded-0" href="#kontak" aria-label="Facebook {{ config('toko.nama') }}"><i class="fab fa-facebook-f" aria-hidden="true"></i></a>
                    <a class="btn-lg-square text-primary border-end rounded-0" href="https://wa.me/{{ config('toko.no_wa') }}" target="_blank" rel="noopener" aria-label="WhatsApp {{ config('toko.nama') }}"><i class="fab fa-whatsapp" aria-hidden="true"></i></a>
                    <a class="btn-lg-square text-primary border-end rounded-0" href="#kontak" aria-label="TikTok Berkah Kue"><i class="fab fa-tiktok" aria-hidden="true"></i></a>
                    <a class="btn-lg-square text-primary pe-0" href="#kontak" aria-label="Instagram Berkah Kue"><i class="fab fa-instagram" aria-hidden="true"></i></a>
                </div>
            </div>
        </div>
    </div>
    <!-- Topbar End -->


    <!-- Navbar Start -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top py-lg-0 px-lg-4">
        <a href="{{ route('beranda') }}" class="navbar-brand ms-3 ms-lg-0 d-flex align-items-center flex-shrink-0">
            <img src="{{ asset('assets/images/Mentahan logo .jpeg') }}" alt="Logo Berkah Kue" width="42" height="42" style="width: 42px; height: 42px; object-fit: contain; border-radius: 50%; margin-right: 8px;">
            <h1 class="text-primary m-0 fs-3">Berkah Kue</h1>
        </a>
        <button type="button" class="navbar-toggler me-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse" aria-label="Buka navigasi menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="navbar-nav mx-auto p-4 p-lg-0">
                <a href="{{ route('beranda') }}" class="nav-item nav-link active text-nowrap px-2">Beranda</a>
                <a href="#tentang" class="nav-item nav-link text-nowrap px-2">Tentang</a>
                <a href="#layanan" class="nav-item nav-link text-nowrap px-2">Layanan</a>
                <a href="#produk" class="nav-item nav-link text-nowrap px-2">Produk</a>
                <a href="#artikel" class="nav-item nav-link text-nowrap px-2">Artikel</a>
                <a href="#kontak" class="nav-item nav-link text-nowrap px-2">Kontak</a>
            </div>
            <div class="d-flex flex-column flex-lg-row align-items-lg-center gap-2 pb-3 pb-lg-0 flex-shrink-0">
                @auth
                    <a href="{{ route('keranjang.index') }}" class="btn btn-outline-light btn-sm rounded-pill py-2 px-3 text-nowrap">
                        <i class="fa fa-shopping-basket me-1" aria-hidden="true"></i> Keranjang
                        <span class="badge rounded-pill bg-primary text-dark ms-1">{{ $cartCount }}</span>
                    </a>
                    <a href="{{ route('pesanan-saya.index') }}" class="btn btn-outline-light btn-sm rounded-pill py-2 px-3 text-nowrap">
                        <i class="fa fa-receipt me-1" aria-hidden="true"></i> Pesanan Saya
                    </a>
                    <a href="{{ route('profile.edit') }}" class="d-flex align-items-center gap-2 px-2 py-1 rounded-pill bg-dark bg-opacity-50 border border-light border-opacity-25 text-decoration-none" title="Update Photo Profile">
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
    <!-- Navbar End -->


    <!-- Carousel Start -->
    <div class="container-fluid p-0 pb-5">
        <div class="owl-carousel header-carousel position-relative">
            <div class="owl-carousel-item position-relative">
                <img class="img-fluid w-100" src="{{ asset('assets-guest/img/carousel-1.jpg') }}" width="1440" height="720" alt="Berkah Kue - Kue Homemade Berkualitas">
                <div class="owl-carousel-inner">
                    <div class="container">
                        <div class="row justify-content-start">
                            <div class="col-lg-8">
                                <p class="text-primary text-uppercase fw-bold mb-2">// Toko Kue Terpercaya</p>
                                <h1 class="display-1 text-light mb-4 animated slideInDown">Kami Membuat Kue dengan Sepenuh Hati</h1>
                                <p class="text-light fs-5 mb-4 pb-3">Setiap kue kami dibuat dari bahan pilihan terbaik, tanpa pengawet, dan dipanggang dengan penuh cinta untuk keluarga Anda.</p>
                                <div class="d-flex flex-wrap gap-2">
                                    <a href="#produk" class="btn btn-primary rounded-pill py-3 px-5">Lihat Produk Kami</a>
                                    <a href="https://wa.me/{{ config('toko.no_wa') }}?text={{ urlencode('Halo ' . config('toko.nama') . ', saya ingin memesan kue') }}" target="_blank" rel="noopener" class="btn btn-outline-light rounded-pill py-3 px-4">
                                        <i class="fab fa-whatsapp text-primary me-2" aria-hidden="true"></i>Pesan via WhatsApp
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="owl-carousel-item position-relative">
                <img class="img-fluid w-100" src="{{ asset('assets-guest/img/carousel-2.jpg') }}" width="1440" height="720" alt="Berkah Kue - Pesan Kue Custom">
                <div class="owl-carousel-inner">
                    <div class="container">
                        <div class="row justify-content-start">
                            <div class="col-lg-8">
                                <p class="text-primary text-uppercase fw-bold mb-2">// Pesanan Custom Tersedia</p>
                                <h1 class="display-1 text-light mb-4 animated slideInDown">Kue Spesial untuk Momen Istimewa Anda</h1>
                                <p class="text-light fs-5 mb-4 pb-3">Dari ulang tahun hingga acara kantor, kami siap membuat kue custom sesuai keinginan Anda. Pesan sekarang!</p>
                                <a href="#kontak" class="btn btn-primary rounded-pill py-3 px-5">Pesan Sekarang</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Carousel End -->


    <!-- Facts Start -->
    <div class="container-fluid py-6">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="fact-item bg-light rounded text-center h-100 p-5">
                        <i class="fa fa-certificate fa-4x text-primary mb-4" aria-hidden="true"></i>
                        <p class="mb-2">Tahun Pengalaman</p>
                        <h1 class="display-5 mb-0" data-toggle="counter-up">5</h1>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="fact-item bg-light rounded text-center h-100 p-5">
                        <i class="fa fa-users fa-4x text-primary mb-4" aria-hidden="true"></i>
                        <p class="mb-2">Pelanggan Setia</p>
                        <h1 class="display-5 mb-0" data-toggle="counter-up">1420</h1>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="fact-item bg-light rounded text-center h-100 p-5">
                        <i class="fa fa-bread-slice fa-4x text-primary mb-4" aria-hidden="true"></i>
                        <p class="mb-2">Varian Produk</p>
                        <h1 class="display-5 mb-0" data-toggle="counter-up">25</h1>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="fact-item bg-light rounded text-center h-100 p-5">
                        <i class="fa fa-cart-plus fa-4x text-primary mb-4" aria-hidden="true"></i>
                        <p class="mb-2">Pesanan Setiap Bulan</p>
                        <h1 class="display-5 mb-0" data-toggle="counter-up">385</h1>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Facts End -->


    <!-- About Start -->
    <div id="tentang" class="container-fluid py-6">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6">
                    <div class="row img-twice position-relative h-100">
                        <div class="col-6">
                            <img class="img-fluid rounded" src="{{ asset('assets-guest/img/about-1.jpg') }}" width="272" height="340" loading="lazy" alt="Proses pembuatan kue Berkah Kue">
                        </div>
                        <div class="col-6 align-self-end">
                            <img class="img-fluid rounded" src="{{ asset('assets-guest/img/about-2.jpg') }}" width="272" height="340" loading="lazy" alt="Kue buatan Berkah Kue">
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="h-100">
                        <p class="text-matcha text-uppercase fw-semibold mb-2">// Tentang Kami</p>
                        <h1 class="display-6 mb-4">Setiap Kue Kami Buat dari Hati yang Paling Dalam</h1>
                        <p>Berkah Kue hadir sebagai toko roti dan kue online yang mengutamakan kualitas dan cita rasa. Kami menggunakan bahan-bahan premium pilihan tanpa pengawet untuk menghasilkan kue yang lembut, lezat, dan aman untuk keluarga Anda.</p>
                        <p>Berdiri sejak 2021, kami telah melayani ribuan pelanggan setia dari berbagai kota. Mulai dari Brownies Fudgy, Bolu Gulung Pandan, Tiramisu Dessert Box, hingga Custom Birthday Cake — semua dibuat fresh setiap hari.</p>
                        <div class="row g-2 mb-4">
                            <div class="col-sm-6">
                                <i class="fa fa-check text-matcha me-2" aria-hidden="true"></i>Bahan Premium Berkualitas
                            </div>
                            <div class="col-sm-6">
                                <i class="fa fa-check text-matcha me-2" aria-hidden="true"></i>Kue Custom Sesuai Pesanan
                            </div>
                            <div class="col-sm-6">
                                <i class="fa fa-check text-matcha me-2" aria-hidden="true"></i>Pemesanan Online Mudah
                            </div>
                            <div class="col-sm-6">
                                <i class="fa fa-check text-matcha me-2" aria-hidden="true"></i>Pengiriman ke Seluruh Kota
                            </div>
                        </div>
                        <a class="btn btn-primary rounded-pill py-3 px-5" href="#kontak">Hubungi Kami</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- About End -->


    <!-- Product Start -->
    <div id="produk" class="container-fluid bg-light my-6 py-6 pt-0">
        <div class="container">
            <div class="bg-primary rounded-bottom p-5 my-6 mt-0">
                <div class="row g-4 align-items-center">
                    <div class="col-lg-6">
                        <h1 class="display-4 mb-0">Toko Kue Terbaik di Kota Anda</h1>
                    </div>
                    <div class="col-lg-6 text-lg-end">
                        <a href="https://wa.me/{{ config('toko.no_wa') }}" target="_blank" rel="noopener" class="d-inline-flex align-items-center text-start text-decoration-none">
                            <i class="fab fa-whatsapp fa-4x flex-shrink-0" aria-hidden="true"></i>
                            <div class="ms-4">
                                <p class="fs-5 fw-bold mb-0">Pesan via WhatsApp</p>
                                <p class="fs-1 fw-bold mb-0">{{ config('toko.no_wa_tampil') }}</p>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
            <div class="text-center mx-auto mb-5" style="max-width: 520px;">
                <p class="text-matcha text-uppercase fw-semibold mb-2">// Produk {{ config('toko.nama') }}</p>
                <h1 class="display-6 mb-4">Jelajahi Kategori Produk Kue Kami</h1>
            </div>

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
                            @foreach ($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup notifikasi"></button>
                    </div>
                </div>
            @endif

            <div class="row g-4">
                @forelse ($produks as $produk)
                    @php
                        $images = $produk->images;
                        $carouselCardId = 'carouselProdukCard-' . $produk->produk_id;
                        $modalId = 'modalProduk-' . $produk->produk_id;
                        $isReady = $produk->isReadyStock();
                    @endphp
                    <div class="col-lg-4 col-md-6">
                        <div class="product-item d-flex flex-column bg-white rounded overflow-hidden h-100 shadow-sm">
                            <div class="text-center p-4 d-flex flex-column flex-grow-1">
                                <div class="d-flex justify-content-center align-items-center gap-2 mb-3 flex-wrap">
                                    <span class="border border-primary rounded-pill px-3 py-1 text-primary fw-medium" style="font-size: 13px;">
                                        Rp {{ number_format($produk->harga, 0, ',', '.') }} / {{ $produk->satuan }}
                                    </span>
                                    <span class="badge rounded-pill bg-light text-dark border" style="font-size: 11px;">
                                        {{ $produk->kategori }}
                                    </span>
                                    @if ($isReady)
                                        <span class="badge rounded-pill bg-matcha-tint border border-matcha" style="font-size: 11px;">
                                            <i class="fa fa-check-circle me-1" aria-hidden="true"></i>Ready Stock (Sisa {{ $produk->stok }})
                                        </span>
                                    @else
                                        <span class="badge rounded-pill" style="background-color: var(--kinako-tint); color: var(--primary-accessible); border: 1px solid var(--primary-accessible); font-size: 11px;">
                                            <i class="fa fa-clock me-1" aria-hidden="true"></i>Pre-Order (PO)
                                        </span>
                                    @endif
                                </div>
                                <h3 class="mb-2">{{ $produk->nama_produk }}</h3>
                                <p class="mb-3 flex-grow-1 text-muted small">
                                    {{ \Illuminate\Support\Str::limit($produk->deskripsi ?: 'Kue homemade premium pilihan Berkah Kue, dibuat fresh setiap hari.', 110) }}
                                </p>
                                <div class="d-flex flex-wrap gap-2 mt-auto pt-2 justify-content-center">
                                    <form method="POST" action="{{ route('keranjang.tambah', $produk->produk_id) }}" class="m-0 flex-grow-1">
                                        @csrf
                                        <input type="hidden" name="jumlah" value="1">
                                        <button type="submit" class="btn btn-outline-primary rounded-pill w-100 py-2 px-3 text-nowrap">
                                            <i class="fa fa-cart-plus me-1" aria-hidden="true"></i> + Keranjang
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('keranjang.beli', $produk->produk_id) }}" class="m-0 flex-grow-1">
                                        @csrf
                                        <input type="hidden" name="jumlah" value="1">
                                        <button type="submit" class="btn btn-primary rounded-pill w-100 py-2 px-3 text-nowrap">
                                            Beli Langsung
                                        </button>
                                    </form>
                                    <button type="button" class="btn btn-outline-matcha rounded-pill px-3 py-2" data-bs-toggle="modal" data-bs-target="#{{ $modalId }}">
                                        Detail
                                    </button>
                                </div>
                            </div>

                            {{-- Galeri / Carousel Multiple Image Produk --}}
                            <div class="mt-auto position-relative">
                                @if ($images->count() > 1)
                                    <span class="badge bg-dark bg-opacity-75 position-absolute top-0 end-0 m-2" style="z-index: 5; font-size: 11px;">
                                        <i class="fa fa-images me-1" aria-hidden="true"></i>{{ $images->count() }} Foto
                                    </span>
                                    <div id="{{ $carouselCardId }}" class="carousel slide" data-bs-ride="false">
                                        <div class="carousel-inner">
                                            @foreach ($images as $idx => $img)
                                                <div class="carousel-item {{ $idx === 0 ? 'active' : '' }}">
                                                    <img class="img-fluid w-100" src="{{ asset('storage/' . $img->image_path) }}" style="height: 240px; object-fit: cover;" loading="lazy" alt="{{ $produk->nama_produk }} - Foto {{ $idx + 1 }}">
                                                </div>
                                            @endforeach
                                        </div>
                                        <button class="carousel-control-prev" type="button" data-bs-target="#{{ $carouselCardId }}" data-bs-slide="prev" aria-label="Foto sebelumnya">
                                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                        </button>
                                        <button class="carousel-control-next" type="button" data-bs-target="#{{ $carouselCardId }}" data-bs-slide="next" aria-label="Foto berikutnya">
                                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                        </button>
                                    </div>
                                @elseif ($images->count() === 1)
                                    <img class="img-fluid w-100" src="{{ asset('storage/' . $images->first()->image_path) }}" style="height: 240px; object-fit: cover;" loading="lazy" alt="{{ $produk->nama_produk }}">
                                @else
                                    <img class="img-fluid w-100" src="{{ asset('assets-guest/img/product-v2-1.jpg') }}" style="height: 240px; object-fit: cover;" loading="lazy" alt="{{ $produk->nama_produk }}">
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <p class="text-muted mb-0">Belum ada produk yang tersedia saat ini. Silakan tambahkan produk melalui panel Admin.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
    <!-- Product End -->

    <!-- Modals Detail Produk Dinamis (Multi-Image Gallery) -->
    @foreach ($produks as $produk)
        @php
            $images = $produk->images;
            $modalId = 'modalProduk-' . $produk->produk_id;
            $modalCarouselId = 'modalCarousel-' . $produk->produk_id;
            $isReady = $produk->isReadyStock();
        @endphp
        <div class="modal fade" id="{{ $modalId }}" tabindex="-1" aria-labelledby="{{ $modalId }}Label" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content rounded-4 border-0 shadow">
                    <div class="modal-header border-bottom-0">
                        <div>
                            <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                                <h5 class="modal-title fw-bold mb-0" id="{{ $modalId }}Label">{{ $produk->nama_produk }}</h5>
                                @if ($isReady)
                                    <span class="badge rounded-pill bg-matcha-tint border border-matcha" style="font-size: 11px;">Ready Stock</span>
                                @else
                                    <span class="badge rounded-pill" style="background-color: var(--kinako-tint); color: var(--primary-accessible); border: 1px solid var(--primary-accessible); font-size: 11px;">Pre-Order (PO)</span>
                                @endif
                            </div>
                            <small class="text-muted">{{ $produk->kategori }} &middot; Kode: {{ $produk->kode_produk }} &middot; {{ $isReady ? 'Stok: ' . $produk->stok . ' ' . $produk->satuan : 'Dibuat sesuai pesanan (PO)' }}</small>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup modal produk"></button>
                    </div>
                    <div class="modal-body pt-0">
                        @if ($images->count() > 1)
                            <div id="{{ $modalCarouselId }}" class="carousel slide mb-3 rounded-3 overflow-hidden" data-bs-ride="false">
                                <div class="carousel-inner">
                                    @foreach ($images as $idx => $img)
                                        <div class="carousel-item {{ $idx === 0 ? 'active' : '' }}">
                                            <img src="{{ asset('storage/' . $img->image_path) }}" class="d-block w-100" style="height: 340px; object-fit: cover;" alt="{{ $produk->nama_produk }} foto {{ $idx + 1 }}">
                                        </div>
                                    @endforeach
                                </div>
                                <button class="carousel-control-prev" type="button" data-bs-target="#{{ $modalCarouselId }}" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                </button>
                                <button class="carousel-control-next" type="button" data-bs-target="#{{ $modalCarouselId }}" data-bs-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                </button>
                            </div>
                            <div class="d-flex gap-2 mb-3 flex-wrap">
                                @foreach ($images as $idx => $img)
                                    <button type="button" data-bs-target="#{{ $modalCarouselId }}" data-bs-slide-to="{{ $idx }}" class="p-0 border rounded overflow-hidden" style="width: 72px; height: 54px; cursor: pointer;" aria-label="Lihat foto {{ $idx + 1 }}">
                                        <img src="{{ asset('storage/' . $img->image_path) }}" class="w-100 h-100" style="object-fit: cover;" alt="Thumbnail {{ $idx + 1 }}">
                                    </button>
                                @endforeach
                            </div>
                        @elseif ($images->count() === 1)
                            <img src="{{ asset('storage/' . $images->first()->image_path) }}" class="img-fluid rounded-3 mb-3 w-100" style="max-height: 340px; object-fit: cover;" alt="{{ $produk->nama_produk }}">
                        @else
                            <img src="{{ asset('assets-guest/img/product-v2-1.jpg') }}" class="img-fluid rounded-3 mb-3 w-100" style="max-height: 340px; object-fit: cover;" alt="{{ $produk->nama_produk }}">
                        @endif

                        <p class="fw-bold text-primary fs-5 mb-2">Rp {{ number_format($produk->harga, 0, ',', '.') }} / {{ $produk->satuan }}</p>
                        <p class="mb-0">{{ $produk->deskripsi ?: 'Dibuat dari bahan premium pilihan tanpa pengawet, dipanggang fresh setiap hari untuk keluarga Anda.' }}</p>
                    </div>
                    <div class="modal-footer border-top-0 flex-wrap justify-content-between gap-2">
                        <a href="https://wa.me/{{ config('toko.no_wa') }}?text={{ urlencode('Halo ' . config('toko.nama') . ', saya ingin tanya tentang ' . $produk->nama_produk) }}" target="_blank" rel="noopener" class="btn btn-outline-matcha rounded-pill px-3">
                            <i class="fab fa-whatsapp me-1" aria-hidden="true"></i> Tanya via WA
                        </a>
                        <form method="POST" action="{{ route('keranjang.tambah', $produk->produk_id) }}" class="d-flex flex-wrap align-items-center gap-2 m-0">
                            @csrf
                            <label for="modal-qty-{{ $produk->produk_id }}" class="small fw-semibold mb-0">Jumlah:</label>
                            <input type="number"
                                   id="modal-qty-{{ $produk->produk_id }}"
                                   name="jumlah"
                                   value="1"
                                   min="1"
                                   max="{{ $isReady ? min(100, (int) $produk->stok) : 100 }}"
                                   class="form-control form-control-sm text-center"
                                   style="width: 68px;"
                                   required>
                            <button type="submit" class="btn btn-outline-primary rounded-pill px-3">
                                <i class="fa fa-cart-plus me-1" aria-hidden="true"></i> + Keranjang
                            </button>
                            <button type="submit" formaction="{{ route('keranjang.beli', $produk->produk_id) }}" class="btn btn-primary rounded-pill px-4">
                                Beli Langsung
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endforeach


    <!-- Service Start -->
    <div id="layanan" class="container-fluid py-6">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6">
                    <p class="text-matcha text-uppercase fw-semibold mb-2">// Layanan Kami</p>
                    <h1 class="display-6 mb-4">Apa yang Kami Tawarkan untuk Anda?</h1>
                    <p class="mb-5">Berkah Kue tidak hanya menjual kue, tapi juga memberikan pengalaman belanja yang menyenangkan. Dari bahan berkualitas hingga layanan pengiriman, kami pastikan semuanya terbaik untuk Anda.</p>
                    <div class="row gy-5 gx-4">
                        <div class="col-sm-6">
                            <div class="d-flex align-items-center mb-3">
                                <div class="flex-shrink-0 btn-square bg-primary rounded-circle me-3">
                                    <i class="fa fa-bread-slice" aria-hidden="true"></i>
                                </div>
                                <h5 class="mb-0">Bahan Premium</h5>
                            </div>
                            <span>Kami hanya menggunakan bahan pilihan terbaik tanpa pengawet buatan</span>
                        </div>
                        <div class="col-sm-6">
                            <div class="d-flex align-items-center mb-3">
                                <div class="flex-shrink-0 btn-square bg-primary rounded-circle me-3">
                                    <i class="fa fa-birthday-cake" aria-hidden="true"></i>
                                </div>
                                <h5 class="mb-0">Kue Custom</h5>
                            </div>
                            <span>Pesan kue sesuai desain, rasa, dan ukuran pilihan Anda untuk acara spesial</span>
                        </div>
                        <div class="col-sm-6">
                            <div class="d-flex align-items-center mb-3">
                                <div class="flex-shrink-0 btn-square bg-primary rounded-circle me-3">
                                    <i class="fa fa-cart-plus" aria-hidden="true"></i>
                                </div>
                                <h5 class="mb-0">Pesan Online</h5>
                            </div>
                            <span>Proses pemesanan mudah via website atau WhatsApp, bayar dan terima di rumah</span>
                        </div>
                        <div class="col-sm-6">
                            <div class="d-flex align-items-center mb-3">
                                <div class="flex-shrink-0 btn-square bg-primary rounded-circle me-3">
                                    <i class="fa fa-truck" aria-hidden="true"></i>
                                </div>
                                <h5 class="mb-0">Antar ke Rumah</h5>
                            </div>
                            <span>Pengiriman cepat dan aman ke alamat Anda, kue tetap fresh dan utuh</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="row img-twice position-relative h-100">
                        <div class="col-6">
                            <img class="img-fluid rounded" src="{{ asset('assets-guest/img/service-1.jpg') }}" width="272" height="340" loading="lazy" alt="Layanan Berkah Kue">
                        </div>
                        <div class="col-6 align-self-end">
                            <img class="img-fluid rounded" src="{{ asset('assets-guest/img/service-2.jpg') }}" width="272" height="340" loading="lazy" alt="Proses pengiriman Berkah Kue">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Service End -->


    <!-- ========================================================================= -->
    <!-- PARTIAL VIEW: ARTIKEL & KATEGORI -->
    <!-- ========================================================================= -->
    @include('guest.partials.artikel')


    <!-- Team Start -->
    <div id="tim" class="container-fluid py-6">
        <div class="container">
            <div class="text-center mx-auto mb-5" style="max-width: 520px;">
                <p class="text-matcha text-uppercase fw-semibold mb-2">// Tim Kami</p>
                <h1 class="display-6 mb-4">Dibalik Setiap Kue Ada Tim yang Profesional</h1>
            </div>
            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="team-item text-center rounded overflow-hidden">
                        <img class="img-fluid" src="{{ asset('assets-guest/img/team-v2-1.jpg') }}?v=2" width="294" height="300" loading="lazy" alt="Nafisa Sh. - Owner & Founder Berkah Kue">
                        <div class="team-text">
                            <div class="team-title">
                                <h5>Nafisa Sh.</h5>
                                <span>Owner &amp; Founder</span>
                            </div>
                            <div class="team-social">
                                <a class="btn btn-square btn-light rounded-circle" href="#kontak" aria-label="Facebook Nafisa Sh."><i class="fab fa-facebook-f" aria-hidden="true"></i></a>
                                <a class="btn btn-square btn-light rounded-circle" href="https://wa.me/{{ config('toko.no_wa') }}" target="_blank" rel="noopener" aria-label="WhatsApp Nafisa Sh."><i class="fab fa-whatsapp" aria-hidden="true"></i></a>
                                <a class="btn btn-square btn-light rounded-circle" href="#kontak" aria-label="Instagram Nafisa Sh."><i class="fab fa-instagram" aria-hidden="true"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="team-item text-center rounded overflow-hidden">
                        <img class="img-fluid" src="{{ asset('assets-guest/img/team-2.jpg') }}?v=2" width="294" height="300" loading="lazy" alt="Budi Santoso - Head Baker Berkah Kue">
                        <div class="team-text">
                            <div class="team-title">
                                <h5>Budi Santoso</h5>
                                <span>Head Baker</span>
                            </div>
                            <div class="team-social">
                                <a class="btn btn-square btn-light rounded-circle" href="#kontak" aria-label="Facebook Budi Santoso"><i class="fab fa-facebook-f" aria-hidden="true"></i></a>
                                <a class="btn btn-square btn-light rounded-circle" href="https://wa.me/{{ config('toko.no_wa') }}" target="_blank" rel="noopener" aria-label="WhatsApp Budi Santoso"><i class="fab fa-whatsapp" aria-hidden="true"></i></a>
                                <a class="btn btn-square btn-light rounded-circle" href="#kontak" aria-label="Instagram Budi Santoso"><i class="fab fa-instagram" aria-hidden="true"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="team-item text-center rounded overflow-hidden">
                        <img class="img-fluid" src="{{ asset('assets-guest/img/team-v2-3.jpg') }}?v=2" width="294" height="300" loading="lazy" alt="Rina Rahmawati - Pastry Chef Berkah Kue">
                        <div class="team-text">
                            <div class="team-title">
                                <h5>Rina Rahmawati</h5>
                                <span>Pastry Chef</span>
                            </div>
                            <div class="team-social">
                                <a class="btn btn-square btn-light rounded-circle" href="#kontak" aria-label="Facebook Rina Rahmawati"><i class="fab fa-facebook-f" aria-hidden="true"></i></a>
                                <a class="btn btn-square btn-light rounded-circle" href="https://wa.me/{{ config('toko.no_wa') }}" target="_blank" rel="noopener" aria-label="WhatsApp Rina Rahmawati"><i class="fab fa-whatsapp" aria-hidden="true"></i></a>
                                <a class="btn btn-square btn-light rounded-circle" href="#kontak" aria-label="Instagram Rina Rahmawati"><i class="fab fa-instagram" aria-hidden="true"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="team-item text-center rounded overflow-hidden">
                        <img class="img-fluid" src="{{ asset('assets-guest/img/team-4.jpg') }}?v=2" width="294" height="300" loading="lazy" alt="Ahmad Fauzi - Delivery Manager Berkah Kue">
                        <div class="team-text">
                            <div class="team-title">
                                <h5>Ahmad Fauzi</h5>
                                <span>Delivery Manager</span>
                            </div>
                            <div class="team-social">
                                <a class="btn btn-square btn-light rounded-circle" href="#kontak" aria-label="Facebook Ahmad Fauzi"><i class="fab fa-facebook-f" aria-hidden="true"></i></a>
                                <a class="btn btn-square btn-light rounded-circle" href="https://wa.me/{{ config('toko.no_wa') }}" target="_blank" rel="noopener" aria-label="WhatsApp Ahmad Fauzi"><i class="fab fa-whatsapp" aria-hidden="true"></i></a>
                                <a class="btn btn-square btn-light rounded-circle" href="#kontak" aria-label="Instagram Ahmad Fauzi"><i class="fab fa-instagram" aria-hidden="true"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Team End -->


    <!-- Testimonial & Newsletter Start -->
    <div class="container-fluid bg-light my-6 py-6 pb-0">
        <div class="container">
            <div class="text-center mx-auto mb-5" style="max-width: 520px;">
                <p class="text-matcha text-uppercase fw-semibold mb-2">// Testimoni Pelanggan</p>
                <h1 class="display-6 mb-4">Dipercaya Lebih dari 1.400+ Pelanggan</h1>
            </div>
            <div class="owl-carousel testimonial-carousel">
                <div class="testimonial-item bg-white rounded p-4">
                    <div class="d-flex align-items-center mb-4">
                        <img class="flex-shrink-0 rounded-circle border p-1" src="{{ asset('assets-guest/img/testimonial-1.jpg') }}" width="60" height="60" loading="lazy" alt="Siti Nurhaliza">
                        <div class="ms-4">
                            <h5 class="mb-1">Siti Nurhaliza</h5>
                            <span>Ibu Rumah Tangga</span>
                        </div>
                    </div>
                    <p class="mb-0">Brownies Fudgy dari Berkah Kue favorit keluarga kami! Teksturnya lembut, cokelatnya pekat, dan topingnya melimpah. Pasti pesan lagi!</p>
                </div>
                <div class="testimonial-item bg-white rounded p-4">
                    <div class="d-flex align-items-center mb-4">
                        <img class="flex-shrink-0 rounded-circle border p-1" src="{{ asset('assets-guest/img/testimonial-v2-2.jpg') }}" width="60" height="60" loading="lazy" alt="Dewi Lestari">
                        <div class="ms-4">
                            <h5 class="mb-1">Dewi Lestari</h5>
                            <span>Karyawan Swasta</span>
                        </div>
                    </div>
                    <p class="mb-0">Pesan Tiramisu Dessert Box untuk acara kantor, semua rekan kerja suka banget! Rasanya premium dan packagingnya rapi.</p>
                </div>
                <div class="testimonial-item bg-white rounded p-4">
                    <div class="d-flex align-items-center mb-4">
                        <img class="flex-shrink-0 rounded-circle border p-1" src="{{ asset('assets-guest/img/testimonial-3.jpg') }}" width="60" height="60" loading="lazy" alt="Ahmad Rizki">
                        <div class="ms-4">
                            <h5 class="mb-1">Ahmad Rizki</h5>
                            <span>Mahasiswa</span>
                        </div>
                    </div>
                    <p class="mb-0">Custom Birthday Cake-nya keren banget! Desainnya persis seperti yang aku minta, rasanya juga enak. Recommended!</p>
                </div>
                <div class="testimonial-item bg-white rounded p-4">
                    <div class="d-flex align-items-center mb-4">
                        <img class="flex-shrink-0 rounded-circle border p-1" src="{{ asset('assets-guest/img/testimonial-4.jpg') }}" width="60" height="60" loading="lazy" alt="Rina Susanti">
                        <div class="ms-4">
                            <h5 class="mb-1">Rina Susanti</h5>
                            <span>Guru</span>
                        </div>
                    </div>
                    <p class="mb-0">Bolu Gulung Pandannya harum dan lembut, keju parut-nya banyak! Anak-anak saya selalu minta dibelikan lagi. Terima kasih Berkah Kue!</p>
                </div>
            </div>

            <!-- Newsletter Promo Banner -->
            <div class="bg-primary newsletter-banner rounded-top p-5 my-6 mb-0">
                <div class="row align-items-center g-4">
                    <div class="col-md-6">
                        <h1 class="display-4 mb-0">Dapatkan Info Promo Terbaru</h1>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <form id="newsletterPromoForm" class="d-flex flex-column align-items-md-end">
                            <div class="position-relative w-100">
                                <label for="newsletterEmail" class="visually-hidden">Alamat email untuk info promo</label>
                                <input id="newsletterEmail" class="form-control w-100 py-3 ps-4 pe-5" type="email" placeholder="contoh@email.com" required>
                                <button type="submit" class="btn btn-dark py-2 px-4 position-absolute top-50 end-0 translate-middle-y me-2 rounded-pill fw-semibold">
                                    Daftar Promo
                                </button>
                            </div>
                            <div id="newsletterFeedback" class="promo-feedback-pill d-none mt-2" role="status" aria-live="polite">
                                <i class="fa fa-check-circle" aria-hidden="true"></i>
                                <span id="newsletterFeedbackText">Terdaftar! Kode promo BERKAH10 siap dikirim ke email Anda.</span>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Testimonial & Newsletter End -->


    <!-- Footer Start -->
    <div id="kontak" class="container-fluid bg-dark text-light footer my-6 mb-0 py-5">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-light mb-4">Alamat Toko</h4>
                    <p class="mb-2"><i class="fa fa-map-marker-alt me-3" aria-hidden="true"></i>{{ config('toko.alamat') }}</p>
                    <p class="mb-2"><i class="fa fa-phone-alt me-3" aria-hidden="true"></i>{{ config('toko.no_wa_tampil') }}</p>
                    <p class="mb-2"><i class="fa fa-envelope me-3" aria-hidden="true"></i>{{ config('toko.email') }}</p>
                    <div class="d-flex pt-2">
                        <a class="btn btn-square btn-outline-light rounded-circle me-1" href="https://wa.me/{{ config('toko.no_wa') }}" target="_blank" rel="noopener" aria-label="WhatsApp {{ config('toko.nama') }}"><i class="fab fa-whatsapp" aria-hidden="true"></i></a>
                        <a class="btn btn-square btn-outline-light rounded-circle me-1" href="#kontak" aria-label="Facebook {{ config('toko.nama') }}"><i class="fab fa-facebook-f" aria-hidden="true"></i></a>
                        <a class="btn btn-square btn-outline-light rounded-circle me-1" href="#kontak" aria-label="TikTok {{ config('toko.nama') }}"><i class="fab fa-tiktok" aria-hidden="true"></i></a>
                        <a class="btn btn-square btn-outline-light rounded-circle me-0" href="#kontak" aria-label="Instagram {{ config('toko.nama') }}"><i class="fab fa-instagram" aria-hidden="true"></i></a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-light mb-4">Menu Populer</h4>
                    <a class="btn btn-link" href="#produk">Brownies Fudgy Sekat</a>
                    <a class="btn btn-link" href="#produk">Bolu Gulung Pandan</a>
                    <a class="btn btn-link" href="#produk">Tiramisu Dessert Box</a>
                    <a class="btn btn-link" href="#artikel">Chiffon Cake Pandan</a>
                    <a class="btn btn-link" href="#produk">Custom Birthday Cake</a>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-light mb-4">Tautan Cepat</h4>
                    @auth
                        <a class="btn btn-link" href="{{ route('keranjang.index') }}">Keranjang Saya</a>
                        <a class="btn btn-link" href="{{ route('pesanan-saya.index') }}">Pesanan Saya</a>
                    @else
                        <a class="btn btn-link" href="{{ route('login') }}">Masuk Akun</a>
                        <a class="btn btn-link" href="{{ route('register') }}">Daftar Pelanggan</a>
                    @endauth
                    <a class="btn btn-link" href="#tentang">Tentang Kami</a>
                    <a class="btn btn-link" href="#layanan">Layanan</a>
                    <a class="btn btn-link" href="#produk">Produk</a>
                    <a class="btn btn-link" href="#kontak">Kontak</a>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-light mb-4">Galeri Kue</h4>
                    <div class="row g-2">
                        <div class="col-4">
                            <img class="img-fluid bg-light rounded p-1" src="{{ asset('assets-guest/img/product-v2-1.jpg') }}" width="86" height="68" loading="lazy" alt="Brownies Fudgy Berkah Kue">
                        </div>
                        <div class="col-4">
                            <img class="img-fluid bg-light rounded p-1" src="{{ asset('assets-guest/img/product-v2-2.jpg') }}" width="86" height="68" loading="lazy" alt="Bolu Gulung Pandan Berkah Kue">
                        </div>
                        <div class="col-4">
                            <img class="img-fluid bg-light rounded p-1" src="{{ asset('assets-guest/img/product-v2-3.jpg') }}" width="86" height="68" loading="lazy" alt="Tiramisu Dessert Box Berkah Kue">
                        </div>
                        <div class="col-4">
                            <img class="img-fluid bg-light rounded p-1" src="{{ asset('uploads/artikel/artikel-chiffon.jpg') }}" width="86" height="68" loading="lazy" alt="Chiffon Cake Berkah Kue">
                        </div>
                        <div class="col-4">
                            <img class="img-fluid bg-light rounded p-1" src="{{ asset('uploads/artikel/artikel-brownies.jpg') }}" width="86" height="68" loading="lazy" alt="Brownies Shiny Crust Berkah Kue">
                        </div>
                        <div class="col-4">
                            <img class="img-fluid bg-light rounded p-1" src="{{ asset('uploads/artikel/artikel-pandan.jpg') }}" width="86" height="68" loading="lazy" alt="Bolu Gulung Keju Berkah Kue">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer End -->


    <!-- Copyright Start -->
    <div class="container-fluid copyright text-light py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                    &copy; 2026 <a href="{{ route('beranda') }}">Berkah Kue</a>, Semua Hak Dilindungi.
                </div>
                <div class="col-md-6 text-center text-md-end">
                    Sistem Manajemen Toko Roti &amp; Kue Online
                </div>
            </div>
        </div>
    </div>
    <!-- Copyright End -->


    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square rounded-circle back-to-top" aria-label="Kembali ke atas"><i class="bi bi-arrow-up" aria-hidden="true"></i></a>


    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('assets-guest/lib/wow/wow.min.js') }}"></script>
    <script src="{{ asset('assets-guest/lib/easing/easing.min.js') }}"></script>
    <script src="{{ asset('assets-guest/lib/waypoints/waypoints.min.js') }}"></script>
    <script src="{{ asset('assets-guest/lib/counterup/counterup.min.js') }}"></script>
    <script src="{{ asset('assets-guest/lib/owlcarousel/owl.carousel.min.js') }}"></script>

    <!-- Template Javascript -->
    <script src="{{ asset('assets-guest/js/main.js') }}"></script>
</body>

</html>
