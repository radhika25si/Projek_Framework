<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Produk Kue | Berkah Kue Admin</title>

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

          {{-- Header Judul & Tombol Kembali --}}
          <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
            <div>
              <h2 class="main-title" style="margin-bottom: 5px;">Edit Data Produk Kue</h2>
              <p style="color: #8C593B; font-size: 14px;">Perbarui data produk kue: <strong>{{ $dataProduk->nama_produk }}</strong></p>
            </div>
            <div>
              <a href="{{ route('produk.index') }}" class="secondary-default-btn" style="text-decoration: none; display: inline-flex; align-items: center; gap: 6px; padding: 10px 18px; border-radius: 8px; font-weight: 500;">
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

            <form action="{{ route('produk.update', $dataProduk->produk_id) }}" method="POST">
              @csrf
              @method('PUT')

              {{-- Grid 2 Kolom: Kode Produk & Nama Produk --}}
              <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 20px; margin-bottom: 22px;">
                <div>
                  <label for="kode_produk" class="form-label" style="display: block; font-weight: 600; margin-bottom: 8px; color: #2E1A0F; font-size: 14px;">
                    Kode Produk <span style="color: #e11d48;">*</span>
                  </label>
                  <input
                    type="text"
                    id="kode_produk"
                    name="kode_produk"
                    class="form-input"
                    placeholder="Contoh: PRD-001"
                    value="{{ old('kode_produk', $dataProduk->kode_produk) }}"
                    autofocus
                    style="
                      width: 100%;
                      padding: 12px 16px;
                      border: 1.5px solid {{ $errors->has('kode_produk') ? '#e11d48' : '#e5e7eb' }};
                      border-radius: 8px;
                      font-size: 14px;
                      background: #FAF8F5;
                      color: #2E1A0F;
                      box-sizing: border-box;
                    "
                  >
                  @error('kode_produk')
                    <span style="color: #e11d48; font-size: 13px; margin-top: 6px; display: block;">{{ $message }}</span>
                  @enderror
                </div>

                <div>
                  <label for="nama_produk" class="form-label" style="display: block; font-weight: 600; margin-bottom: 8px; color: #2E1A0F; font-size: 14px;">
                    Nama Produk Kue <span style="color: #e11d48;">*</span>
                  </label>
                  <input
                    type="text"
                    id="nama_produk"
                    name="nama_produk"
                    class="form-input"
                    placeholder="Contoh: Lapis Legit Spesial, Bolu Gulung Cokelat"
                    value="{{ old('nama_produk', $dataProduk->nama_produk) }}"
                    style="
                      width: 100%;
                      padding: 12px 16px;
                      border: 1.5px solid {{ $errors->has('nama_produk') ? '#e11d48' : '#e5e7eb' }};
                      border-radius: 8px;
                      font-size: 14px;
                      background: #FAF8F5;
                      color: #2E1A0F;
                      box-sizing: border-box;
                    "
                  >
                  @error('nama_produk')
                    <span style="color: #e11d48; font-size: 13px; margin-top: 6px; display: block;">{{ $message }}</span>
                  @enderror
                </div>
              </div>

              {{-- Kategori Produk --}}
              <div style="margin-bottom: 22px;">
                <label for="kategori" class="form-label" style="display: block; font-weight: 600; margin-bottom: 8px; color: #2E1A0F; font-size: 14px;">
                  Kategori <span style="color: #e11d48;">*</span>
                </label>
                <select
                  id="kategori"
                  name="kategori"
                  class="form-input"
                  style="
                    width: 100%;
                    padding: 12px 16px;
                    border: 1.5px solid {{ $errors->has('kategori') ? '#e11d48' : '#e5e7eb' }};
                    border-radius: 8px;
                    font-size: 14px;
                    background: #FAF8F5;
                    color: #2E1A0F;
                    box-sizing: border-box;
                    cursor: pointer;
                  "
                >
                  <option value="">-- Pilih Kategori --</option>
                  @php
                    $selectedKat = old('kategori', $dataProduk->kategori);
                  @endphp
                  <option value="Kue Basah" {{ $selectedKat == 'Kue Basah' ? 'selected' : '' }}>Kue Basah</option>
                  <option value="Kue Kering" {{ $selectedKat == 'Kue Kering' ? 'selected' : '' }}>Kue Kering</option>
                  <option value="Bolu & Roll Cake" {{ $selectedKat == 'Bolu & Roll Cake' ? 'selected' : '' }}>Bolu & Roll Cake</option>
                  <option value="Roti & Donat" {{ $selectedKat == 'Roti & Donat' ? 'selected' : '' }}>Roti & Donat</option>
                  <option value="Pastry & Pie" {{ $selectedKat == 'Pastry & Pie' ? 'selected' : '' }}>Pastry & Pie</option>
                  <option value="Cake & Tart" {{ $selectedKat == 'Cake & Tart' ? 'selected' : '' }}>Cake & Tart</option>
                </select>
                @error('kategori')
                  <span style="color: #e11d48; font-size: 13px; margin-top: 6px; display: block;">{{ $message }}</span>
                @enderror
              </div>

              {{-- Grid 3 Kolom: Harga, Stok, Satuan --}}
              <div style="display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 20px; margin-bottom: 22px;">
                <div>
                  <label for="harga" class="form-label" style="display: block; font-weight: 600; margin-bottom: 8px; color: #2E1A0F; font-size: 14px;">
                    Harga Satuan (Rp) <span style="color: #e11d48;">*</span>
                  </label>
                  <input
                    type="number"
                    id="harga"
                    name="harga"
                    min="0"
                    step="500"
                    class="form-input"
                    placeholder="Contoh: 45000"
                    value="{{ old('harga', intval($dataProduk->harga)) }}"
                    style="
                      width: 100%;
                      padding: 12px 16px;
                      border: 1.5px solid {{ $errors->has('harga') ? '#e11d48' : '#e5e7eb' }};
                      border-radius: 8px;
                      font-size: 14px;
                      background: #FAF8F5;
                      color: #2E1A0F;
                      box-sizing: border-box;
                    "
                  >
                  @error('harga')
                    <span style="color: #e11d48; font-size: 13px; margin-top: 6px; display: block;">{{ $message }}</span>
                  @enderror
                </div>

                <div>
                  <label for="stok" class="form-label" style="display: block; font-weight: 600; margin-bottom: 8px; color: #2E1A0F; font-size: 14px;">
                    Jumlah Stok <span style="color: #e11d48;">*</span>
                  </label>
                  <input
                    type="number"
                    id="stok"
                    name="stok"
                    min="0"
                    class="form-input"
                    placeholder="Contoh: 25"
                    value="{{ old('stok', $dataProduk->stok) }}"
                    style="
                      width: 100%;
                      padding: 12px 16px;
                      border: 1.5px solid {{ $errors->has('stok') ? '#e11d48' : '#e5e7eb' }};
                      border-radius: 8px;
                      font-size: 14px;
                      background: #FAF8F5;
                      color: #2E1A0F;
                      box-sizing: border-box;
                    "
                  >
                  @error('stok')
                    <span style="color: #e11d48; font-size: 13px; margin-top: 6px; display: block;">{{ $message }}</span>
                  @enderror
                </div>

                <div>
                  <label for="satuan" class="form-label" style="display: block; font-weight: 600; margin-bottom: 8px; color: #2E1A0F; font-size: 14px;">
                    Satuan <span style="color: #e11d48;">*</span>
                  </label>
                  @php
                    $selectedSat = old('satuan', $dataProduk->satuan);
                  @endphp
                  <select
                    id="satuan"
                    name="satuan"
                    class="form-input"
                    style="
                      width: 100%;
                      padding: 12px 16px;
                      border: 1.5px solid {{ $errors->has('satuan') ? '#e11d48' : '#e5e7eb' }};
                      border-radius: 8px;
                      font-size: 14px;
                      background: #FAF8F5;
                      color: #2E1A0F;
                      box-sizing: border-box;
                      cursor: pointer;
                    "
                  >
                    <option value="Pcs" {{ $selectedSat == 'Pcs' ? 'selected' : '' }}>Pcs</option>
                    <option value="Box" {{ $selectedSat == 'Box' ? 'selected' : '' }}>Box</option>
                    <option value="Loyang" {{ $selectedSat == 'Loyang' ? 'selected' : '' }}>Loyang</option>
                    <option value="Toples" {{ $selectedSat == 'Toples' ? 'selected' : '' }}>Toples</option>
                    <option value="Pack" {{ $selectedSat == 'Pack' ? 'selected' : '' }}>Pack</option>
                  </select>
                  @error('satuan')
                    <span style="color: #e11d48; font-size: 13px; margin-top: 6px; display: block;">{{ $message }}</span>
                  @enderror
                </div>
              </div>

              {{-- Deskripsi Produk --}}
              <div style="margin-bottom: 30px;">
                <label for="deskripsi" class="form-label" style="display: block; font-weight: 600; margin-bottom: 8px; color: #2E1A0F; font-size: 14px;">
                  Deskripsi / Komposisi Kue
                </label>
                <textarea
                  id="deskripsi"
                  name="deskripsi"
                  rows="4"
                  class="form-input"
                  placeholder="Ceritakan tentang cita rasa, bahan baku pilihan, atau cara penyajian..."
                  style="
                    width: 100%;
                    height: auto;
                    padding: 12px 16px;
                    border: 1.5px solid {{ $errors->has('deskripsi') ? '#e11d48' : '#e5e7eb' }};
                    border-radius: 8px;
                    font-size: 14px;
                    background: #FAF8F5;
                    color: #2E1A0F;
                    box-sizing: border-box;
                    resize: vertical;
                  "
                >{{ old('deskripsi', $dataProduk->deskripsi) }}</textarea>
                @error('deskripsi')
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
                  href="{{ route('produk.index') }}"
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
