@php
    $isProdukActive = request()->routeIs('produk.*') || request()->routeIs('kategori.*');
    $isArtikelActive = request()->routeIs('artikel.*') || request()->routeIs('kategori-artikel.*');
@endphp

<aside class="sidebar" aria-label="Navigasi samping admin">
    <div class="sidebar-start">
        <div class="sidebar-head">
            <a href="{{ route('dashboard') }}" class="logo-wrapper" title="Dashboard Berkah Kue">
                <span class="sr-only">Berkah Kue Dashboard</span>
                <img src="{{ asset('assets/images/Mentahan logo .jpeg') }}" alt="Logo Berkah Kue" width="44" height="44"
                    style="width: 44px; height: 44px; object-fit: contain; border-radius: 50%; margin-right: 10px; flex-shrink: 0;">
                <div class="logo-text">
                    <span class="logo-title">Berkah Kue</span>
                    <span class="logo-subtitle">Panel Admin</span>
                </div>
            </a>
            <button class="sidebar-toggle transparent-btn" title="Tutup/Buka Sidebar" aria-label="Tutup atau buka menu samping" aria-expanded="true" type="button">
                <span class="sr-only">Toggle menu</span>
                <i data-feather="menu" aria-hidden="true" class="wabi-nav-icon"></i>
            </button>
        </div>

        <div class="sidebar-body">
            <span class="system-menu__title">OPERASIONAL</span>
            <ul class="sidebar-body-menu">
                <li>
                    <a class="{{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                        <i data-feather="home" aria-hidden="true" class="wabi-nav-icon"></i>
                        <span class="wabi-nav-label">Dashboard</span>
                    </a>
                </li>
                <li>
                    <button type="button" class="show-cat-btn {{ $isProdukActive ? 'active' : '' }}" aria-expanded="{{ $isProdukActive ? 'true' : 'false' }}">
                        <i data-feather="package" aria-hidden="true" class="wabi-nav-icon"></i>
                        <span class="wabi-nav-label">Produk</span>
                        <span class="category__btn {{ $isProdukActive ? 'rotated' : '' }}" aria-hidden="true">
                            <i data-feather="chevron-down" class="wabi-chevron-icon"></i>
                        </span>
                    </button>
                    <ul class="cat-sub-menu {{ $isProdukActive ? 'visible' : '' }}">
                        <li><a class="{{ request()->routeIs('produk.*') ? 'active' : '' }}" href="{{ route('produk.index') }}">Daftar Kue</a></li>
                        <li><a class="{{ request()->routeIs('kategori.*') ? 'active' : '' }}" href="{{ route('kategori.index') }}">Kategori</a></li>
                    </ul>
                </li>
                <li>
                    <a class="{{ request()->routeIs('pelanggan.*') ? 'active' : '' }}" href="{{ route('pelanggan.index') }}">
                        <i data-feather="users" aria-hidden="true" class="wabi-nav-icon"></i>
                        <span class="wabi-nav-label">Pelanggan</span>
                    </a>
                </li>
                <li>
                    <button type="button" class="show-cat-btn {{ $isArtikelActive ? 'active' : '' }}" aria-expanded="{{ $isArtikelActive ? 'true' : 'false' }}">
                        <i data-feather="file-text" aria-hidden="true" class="wabi-nav-icon"></i>
                        <span class="wabi-nav-label">Artikel &amp; Blog</span>
                        <span class="category__btn {{ $isArtikelActive ? 'rotated' : '' }}" aria-hidden="true">
                            <i data-feather="chevron-down" class="wabi-chevron-icon"></i>
                        </span>
                    </button>
                    <ul class="cat-sub-menu {{ $isArtikelActive ? 'visible' : '' }}">
                        <li><a class="{{ request()->routeIs('artikel.*') ? 'active' : '' }}" href="{{ route('artikel.index') }}">Artikel</a></li>
                        <li><a class="{{ request()->routeIs('kategori-artikel.*') ? 'active' : '' }}" href="{{ route('kategori-artikel.index') }}">Kategori Artikel</a></li>
                    </ul>
                </li>
                <li>
                    <a class="{{ request()->routeIs('admin.pesanan.*') ? 'active' : '' }}" href="{{ route('admin.pesanan.index') }}">
                        <i data-feather="shopping-bag" aria-hidden="true" class="wabi-nav-icon"></i>
                        <span class="wabi-nav-label">Pesanan</span>
                        @if (($pendingPesananCount ?? 0) > 0)
                            <span class="badge-pending" style="margin-left: auto; padding: 2px 8px !important; font-size: 11px !important;">
                                {{ $pendingPesananCount }}
                            </span>
                        @endif
                    </a>
                </li>
                {{-- TODO: aktifkan saat modul Pembelian tersedia --}}
                <li>
                    <span class="sidebar-item-disabled" aria-disabled="true" title="Modul Pembelian sedang disiapkan">
                        <i data-feather="truck" aria-hidden="true" class="wabi-nav-icon"></i>
                        <span class="wabi-nav-label">Pembelian</span>
                        <span class="badge-segera">Segera</span>
                    </span>
                </li>
            </ul>

            <span class="system-menu__title">SISTEM</span>
            <ul class="sidebar-body-menu">
                <li>
                    <a class="{{ request()->routeIs('user.*') ? 'active' : '' }}" href="{{ route('user.index') }}">
                        <i data-feather="user-check" aria-hidden="true" class="wabi-nav-icon"></i>
                        <span class="wabi-nav-label">Kelola User</span>
                    </a>
                </li>
                {{-- TODO: aktifkan saat modul Laporan tersedia --}}
                <li>
                    <span class="sidebar-item-disabled" aria-disabled="true" title="Modul Laporan sedang disiapkan">
                        <i data-feather="bar-chart-2" aria-hidden="true" class="wabi-nav-icon"></i>
                        <span class="wabi-nav-label">Laporan</span>
                        <span class="badge-segera">Segera</span>
                    </span>
                </li>
                {{-- TODO: aktifkan saat modul Pengaturan tersedia --}}
                <li>
                    <span class="sidebar-item-disabled" aria-disabled="true" title="Modul Pengaturan sedang disiapkan">
                        <i data-feather="settings" aria-hidden="true" class="wabi-nav-icon"></i>
                        <span class="wabi-nav-label">Pengaturan</span>
                        <span class="badge-segera">Segera</span>
                    </span>
                </li>
            </ul>
        </div>
    </div>

    <div class="sidebar-footer">
        <a href="{{ route('profile.edit') }}" class="sidebar-user" title="Update Photo Profile">
            <span class="sidebar-user-img">
                @auth
                    <img src="{{ Auth::user()->profile_picture_url }}" alt="Foto profil {{ Auth::user()->name }}" width="40" height="40" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;">
                @else
                    <span class="wabi-avatar-initial" aria-hidden="true">BK</span>
                @endauth
            </span>
            <div class="sidebar-user-info">
                @auth
                    <span class="sidebar-user__title">{{ Auth::user()->name }}</span>
                    <span class="sidebar-user__subtitle">{{ Auth::user()->role === 'Admin' ? 'Manajer Operasional' : Auth::user()->role }}</span>
                @else
                    <span class="sidebar-user__title">Pengelola Toko</span>
                    <span class="sidebar-user__subtitle">Belum Masuk</span>
                @endauth
            </div>
        </a>
    </div>
</aside>
