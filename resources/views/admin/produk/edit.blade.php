@extends('layouts.admin.app')
@section('content')

    {{-- Konten Halaman --}}
    <main class="main" id="skip-target">
        <div class="container" style="max-width: 900px; padding-top: 25px; padding-bottom: 40px;">

            {{-- Header Judul & Tombol Kembali --}}
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
                <div>
                    <h2 class="main-title" style="margin-bottom: 5px;">Edit Data Produk Kue</h2>
                    <p style="color: #8C593B; font-size: 14px;">Perbarui data produk kue:
                        <strong>{{ $dataProduk->nama_produk }}</strong></p>
                </div>
                <div>
                    <a href="{{ route('produk.index') }}" class="secondary-default-btn"
                        style="text-decoration: none; display: inline-flex; align-items: center; gap: 6px; padding: 10px 18px; border-radius: 8px; font-weight: 500;">
                        <i data-feather="arrow-left" style="width: 16px; height: 16px;"></i> Kembali
                    </a>
                </div>
            </div>

            {{-- ====== ALERT ERROR VALIDASI ====== --}}
            @if ($errors->any())
                <div
                    style="
              background-color: #fff1f2;
              border-left: 4px solid #e11d48;
              border-radius: 8px;
              padding: 16px 20px;
              margin-bottom: 24px;
              box-shadow: 0 2px 8px rgba(225, 29, 72, 0.08);
            ">
                    <div
                        style="display: flex; align-items: center; gap: 8px; color: #be123c; font-weight: 600; margin-bottom: 6px;">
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
            <div
                style="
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
                            <label for="kode_produk" class="form-label"
                                style="display: block; font-weight: 600; margin-bottom: 8px; color: #2E1A0F; font-size: 14px;">
                                Kode Produk <span style="color: #e11d48;">*</span>
                            </label>
                            <input type="text" id="kode_produk" name="kode_produk" class="form-input"
                                placeholder="Contoh: PRD-001" value="{{ old('kode_produk', $dataProduk->kode_produk) }}"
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
                    ">
                            @error('kode_produk')
                                <span
                                    style="color: #e11d48; font-size: 13px; margin-top: 6px; display: block;">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label for="nama_produk" class="form-label"
                                style="display: block; font-weight: 600; margin-bottom: 8px; color: #2E1A0F; font-size: 14px;">
                                Nama Produk Kue <span style="color: #e11d48;">*</span>
                            </label>
                            <input type="text" id="nama_produk" name="nama_produk" class="form-input"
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
                    ">
                            @error('nama_produk')
                                <span
                                    style="color: #e11d48; font-size: 13px; margin-top: 6px; display: block;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    {{-- Kategori Produk --}}
                    <div style="margin-bottom: 22px;">
                        <label for="kategori" class="form-label"
                            style="display: block; font-weight: 600; margin-bottom: 8px; color: #2E1A0F; font-size: 14px;">
                            Kategori <span style="color: #e11d48;">*</span>
                        </label>
                        <select id="kategori" name="kategori" class="form-input"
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
                  ">
                            <option value="">-- Pilih Kategori --</option>
                            @php
                                $selectedKat = old('kategori', $dataProduk->kategori);
                            @endphp
                            <option value="Kue Basah" {{ $selectedKat == 'Kue Basah' ? 'selected' : '' }}>Kue Basah
                            </option>
                            <option value="Kue Kering" {{ $selectedKat == 'Kue Kering' ? 'selected' : '' }}>Kue Kering
                            </option>
                            <option value="Bolu & Roll Cake" {{ $selectedKat == 'Bolu & Roll Cake' ? 'selected' : '' }}>
                                Bolu & Roll Cake</option>
                            <option value="Roti & Donat" {{ $selectedKat == 'Roti & Donat' ? 'selected' : '' }}>Roti &
                                Donat</option>
                            <option value="Pastry & Pie" {{ $selectedKat == 'Pastry & Pie' ? 'selected' : '' }}>Pastry &
                                Pie</option>
                            <option value="Cake & Tart" {{ $selectedKat == 'Cake & Tart' ? 'selected' : '' }}>Cake & Tart
                            </option>
                        </select>
                        @error('kategori')
                            <span
                                style="color: #e11d48; font-size: 13px; margin-top: 6px; display: block;">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Grid 3 Kolom: Harga, Stok, Satuan --}}
                    <div style="display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 20px; margin-bottom: 22px;">
                        <div>
                            <label for="harga" class="form-label"
                                style="display: block; font-weight: 600; margin-bottom: 8px; color: #2E1A0F; font-size: 14px;">
                                Harga Satuan (Rp) <span style="color: #e11d48;">*</span>
                            </label>
                            <input type="number" id="harga" name="harga" min="0" step="500"
                                class="form-input" placeholder="Contoh: 45000"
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
                    ">
                            @error('harga')
                                <span
                                    style="color: #e11d48; font-size: 13px; margin-top: 6px; display: block;">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label for="stok" class="form-label"
                                style="display: block; font-weight: 600; margin-bottom: 8px; color: #2E1A0F; font-size: 14px;">
                                Jumlah Stok <span style="color: #e11d48;">*</span>
                            </label>
                            <input type="number" id="stok" name="stok" min="0" class="form-input"
                                placeholder="Contoh: 25" value="{{ old('stok', $dataProduk->stok) }}"
                                style="
                      width: 100%;
                      padding: 12px 16px;
                      border: 1.5px solid {{ $errors->has('stok') ? '#e11d48' : '#e5e7eb' }};
                      border-radius: 8px;
                      font-size: 14px;
                      background: #FAF8F5;
                      color: #2E1A0F;
                      box-sizing: border-box;
                    ">
                            @error('stok')
                                <span
                                    style="color: #e11d48; font-size: 13px; margin-top: 6px; display: block;">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label for="satuan" class="form-label"
                                style="display: block; font-weight: 600; margin-bottom: 8px; color: #2E1A0F; font-size: 14px;">
                                Satuan <span style="color: #e11d48;">*</span>
                            </label>
                            @php
                                $selectedSat = old('satuan', $dataProduk->satuan);
                            @endphp
                            <select id="satuan" name="satuan" class="form-input"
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
                    ">
                                <option value="Pcs" {{ $selectedSat == 'Pcs' ? 'selected' : '' }}>Pcs</option>
                                <option value="Box" {{ $selectedSat == 'Box' ? 'selected' : '' }}>Box</option>
                                <option value="Loyang" {{ $selectedSat == 'Loyang' ? 'selected' : '' }}>Loyang</option>
                                <option value="Toples" {{ $selectedSat == 'Toples' ? 'selected' : '' }}>Toples</option>
                                <option value="Pack" {{ $selectedSat == 'Pack' ? 'selected' : '' }}>Pack</option>
                            </select>
                            @error('satuan')
                                <span
                                    style="color: #e11d48; font-size: 13px; margin-top: 6px; display: block;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    {{-- Deskripsi Produk --}}
                    <div style="margin-bottom: 30px;">
                        <label for="deskripsi" class="form-label"
                            style="display: block; font-weight: 600; margin-bottom: 8px; color: #2E1A0F; font-size: 14px;">
                            Deskripsi / Komposisi Kue
                        </label>
                        <textarea id="deskripsi" name="deskripsi" rows="4" class="form-input"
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
                  ">{{ old('deskripsi', $dataProduk->deskripsi) }}</textarea>
                        @error('deskripsi')
                            <span
                                style="color: #e11d48; font-size: 13px; margin-top: 6px; display: block;">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Tombol Aksi --}}
                    <div
                        style="display: flex; gap: 14px; align-items: center; border-top: 1px solid rgba(140, 89, 59, 0.12); padding-top: 24px;">
                        <button type="submit" class="primary-default-btn"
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
                  ">
                            <i data-feather="check" style="width: 16px; height: 16px;"></i> Simpan Perubahan
                        </button>

                        <a href="{{ route('produk.index') }}" class="secondary-default-btn"
                            style="
                    display: inline-flex;
                    align-items: center;
                    gap: 6px;
                    padding: 12px 20px;
                    border-radius: 8px;
                    font-size: 14px;
                    text-decoration: none;
                    font-weight: 500;
                  ">
                            Batal
                        </a>
                    </div>

                </form>

            </div>

        </div>
    </main>

@endsection
