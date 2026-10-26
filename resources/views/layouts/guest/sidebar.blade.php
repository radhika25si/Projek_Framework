<aside class="sidebar">
    <div class="sidebar-start">
        <div class="sidebar-head">
            <a href="{{ url('/') }}" class="logo-wrapper" title="Home">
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
                    <a class="{{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">
                        <span class="icon home" aria-hidden="true"></span>Home
                    </a>
                </li>
                <li>
                    <a class="{{ request()->is('auth*') ? 'active' : '' }}" href="{{ url('/auth') }}">
                        <span class="icon unlock" aria-hidden="true"></span>Login (/auth)
                    </a>
                </li>
                <li>
                    <a class="{{ request()->is('register*') ? 'active' : '' }}" href="{{ url('/register') }}">
                        <span class="icon user-3" aria-hidden="true"></span>Register (/register)
                    </a>
                </li>
            </ul>

            <span class="system-menu__title">Informasi</span>
            <ul class="sidebar-body-menu">
                <li>
                    <a href="{{ route('dashboard') }}" title="Masuk ke Area Admin">
                        <span class="icon setting" aria-hidden="true"></span>Area Admin
                    </a>
                </li>
            </ul>
        </div>
    </div>
</aside>

