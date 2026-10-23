<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Kue / Produk | Berkah Kue Admin</title>

  <!-- Favicon -->
  <link rel="shortcut icon" href="{{ asset('assets-admin/img/svg/logo.svg') }}" type="image/x-icon">
  <!-- Custom styles dari assets-admin -->
  <link rel="stylesheet" href="{{ asset('assets-admin/css/style.min.css') }}">
  <!-- Tiramisu Theme Override -->
  <link rel="stylesheet" href="{{ asset('assets-admin/css/tiramisu-theme.css') }}?v={{ time() }}">
</head>

<body>
  <div class="layer"></div>
  <a class="skip-link sr-only" href="#skip-target">Skip to content</a>

  <div class="page-flex">

    {{-- ===================== SIDEBAR ===================== --}}
    <aside class="sidebar">
      <div class="sidebar-start">
        <div class="sidebar-head">
          <a href="{{ route('dashboard') }}" class="logo-wrapper" title="Home">
            <span class="sr-only">Home</span>
            <img src="{{ asset('assets/images/Mentahan logo .jpeg') }}" alt="Logo" style="width: 60px; height: 60px; object-fit: contain; margin-right: 9px;">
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
            </li>
            <li class="open">
              <a class="show-cat-btn active" href="##">
                <span class="icon category" aria-hidden="true"></span>Produk
                <span class="category__btn transparent-btn" title="Open list">
                  <span class="sr-only">Open list</span>
                  <span class="icon arrow-down" aria-hidden="true"></span>
                </span>
              </a>
              <ul class="cat-sub-menu visible">
                <li><a class="active" href="{{ route('produk.index') }}">Daftar Kue</a></li>
                <li><a href="{{ route('kategori.index') }}">Kategori</a></li>
              </ul>
            </li>
            <li>
              <a href="##">
                <span class="icon folder" aria-hidden="true"></span>Pembelian
              </a>
            </li>
            <li>
              <a href="{{ route('pelanggan.index') }}">
                <span class="icon user-3" aria-hidden="true"></span>Pelanggan
              </a>
            </li>
          </ul>

          <span class="system-menu__title">sistem</span>
          <ul class="sidebar-body-menu">
            <li>
              <a href="##"><span class="icon paper" aria-hidden="true"></span>Laporan</a>
            </li>
            <li>
              <a href="##"><span class="icon setting" aria-hidden="true"></span>Pengaturan</a>
            </li>
            <li>
              <a href="##"><span class="icon edit" aria-hidden="true"></span>Admin</a>
            </li>
          </ul>
        </div>
      </div>

      <div class="sidebar-footer">
        <a href="##" class="sidebar-user">
          <span class="sidebar-user-img">
            <picture>
              <source srcset="{{ asset('assets-admin/img/avatar/avatar-illustrated-01.webp') }}" type="image/webp">
              <img src="{{ asset('assets-admin/img/avatar/avatar-illustrated-01.png') }}" alt="User name">
            </picture>
          </span>
          <div class="sidebar-user-info">
            <span class="sidebar-user__title">Admin</span>
            <span class="sidebar-user__subtitle">Berkah Kue</span>
          </div>
        </a>
      </div>
    </aside>

    {{-- ===================== KONTEN UTAMA ===================== --}}
    <div class="main-wrapper">

      {{-- Navbar Atas --}}
      <nav class="main-nav--bg">
        <div class="container main-nav">
          <div class="main-nav-start">
            <div class="search-wrapper">
              <i data-feather="search" aria-hidden="true"></i>
              <input type="text" placeholder="Cari kue atau produk..." required>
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
              <button href="##" class="nav-user-btn dropdown-btn" title="Profil Admin" type="button">
                <span class="sr-only">Profil Admin</span>
                <span class="nav-user-img">
                  <picture>
                    <source srcset="{{ asset('assets-admin/img/avatar/avatar-illustrated-02.webp') }}" type="image/webp">
                    <img src="{{ asset('assets-admin/img/avatar/avatar-illustrated-02.png') }}" alt="Admin">
                  </picture>
                </span>
              </button>
            </div>
          </div>
        </div>
      </nav>

      {{-- Konten Halaman --}}
      <main class="main" id="skip-target">
        <div class="container" style="padding-top: 25px; padding-bottom: 40px;">

          {{-- Header Judul & Tombol Tambah --}}
          <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; flex-wrap: wrap; gap: 15px;">
            <div>
              <h2 class="main-title" style="margin-bottom: 5px;">Daftar Kue / Produk</h2>
              <p style="color: #8C593B; font-size: 14px;">Kelola stok, harga, dan informasi produk kue Berkah Kue</p>
            </div>
            <div>
              <a href="{{ route('produk.create') }}" class="primary-default-btn" style="text-decoration: none; display: inline-flex; align-items: center; gap: 8px; padding: 12px 22px; border-radius: 8px; font-weight: 600; font-size: 14px;">
                <i data-feather="plus" style="width: 18px; height: 18px;"></i> Tambah Produk
              </a>
            </div>
          </div>

          {{-- ====== FLASH MESSAGE SUKSES ====== --}}
          @if (session('success'))
            <div style="
              background-color: #ecfdf5;
              border-left: 4px solid #10b981;
              border-radius: 8px;
              padding: 16px 20px;
              margin-bottom: 24px;
              box-shadow: 0 2px 8px rgba(16, 185, 129, 0.1);
              display: flex;
              align-items: center;
              gap: 12px;
              color: #065f46;
            ">
              <i data-feather="check-circle" style="width: 22px; height: 22px; color: #10b981;"></i>
              <span style="font-weight: 600; font-size: 14px;">{{ session('success') }}</span>
            </div>
          @endif
          {{-- ====== AKHIR FLASH MESSAGE ====== --}}

          {{-- Card Tabel Produk --}}
          <div style="
            background: #ffffff;
            border-radius: 14px;
            box-shadow: 0 4px 20px rgba(46, 26, 15, 0.06);
            border: 1px solid rgba(140, 89, 59, 0.12);
            padding: 25px;
          ">
            <div class="users-table table-wrapper">
              <table class="posts-table" style="width: 100%;">
                <thead>
                  <tr class="users-table-info">
                    <th style="width: 50px; text-align: center;">No</th>
                    <th style="width: 120px;">Kode</th>
                    <th>Nama Kue</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th style="text-align: center;">Stok</th>
                    <th>Satuan</th>
                    <th style="text-align: center; width: 140px;">Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse ($dataProduk as $item)
                    <tr>
                      <td style="text-align: center; font-weight: 500; color: #8C593B;">
                        {{ $loop->iteration }}
                      </td>
                      <td>
                        <span style="
                          display: inline-block;
                          background: #FAF8F5;
                          border: 1px solid rgba(140, 89, 59, 0.2);
                          padding: 4px 8px;
                          border-radius: 6px;
                          font-weight: 600;
                          font-size: 13px;
                          color: #8C593B;
                        ">
                          {{ $item->kode_produk }}
                        </span>
                      </td>
                      <td>
                        <div style="display: flex; align-items: center; gap: 10px;">
                          <div style="
                            width: 36px;
                            height: 36px;
                            border-radius: 8px;
                            background: rgba(232, 117, 26, 0.12);
                            color: #E8751A;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            font-weight: 700;
                            font-size: 14px;
                          ">
                            <i data-feather="box" style="width: 18px; height: 18px;"></i>
                          </div>
                          <div>
                            <strong style="color: #2E1A0F; font-size: 14px;">{{ $item->nama_produk }}</strong>
                            <div style="font-size: 12px; color: #9ca3af;">ID: #PRD-{{ str_pad($item->produk_id, 4, '0', STR_PAD_LEFT) }}</div>
                          </div>
                        </div>
                      </td>
                      <td>
                        <span style="
                          display: inline-block;
                          background: rgba(140, 89, 59, 0.08);
                          color: #8C593B;
                          padding: 3px 10px;
                          border-radius: 12px;
                          font-size: 12px;
                          font-weight: 500;
                        ">
                          {{ $item->kategori }}
                        </span>
                      </td>
                      <td style="font-weight: 600; color: #2E1A0F; font-size: 14px;">
                        Rp {{ number_format($item->harga, 0, ',', '.') }}
                      </td>
                      <td style="text-align: center;">
                        @if ($item->stok > 10)
                          <span class="badge-active" style="display: inline-flex; align-items: center; justify-content: center; border-radius: 20px; padding: 4px 12px; font-weight: 600;">
                            {{ $item->stok }}
                          </span>
                        @elseif ($item->stok > 0)
                          <span style="
                            display: inline-flex;
                            align-items: center;
                            justify-content: center;
                            border-radius: 20px;
                            padding: 4px 12px;
                            font-size: 12px;
                            font-weight: 600;
                            color: #d97706;
                            background-color: #fef3c7;
                          ">
                            {{ $item->stok }} (Menipis)
                          </span>
                        @else
                          <span style="
                            display: inline-flex;
                            align-items: center;
                            justify-content: center;
                            border-radius: 20px;
                            padding: 4px 12px;
                            font-size: 12px;
                            font-weight: 600;
                            color: #dc2626;
                            background-color: #fee2e2;
                          ">
                            Habis
                          </span>
                        @endif
                      </td>
                      <td style="color: #6b7280; font-size: 13px;">
                        {{ $item->satuan }}
                      </td>
                      <td style="text-align: center;">
                        <div style="display: inline-flex; gap: 8px;">
                          <a href="{{ route('produk.edit', $item->produk_id) }}" title="Edit Produk" style="
                            width: 32px;
                            height: 32px;
                            border-radius: 6px;
                            background: rgba(232, 117, 26, 0.1);
                            color: #E8751A;
                            display: inline-flex;
                            align-items: center;
                            justify-content: center;
                            text-decoration: none;
                          ">
                            <i data-feather="edit-2" style="width: 15px; height: 15px;"></i>
                          </a>
                          <form action="{{ route('produk.destroy', $item->produk_id) }}" method="POST" style="display: inline-block; margin: 0;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" title="Hapus Produk" style="
                              width: 32px;
                              height: 32px;
                              border-radius: 6px;
                              background: rgba(242, 100, 100, 0.1);
                              color: #f26464;
                              border: none;
                              display: inline-flex;
                              align-items: center;
                              justify-content: center;
                              cursor: pointer;
                              padding: 0;
                            ">
                              <i data-feather="trash-2" style="width: 15px; height: 15px;"></i>
                            </button>
                          </form>
                        </div>
                      </td>
                    </tr>
                  @empty
                    <tr>
                      <td colspan="8" style="text-align: center; padding: 40px 20px; color: #8C593B;">
                        <i data-feather="box" style="width: 44px; height: 44px; stroke-width: 1.5; margin-bottom: 12px; opacity: 0.6;"></i>
                        <p style="font-weight: 600; font-size: 15px; margin-bottom: 6px; color: #2E1A0F;">Belum ada data produk kue</p>
                        <p style="font-size: 13px; color: #6b7280; margin-bottom: 16px;">Silakan klik tombol di bawah untuk menambahkan data produk baru.</p>
                        <a href="{{ route('produk.create') }}" class="primary-default-btn" style="text-decoration: none; display: inline-flex; align-items: center; gap: 6px; padding: 8px 18px; border-radius: 6px; font-size: 13px;">
                          <i data-feather="plus" style="width: 14px; height: 14px;"></i> Tambah Produk
                        </a>
                      </td>
                    </tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </div>

        </div>
      </main>

      {{-- Footer --}}
      <footer class="footer">
        <div class="container footer--flex">
          <div class="footer-start">
            <p>2026 © Berkah Kue - Sistem Manajemen Toko Roti & Kue Online</p>
          </div>
          <ul class="footer-end">
            <li><a href="##">Bantuan</a></li>
            <li><a href="##">Panduan Admin</a></li>
          </ul>
        </div>
      </footer>

    </div>
  </div>

  {{-- Feather Icons dari assets-admin --}}
  <script src="{{ asset('assets-admin/plugins/feather.min.js') }}"></script>
  {{-- Custom Scripts dari assets-admin --}}
  <script src="{{ asset('assets-admin/js/script.js') }}"></script>
  <script>
    if (typeof feather !== 'undefined') {
      feather.replace();
    }
  </script>
</body>

</html>
