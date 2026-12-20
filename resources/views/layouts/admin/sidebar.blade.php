<aside class="sidebar">
    <div class="sidebar-start">
        <div class="sidebar-head">
            <a href="{{ route('dashboard') }}" class="logo-wrapper" title="Dashboard Berkah Kue">
                <span class="sr-only">Berkah Kue Dashboard</span>
                <img src="{{ asset('assets/images/Mentahan logo .jpeg') }}" alt="Logo Berkah Kue" width="52" height="52"
                    style="width: 52px; height: 52px; object-fit: contain; border-radius: 50%; margin-right: 10px;">
                <div class="logo-text">
                    <span class="logo-title">Berkah Kue</span>
                    <span class="logo-subtitle">Dashboard</span>
                </div>
            </a>
            <button class="sidebar-toggle transparent-btn" title="Tutup/Buka Sidebar" aria-label="Tutup atau buka menu samping" type="button">
                <span class="sr-only">Toggle menu</span>
                <span class="icon menu-toggle" aria-hidden="true"></span>
            </button>
        </div>

        <div class="sidebar-body">
            <ul class="sidebar-body-menu">
                <li>
                    <a class="{{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                        <span class="icon home" aria-hidden="true"></span>Dashboard
                    </a>
                </li>
                <li>
                    <a href="#pesanan-segera" aria-disabled="true" title="Modul Pesanan sedang disiapkan">
                        <span class="icon document" aria-hidden="true"></span>Pesanan
                        <span class="badge-segera">Segera</span>
                    </a>
                </li>
                <li>
                    <a class="show-cat-btn {{ request()->routeIs('produk.*') || request()->routeIs('kategori.*') ? 'active' : '' }}" href="#">
                        <span class="icon category" aria-hidden="true"></span>Produk
                        <span class="category__btn transparent-btn" title="Buka sub-menu produk" aria-label="Buka sub-menu produk">
                            <span class="sr-only">Open list</span>
                            <span class="icon arrow-down" aria-hidden="true"></span>
                        </span>
                    </a>
                    <ul class="cat-sub-menu {{ request()->routeIs('produk.*') || request()->routeIs('kategori.*') ? 'visible' : '' }}">
                        <li><a class="{{ request()->routeIs('produk.*') ? 'active' : '' }}" href="{{ route('produk.index') }}">Daftar Kue</a></li>
                        <li><a class="{{ request()->routeIs('kategori.*') ? 'active' : '' }}" href="{{ route('kategori.index') }}">Kategori</a></li>
                    </ul>
                </li>
                <li>
                    <a href="#pembelian-segera" aria-disabled="true" title="Modul Pembelian sedang disiapkan">
                        <span class="icon folder" aria-hidden="true"></span>Pembelian
                        <span class="badge-segera">Segera</span>
                    </a>
                </li>
                <li>
                    <a class="{{ request()->routeIs('pelanggan.*') ? 'active' : '' }}" href="{{ route('pelanggan.index') }}">
                        <span class="icon user-3" aria-hidden="true"></span>Pelanggan
                    </a>
                </li>
                <li>
                    <a class="show-cat-btn {{ request()->routeIs('artikel.*') || request()->routeIs('kategori-artikel.*') ? 'active' : '' }}" href="#">
                        <span class="icon message" aria-hidden="true"></span>Artikel &amp; Blog
                        <span class="category__btn transparent-btn" title="Buka sub-menu artikel" aria-label="Buka sub-menu artikel">
                            <span class="sr-only">Open list</span>
                            <span class="icon arrow-down" aria-hidden="true"></span>
                        </span>
                    </a>
                    <ul class="cat-sub-menu {{ request()->routeIs('artikel.*') || request()->routeIs('kategori-artikel.*') ? 'visible' : '' }}">
                        <li><a class="{{ request()->routeIs('artikel.*') ? 'active' : '' }}" href="{{ route('artikel.index') }}">Artikel</a></li>
                        <li><a class="{{ request()->routeIs('kategori-artikel.*') ? 'active' : '' }}" href="{{ route('kategori-artikel.index') }}">Kategori Artikel</a></li>
                    </ul>
                </li>
            </ul>

            <span class="system-menu__title">SISTEM</span>
            <ul class="sidebar-body-menu">
                <li>
                    <a class="{{ request()->routeIs('user.*') ? 'active' : '' }}" href="{{ route('user.index') }}">
                        <span class="icon edit" aria-hidden="true"></span>Kelola User
                    </a>
                </li>
                <li>
                    <a href="#laporan-segera" aria-disabled="true" title="Modul Laporan sedang disiapkan">
                        <span class="icon paper" aria-hidden="true"></span>Laporan
                        <span class="badge-segera">Segera</span>
                    </a>
                </li>
                <li>
                    <a href="#pengaturan-segera" aria-disabled="true" title="Modul Pengaturan sedang disiapkan">
                        <span class="icon setting" aria-hidden="true"></span>Pengaturan
                        <span class="badge-segera">Segera</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <div class="sidebar-footer">
        <a href="{{ route('profile.edit') }}" class="sidebar-user" title="Update Photo Profile">
            <span class="sidebar-user-img">
                @auth
                    <img src="{{ Auth::user()->profile_picture_url }}" alt="Foto profil {{ Auth::user()->name }}" style="width: 44px; height: 44px; border-radius: 50%; object-fit: cover;">
                @else
                    <img src="{{ asset('assets-admin/img/avatar/avatar-illustrated-01.png') }}" alt="Foto profil pengelola">
                @endauth
            </span>
            <div class="sidebar-user-info">
                @auth
                    <span class="sidebar-user__title">{{ Auth::user()->name }}</span>
                    <span class="sidebar-user__subtitle">{{ Auth::user()->role === 'Admin' ? 'Manajer Operasional' : Auth::user()->role }}</span>
                @else
                    <span class="sidebar-user__title">Nafisa Sh.</span>
                    <span class="sidebar-user__subtitle">Manajer Operasional</span>
                @endauth
            </div>
        </a>
    </div>
</aside>
