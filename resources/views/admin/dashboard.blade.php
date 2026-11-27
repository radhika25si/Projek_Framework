<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Admin | Berkah Kue</title>
  <!-- Favicon -->
  <link rel="shortcut icon" href="{{ asset('assets-admin/img/svg/logo.svg') }}" type="image/x-icon">
  <!-- Custom styles -->
  <link rel="stylesheet" href="{{ asset('assets-admin/css/style.min.css') }}">
  <!-- Tiramisu Theme Override -->
  <link rel="stylesheet" href="{{ asset('assets-admin/css/tiramisu-theme.css') }}?v={{ time() }}">
</head>

<body>
  <div class="layer"></div>
<!-- ! Body -->
<a class="skip-link sr-only" href="#skip-target">Skip to content</a>
<div class="page-flex">
  <!-- ! Sidebar -->
  <aside class="sidebar">
    <div class="sidebar-start">
        <div class="sidebar-head">
            <a href="/" class="logo-wrapper" title="Home">
    <span class="sr-only">Home</span>
    <img src="{{ asset('assets/images/Mentahan logo .jpeg') }}" alt="Logo" style="width: 60px; height: 60px; object-fit: contain; margin-right: 9px;">
    <div class="logo-text">
        <span class="logo-title">Berkah Kue</span>
        <span class="logo-subtitle">Dashboard</span>
    </div>
</a>

            <button class="sidebar-toggle transparent-btn" title="Menu" type="button">
                <span class="sr-only">Toggle menu</span>
                <span class="icon menu-toggle" aria-hidden="true"></span>
            </button>
        </div>
        <div class="sidebar-body">
            <ul class="sidebar-body-menu">
                <li>
                    <a class="active" href="/"><span class="icon home" aria-hidden="true"></span>Dashboard</a>
                </li>
                <li>
                    <a class="show-cat-btn" href="##">
                        <span class="icon document" aria-hidden="true"></span>Pesanan
                        <span class="category__btn transparent-btn" title="Open list">
                            <span class="sr-only">Open list</span>
                            <span class="icon arrow-down" aria-hidden="true"></span>
                        </span>
                    </a>
                    <ul class="cat-sub-menu">
                        <li>
                            <a href="#">Pesanan Baru</a>
                        </li>
                        <li>
                            <a href="#">Riwayat Transaksi</a>
                        </li>
                    </ul>
                </li>
                <li>
                    <a class="show-cat-btn" href="##">
                        <span class="icon category" aria-hidden="true"></span>Produk
                        <span class="category__btn transparent-btn" title="Open list">
                            <span class="sr-only">Open list</span>
                            <span class="icon arrow-down" aria-hidden="true"></span>
                        </span>
                    </a>
                    <ul class="cat-sub-menu">
                        <li>
                            <a href="{{ route('produk.index') }}">Daftar Kue</a>
                        </li>
                        <li>
                            <a href="{{ route('kategori.index') }}">Kategori</a>
                        </li>
                    </ul>
                </li>
                <li>
                    <a href="##">
                        <span class="icon folder" aria-hidden="true"></span>Pembelian
                    </a>
                </li>
                <li>
                    <a href="{{ route('pelanggan.index') }}">
                        <span class="icon user-3" aria-hidden="true"></span>Pelanggan
                    </a>
                </li>
                <li>
                    <a class="show-cat-btn {{ request()->routeIs('artikel.*') || request()->routeIs('kategori-artikel.*') ? 'active' : '' }}" href="##">
                        <span class="icon message" aria-hidden="true"></span>Artikel & Blog
                        <span class="category__btn transparent-btn" title="Open list">
                            <span class="sr-only">Open list</span>
                            <span class="icon arrow-down" aria-hidden="true"></span>
                        </span>
                    </a>
                    <ul class="cat-sub-menu {{ request()->routeIs('artikel.*') || request()->routeIs('kategori-artikel.*') ? 'visible' : '' }}">
                        <li>
                            <a class="{{ request()->routeIs('artikel.*') ? 'active' : '' }}" href="{{ route('artikel.index') }}">Artikel</a>
                        </li>
                        <li>
                            <a class="{{ request()->routeIs('kategori-artikel.*') ? 'active' : '' }}" href="{{ route('kategori-artikel.index') }}">Kategori Artikel</a>
                        </li>
                    </ul>
                </li>
            </ul>
            <span class="system-menu__title">sistem</span>
            <ul class="sidebar-body-menu">
                <li>
                    <a href="##"><span class="icon paper" aria-hidden="true"></span>Laporan</a>
                </li>
                <li>
                    <a href="##"><span class="icon setting" aria-hidden="true"></span>Pengaturan</a>
                </li>
                <li>
                    <a class="{{ request()->routeIs('user.*') ? 'active' : '' }}" href="{{ route('user.index') }}"><span class="icon edit" aria-hidden="true"></span>Kelola User</a>
                </li>
            </ul>
        </div>
    </div>
    <div class="sidebar-footer">
        <a href="##" class="sidebar-user">
            <span class="sidebar-user-img">
                <picture><source srcset="{{ asset('assets-admin/img/avatar/avatar-illustrated-01.webp') }}" type="image/webp"><img src="{{ asset('assets-admin/img/avatar/avatar-illustrated-01.png') }}" alt="User name"></picture>
            </span>
            <div class="sidebar-user-info">
                @auth
                    <span class="sidebar-user__title">{{ Auth::user()->name }}</span>
                    <span class="sidebar-user__subtitle">{{ Auth::user()->role }}</span>
                @else
                    <span class="sidebar-user__title">Guest</span>
                    <span class="sidebar-user__subtitle">Belum Login</span>
                @endauth
            </div>
        </a>
    </div>
