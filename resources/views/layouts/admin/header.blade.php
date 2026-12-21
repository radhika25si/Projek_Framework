@php
    $searchAction = route('produk.index');
    $searchPlaceholder = 'Cari kue, kode, atau kategori...';

    if (request()->routeIs('pelanggan.*')) {
        $searchAction = route('pelanggan.index');
        $searchPlaceholder = 'Cari nama, email, atau telepon pelanggan...';
    } elseif (request()->routeIs('artikel.*')) {
        $searchAction = route('artikel.index');
        $searchPlaceholder = 'Cari judul, ringkasan, atau penulis artikel...';
    } elseif (request()->routeIs('user.*')) {
        $searchAction = route('user.index');
        $searchPlaceholder = 'Cari nama, email, atau role user...';
    } elseif (request()->routeIs('kategori.*')) {
        $searchAction = route('kategori.index');
        $searchPlaceholder = 'Cari kode atau nama kategori...';
    } elseif (request()->routeIs('admin.pesanan.*')) {
        $searchAction = route('admin.pesanan.index');
        $searchPlaceholder = 'Cari kode pesanan, penerima, atau no. WA...';
    }

    $notifList = $adminNotifications ?? [];
    $hasNotif = count($notifList) > 0;
@endphp

<nav class="main-nav--bg">
    <div class="container main-nav">
        <div class="main-nav-start">
            <form action="{{ $searchAction }}" method="GET" class="search-wrapper wabi-header-search" role="search" data-loading-form>
                <i data-feather="search" aria-hidden="true"></i>
                <input
                    type="search"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="{{ $searchPlaceholder }}"
                    aria-label="{{ $searchPlaceholder }}"
                >
                <button type="submit" class="sr-only">Cari</button>
            </form>
        </div>
        <div class="main-nav-end">
            <button class="sidebar-toggle transparent-btn" title="Menu" aria-label="Buka atau tutup navigasi samping" aria-expanded="true" type="button">
                <span class="sr-only">Toggle menu</span>
                <i data-feather="menu" aria-hidden="true" class="wabi-nav-icon"></i>
            </button>
            <span class="wabi-lang-tag" title="Bahasa Indonesia">ID</span>
            <button class="theme-switcher gray-circle-btn" type="button" title="Ganti Tema" aria-label="Ganti tema tampilan terang atau gelap" aria-pressed="false">
                <span class="sr-only">Ganti Tema</span>
                <i class="sun-icon" data-feather="sun" aria-hidden="true"></i>
                <i class="moon-icon" data-feather="moon" aria-hidden="true"></i>
            </button>
            <div class="notification-wrapper">
                <button class="gray-circle-btn dropdown-btn" title="Notifikasi" aria-label="Lihat notifikasi terbaru" aria-haspopup="true" aria-expanded="false" type="button">
                    <span class="sr-only">Notifikasi</span>
                    <i data-feather="bell" aria-hidden="true" style="width: 18px; height: 18px;"></i>
                    @if($hasNotif)
                        <span class="wabi-notif-dot" aria-hidden="true"></span>
                    @endif
                </button>
                <ul class="users-item-dropdown notification-dropdown dropdown">
                    @forelse($notifList as $notif)
                        <li>
                            <a href="{{ $notif['route'] }}">
                                <div class="notification-dropdown-icon {{ $notif['tone'] === 'warning' ? 'wabi-notif-warn' : 'wabi-notif-info' }}">
                                    <i data-feather="{{ $notif['icon'] }}" aria-hidden="true"></i>
                                </div>
                                <div class="notification-dropdown-text">
                                    <span class="notification-dropdown__title">{{ $notif['title'] }}</span>
                                    <span class="notification-dropdown__subtitle">{{ $notif['subtitle'] }}</span>
                                </div>
                            </a>
                        </li>
                    @empty
                        <li class="wabi-notif-empty">
                            <span class="notification-dropdown__title">Tidak ada notifikasi baru</span>
                            <span class="notification-dropdown__subtitle">Stok produk aman dan tidak ada draft tertunda.</span>
                        </li>
                    @endforelse
                </ul>
            </div>
            @auth
                <div style="display: flex; align-items: center; gap: 10px;">
                    <div style="text-align: right; line-height: 1.25;">
                        <div class="wabi-user-name">{{ Auth::user()->name }}</div>
                        <span class="badge-active" style="padding: 2px 8px !important; font-size: 11px !important;">
                            {{ Auth::user()->role }}
                        </span>
                    </div>
                    <div class="nav-user-wrapper">
                        <button class="nav-user-btn dropdown-btn" title="Profil {{ Auth::user()->name }}" aria-label="Menu profil pengguna" aria-haspopup="true" aria-expanded="false" type="button">
                            <span class="sr-only">Profil Pengguna</span>
                            <span class="nav-user-img">
                                <img src="{{ Auth::user()->profile_picture_url }}" alt="{{ Auth::user()->name }}" width="40" height="40" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;">
                            </span>
                        </button>
                        <ul class="users-item-dropdown nav-user-dropdown dropdown">
                            <li class="wabi-user-dropdown-head">
                                <div class="wabi-user-name">{{ Auth::user()->name }}</div>
                                <div class="wabi-user-meta">Role: {{ Auth::user()->role }}</div>
                                @if (session('last_login'))
                                    <div class="wabi-user-meta" style="font-size: 11px; margin-top: 2px;">Login: {{ session('last_login') }}</div>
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
                                    <button type="submit" class="danger wabi-logout-btn">
                                        <i data-feather="log-out" aria-hidden="true"></i>
                                        <span>Keluar</span>
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}" class="primary-default-btn" style="padding: 10px 16px; font-size: 13px;">
                    Masuk
                </a>
            @endauth
        </div>
    </div>
</nav>
