@extends('layouts.admin.app')

@section('title', 'Dashboard Admin | Berkah Kue')

@section('content')
<main class="main" id="skip-target">
    <div class="container wabi-page-wrap">
        <div class="wabi-page-header">
            <div>
                <h1 class="main-title" style="margin-bottom: 4px;">Dashboard Operasional Berkah Kue</h1>
                <p class="wabi-page-subtitle">Pantau stok kue yang perlu segera diisi ulang, katalog aktif, dan konten edukasi terbaru.</p>
            </div>
            <div class="wabi-header-actions">
                <a href="{{ route('produk.create') }}" class="primary-default-btn" style="padding: 10px 18px; font-size: 14px;">
                    <i data-feather="plus" aria-hidden="true" style="width: 16px; height: 16px;"></i>
                    <span>Tambah Produk</span>
                </a>
                <a href="{{ route('artikel.create') }}" class="wabi-btn-outline" style="padding: 10px 18px; font-size: 14px;">
                    <i data-feather="edit-3" aria-hidden="true" style="width: 16px; height: 16px;"></i>
                    <span>Tulis Artikel</span>
                </a>
            </div>
        </div>

        {{-- Ringkasan Metrik: 1 Fokus Utama (Katalog & Stok) + 3 Metrik Pendukung --}}
        <section class="wabi-kpi-grid" aria-label="Ringkasan data utama">
            <x-stat-card
                title="Katalog Produk Aktif"
                :value="($totalProduk ?? 0) . ' Menu'"
                icon="package"
                color="success"
                :featured="true"
                :href="route('produk.index')"
                :subtitle="'Total stok tersedia: ' . ($totalStokProduk ?? 0) . ' unit'"
            />
            <x-stat-card
                title="Kategori Kue"
                :value="($totalKategori ?? 0) . ' Kategori'"
                icon="tag"
                color="primary"
                :href="route('kategori.index')"
                subtitle="Kelompok menu aktif"
            />
            <x-stat-card
                title="Pelanggan Terdaftar"
                :value="($totalPelanggan ?? 0) . ' Orang'"
                icon="users"
                color="neutral"
                :href="route('pelanggan.index')"
                subtitle="Basis data kontak"
            />
            <x-stat-card
                title="Akun Pengguna"
                :value="($totalUser ?? 0) . ' Akun'"
                icon="user-check"
                color="neutral"
                :href="route('user.index')"
                subtitle="Admin dan pengguna"
            />
        </section>

        {{-- Area Kerja Utama: Kiri (Stok & Grafik), Kanan (Konten & Artikel) --}}
        <div class="wabi-dashboard-grid">
            <div class="wabi-dashboard-main">
                {{-- Prioritas 1: Tabel Monitoring Stok Produk --}}
                <section class="wabi-panel" aria-label="Monitoring stok produk kue">
                    <div class="wabi-table-headbar">
                        <div>
                            <h2 class="wabi-section-title">Monitoring Stok Produk Kue</h2>
                            <p class="wabi-page-subtitle">Diurutkan dari stok terendah agar restok lebih cepat terpantau</p>
                        </div>
                        <a href="{{ route('produk.index') }}" class="wabi-btn-outline" style="font-size: 13px; padding: 8px 14px;">
                            Lihat Semua Produk
                        </a>
                    </div>
                    <div class="wabi-table-scroll">
                        <table class="posts-table wabi-table">
                            <thead>
                                <tr class="users-table-info">
                                    <th>Kode</th>
                                    <th>Produk Kue</th>
                                    <th>Kategori</th>
                                    <th>Harga</th>
                                    <th>Stok</th>
                                    <th style="text-align: center;">Edit</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($produkStokPrioritas ?? [] as $item)
                                    <tr>
                                        <td><strong>{{ $item->kode_produk }}</strong></td>
                                        <td>
                                            <div class="wabi-cell-media">
                                                @if ($item->images->first())
                                                    <img src="{{ asset('storage/' . $item->images->first()->image_path) }}" alt="{{ $item->nama_produk }}" width="36" height="36" style="width: 36px; height: 36px; border-radius: 6px; object-fit: cover; flex-shrink: 0;">
                                                @else
                                                    <div class="wabi-thumb-fallback" aria-hidden="true">
                                                        <i data-feather="box" style="width: 16px; height: 16px;"></i>
                                                    </div>
                                                @endif
                                                <span>{{ $item->nama_produk }}</span>
                                            </div>
                                        </td>
                                        <td><span class="wabi-cat-pill">{{ $item->kategori }}</span></td>
                                        <td><strong>Rp {{ number_format($item->harga, 0, ',', '.') }}</strong></td>
                                        <td>
                                            @if ($item->stok > 10)
                                                <span class="badge-active">{{ $item->stok }} {{ $item->satuan }}</span>
                                            @elseif ($item->stok > 0)
                                                <span class="badge-pending">{{ $item->stok }} {{ $item->satuan }} (Menipis)</span>
                                            @else
                                                <span class="badge-danger-pill">Habis</span>
                                            @endif
                                        </td>
                                        <td style="text-align: center;">
                                            <a href="{{ route('produk.edit', $item->produk_id) }}" class="wabi-action-edit" title="Edit {{ $item->nama_produk }}" aria-label="Edit produk {{ $item->nama_produk }}">
                                                <i data-feather="edit-2" aria-hidden="true" style="width: 16px; height: 16px;"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="wabi-empty-cell">
                                            <p class="wabi-empty-title">Belum ada produk kue terdaftar</p>
                                            <p class="wabi-page-subtitle" style="margin-bottom: 12px;">Mulai dengan menambahkan menu kue pertama Anda ke katalog.</p>
                                            <a href="{{ route('produk.create') }}" class="primary-default-btn" style="padding: 8px 16px; font-size: 13px;">
                                                Tambah Produk
                                            </a>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>

                {{-- Prioritas 2: Grafik Distribusi Stok per Kategori --}}
                <section class="wabi-panel wabi-chart-panel" aria-label="Grafik distribusi stok per kategori">
                    @if(isset($produkPerKategori) && $produkPerKategori->count() > 0)
                        <div class="wabi-chart-canvas-wrap">
                            <canvas
                                id="myChart"
                                aria-label="Grafik Distribusi Stok dan Jumlah Produk per Kategori"
                                role="img"
                                data-labels='@json($produkPerKategori->pluck("kategori"))'
                                data-stok='@json($produkPerKategori->pluck("total_stok")->map(fn($v) => (int) $v))'
                                data-produk='@json($produkPerKategori->pluck("jumlah_produk")->map(fn($v) => (int) $v))'
                            ></canvas>
                        </div>
                    @else
                        <div class="wabi-empty-cell wabi-empty-box">
                            <i data-feather="bar-chart-2" aria-hidden="true" style="width: 32px; height: 32px; margin-bottom: 10px;"></i>
                            <p class="wabi-empty-title">Belum ada data produk untuk grafik</p>
                            <p class="wabi-page-subtitle" style="margin-bottom: 14px;">Tambahkan produk kue agar distribusi stok per kategori muncul di sini.</p>
                            <a href="{{ route('produk.create') }}" class="primary-default-btn" style="padding: 8px 16px; font-size: 13px;">
                                Tambah Produk
                            </a>
                        </div>
                    @endif
                </section>
            </div>

            {{-- Kolom Kanan: Panel Terpadu Konten & Artikel --}}
            <aside class="wabi-dashboard-side" aria-label="Ringkasan konten dan artikel">
                <section class="wabi-panel wabi-editorial-panel">
                    <div class="wabi-editorial-head">
                        <div>
                            <h2 class="wabi-section-title">Konten &amp; Artikel</h2>
                            <p class="wabi-page-subtitle">{{ $totalArtikel ?? 0 }} artikel dalam {{ $totalKategoriArtikel ?? 0 }} kategori</p>
                        </div>
                        <a href="{{ route('artikel.index') }}" class="wabi-text-link">Kelola</a>
                    </div>

                    <div class="wabi-editorial-block">
                        <h3 class="wabi-sub-label">Distribusi Kategori Artikel</h3>
                        @forelse($kategoriArtikelRingkasan ?? [] as $kat)
                            <div class="wabi-metric-row">
                                <span>{{ $kat->nama_kategori }}</span>
                                <span class="wabi-metric-pill">{{ $kat->artikels_count }}</span>
                            </div>
                        @empty
                            <p class="wabi-page-subtitle">Belum ada kategori artikel.</p>
                        @endforelse
                        <div style="margin-top: 10px;">
                            <a href="{{ route('kategori-artikel.index') }}" class="wabi-text-link">Kelola Kategori Artikel</a>
                        </div>
                    </div>

                    <div class="wabi-editorial-block">
                        <h3 class="wabi-sub-label">Artikel Terbaru</h3>
                        @if(isset($artikelsTerbaru) && $artikelsTerbaru->count() > 0)
                            <ul class="wabi-article-list">
                                @foreach($artikelsTerbaru as $art)
                                    <li>
                                        <a href="{{ route('artikel.edit', $art->id) }}" class="wabi-article-item">
                                            <div class="wabi-article-item__top">
                                                <span class="wabi-article-item__title">{{ Str::limit($art->judul, 38) }}</span>
                                                <x-status-badge :status="$art->status" />
                                            </div>
                                            <div class="wabi-article-item__meta">
                                                <span>{{ $art->kategori->nama_kategori ?? 'Tanpa Kategori' }}</span>
                                                <span>{{ $art->created_at ? $art->created_at->format('d M Y') : '' }}</span>
                                            </div>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <div class="wabi-empty-cell" style="padding: 20px 0;">
                                <p class="wabi-page-subtitle" style="margin-bottom: 10px;">Belum ada artikel yang ditulis.</p>
                                <a href="{{ route('artikel.create') }}" class="wabi-btn-outline" style="padding: 8px 14px; font-size: 13px;">
                                    Tulis Artikel Baru
                                </a>
                            </div>
                        @endif
                    </div>
                </section>
            </aside>
        </div>
    </div>
</main>
@endsection

@section('js')
<script src="{{ asset('assets-admin/plugins/chart.min.js') }}"></script>
<script src="{{ asset('assets-admin/js/tiramisu-chart.js') }}?v=2.2.0"></script>
@endsection
