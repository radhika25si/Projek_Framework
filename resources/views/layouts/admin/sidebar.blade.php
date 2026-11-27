 <aside class="sidebar">
            <div class="sidebar-start">
                <div class="sidebar-head">
                    <a href="{{ route('dashboard') }}" class="logo-wrapper" title="Home">
                        <span class="sr-only">Home</span>
                        <img src="{{ asset('assets/images/Mentahan logo .jpeg') }}" alt="Logo"
                            style="width: 60px; height: 60px; object-fit: contain; margin-right: 9px;">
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
                            <a href="{{ route('dashboard') }}">
                                <span class="icon home" aria-hidden="true"></span>Dashboard
                            </a>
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
                                <li><a href="#">Pesanan Baru</a></li>
                                <li><a href="#">Riwayat Transaksi</a></li>
                            </ul>
                        <li>
                            <a class="show-cat-btn {{ request()->routeIs('produk.*') || request()->routeIs('kategori.*') ? 'active' : '' }}" href="##">
                                <span class="icon category" aria-hidden="true"></span>Produk
                                <span class="category__btn transparent-btn" title="Open list">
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
                            <a href="##">
                                <span class="icon folder" aria-hidden="true"></span>Pembelian
                            </a>
                        </li>
                        <li>
                            <a class="{{ request()->routeIs('pelanggan.*') ? 'active' : '' }}" href="{{ route('pelanggan.index') }}">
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
                                <li><a class="{{ request()->routeIs('artikel.*') ? 'active' : '' }}" href="{{ route('artikel.index') }}">Artikel</a></li>
                                <li><a class="{{ request()->routeIs('kategori-artikel.*') ? 'active' : '' }}" href="{{ route('kategori-artikel.index') }}">Kategori Artikel</a></li>
                            </ul>
                        </li>
                    </ul>

                    <span class="system-menu__title">sistem</span>
                    <ul class="sidebar-body-menu">
                        <li>
                            <a class="{{ request()->routeIs('user.*') ? 'active' : '' }}" href="{{ route('user.index') }}">
                                <span class="icon edit" aria-hidden="true"></span>Kelola User
                            </a>
                        </li>
                        <li>
                            <a href="##"><span class="icon paper" aria-hidden="true"></span>Laporan</a>
                        </li>
                        <li>
                            <a href="##"><span class="icon setting" aria-hidden="true"></span>Pengaturan</a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="sidebar-footer">
                <a href="##" class="sidebar-user">
                    <span class="sidebar-user-img">
                        <picture>
                            <source srcset="{{ asset('assets-admin/img/avatar/avatar-illustrated-01.webp') }}"
                                type="image/webp">
                            <img src="{{ asset('assets-admin/img/avatar/avatar-illustrated-01.png') }}"
                                alt="User name">
                        </picture>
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