</aside>
  <div class="main-wrapper">
    <!-- ! Main nav -->
    <nav class="main-nav--bg">
  <div class="container main-nav">
    <div class="main-nav-start">
      <div class="search-wrapper">
        <i data-feather="search" aria-hidden="true"></i>
        <input type="text" placeholder="Enter keywords ..." required>
      </div>
    </div>
    <div class="main-nav-end">
      <button class="sidebar-toggle transparent-btn" title="Menu" type="button">
        <span class="sr-only">Toggle menu</span>
        <span class="icon menu-toggle--gray" aria-hidden="true"></span>
      </button>
      <div class="lang-switcher-wrapper">
        <button class="lang-switcher transparent-btn" type="button">
          EN
          <i data-feather="chevron-down" aria-hidden="true"></i>
        </button>
        <ul class="lang-menu dropdown">
          <li><a href="##">English</a></li>
          <li><a href="##">French</a></li>
          <li><a href="##">Uzbek</a></li>
        </ul>
      </div>
      <button class="theme-switcher gray-circle-btn" type="button" title="Switch theme">
        <span class="sr-only">Switch theme</span>
        <i class="sun-icon" data-feather="sun" aria-hidden="true"></i>
        <i class="moon-icon" data-feather="moon" aria-hidden="true"></i>
      </button>
      <div class="notification-wrapper">
        <button class="gray-circle-btn dropdown-btn" title="To messages" type="button">
          <span class="sr-only">To messages</span>
          <span class="icon notification active" aria-hidden="true"></span>
        </button>
        <ul class="users-item-dropdown notification-dropdown dropdown">
          <li>
            <a href="##">
              <div class="notification-dropdown-icon info">
                <i data-feather="check"></i>
              </div>
              <div class="notification-dropdown-text">
                <span class="notification-dropdown__title">System just updated</span>
                <span class="notification-dropdown__subtitle">The system has been successfully upgraded. Read more
                  here.</span>
              </div>
            </a>
          </li>
          <li>
            <a href="##">
              <div class="notification-dropdown-icon danger">
                <i data-feather="info" aria-hidden="true"></i>
              </div>
              <div class="notification-dropdown-text">
                <span class="notification-dropdown__title">The cache is full!</span>
                <span class="notification-dropdown__subtitle">Unnecessary caches take up a lot of memory space and
                  interfere ...</span>
              </div>
            </a>
          </li>
          <li>
            <a href="##">
              <div class="notification-dropdown-icon info">
                <i data-feather="check" aria-hidden="true"></i>
              </div>
              <div class="notification-dropdown-text">
                <span class="notification-dropdown__title">New Subscriber here!</span>
                <span class="notification-dropdown__subtitle">A new subscriber has subscribed.</span>
              </div>
            </a>
          </li>
          <li>
            <a class="link-to-page" href="##">Go to Notifications page</a>
          </li>
        </ul>
      </div>
      @auth
        <div style="display: flex; align-items: center; gap: 10px;">
          <div style="text-align: right; line-height: 1.25;">
            <div style="font-weight: 600; font-size: 13px; color: #2E1A0F;">{{ Auth::user()->name }}</div>
            <span style="display: inline-block; padding: 2px 8px; border-radius: 999px; font-size: 11px; font-weight: 600; background: #FEF3C7; color: #92400E; border: 1px solid #FDE68A;">
              {{ Auth::user()->role }}
            </span>
          </div>
          <div class="nav-user-wrapper">
            <button class="nav-user-btn dropdown-btn" title="Profil {{ Auth::user()->name }}" type="button">
              <span class="sr-only">My profile</span>
              <span class="nav-user-img">
                <picture><source srcset="{{ asset('assets-admin/img/avatar/avatar-illustrated-02.webp') }}" type="image/webp"><img src="{{ asset('assets-admin/img/avatar/avatar-illustrated-02.png') }}" alt="{{ Auth::user()->name }}"></picture>
              </span>
            </button>
            <ul class="users-item-dropdown nav-user-dropdown dropdown">
              <li style="padding: 8px 14px; border-bottom: 1px solid #f3f4f6;">
                <div style="font-weight: 600; font-size: 13px; color: #2E1A0F;">{{ Auth::user()->name }}</div>
                <div style="font-size: 12px; color: #6b7280;">Role: {{ Auth::user()->role }}</div>
                @if (session('last_login'))
                  <div style="font-size: 11px; color: #9ca3af; margin-top: 2px;">Login: {{ session('last_login') }}</div>
                @endif
              </li>
              <li><a href="{{ route('beranda') }}">
                  <i data-feather="globe" aria-hidden="true"></i>
                  <span>Lihat Beranda</span>
                </a></li>
              <li>
                <form method="POST" action="{{ route('auth.logout') }}" style="margin: 0;">
                  @csrf
                  <button type="submit" class="danger" style="width: 100%; text-align: left; background: transparent; border: none; padding: 8px 14px; display: flex; align-items: center; gap: 10px; cursor: pointer; font-size: 13px; color: #DC2626; font-weight: 600;">
                    <i data-feather="log-out" aria-hidden="true"></i>
                    <span>Log out</span>
                  </button>
                </form>
              </li>
            </ul>
          </div>
        </div>
      @else
        <a href="{{ route('login') }}" class="primary-default-btn" style="padding: 8px 16px; border-radius: 8px; font-size: 13px; text-decoration: none;">
          Login
        </a>
      @endauth
    </div>
  </div>
