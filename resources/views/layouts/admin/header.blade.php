<nav class="main-nav--bg">
                <div class="container main-nav">
                    <div class="main-nav-start">
                        <div class="search-wrapper">
                            <i data-feather="search" aria-hidden="true"></i>
                            <input type="text" placeholder="Cari pelanggan..." required>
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
                        <div class="nav-user-wrapper">
                            <button href="##" class="nav-user-btn dropdown-btn" title="Profil Admin"
                                type="button">
                                <span class="sr-only">Profil Admin</span>
                                <span class="nav-user-img">
                                    <picture>
                                        <source
                                            srcset="{{ asset('assets-admin/img/avatar/avatar-illustrated-02.webp') }}"
                                            type="image/webp">
                                        <img src="{{ asset('assets-admin/img/avatar/avatar-illustrated-02.png') }}"
                                            alt="Admin">
                                    </picture>
                                </span>
                            </button>
                        </div>
                    </div>
                </div>
            </nav>