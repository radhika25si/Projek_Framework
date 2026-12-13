@extends('layouts.admin.app')

@section('title', 'Dashboard Admin | Berkah Kue')

@section('content')
<main class="main users chart-page" id="skip-target">
    <div class="container">
        <h2 class="main-title">Dashboard Berkah Kue</h2>

        {{-- Stat Cards Row 1 --}}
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
                            <span class="stat-cards-info__profit warning" style="color: #9A5612;">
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

        {{-- Shortcut Cards: Artikel & Kategori --}}
        <div class="row stat-cards" style="margin-top: 15px;">
            <div class="col-md-6 col-xl-6">
                <a href="{{ route('artikel.index') }}" style="text-decoration: none; color: inherit;">
                    <article class="stat-cards-item" style="border-left: 5px solid #385B47 !important;">
                        <div class="stat-cards-icon" style="background: #EAF2ED; color: #385B47;">
                            <i data-feather="file-text" aria-hidden="true"></i>
                        </div>
                        <div class="stat-cards-info">
                            <p class="stat-cards-info__num">{{ $totalArtikel ?? 4 }} Artikel</p>
                            <p class="stat-cards-info__title">Kelola Artikel Edukasi &amp; Resep Kue</p>
                            <p class="stat-cards-info__progress" style="color: #385B47; font-weight: 600;">
                                Buka Pengelolaan Artikel &rarr;
                            </p>
                        </div>
                    </article>
                </a>
            </div>
            <div class="col-md-6 col-xl-6">
                <a href="{{ route('kategori-artikel.index') }}" style="text-decoration: none; color: inherit;">
                    <article class="stat-cards-item" style="border-left: 5px solid #9A5612 !important;">
                        <div class="stat-cards-icon" style="background: #FBF3E8; color: #9A5612;">
                            <i data-feather="grid" aria-hidden="true"></i>
                        </div>
                        <div class="stat-cards-info">
                            <p class="stat-cards-info__num">{{ $totalKategoriArtikel ?? 3 }} Kategori</p>
                            <p class="stat-cards-info__title">Kelola Kategori &amp; Jumlah Artikel</p>
                            <p class="stat-cards-info__progress" style="color: #9A5612; font-weight: 600;">
                                Buka Kategori Artikel &rarr;
                            </p>
                        </div>
                    </article>
                </a>
            </div>
        </div>

        {{-- Main Charts & Recent Orders --}}
        <div class="row">
            <div class="col-lg-9">
                <div class="chart">
                    <canvas id="myChart" aria-label="Grafik Penjualan Toko" role="img"></canvas>
                </div>

                <div class="users-table table-wrapper">
                    <div style="padding: 16px 20px; border-bottom: 1px solid #E6E0D9; display: flex; justify-content: space-between; align-items: center;">
                        <h3 style="font-size: 18px; font-weight: 700; color: #482A1B; margin: 0;">Pesanan Terbaru Masuk</h3>
                        <a href="{{ route('produk.index') }}" class="primary-default-btn" style="font-size: 13px; padding: 8px 16px;">
                            Kelola Daftar Kue
                        </a>
                    </div>
                    <table class="posts-table">
                        <thead>
                            <tr class="users-table-info">
                                <th>No. Pesanan</th>
                                <th>Pelanggan</th>
                                <th>Menu Kue &amp; Qty</th>
                                <th>Total Bayar</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong>#BK-2401</strong></td>
                                <td>
                                    <div class="pages-table-img">
                                        <picture><source srcset="{{ asset('assets-admin/img/avatar/avatar-face-04.webp') }}" type="image/webp"><img src="{{ asset('assets-admin/img/avatar/avatar-face-04.png') }}" alt="Siti Nurhaliza"></picture>
                                        <div>
                                            <div>Siti Nurhaliza</div>
                                            <small class="wabi-id-sub">Pelanggan Tamu</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 8px;">
                                        <img src="{{ asset('assets-guest/img/product-v2-1.png') }}" alt="Brownies Fudgy" style="width: 34px; height: 34px; border-radius: 6px; object-fit: cover;">
                                        <span>Brownies Fudgy Sekat (2 Box)</span>
                                    </div>
                                </td>
                                <td><strong>Rp 170.000</strong></td>
                                <td><span class="badge-pending">Menunggu Pembayaran</span></td>
                                <td>10.10.2026</td>
                                <td>
                                    <span class="p-relative">
                                        <button class="dropdown-btn transparent-btn" type="button" title="Opsi pesanan #BK-2401" aria-label="Opsi pesanan #BK-2401">
                                            <i data-feather="more-horizontal" aria-hidden="true"></i>
                                        </button>
                                        <ul class="users-item-dropdown dropdown">
                                            <li><a href="{{ route('pelanggan.index') }}">Lihat Pelanggan</a></li>
                                            <li><a href="{{ route('produk.index') }}">Cek Produk</a></li>
                                        </ul>
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>#BK-2402</strong></td>
                                <td>
                                    <div class="pages-table-img">
                                        <picture><source srcset="{{ asset('assets-admin/img/avatar/avatar-face-03.webp') }}" type="image/webp"><img src="{{ asset('assets-admin/img/avatar/avatar-face-03.png') }}" alt="Budi Santoso"></picture>
                                        <div>
                                            <div>Budi Santoso</div>
                                            <small style="color: #385B47; font-weight: 600; font-size: 11px;">Member</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 8px;">
                                        <img src="{{ asset('assets-guest/img/product-v2-2.png') }}" alt="Bolu Gulung Pandan" style="width: 34px; height: 34px; border-radius: 6px; object-fit: cover;">
                                        <span>Bolu Gulung Pandan (1 Box)</span>
                                    </div>
                                </td>
                                <td><strong>Rp 65.000</strong></td>
                                <td><span class="badge-processing">Sedang Dipanggang</span></td>
                                <td>10.10.2026</td>
                                <td>
                                    <span class="p-relative">
                                        <button class="dropdown-btn transparent-btn" type="button" title="Opsi pesanan #BK-2402" aria-label="Opsi pesanan #BK-2402">
                                            <i data-feather="more-horizontal" aria-hidden="true"></i>
                                        </button>
                                        <ul class="users-item-dropdown dropdown">
                                            <li><a href="{{ route('pelanggan.index') }}">Lihat Pelanggan</a></li>
                                            <li><a href="{{ route('produk.index') }}">Cek Produk</a></li>
                                        </ul>
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>#BK-2403</strong></td>
                                <td>
                                    <div class="pages-table-img">
                                        <picture><source srcset="{{ asset('assets-admin/img/avatar/avatar-face-02.webp') }}" type="image/webp"><img src="{{ asset('assets-admin/img/avatar/avatar-face-02.png') }}" alt="Rina Rahmawati"></picture>
                                        <div>
                                            <div>Rina Rahmawati</div>
                                            <small class="wabi-id-sub">Pelanggan Tamu</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 8px;">
                                        <img src="{{ asset('assets-guest/img/product-v2-3.png') }}" alt="Tiramisu Dessert Box" style="width: 34px; height: 34px; border-radius: 6px; object-fit: cover;">
                                        <span>Tiramisu Dessert Box (3 Box)</span>
                                    </div>
                                </td>
                                <td><strong>Rp 135.000</strong></td>
                                <td><span class="badge-shipping">Dalam Pengiriman</span></td>
                                <td>10.10.2026</td>
                                <td>
                                    <span class="p-relative">
                                        <button class="dropdown-btn transparent-btn" type="button" title="Opsi pesanan #BK-2403" aria-label="Opsi pesanan #BK-2403">
                                            <i data-feather="more-horizontal" aria-hidden="true"></i>
                                        </button>
                                        <ul class="users-item-dropdown dropdown">
                                            <li><a href="{{ route('pelanggan.index') }}">Lihat Pelanggan</a></li>
                                            <li><a href="{{ route('produk.index') }}">Cek Produk</a></li>
                                        </ul>
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>#BK-2404</strong></td>
                                <td>
                                    <div class="pages-table-img">
                                        <picture><source srcset="{{ asset('assets-admin/img/avatar/avatar-face-05.webp') }}" type="image/webp"><img src="{{ asset('assets-admin/img/avatar/avatar-face-05.png') }}" alt="Ahmad Fauzi"></picture>
                                        <div>
                                            <div>Ahmad Fauzi</div>
                                            <small style="color: #385B47; font-weight: 600; font-size: 11px;">Member</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 8px;">
                                        <img src="{{ asset('assets-guest/img/product-v2-3.png') }}" alt="Custom Birthday Cake" style="width: 34px; height: 34px; border-radius: 6px; object-fit: cover;">
                                        <span>Custom Birthday Cake (1 Tart)</span>
                                    </div>
                                </td>
                                <td><strong>Rp 250.000</strong></td>
                                <td><span class="badge-active">Selesai</span></td>
                                <td>09.10.2026</td>
                                <td>
                                    <span class="p-relative">
                                        <button class="dropdown-btn transparent-btn" type="button" title="Opsi pesanan #BK-2404" aria-label="Opsi pesanan #BK-2404">
                                            <i data-feather="more-horizontal" aria-hidden="true"></i>
                                        </button>
                                        <ul class="users-item-dropdown dropdown">
                                            <li><a href="{{ route('pelanggan.index') }}">Lihat Pelanggan</a></li>
                                            <li><a href="{{ route('produk.index') }}">Cek Produk</a></li>
                                        </ul>
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>#BK-2405</strong></td>
                                <td>
                                    <div class="pages-table-img">
                                        <img src="{{ asset('assets-guest/img/testimonial-v2-2.png') }}" alt="Dewi Lestari" style="width: 34px; height: 34px; border-radius: 50%; object-fit: cover;">
                                        <div>
                                            <div>Dewi Lestari</div>
                                            <small class="wabi-id-sub">Pelanggan Tamu</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 8px;">
                                        <img src="{{ asset('uploads/artikel/artikel-chiffon.png') }}" alt="Chiffon Cake Pandan" style="width: 34px; height: 34px; border-radius: 6px; object-fit: cover;">
                                        <span>Chiffon Cake Pandan (2 Box)</span>
                                    </div>
                                </td>
                                <td><strong>Rp 90.000</strong></td>
                                <td><span class="badge-active">Selesai</span></td>
                                <td>09.10.2026</td>
                                <td>
                                    <span class="p-relative">
                                        <button class="dropdown-btn transparent-btn" type="button" title="Opsi pesanan #BK-2405" aria-label="Opsi pesanan #BK-2405">
                                            <i data-feather="more-horizontal" aria-hidden="true"></i>
                                        </button>
                                        <ul class="users-item-dropdown dropdown">
                                            <li><a href="{{ route('pelanggan.index') }}">Lihat Pelanggan</a></li>
                                            <li><a href="{{ route('produk.index') }}">Cek Produk</a></li>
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
                    <canvas id="customersChart" aria-label="Statistik tamu dan pelanggan" role="img"></canvas>
                </article>
                <article class="white-block" style="border: 1px solid #E6E0D9; border-radius: 14px;">
                    <div class="top-cat-title">
                        <h3 style="color: #482A1B;">Kue Terlaris (Top Selling)</h3>
                        <p style="color: #63584F;">Menu Paling Diminati Bulan Ini</p>
                    </div>
                    <ul class="top-cat-list">
                        <li>
                            <a href="{{ route('produk.index') }}">
                                <div class="top-cat-list__title">
                                    Brownies Fudgy Sekat <span>142 Box</span>
                                </div>
                                <div class="top-cat-list__subtitle">
                                    Topping Almond &amp; Keju <span class="success">Rp 12,0 Jt</span>
                                </div>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('produk.index') }}">
                                <div class="top-cat-list__title">
                                    Tiramisu Dessert Box <span>98 Box</span>
                                </div>
                                <div class="top-cat-list__subtitle">
                                    Mascarpone &amp; Kopi Asli <span class="purple">Rp 4,4 Jt</span>
                                </div>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('produk.index') }}">
                                <div class="top-cat-list__title">
                                    Bolu Gulung Pandan <span>76 Box</span>
                                </div>
                                <div class="top-cat-list__subtitle">
                                    Parutan Keju Melimpah <span class="blue">Rp 4,9 Jt</span>
                                </div>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('produk.index') }}">
                                <div class="top-cat-list__title">
                                    Chiffon Cake Pandan <span>54 Box</span>
                                </div>
                                <div class="top-cat-list__subtitle">
                                    Tekstur Lembut &amp; Fluffy <span class="warning">Rp 2,4 Jt</span>
                                </div>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('produk.index') }}">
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
@endsection

@section('js')
<script src="{{ asset('assets-admin/plugins/chart.min.js') }}"></script>
<script src="{{ asset('assets-admin/js/tiramisu-chart.js') }}?v=2.0.0"></script>
@endsection