</nav>
    <!-- ! Main -->
    <main class="main users chart-page" id="skip-target">
      <div class="container">
        <h2 class="main-title">Dashboard Berkah Kue</h2>
        <div class="row stat-cards">
          <div class="col-md-6 col-xl-3">
            <article class="stat-cards-item">
              <div class="stat-cards-icon primary">
                <i data-feather="dollar-sign" aria-hidden="true"></i>
              </div>
              <div class="stat-cards-info">
                <p class="stat-cards-info__num">Rp 12.450.000</p>
                <p class="stat-cards-info__title">Total Pendapatan</p>
                <p class="stat-cards-info__progress">
                  <span class="stat-cards-info__profit success">
                    <i data-feather="trending-up" aria-hidden="true"></i>+8.5%
                  </span>
                  Bulan ini
                </p>
              </div>
            </article>
          </div>
          <div class="col-md-6 col-xl-3">
            <article class="stat-cards-item">
              <div class="stat-cards-icon warning">
                <i data-feather="shopping-bag" aria-hidden="true"></i>
              </div>
              <div class="stat-cards-info">
                <p class="stat-cards-info__num">18 Pesanan</p>
                <p class="stat-cards-info__title">Perlu Diproses</p>
                <p class="stat-cards-info__progress">
                  <span class="stat-cards-info__profit warning">
                    <i data-feather="clock" aria-hidden="true"></i>5 Siap
                  </span>
                  Antar hari ini
                </p>
              </div>
            </article>
          </div>
          <div class="col-md-6 col-xl-3">
            <article class="stat-cards-item">
              <div class="stat-cards-icon success">
                <i data-feather="package" aria-hidden="true"></i>
              </div>
              <div class="stat-cards-info">
                <p class="stat-cards-info__num">385 Box</p>
                <p class="stat-cards-info__title">Kue Terjual</p>
                <p class="stat-cards-info__progress">
                  <span class="stat-cards-info__profit success">
                    <i data-feather="trending-up" aria-hidden="true"></i>+14.2%
                  </span>
                  Bulan ini
                </p>
              </div>
            </article>
          </div>
          <div class="col-md-6 col-xl-3">
            <article class="stat-cards-item">
              <div class="stat-cards-icon purple">
                <i data-feather="users" aria-hidden="true"></i>
              </div>
              <div class="stat-cards-info">
                <p class="stat-cards-info__num">1.420</p>
                <p class="stat-cards-info__title">Pengunjung Web (Guest)</p>
                <p class="stat-cards-info__progress">
                  <span class="stat-cards-info__profit success">
                    <i data-feather="trending-up" aria-hidden="true"></i>+5.1%
                  </span>
                  320 tamu aktif
                </p>
              </div>
            </article>
          </div>
        </div>

        <!-- Stat Cards: Artikel & Kategori -->
        <div class="row stat-cards" style="margin-top: 15px;">
          <div class="col-md-6 col-xl-6">
            <a href="{{ route('artikel.index') }}" style="text-decoration: none; color: inherit;">
              <article class="stat-cards-item" style="border-left: 5px solid #8C593B; background: #FFFDFB;">
                <div class="stat-cards-icon" style="background: #FAF0E8; color: #8C593B;">
                  <i data-feather="file-text" aria-hidden="true"></i>
                </div>
                <div class="stat-cards-info">
                  <div style="display: flex; align-items: center; gap: 8px;">
                    <p class="stat-cards-info__num">{{ $totalArtikel ?? 4 }} Artikel</p>

                  </div>
                  <p class="stat-cards-info__title">Kelola Artikel Edukasi & Resep Kue</p>
                  <p class="stat-cards-info__progress" style="color: #8C593B; font-weight: 600;">
                    Klik untuk buka CRUD Artikel &rarr;
                  </p>
                </div>
              </article>
            </a>
          </div>
          <div class="col-md-6 col-xl-6">
            <a href="{{ route('kategori-artikel.index') }}" style="text-decoration: none; color: inherit;">
              <article class="stat-cards-item" style="border-left: 5px solid #0066CC; background: #F8FBFF;">
                <div class="stat-cards-icon" style="background: #E8F4FD; color: #0066CC;">
                  <i data-feather="grid" aria-hidden="true"></i>
                </div>
                <div class="stat-cards-info">
                  <div style="display: flex; align-items: center; gap: 8px;">
                    <p class="stat-cards-info__num">{{ $totalKategoriArtikel ?? 3 }} Kategori</p>

                  </div>
                  <p class="stat-cards-info__title">Kelola Kategori Artikel & Hitung Relasi</p>
                  <p class="stat-cards-info__progress" style="color: #0066CC; font-weight: 600;">
                    Klik untuk buka CRUD Kategori &rarr;
                  </p>
                </div>
              </article>
            </a>
          </div>
        </div>
        <div class="row">
          <div class="col-lg-9">
            <div class="chart">
              <canvas id="myChart" aria-label="Grafik Penjualan Toko" role="img"></canvas>
            </div>
            <div class="users-table table-wrapper">
              <div class="d-flex justify-content-between align-items-center p-3 border-bottom" style="padding: 16px 20px; border-bottom: 1px solid rgba(140,89,39,0.12); display: flex; justify-content: space-between; align-items: center;">
                <h3 style="font-size: 18px; font-weight: 700; color: #2E1A0F; margin: 0;">Pesanan Terbaru Masuk</h3>
                <a href="##" class="primary-default-btn" style="font-size: 13px; padding: 6px 14px; text-decoration: none;">Lihat Semua Pesanan</a>
              </div>
              <table class="posts-table">
                <thead>
                  <tr class="users-table-info">
                    <th>
                      <label class="users-table__checkbox ms-20">
                        <input type="checkbox" class="check-all">No. Pesanan
                      </label>
                    </th>
                    <th>Pelanggan</th>
                    <th>Menu Kue & Qty</th>
                    <th>Total Bayar</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td>
                      <label class="users-table__checkbox">
                        <input type="checkbox" class="check">
                        <strong>#BK-2401</strong>
                      </label>
                    </td>
                    <td>
                      <div class="pages-table-img">
                        <picture><source srcset="{{ asset('assets-admin/img/avatar/avatar-face-04.webp') }}" type="image/webp"><img src="{{ asset('assets-admin/img/avatar/avatar-face-04.png') }}" alt="Siti"></picture>
                        <div>
                          <div>Siti Nurhaliza</div>
                          <small style="color: #8C593B; font-size: 11px;">Guest Checkout</small>
                        </div>
                      </div>
                    </td>
                    <td>
                      <div style="display: flex; align-items: center; gap: 8px;">
                        <picture><source srcset="{{ asset('assets-admin/img/categories/01.webp') }}" type="image/webp"><img src="{{ asset('assets-admin/img/categories/01.jpg') }}" alt="Brownies" style="width: 32px; height: 32px; border-radius: 6px; object-fit: cover;"></picture>
                        <span>Brownies Fudgy Sekat (2 Box)</span>
                      </div>
                    </td>
                    <td><strong style="color: #2E1A0F;">Rp 170.000</strong></td>
                    <td><span class="badge-pending">Menunggu Pembayaran</span></td>
                    <td>10.10.2026</td>
                    <td>
                      <span class="p-relative">
                        <button class="dropdown-btn transparent-btn" type="button" title="Detail info">
                          <div class="sr-only">Detail info</div>
                          <i data-feather="more-horizontal" aria-hidden="true"></i>
                        </button>
                        <ul class="users-item-dropdown dropdown">
                          <li><a href="##">Detail Pesanan</a></li>
                          <li><a href="##">Konfirmasi Bayar</a></li>
                          <li><a href="##">Batalkan</a></li>
                        </ul>
                      </span>
                    </td>
                  </tr>
                  <tr>
                    <td>
                      <label class="users-table__checkbox">
                        <input type="checkbox" class="check">
                        <strong>#BK-2402</strong>
                      </label>
                    </td>
                    <td>
                      <div class="pages-table-img">
                        <picture><source srcset="{{ asset('assets-admin/img/avatar/avatar-face-03.webp') }}" type="image/webp"><img src="{{ asset('assets-admin/img/avatar/avatar-face-03.png') }}" alt="Budi"></picture>
                        <div>
                          <div>Budi Santoso</div>
                          <small style="color: #E8751A; font-weight: 600; font-size: 11px;">Member</small>
                        </div>
                      </div>
                    </td>
                    <td>
                      <div style="display: flex; align-items: center; gap: 8px;">
                        <picture><source srcset="{{ asset('assets-admin/img/categories/02.webp') }}" type="image/webp"><img src="{{ asset('assets-admin/img/categories/02.jpg') }}" alt="Bolu" style="width: 32px; height: 32px; border-radius: 6px; object-fit: cover;"></picture>
                        <span>Bolu Gulung Pandan (1 Box)</span>
                      </div>
                    </td>
                    <td><strong style="color: #2E1A0F;">Rp 65.000</strong></td>
                    <td><span class="badge-processing">Sedang Dipanggang</span></td>
                    <td>10.10.2026</td>
                    <td>
                      <span class="p-relative">
                        <button class="dropdown-btn transparent-btn" type="button" title="Detail info">
                          <div class="sr-only">Detail info</div>
                          <i data-feather="more-horizontal" aria-hidden="true"></i>
                        </button>
                        <ul class="users-item-dropdown dropdown">
                          <li><a href="##">Detail Pesanan</a></li>
                          <li><a href="##">Siap Dikirim</a></li>
                          <li><a href="##">Cetak Resi</a></li>
                        </ul>
                      </span>
                    </td>
                  </tr>
                  <tr>
                    <td>
                      <label class="users-table__checkbox">
                        <input type="checkbox" class="check">
                        <strong>#BK-2403</strong>
                      </label>
                    </td>
                    <td>
                      <div class="pages-table-img">
                        <picture><source srcset="{{ asset('assets-admin/img/avatar/avatar-face-02.webp') }}" type="image/webp"><img src="{{ asset('assets-admin/img/avatar/avatar-face-02.png') }}" alt="Rina"></picture>
                        <div>
                          <div>Rina Rahmawati</div>
                          <small style="color: #8C593B; font-size: 11px;">Guest Checkout</small>
                        </div>
                      </div>
                    </td>
                    <td>
                      <div style="display: flex; align-items: center; gap: 8px;">
                        <picture><source srcset="{{ asset('assets-admin/img/categories/03.webp') }}" type="image/webp"><img src="{{ asset('assets-admin/img/categories/03.jpg') }}" alt="Tiramisu" style="width: 32px; height: 32px; border-radius: 6px; object-fit: cover;"></picture>
                        <span>Tiramisu Dessert Box (3 Box)</span>
                      </div>
                    </td>
                    <td><strong style="color: #2E1A0F;">Rp 135.000</strong></td>
                    <td><span class="badge-shipping">Dalam Pengiriman</span></td>
                    <td>10.10.2026</td>
                    <td>
                      <span class="p-relative">
                        <button class="dropdown-btn transparent-btn" type="button" title="Detail info">
                          <div class="sr-only">Detail info</div>
                          <i data-feather="more-horizontal" aria-hidden="true"></i>
                        </button>
                        <ul class="users-item-dropdown dropdown">
                          <li><a href="##">Detail Pesanan</a></li>
                          <li><a href="##">Lacak Kurir</a></li>
                          <li><a href="##">Tandai Selesai</a></li>
                        </ul>
                      </span>
                    </td>
                  </tr>
                  <tr>
                    <td>
                      <label class="users-table__checkbox">
                        <input type="checkbox" class="check">
                        <strong>#BK-2404</strong>
                      </label>
                    </td>
                    <td>
                      <div class="pages-table-img">
                        <picture><source srcset="{{ asset('assets-admin/img/avatar/avatar-face-05.webp') }}" type="image/webp"><img src="{{ asset('assets-admin/img/avatar/avatar-face-05.png') }}" alt="Ahmad"></picture>
                        <div>
                          <div>Ahmad Fauzi</div>
                          <small style="color: #E8751A; font-weight: 600; font-size: 11px;">Member</small>
                        </div>
                      </div>
                    </td>
                    <td>
                      <div style="display: flex; align-items: center; gap: 8px;">
                        <picture><source srcset="{{ asset('assets-admin/img/categories/04.webp') }}" type="image/webp"><img src="{{ asset('assets-admin/img/categories/04.jpg') }}" alt="Tart" style="width: 32px; height: 32px; border-radius: 6px; object-fit: cover;"></picture>
                        <span>Custom Birthday Cake (1 Tart)</span>
                      </div>
                    </td>
                    <td><strong style="color: #2E1A0F;">Rp 250.000</strong></td>
                    <td><span class="badge-active">Selesai</span></td>
                    <td>09.10.2026</td>
                    <td>
                      <span class="p-relative">
                        <button class="dropdown-btn transparent-btn" type="button" title="Detail info">
                          <div class="sr-only">Detail info</div>
                          <i data-feather="more-horizontal" aria-hidden="true"></i>
                        </button>
                        <ul class="users-item-dropdown dropdown">
                          <li><a href="##">Detail Pesanan</a></li>
                          <li><a href="##">Cetak Invoice</a></li>
                        </ul>
                      </span>
                    </td>
                  </tr>
                  <tr>
                    <td>
                      <label class="users-table__checkbox">
                        <input type="checkbox" class="check">
                        <strong>#BK-2405</strong>
                      </label>
                    </td>
                    <td>
                      <div class="pages-table-img">
                        <picture><source srcset="{{ asset('assets-admin/img/avatar/avatar-face-03.webp') }}" type="image/webp"><img src="{{ asset('assets-admin/img/avatar/avatar-face-03.png') }}" alt="Dewi"></picture>
                        <div>
                          <div>Dewi Lestari</div>
                          <small style="color: #8C593B; font-size: 11px;">Guest Checkout</small>
                        </div>
                      </div>
                    </td>
                    <td>
                      <div style="display: flex; align-items: center; gap: 8px;">
                        <picture><source srcset="{{ asset('assets-admin/img/categories/01.webp') }}" type="image/webp"><img src="{{ asset('assets-admin/img/categories/01.jpg') }}" alt="Chiffon" style="width: 32px; height: 32px; border-radius: 6px; object-fit: cover;"></picture>
                        <span>Chiffon Cake Pandan (2 Box)</span>
                      </div>
                    </td>
                    <td><strong style="color: #2E1A0F;">Rp 90.000</strong></td>
                    <td><span class="badge-active">Selesai</span></td>
                    <td>09.10.2026</td>
                    <td>
                      <span class="p-relative">
                        <button class="dropdown-btn transparent-btn" type="button" title="Detail info">
                          <div class="sr-only">Detail info</div>
                          <i data-feather="more-horizontal" aria-hidden="true"></i>
                        </button>
                        <ul class="users-item-dropdown dropdown">
                          <li><a href="##">Detail Pesanan</a></li>
                          <li><a href="##">Cetak Invoice</a></li>
                        </ul>
                      </span>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
          <div class="col-lg-3">
            <article class="customers-wrapper">
              <canvas id="customersChart" aria-label="Customers statistics" role="img"></canvas>
            </article>
            <article class="white-block">
              <div class="top-cat-title">
                <h3>Kue Terlaris (Top Selling)</h3>
                <p>Menu Paling Diminati Bulan Ini</p>
              </div>
              <ul class="top-cat-list">
                <li>
                  <a href="##">
                    <div class="top-cat-list__title">
                      Brownies Fudgy Sekat <span>142 Box</span>
                    </div>
                    <div class="top-cat-list__subtitle">
                      Topping Almond & Keju <span class="success">Rp 12,0 Jt</span>
                    </div>
                  </a>
                </li>
                <li>
                  <a href="##">
                    <div class="top-cat-list__title">
                      Tiramisu Dessert Box <span>98 Box</span>
                    </div>
                    <div class="top-cat-list__subtitle">
                      Mascarpone & Kopi Asli <span class="purple">Rp 4,4 Jt</span>
                    </div>
                  </a>
                </li>
                <li>
                  <a href="##">
                    <div class="top-cat-list__title">
                      Bolu Gulung Pandan <span>76 Box</span>
                    </div>
                    <div class="top-cat-list__subtitle">
                      Parutan Keju Melimpah <span class="blue">Rp 4,9 Jt</span>
                    </div>
                  </a>
                </li>
                <li>
                  <a href="##">
                    <div class="top-cat-list__title">
                      Chiffon Cake Pandan <span>54 Box</span>
                    </div>
                    <div class="top-cat-list__subtitle">
                      Tekstur Lembut & Fluffy <span class="warning">Rp 2,4 Jt</span>
                    </div>
                  </a>
                </li>
                <li>
                  <a href="##">
                    <div class="top-cat-list__title">
                      Custom Birthday Cake <span>22 Tart</span>
                    </div>
                    <div class="top-cat-list__subtitle">
                      Pesanan Khusus Tart <span class="danger">Rp 5,5 Jt</span>
                    </div>
                  </a>
                </li>
              </ul>
            </article>
          </div>
        </div>
      </div>
    </main>
    <!-- ! Footer -->
    <footer class="footer">
  <div class="container footer--flex">
    <div class="footer-start">
      <p>2026 © Berkah Kue - Sistem Manajemen Toko Roti & Kue Online</p>
    </div>
    <ul class="footer-end">
      <li><a href="##">Bantuan</a></li>
      <li><a href="##">Panduan Admin</a></li>
      <li><a href="##">Status Toko</a></li>
    </ul>
  </div>
</footer>
  </div>
</div>
<!-- Chart library -->
<script src="{{ asset('assets-admin/plugins/chart.min.js') }}"></script>
<!-- Icons library -->
<script src="{{ asset('assets-admin/plugins/feather.min.js') }}"></script>
<!-- Custom scripts -->
<script src="{{ asset('assets-admin/js/script.js') }}"></script>
<!-- Tiramisu Chart Color Override -->
<script src="{{ asset('assets-admin/js/tiramisu-chart.js') }}?v={{ time() }}"></script>
</body>

</html>