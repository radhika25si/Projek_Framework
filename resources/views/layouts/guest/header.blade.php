<nav class="main-nav--bg">
    <div class="container main-nav">
        <div class="main-nav-start">
            <div class="search-wrapper">
                <i data-feather="search" aria-hidden="true"></i>
                <input type="text" placeholder="Cari info kue & menu..." aria-label="Cari info kue" required>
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
            <div class="d-flex align-items-center gap-2">
                @auth
                    <a href="{{ route('profile.edit') }}" class="d-flex align-items-center gap-2 text-decoration-none" title="Update Photo Profile">
                        <img src="{{ Auth::user()->profile_picture_url }}" alt="{{ Auth::user()->name }}" style="width: 32px; height: 32px; border-radius: 50%; object-fit: cover; border: 1.5px solid #92400E;">
                        <span style="font-size: 13px; font-weight: 600; color: #2E1A0F;">
                            {{ Auth::user()->name }}
                        </span>
                    </a>
                    <span style="display: inline-block; padding: 3px 10px; border-radius: 999px; font-size: 11px; font-weight: 600; background: #FEF3C7; color: #92400E; border: 1px solid #FDE68A;">
                        {{ Auth::user()->role }}
                    </span>
                    @if (Auth::user()->role === 'Admin')
                        <a href="{{ route('dashboard') }}" style="background-color: #92400E; color: #fff; padding: 7px 14px; border-radius: 20px; text-decoration: none; font-weight: 600; font-size: 13px;">
                            Dashboard
                        </a>
                    @endif
                    <form method="POST" action="{{ route('auth.logout') }}" style="margin: 0; display: inline;">
                        @csrf
                        <button type="submit" style="border: 1px solid #DC2626; background: transparent; color: #DC2626; padding: 6px 14px; border-radius: 20px; font-weight: 600; font-size: 13px; cursor: pointer;">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-sm btn-primary" style="background-color: #92400E; color: #fff; padding: 7px 18px; border-radius: 20px; text-decoration: none; font-weight: 600; font-size: 13px;">
                        Login
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-sm" style="border: 1px solid #92400E; color: #92400E; padding: 6px 16px; border-radius: 20px; text-decoration: none; font-weight: 600; font-size: 13px;">
                        Register
                    </a>
                @endauth
            </div>
        </div>
    </div>
</nav>
