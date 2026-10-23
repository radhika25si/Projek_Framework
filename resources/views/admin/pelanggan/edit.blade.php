<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Pelanggan | Berkah Kue Admin</title>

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
            <li>
              <a class="show-cat-btn" href="##">
                <span class="icon category" aria-hidden="true"></span>Produk
                <span class="category__btn transparent-btn" title="Open list">
                  <span class="sr-only">Open list</span>
                  <span class="icon arrow-down" aria-hidden="true"></span>
                </span>
              </a>
              <ul class="cat-sub-menu">
                <li><a href="{{ route('produk.index') }}">Daftar Kue</a></li>
                <li><a href="{{ route('kategori.index') }}">Kategori</a></li>
              </ul>
            </li>
            <li>
              <a href="##">
                <span class="icon folder" aria-hidden="true"></span>Pembelian
              </a>
            </li>
            <li>
              <a class="active" href="{{ route('pelanggan.index') }}">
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
              <input type="text" placeholder="Cari data ..." required>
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
        <div class="container" style="max-width: 900px; padding-top: 25px; padding-bottom: 40px;">

          {{-- Header Judul & Breadcrumb --}}
          <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
            <div>
              <h2 class="main-title" style="margin-bottom: 5px;">Edit Data Pelanggan</h2>
              <p style="color: #8C593B; font-size: 14px;">Perbarui data pelanggan #PLG-{{ str_pad($dataPelanggan->pelanggan_id, 4, '0', STR_PAD_LEFT) }}</p>
            </div>
            <div>
              <a href="{{ route('pelanggan.index') }}" class="secondary-default-btn" style="text-decoration: none; display: inline-flex; align-items: center; gap: 6px; padding: 10px 18px; border-radius: 8px; font-weight: 500;">
                <i data-feather="arrow-left" style="width: 16px; height: 16px;"></i> Kembali
              </a>
            </div>
          </div>

          {{-- ====== ALERT ERROR VALIDASI ====== --}}
          @if ($errors->any())
            <div style="
              background-color: #fff1f2;
              border-left: 4px solid #e11d48;
              border-radius: 8px;
              padding: 16px 20px;
              margin-bottom: 24px;
              box-shadow: 0 2px 8px rgba(225, 29, 72, 0.08);
            ">
              <div style="display: flex; align-items: center; gap: 8px; color: #be123c; font-weight: 600; margin-bottom: 6px;">
                <i data-feather="alert-circle" style="width: 18px; height: 18px;"></i>
                <span>Harap periksa kembali isian form Anda:</span>
              </div>
              <ul style="color: #be123c; font-size: 14px; margin: 0; padding-left: 28px; line-height: 1.6;">
                @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
            </div>
          @endif
          {{-- ====== AKHIR ALERT ====== --}}

          {{-- Card Form --}}
          <div style="
            background: #ffffff;
            border-radius: 14px;
            box-shadow: 0 4px 20px rgba(46, 26, 15, 0.06);
            border: 1px solid rgba(140, 89, 59, 0.12);
            padding: 35px 40px;
          ">

            <form action="{{ route('pelanggan.update', $dataPelanggan->pelanggan_id) }}" method="POST">
              @csrf
              @method('PUT')

              {{-- Nama Lengkap --}}
              <div style="margin-bottom: 22px;">
                <label for="nama" class="form-label" style="display: block; font-weight: 600; margin-bottom: 8px; color: #2E1A0F; font-size: 14px;">
                  Nama Lengkap <span style="color: #e11d48;">*</span>
                </label>
                <input
                  type="text"
                  id="nama"
                  name="nama"
                  class="form-input"
                  placeholder="Masukkan nama lengkap pelanggan"
                  value="{{ old('nama', $dataPelanggan->nama) }}"
                  autofocus
                  style="
                    width: 100%;
                    padding: 12px 16px;
                    border: 1.5px solid {{ $errors->has('nama') ? '#e11d48' : '#e5e7eb' }};
                    border-radius: 8px;
                    font-size: 14px;
                    background: #FAF8F5;
                    color: #2E1A0F;
                    box-sizing: border-box;
                    transition: all 0.2s ease;
                  "
                >
                @error('nama')
                  <span style="color: #e11d48; font-size: 13px; margin-top: 6px; display: block;">{{ $message }}</span>
                @enderror
              </div>

              {{-- Jenis Kelamin --}}
              <div style="margin-bottom: 22px;">
                <label for="jenis_kelamin" class="form-label" style="display: block; font-weight: 600; margin-bottom: 8px; color: #2E1A0F; font-size: 14px;">
                  Jenis Kelamin <span style="color: #e11d48;">*</span>
                </label>
                <select
                  id="jenis_kelamin"
                  name="jenis_kelamin"
                  class="form-input"
                  style="
                    width: 100%;
                    padding: 12px 16px;
                    border: 1.5px solid {{ $errors->has('jenis_kelamin') ? '#e11d48' : '#e5e7eb' }};
                    border-radius: 8px;
                    font-size: 14px;
                    background: #FAF8F5;
                    color: #2E1A0F;
                    box-sizing: border-box;
                    cursor: pointer;
                  "
                >
                  <option value="">-- Pilih Jenis Kelamin --</option>
                  <option value="Laki-laki" {{ old('jenis_kelamin', $dataPelanggan->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                  <option value="Perempuan" {{ old('jenis_kelamin', $dataPelanggan->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                </select>
                @error('jenis_kelamin')
                  <span style="color: #e11d48; font-size: 13px; margin-top: 6px; display: block;">{{ $message }}</span>
                @enderror
              </div>

              {{-- Email --}}
              <div style="margin-bottom: 22px;">
                <label for="email" class="form-label" style="display: block; font-weight: 600; margin-bottom: 8px; color: #2E1A0F; font-size: 14px;">
                  Alamat Email <span style="color: #e11d48;">*</span>
                </label>
                <input
                  type="email"
                  id="email"
                  name="email"
                  class="form-input"
                  placeholder="contoh@gmail.com"
                  value="{{ old('email', $dataPelanggan->email) }}"
                  style="
                    width: 100%;
                    padding: 12px 16px;
                    border: 1.5px solid {{ $errors->has('email') ? '#e11d48' : '#e5e7eb' }};
                    border-radius: 8px;
                    font-size: 14px;
                    background: #FAF8F5;
                    color: #2E1A0F;
                    box-sizing: border-box;
                  "
                >
                @error('email')
                  <span style="color: #e11d48; font-size: 13px; margin-top: 6px; display: block;">{{ $message }}</span>
                @enderror
              </div>

              {{-- Nomor Telepon --}}
              <div style="margin-bottom: 22px;">
                <label for="nomor_telepon" class="form-label" style="display: block; font-weight: 600; margin-bottom: 8px; color: #2E1A0F; font-size: 14px;">
                  Nomor Telepon / WhatsApp <span style="color: #e11d48;">*</span>
                </label>
                <input
                  type="text"
                  id="nomor_telepon"
                  name="nomor_telepon"
                  class="form-input"
                  placeholder="Contoh: 081234567890"
                  value="{{ old('nomor_telepon', $dataPelanggan->nomor_telepon) }}"
                  style="
                    width: 100%;
                    padding: 12px 16px;
                    border: 1.5px solid {{ $errors->has('nomor_telepon') ? '#e11d48' : '#e5e7eb' }};
                    border-radius: 8px;
                    font-size: 14px;
                    background: #FAF8F5;
                    color: #2E1A0F;
                    box-sizing: border-box;
                  "
                >
                @error('nomor_telepon')
                  <span style="color: #e11d48; font-size: 13px; margin-top: 6px; display: block;">{{ $message }}</span>
                @enderror
              </div>

              {{-- Alamat --}}
              <div style="margin-bottom: 30px;">
                <label for="alamat" class="form-label" style="display: block; font-weight: 600; margin-bottom: 8px; color: #2E1A0F; font-size: 14px;">
                  Alamat Lengkap
                </label>
                <textarea
                  id="alamat"
                  name="alamat"
                  rows="4"
                  class="form-input"
                  placeholder="Masukkan jalan, RT/RW, nomor rumah, kelurahan, kecamatan, kota..."
                  style="
                    width: 100%;
                    height: auto;
                    padding: 12px 16px;
                    border: 1.5px solid {{ $errors->has('alamat') ? '#e11d48' : '#e5e7eb' }};
                    border-radius: 8px;
                    font-size: 14px;
                    background: #FAF8F5;
                    color: #2E1A0F;
                    box-sizing: border-box;
                    resize: vertical;
                  "
                >{{ old('alamat', $dataPelanggan->alamat) }}</textarea>
                @error('alamat')
                  <span style="color: #e11d48; font-size: 13px; margin-top: 6px; display: block;">{{ $message }}</span>
                @enderror
              </div>

              {{-- Tombol Aksi --}}
              <div style="display: flex; gap: 14px; align-items: center; border-top: 1px solid rgba(140, 89, 59, 0.12); padding-top: 24px;">
                <button
                  type="submit"
                  class="primary-default-btn"
                  style="
                    display: inline-flex;
                    align-items: center;
                    gap: 8px;
                    padding: 12px 26px;
                    border-radius: 8px;
                    font-size: 14px;
                    font-weight: 600;
                    cursor: pointer;
                    border: none;
                  "
                >
                  <i data-feather="check" style="width: 16px; height: 16px;"></i> Simpan Perubahan
                </button>

                <a
                  href="{{ route('pelanggan.index') }}"
                  class="secondary-default-btn"
                  style="
                    display: inline-flex;
                    align-items: center;
                    gap: 6px;
                    padding: 12px 20px;
                    border-radius: 8px;
                    font-size: 14px;
                    text-decoration: none;
                    font-weight: 500;
                  "
                >
                  Batal
                </a>
              </div>

            </form>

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
