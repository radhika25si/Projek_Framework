<nav class="main-nav--bg">
    <div class="container main-nav">
        <div class="main-nav-start">
            <div class="search-wrapper">
                <i data-feather="search" aria-hidden="true"></i>
                <input type="text" placeholder="Cari info kue & menu..." required>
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
                <a href="{{ url('/auth') }}" class="btn btn-sm btn-primary" style="background-color: #E8751A; color: #fff; padding: 7px 18px; border-radius: 20px; text-decoration: none; font-weight: 600; font-size: 13px;">
                    <i class="fa fa-sign-in-alt me-1"></i> Login
                </a>
                <a href="{{ url('/register') }}" class="btn btn-sm" style="border: 1px solid #E8751A; color: #E8751A; padding: 6px 16px; border-radius: 20px; text-decoration: none; font-weight: 600; font-size: 13px;">
                    Register
                </a>
            </div>
        </div>
    </div>
</nav>

