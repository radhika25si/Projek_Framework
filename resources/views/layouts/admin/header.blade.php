<nav class="main-nav--bg">
    <div class="container main-nav">
        <div class="main-nav-start">
            <div class="search-wrapper">
                <i data-feather="search" aria-hidden="true"></i>
                <input type="text" placeholder="Cari pesanan, kue, atau pelanggan..." aria-label="Cari pesanan, kue, atau pelanggan">
            </div>
        </div>
        <div class="main-nav-end">
            <button class="sidebar-toggle transparent-btn" title="Menu" aria-label="Buka atau tutup navigasi samping" type="button">
                <span class="sr-only">Toggle menu</span>
                <span class="icon menu-toggle--gray" aria-hidden="true"></span>
            </button>
            <span style="font-size: 13px; font-weight: 600; color: #63584F; padding: 0 6px;" title="Bahasa Indonesia">ID</span>
            <button class="theme-switcher gray-circle-btn" type="button" title="Ganti Tema" aria-label="Ganti tema tampilan">
                <span class="sr-only">Ganti Tema</span>
                <i class="sun-icon" data-feather="sun" aria-hidden="true"></i>
                <i class="moon-icon" data-feather="moon" aria-hidden="true"></i>
            </button>
            <div class="notification-wrapper">
                <button class="gray-circle-btn dropdown-btn" title="Notifikasi" aria-label="Lihat notifikasi terbaru" type="button">
                    <span class="sr-only">Notifikasi</span>
                    <span class="icon notification active" aria-hidden="true"></span>
                </button>
                <ul class="users-item-dropdown notification-dropdown dropdown">
                    <li>
                        <a href="{{ route('artikel.index') }}">
                            <div class="notification-dropdown-icon info" style="background: #EAF2ED; color: #385B47;">
                                <i data-feather="check" aria-hidden="true"></i>
                            </div>
                            <div class="notification-dropdown-text">
                                <span class="notification-dropdown__title">Desain v2 Aktif</span>
                                <span class="notification-dropdown__subtitle">Sistem panel menggunakan palet Japanese Artisan Bakery.</span>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('produk.index') }}">
                            <div class="notification-dropdown-icon info" style="background: #FBF3E8; color: #9A5612;">
                                <i data-feather="package" aria-hidden="true"></i>
                            </div>
                            <div class="notification-dropdown-text">
                                <span class="notification-dropdown__title">Cek Stok Kue Harian</span>
                                <span class="notification-dropdown__subtitle">Pastikan stok Brownies &amp; Bolu Gulung siap kirim.</span>
                            </div>
                        </a>
                    </li>
                </ul>
            </div>
            @auth
                <div style="display: flex; align-items: center; gap: 10px;">
                    <div style="text-align: right; line-height: 1.25;">
                        <div style="font-weight: 600; font-size: 13px; color: #482A1B;">{{ Auth::user()->name }}</div>
                        <span style="display: inline-block; padding: 2px 8px; border-radius: 999px; font-size: 11px; font-weight: 600; background: #EAF2ED; color: #385B47; border: 1px solid #C6DFCE;">
                            {{ Auth::user()->role }}
                        </span>
                    </div>
                    <div class="nav-user-wrapper">
                        <button class="nav-user-btn dropdown-btn" title="Profil {{ Auth::user()->name }}" aria-label="Menu profil pengguna" type="button">
                            <span class="sr-only">Profil Pengguna</span>
                            <span class="nav-user-img">
                                <img src="{{ Auth::user()->profile_picture_url }}" alt="{{ Auth::user()->name }}" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;">
                            </span>
                        </button>
                        <ul class="users-item-dropdown nav-user-dropdown dropdown">
                            <li style="padding: 8px 14px; border-bottom: 1px solid #E6E0D9;">
                                <div style="font-weight: 600; font-size: 13px; color: #482A1B;">{{ Auth::user()->name }}</div>
                                <div style="font-size: 12px; color: #63584F;">Role: {{ Auth::user()->role }}</div>
                                @if (session('last_login'))
                                    <div style="font-size: 11px; color: #63584F; margin-top: 2px;">Login: {{ session('last_login') }}</div>
                                @endif
                            </li>
                            <li>
                                <a href="{{ route('profile.edit') }}">
                                    <i data-feather="user" aria-hidden="true"></i>
                                    <span>Update Photo Profile</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('beranda') }}">
                                    <i data-feather="globe" aria-hidden="true"></i>
                                    <span>Lihat Beranda</span>
                                </a>
                            </li>
                            <li>
                                <form method="POST" action="{{ route('auth.logout') }}" style="margin: 0;">
                                    @csrf
                                    <button type="submit" class="danger" style="width: 100%; text-align: left; background: transparent; border: none; padding: 8px 14px; display: flex; align-items: center; gap: 10px; cursor: pointer; font-size: 13px; color: #DC2626; font-weight: 600;">
                                        <i data-feather="log-out" aria-hidden="true"></i>
                                        <span>Keluar</span>
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}" class="primary-default-btn" style="padding: 8px 16px; font-size: 13px;">
                    Masuk
                </a>
            @endauth
        </div>
    </div>
</nav>
