<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Berkah Kue - Toko Roti & Kue Online Terpercaya</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="berkah kue, toko kue online, brownies, bolu gulung, tiramisu, kue ulang tahun" name="keywords">
    <meta content="Berkah Kue - Toko roti dan kue online terpercaya. Menyediakan berbagai kue homemade berkualitas seperti Brownies Fudgy, Bolu Gulung Pandan, Tiramisu Dessert Box, dan Custom Birthday Cake." name="description">

    <!-- Favicon -->
    <link href="{{ asset('assets/images/Mentahan logo .jpeg') }}" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="{{ asset('assets-guest/lib/animate/animate.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets-guest/lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="{{ asset('assets-guest/css/bootstrap.min.css') }}" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="{{ asset('assets-guest/css/style.css') }}" rel="stylesheet">
</head>

<body>
    <!-- Spinner Start -->
    <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-grow text-primary" role="status"></div>
    </div>
    <!-- Spinner End -->


    <!-- Topbar Start -->
    <div class="container-fluid top-bar bg-dark text-light px-0 wow fadeIn" data-wow-delay="0.1s">
        <div class="row gx-0 align-items-center d-none d-lg-flex">
            <div class="col-lg-6 px-5 text-start">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a class="small text-light" href="{{ route('beranda') }}">Beranda</a></li>
                    @auth
                        <li class="breadcrumb-item"><span class="small text-primary fw-bold">{{ Auth::user()->name }} ({{ Auth::user()->role }})</span></li>
                        @if (Auth::user()->role === 'Admin')
                            <li class="breadcrumb-item"><a class="small text-light fw-bold" href="{{ route('dashboard') }}">Dashboard</a></li>
                        @endif
                    @else
                        <li class="breadcrumb-item"><a class="small text-primary fw-bold" href="{{ route('login') }}"><i class="fa fa-sign-in-alt me-1"></i>Login</a></li>
                        <li class="breadcrumb-item"><a class="small text-light fw-bold" href="{{ route('register') }}"><i class="fa fa-user-plus me-1"></i>Register</a></li>
                    @endauth
                </ol>
            </div>
            <div class="col-lg-6 px-5 text-end">
                <small>Ikuti kami:</small>
                <div class="h-100 d-inline-flex align-items-center">
                    <a class="btn-lg-square text-primary border-end rounded-0" href=""><i class="fab fa-facebook-f"></i></a>
                    <a class="btn-lg-square text-primary border-end rounded-0" href=""><i class="fab fa-whatsapp"></i></a>
                    <a class="btn-lg-square text-primary border-end rounded-0" href=""><i class="fab fa-tiktok"></i></a>
                    <a class="btn-lg-square text-primary pe-0" href=""><i class="fab fa-instagram"></i></a>
                </div>
            </div>
        </div>
    </div>
    <!-- Topbar End -->


    <!-- Navbar Start -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top py-lg-0 px-lg-5 wow fadeIn" data-wow-delay="0.1s">
        <a href="{{ route('beranda') }}" class="navbar-brand ms-4 ms-lg-0 d-flex align-items-center">
            <img src="{{ asset('assets/images/Mentahan logo .jpeg') }}" alt="Logo Berkah Kue" style="width: 50px; height: 50px; object-fit: contain; border-radius: 50%; margin-right: 10px;">
            <h1 class="text-primary m-0">Berkah Kue</h1>
        </a>
        <button type="button" class="navbar-toggler me-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="navbar-nav mx-auto p-4 p-lg-0">
                <a href="{{ route('beranda') }}" class="nav-item nav-link active">Beranda</a>
                <a href="#tentang" class="nav-item nav-link">Tentang Kami</a>
                <a href="#layanan" class="nav-item nav-link">Layanan</a>
                <a href="#produk" class="nav-item nav-link">Produk</a>
                <a href="#artikel" class="nav-item nav-link">Artikel & Tips</a>
                <a href="#tim" class="nav-item nav-link">Tim Kami</a>
                <a href="#kontak" class="nav-item nav-link">Kontak</a>
            </div>
            <div class="d-none d-lg-flex align-items-center gap-2">
                @auth
                    <span class="badge rounded-pill bg-light text-dark px-3 py-2">
                        <i class="fa fa-user me-1 text-primary"></i>{{ Auth::user()->name }} &middot; <strong>{{ Auth::user()->role }}</strong>
                    </span>
                    @if (Auth::user()->role === 'Admin')
                        <a href="{{ route('dashboard') }}" class="btn btn-primary rounded-pill py-2 px-3 shadow-sm">
                            <i class="fa fa-tachometer-alt me-1"></i> Dashboard
                        </a>
                    @endif
                    <form method="POST" action="{{ route('auth.logout') }}" class="d-inline m-0">
                        @csrf
                        <button type="submit" class="btn btn-outline-light rounded-pill py-2 px-3">
                            <i class="fa fa-sign-out-alt me-1"></i> Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary rounded-pill py-2 px-4 shadow-sm">
                        <i class="fa fa-sign-in-alt me-1"></i> Login
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-outline-light rounded-pill py-2 px-4">
                        <i class="fa fa-user-plus me-1"></i> Register
                    </a>
                @endauth
            </div>
        </div>
    </nav>
    <!-- Navbar End -->


    <!-- Carousel Start -->
    <div class="container-fluid p-0 pb-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="owl-carousel header-carousel position-relative">
            <div class="owl-carousel-item position-relative">
                <img class="img-fluid" src="{{ asset('assets-guest/img/carousel-1.jpg') }}" alt="Berkah Kue - Kue Homemade Berkualitas">
                <div class="owl-carousel-inner">
                    <div class="container">
                        <div class="row justify-content-start">
                            <div class="col-lg-8">
                                <p class="text-primary text-uppercase fw-bold mb-2">// Toko Kue Terpercaya</p>
                                <h1 class="display-1 text-light mb-4 animated slideInDown">Kami Membuat Kue dengan Sepenuh Hati</h1>
                                <p class="text-light fs-5 mb-4 pb-3">Setiap kue kami dibuat dari bahan pilihan terbaik, tanpa pengawet, dan dipanggang dengan penuh cinta untuk keluarga Anda.</p>
                                <a href="#produk" class="btn btn-primary rounded-pill py-3 px-5 me-2">Lihat Produk Kami</a>
                                @auth
                                    @if (Auth::user()->role === 'Admin')
                                        <a href="{{ route('dashboard') }}" class="btn btn-outline-light rounded-pill py-3 px-4">Dashboard Admin</a>
                                    @else
                                        <a href="#kontak" class="btn btn-outline-light rounded-pill py-3 px-4">Pesan Sekarang</a>
                                    @endif
                                @else
                                    <a href="{{ route('login') }}" class="btn btn-outline-light rounded-pill py-3 px-4">Masuk / Login</a>
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="owl-carousel-item position-relative">
                <img class="img-fluid" src="{{ asset('assets-guest/img/carousel-2.jpg') }}" alt="Berkah Kue - Pesan Kue Custom">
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
                <div class="col-lg-3 col-md-6 wow fadeIn" data-wow-delay="0.1s">
                    <div class="fact-item bg-light rounded text-center h-100 p-5">
                        <i class="fa fa-certificate fa-4x text-primary mb-4"></i>
                        <p class="mb-2">Tahun Pengalaman</p>
                        <h1 class="display-5 mb-0" data-toggle="counter-up">5</h1>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 wow fadeIn" data-wow-delay="0.3s">
                    <div class="fact-item bg-light rounded text-center h-100 p-5">
                        <i class="fa fa-users fa-4x text-primary mb-4"></i>
                        <p class="mb-2">Pelanggan Setia</p>
                        <h1 class="display-5 mb-0" data-toggle="counter-up">1420</h1>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 wow fadeIn" data-wow-delay="0.5s">
                    <div class="fact-item bg-light rounded text-center h-100 p-5">
                        <i class="fa fa-bread-slice fa-4x text-primary mb-4"></i>
                        <p class="mb-2">Varian Produk</p>
                        <h1 class="display-5 mb-0" data-toggle="counter-up">25</h1>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 wow fadeIn" data-wow-delay="0.7s">
                    <div class="fact-item bg-light rounded text-center h-100 p-5">
                        <i class="fa fa-cart-plus fa-4x text-primary mb-4"></i>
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
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="row img-twice position-relative h-100">
                        <div class="col-6">
                            <img class="img-fluid rounded" src="{{ asset('assets-guest/img/about-1.jpg') }}" alt="Proses pembuatan kue Berkah Kue">
                        </div>
                        <div class="col-6 align-self-end">
                            <img class="img-fluid rounded" src="{{ asset('assets-guest/img/about-2.jpg') }}" alt="Kue buatan Berkah Kue">
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="h-100">
                        <p class="text-primary text-uppercase mb-2">// Tentang Kami</p>
                        <h1 class="display-6 mb-4">Setiap Kue Kami Buat dari Hati yang Paling Dalam</h1>
                        <p>Berkah Kue hadir sebagai toko roti dan kue online yang mengutamakan kualitas dan cita rasa. Kami menggunakan bahan-bahan premium pilihan tanpa pengawet untuk menghasilkan kue yang lembut, lezat, dan aman untuk keluarga Anda.</p>
                        <p>Berdiri sejak 2021, kami telah melayani ribuan pelanggan setia dari berbagai kota. Mulai dari Brownies Fudgy, Bolu Gulung Pandan, Tiramisu Dessert Box, hingga Custom Birthday Cake — semua dibuat fresh setiap hari.</p>
                        <div class="row g-2 mb-4">
                            <div class="col-sm-6">
                                <i class="fa fa-check text-primary me-2"></i>Bahan Premium Berkualitas
                            </div>
                            <div class="col-sm-6">
                                <i class="fa fa-check text-primary me-2"></i>Kue Custom Sesuai Pesanan
                            </div>
                            <div class="col-sm-6">
                                <i class="fa fa-check text-primary me-2"></i>Pemesanan Online Mudah
                            </div>
                            <div class="col-sm-6">
                                <i class="fa fa-check text-primary me-2"></i>Pengiriman ke Seluruh Kota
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
            <div class="bg-primary text-light rounded-bottom p-5 my-6 mt-0 wow fadeInUp" data-wow-delay="0.1s">
                <div class="row g-4 align-items-center">
                    <div class="col-lg-6">
                        <h1 class="display-4 text-light mb-0">Toko Kue Terbaik di Kota Anda</h1>
                    </div>
                    <div class="col-lg-6 text-lg-end">
                        <div class="d-inline-flex align-items-center text-start">
                            <i class="fab fa-whatsapp fa-4x flex-shrink-0"></i>
                            <div class="ms-4">
                                <p class="fs-5 fw-bold mb-0">Pesan via WhatsApp</p>
                                <p class="fs-1 fw-bold mb-0">0812-3456-7890</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 500px;">
                <p class="text-primary text-uppercase mb-2">// Produk Berkah Kue</p>
                <h1 class="display-6 mb-4">Jelajahi Kategori Produk Kue Kami</h1>
            </div>
            <div class="row g-4">
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="product-item d-flex flex-column bg-white rounded overflow-hidden h-100">
                        <div class="text-center p-4">
                            <div class="d-inline-block border border-primary rounded-pill px-3 mb-3">Rp 45.000 - Rp 85.000</div>
                            <h3 class="mb-3">Brownies Fudgy</h3>
                            <span>Brownies premium dengan topping almond & keju. Tekstur fudgy yang lembut dan cokelat pekat yang bikin ketagihan.</span>
                        </div>
                        <div class="position-relative mt-auto">
                            <img class="img-fluid" src="{{ asset('assets-guest/img/product-1.jpg') }}" alt="Brownies Fudgy Sekat Berkah Kue">
                            <div class="product-overlay">
                                <a class="btn btn-lg-square btn-outline-light rounded-circle" href=""><i class="fa fa-eye text-primary"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="product-item d-flex flex-column bg-white rounded overflow-hidden h-100">
                        <div class="text-center p-4">
                            <div class="d-inline-block border border-primary rounded-pill pt-1 px-3 mb-3">Rp 35.000 - Rp 65.000</div>
                            <h3 class="mb-3">Bolu Gulung</h3>
                            <span>Bolu gulung pandan dengan parutan keju melimpah. Tekstur lembut, rasa pandan asli yang harum dan nikmat.</span>
                        </div>
                        <div class="position-relative mt-auto">
                            <img class="img-fluid" src="{{ asset('assets-guest/img/product-2.jpg') }}" alt="Bolu Gulung Pandan Berkah Kue">
                            <div class="product-overlay">
                                <a class="btn btn-lg-square btn-outline-light rounded-circle" href=""><i class="fa fa-eye text-primary"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="product-item d-flex flex-column bg-white rounded overflow-hidden h-100">
                        <div class="text-center p-4">
                            <div class="d-inline-block border border-primary rounded-pill pt-1 px-3 mb-3">Rp 40.000 - Rp 250.000</div>
                            <h4 class="mb-3">Tiramisu & Tart</h4>
                            <span>Tiramisu dessert box dengan mascarpone & kopi asli, serta custom birthday cake tart untuk momen spesial Anda.</span>
                        </div>
                        <div class="position-relative mt-auto">
                            <img class="img-fluid" src="{{ asset('assets-guest/img/product-3.jpg') }}" alt="Tiramisu Dessert Box Berkah Kue">
                            <div class="product-overlay">
                                <a class="btn btn-lg-square btn-outline-light rounded-circle" href=""><i class="fa fa-eye text-primary"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Product End -->


    <!-- Service Start -->
    <div id="layanan" class="container-fluid py-6">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
                    <p class="text-primary text-uppercase mb-2">// Layanan Kami</p>
                    <h1 class="display-6 mb-4">Apa yang Kami Tawarkan untuk Anda?</h1>
                    <p class="mb-5">Berkah Kue tidak hanya menjual kue, tapi juga memberikan pengalaman belanja yang menyenangkan. Dari bahan berkualitas hingga layanan pengiriman, kami pastikan semuanya terbaik untuk Anda.</p>
                    <div class="row gy-5 gx-4">
                        <div class="col-sm-6 wow fadeIn" data-wow-delay="0.1s">
                            <div class="d-flex align-items-center mb-3">
                                <div class="flex-shrink-0 btn-square bg-primary rounded-circle me-3">
                                    <i class="fa fa-bread-slice text-white"></i>
                                </div>
                                <h5 class="mb-0">Bahan Premium</h5>
                            </div>
                            <span>Kami hanya menggunakan bahan pilihan terbaik tanpa pengawet buatan</span>
                        </div>
                        <div class="col-sm-6 wow fadeIn" data-wow-delay="0.2s">
                            <div class="d-flex align-items-center mb-3">
                                <div class="flex-shrink-0 btn-square bg-primary rounded-circle me-3">
                                    <i class="fa fa-birthday-cake text-white"></i>
                                </div>
                                <h5 class="mb-0">Kue Custom</h5>
                            </div>
                            <span>Pesan kue sesuai desain, rasa, dan ukuran pilihan Anda untuk acara spesial</span>
                        </div>
                        <div class="col-sm-6 wow fadeIn" data-wow-delay="0.3s">
                            <div class="d-flex align-items-center mb-3">
                                <div class="flex-shrink-0 btn-square bg-primary rounded-circle me-3">
                                    <i class="fa fa-cart-plus text-white"></i>
                                </div>
                                <h5 class="mb-0">Pesan Online</h5>
                            </div>
                            <span>Proses pemesanan mudah via website atau WhatsApp, bayar dan terima di rumah</span>
                        </div>
                        <div class="col-sm-6 wow fadeIn" data-wow-delay="0.4s">
                            <div class="d-flex align-items-center mb-3">
                                <div class="flex-shrink-0 btn-square bg-primary rounded-circle me-3">
                                    <i class="fa fa-truck text-white"></i>
                                </div>
                                <h5 class="mb-0">Antar ke Rumah</h5>
                            </div>
                            <span>Pengiriman cepat dan aman ke alamat Anda, kue tetap fresh dan utuh</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="row img-twice position-relative h-100">
                        <div class="col-6">
                            <img class="img-fluid rounded" src="{{ asset('assets-guest/img/service-1.jpg') }}" alt="Layanan Berkah Kue">
                        </div>
                        <div class="col-6 align-self-end">
                            <img class="img-fluid rounded" src="{{ asset('assets-guest/img/service-2.jpg') }}" alt="Proses pengiriman Berkah Kue">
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
            <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 500px;">
                <p class="text-primary text-uppercase mb-2">// Tim Kami</p>
                <h1 class="display-6 mb-4">Dibalik Setiap Kue Ada Tim yang Profesional</h1>
            </div>
            <div class="row g-4">
                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="team-item text-center rounded overflow-hidden">
                        <img class="img-fluid" src="{{ asset('assets-guest/img/team-1.jpg') }}" alt="Owner Berkah Kue">
                        <div class="team-text">
                            <div class="team-title">
                                <h5>Nafisa Sh.</h5>
                                <span>Owner & Founder</span>
                            </div>
                            <div class="team-social">
                                <a class="btn btn-square btn-light rounded-circle" href=""><i class="fab fa-facebook-f"></i></a>
                                <a class="btn btn-square btn-light rounded-circle" href=""><i class="fab fa-whatsapp"></i></a>
                                <a class="btn btn-square btn-light rounded-circle" href=""><i class="fab fa-instagram"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="team-item text-center rounded overflow-hidden">
                        <img class="img-fluid" src="{{ asset('assets-guest/img/team-2.jpg') }}" alt="Head Baker Berkah Kue">
                        <div class="team-text">
                            <div class="team-title">
                                <h5>Budi Santoso</h5>
                                <span>Head Baker</span>
                            </div>
                            <div class="team-social">
                                <a class="btn btn-square btn-light rounded-circle" href=""><i class="fab fa-facebook-f"></i></a>
                                <a class="btn btn-square btn-light rounded-circle" href=""><i class="fab fa-whatsapp"></i></a>
                                <a class="btn btn-square btn-light rounded-circle" href=""><i class="fab fa-instagram"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="team-item text-center rounded overflow-hidden">
                        <img class="img-fluid" src="{{ asset('assets-guest/img/team-3.jpg') }}" alt="Pastry Chef Berkah Kue">
                        <div class="team-text">
                            <div class="team-title">
                                <h5>Rina Rahmawati</h5>
                                <span>Pastry Chef</span>
                            </div>
                            <div class="team-social">
                                <a class="btn btn-square btn-light rounded-circle" href=""><i class="fab fa-facebook-f"></i></a>
                                <a class="btn btn-square btn-light rounded-circle" href=""><i class="fab fa-whatsapp"></i></a>
                                <a class="btn btn-square btn-light rounded-circle" href=""><i class="fab fa-instagram"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.7s">
                    <div class="team-item text-center rounded overflow-hidden">
                        <img class="img-fluid" src="{{ asset('assets-guest/img/team-4.jpg') }}" alt="Delivery Manager Berkah Kue">
                        <div class="team-text">
                            <div class="team-title">
                                <h5>Ahmad Fauzi</h5>
                                <span>Delivery Manager</span>
                            </div>
                            <div class="team-social">
                                <a class="btn btn-square btn-light rounded-circle" href=""><i class="fab fa-facebook-f"></i></a>
                                <a class="btn btn-square btn-light rounded-circle" href=""><i class="fab fa-whatsapp"></i></a>
                                <a class="btn btn-square btn-light rounded-circle" href=""><i class="fab fa-instagram"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Team End -->


    <!-- Testimonial Start -->
    <div class="container-fluid bg-light my-6 py-6 pb-0">
        <div class="container">
            <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 500px;">
                <p class="text-primary text-uppercase mb-2">// Testimoni Pelanggan</p>
                <h1 class="display-6 mb-4">Dipercaya Lebih dari 1.400+ Pelanggan</h1>
            </div>
            <div class="owl-carousel testimonial-carousel wow fadeInUp" data-wow-delay="0.1s">
                <div class="testimonial-item bg-white rounded p-4">
                    <div class="d-flex align-items-center mb-4">
                        <img class="flex-shrink-0 rounded-circle border p-1" src="{{ asset('assets-guest/img/testimonial-1.jpg') }}" alt="Siti Nurhaliza">
                        <div class="ms-4">
                            <h5 class="mb-1">Siti Nurhaliza</h5>
                            <span>Ibu Rumah Tangga</span>
                        </div>
                    </div>
                    <p class="mb-0">Brownies Fudgy dari Berkah Kue favorit keluarga kami! Teksturnya lembut, cokelatnya pekat, dan topingnya melimpah. Pasti pesan lagi!</p>
                </div>
                <div class="testimonial-item bg-white rounded p-4">
                    <div class="d-flex align-items-center mb-4">
                        <img class="flex-shrink-0 rounded-circle border p-1" src="{{ asset('assets-guest/img/testimonial-2.jpg') }}" alt="Dewi Lestari">
                        <div class="ms-4">
                            <h5 class="mb-1">Dewi Lestari</h5>
                            <span>Karyawan Swasta</span>
                        </div>
                    </div>
                    <p class="mb-0">Pesan Tiramisu Dessert Box untuk acara kantor, semua rekan kerja suka banget! Rasanya premium dan packagingnya rapi.</p>
                </div>
                <div class="testimonial-item bg-white rounded p-4">
                    <div class="d-flex align-items-center mb-4">
                        <img class="flex-shrink-0 rounded-circle border p-1" src="{{ asset('assets-guest/img/testimonial-3.jpg') }}" alt="Ahmad Rizki">
                        <div class="ms-4">
                            <h5 class="mb-1">Ahmad Rizki</h5>
                            <span>Mahasiswa</span>
                        </div>
                    </div>
                    <p class="mb-0">Custom Birthday Cake-nya keren banget! Desainnya persis seperti yang aku minta, rasanya juga enak. Recommended!</p>
                </div>
                <div class="testimonial-item bg-white rounded p-4">
                    <div class="d-flex align-items-center mb-4">
                        <img class="flex-shrink-0 rounded-circle border p-1" src="{{ asset('assets-guest/img/testimonial-4.jpg') }}" alt="Rina Susanti">
                        <div class="ms-4">
                            <h5 class="mb-1">Rina Susanti</h5>
                            <span>Guru</span>
                        </div>
                    </div>
                    <p class="mb-0">Bolu Gulung Pandannya harum dan lembut, keju parut-nya banyak! Anak-anak saya selalu minta dibelikan lagi. Terima kasih Berkah Kue!</p>
                </div>
            </div>
            <div class="bg-primary text-light rounded-top p-5 my-6 mb-0 wow fadeInUp" data-wow-delay="0.1s">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <h1 class="display-4 text-light mb-0">Dapatkan Info Promo Terbaru</h1>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <div class="position-relative">
                            <input class="form-control bg-transparent border-light w-100 py-3 ps-4 pe-5" type="text" placeholder="Masukkan email Anda">
                            <button type="button" class="btn btn-dark py-2 px-3 position-absolute top-0 end-0 mt-2 me-2">Daftar</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Testimonial End -->


    <!-- Footer Start -->
    <div id="kontak" class="container-fluid bg-dark text-light footer my-6 mb-0 py-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-light mb-4">Alamat Toko</h4>
                    <p class="mb-2"><i class="fa fa-map-marker-alt me-3"></i>Jl. Roti Manis No. 123, Kota Anda</p>
                    <p class="mb-2"><i class="fa fa-phone-alt me-3"></i>0812-3456-7890</p>
                    <p class="mb-2"><i class="fa fa-envelope me-3"></i>info@berkahkue.com</p>
                    <div class="d-flex pt-2">
                        <a class="btn btn-square btn-outline-light rounded-circle me-1" href=""><i class="fab fa-whatsapp"></i></a>
                        <a class="btn btn-square btn-outline-light rounded-circle me-1" href=""><i class="fab fa-facebook-f"></i></a>
                        <a class="btn btn-square btn-outline-light rounded-circle me-1" href=""><i class="fab fa-tiktok"></i></a>
                        <a class="btn btn-square btn-outline-light rounded-circle me-0" href=""><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-light mb-4">Menu Populer</h4>
                    <a class="btn btn-link" href="">Brownies Fudgy Sekat</a>
                    <a class="btn btn-link" href="">Bolu Gulung Pandan</a>
                    <a class="btn btn-link" href="">Tiramisu Dessert Box</a>
                    <a class="btn btn-link" href="">Chiffon Cake Pandan</a>
                    <a class="btn btn-link" href="">Custom Birthday Cake</a>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-light mb-4">Tautan Cepat</h4>
                    @guest
                        <a class="btn btn-link" href="{{ route('login') }}">Login</a>
                        <a class="btn btn-link" href="{{ route('register') }}">Register</a>
                    @else
                        @if (Auth::user()->role === 'Admin')
                            <a class="btn btn-link" href="{{ route('dashboard') }}">Dashboard Admin</a>
                        @endif
                    @endguest
                    <a class="btn btn-link" href="#tentang">Tentang Kami</a>
                    <a class="btn btn-link" href="#layanan">Layanan</a>
                    <a class="btn btn-link" href="#produk">Produk</a>
                    <a class="btn btn-link" href="#kontak">Kontak</a>
                    <a class="btn btn-link" href="#">Syarat & Ketentuan</a>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-light mb-4">Galeri Kue</h4>
                    <div class="row g-2">
                        <div class="col-4">
                            <img class="img-fluid bg-light rounded p-1" src="{{ asset('assets-guest/img/product-1.jpg') }}" alt="Brownies Berkah Kue">
                        </div>
                        <div class="col-4">
                            <img class="img-fluid bg-light rounded p-1" src="{{ asset('assets-guest/img/product-2.jpg') }}" alt="Bolu Gulung Berkah Kue">
                        </div>
                        <div class="col-4">
                            <img class="img-fluid bg-light rounded p-1" src="{{ asset('assets-guest/img/product-3.jpg') }}" alt="Tiramisu Berkah Kue">
                        </div>
                        <div class="col-4">
                            <img class="img-fluid bg-light rounded p-1" src="{{ asset('assets-guest/img/product-2.jpg') }}" alt="Bolu Gulung Berkah Kue">
                        </div>
                        <div class="col-4">
                            <img class="img-fluid bg-light rounded p-1" src="{{ asset('assets-guest/img/product-3.jpg') }}" alt="Tiramisu Berkah Kue">
                        </div>
                        <div class="col-4">
                            <img class="img-fluid bg-light rounded p-1" src="{{ asset('assets-guest/img/product-1.jpg') }}" alt="Brownies Berkah Kue">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer End -->


    <!-- Copyright Start -->
    <div class="container-fluid copyright text-light py-4 wow fadeIn" data-wow-delay="0.1s">
        <div class="container">
            <div class="row">
                <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                    &copy; 2026 <a href="{{ route('beranda') }}">Berkah Kue</a>, Semua Hak Dilindungi.
                </div>
                <div class="col-md-6 text-center text-md-end">
                    Sistem Manajemen Toko Roti & Kue Online
                </div>
            </div>
        </div>
    </div>
    <!-- Copyright End -->


    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square rounded-circle back-to-top"><i class="bi bi-arrow-up"></i></a>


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
