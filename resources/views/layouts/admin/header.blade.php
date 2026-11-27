<nav class="main-nav--bg">
    <div class="container main-nav">
        <div class="main-nav-start">
            <div class="search-wrapper">
                <i data-feather="search" aria-hidden="true"></i>
                <input type="text" placeholder="Cari pelanggan..." aria-label="Cari pelanggan" required>
            </div>
        </div>
        <div class="main-nav-end">
            <button class="sidebar-toggle transparent-btn" title="Menu" type="button">
                <span class="sr-only">Toggle menu</span>
                <span class="icon menu-toggle--gray" aria-hidden="true"></span>
            </button>
            <button class="theme-switcher gray-circle-btn" type="button" title="Ganti Tema">
                <span class="sr-only">Ganti Tema</span>
                <i class="sun-icon" data-feather="sun" aria-hidden="true"></i>
                <i class="moon-icon" data-feather="moon" aria-hidden="true"></i>
            </button>
            @auth
                <div style="display: flex; align-items: center; gap: 10px;">
                    <div style="text-align: right; line-height: 1.25;">
                        <div style="font-weight: 600; font-size: 13px; color: #2E1A0F;">{{ Auth::user()->name }}</div>
                        <span style="display: inline-block; padding: 2px 8px; border-radius: 999px; font-size: 11px; font-weight: 600; background: #FEF3C7; color: #92400E; border: 1px solid #FDE68A;">
                            {{ Auth::user()->role }}
                        </span>
                    </div>
                    <div class="nav-user-wrapper">
                        <button class="nav-user-btn dropdown-btn" title="Profil {{ Auth::user()->name }}" aria-label="Menu profil pengguna" type="button">
                            <span class="sr-only">Profil Pengguna</span>
                            <span class="nav-user-img">
                                <picture>
                                    <source srcset="{{ asset('assets-admin/img/avatar/avatar-illustrated-02.webp') }}" type="image/webp">
                                    <img src="{{ asset('assets-admin/img/avatar/avatar-illustrated-02.png') }}" alt="{{ Auth::user()->name }}">
                                </picture>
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
