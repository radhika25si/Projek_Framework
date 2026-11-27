<aside class="sidebar">
    <div class="sidebar-start">
        <div class="sidebar-head">
            <a href="{{ route('beranda') }}" class="logo-wrapper" title="Home">
                <span class="sr-only">Home</span>
                <img src="{{ asset('assets/images/Mentahan logo .jpeg') }}" alt="Logo Berkah Kue"
                    style="width: 50px; height: 50px; object-fit: contain; border-radius: 50%; margin-right: 9px;">
                <div class="logo-text">
                    <span class="logo-title">Berkah Kue</span>
                    <span class="logo-subtitle">Portal Pengunjung</span>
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
                    <a class="{{ request()->is('/') || request()->is('beranda') ? 'active' : '' }}" href="{{ route('beranda') }}">
                        <span class="icon home" aria-hidden="true"></span>Home
                    </a>
                </li>
                @guest
                    <li>
                        <a class="{{ request()->is('auth*') ? 'active' : '' }}" href="{{ route('login') }}">
                            <span class="icon unlock" aria-hidden="true"></span>Login
                        </a>
                    </li>
                    <li>
                        <a class="{{ request()->is('register*') ? 'active' : '' }}" href="{{ route('register') }}">
                            <span class="icon user-3" aria-hidden="true"></span>Register
                        </a>
                    </li>
                    <li>
                        <a class="{{ request()->is('forgot-password*') ? 'active' : '' }}" href="{{ route('password.request') }}">
                            <span class="icon edit" aria-hidden="true"></span>Lupa Password
                        </a>
                    </li>
                @endguest
            </ul>

            @auth
                @if (Auth::user()->role === 'Admin')
                    <span class="system-menu__title">Area Admin</span>
                    <ul class="sidebar-body-menu">
                        <li>
                            <a href="{{ route('dashboard') }}" title="Masuk ke Area Admin">
                                <span class="icon setting" aria-hidden="true"></span>Dashboard Admin
                            </a>
                        </li>
                    </ul>
                @endif
            @endauth
        </div>
    </div>

    @auth
        <div class="sidebar-footer">
            <div class="sidebar-user">
                <span class="sidebar-user-img">
                    <picture>
                        <source srcset="{{ asset('assets-admin/img/avatar/avatar-illustrated-01.webp') }}" type="image/webp">
                        <img src="{{ asset('assets-admin/img/avatar/avatar-illustrated-01.png') }}" alt="{{ Auth::user()->name }}">
                    </picture>
                </span>
                <div class="sidebar-user-info">
                    <span class="sidebar-user__title">{{ Auth::user()->name }}</span>
                    <span class="sidebar-user__subtitle">{{ Auth::user()->role }}</span>
                </div>
            </div>
        </div>
    @endauth
</aside>
