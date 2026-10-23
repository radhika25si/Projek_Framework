@extends('layouts.admin.app')

@section('content')
    {{-- Konten Halaman --}}
    <main class="main" id="skip-target">
        <div class="container" style="max-width: 900px; padding-top: 25px; padding-bottom: 40px;">

            {{-- Header Judul & Tombol Kembali --}}
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
                <div>
                    <h2 class="main-title" style="margin-bottom: 5px;">Edit Data Kategori</h2>
                    <p style="color: #8C593B; font-size: 14px;">Perbarui data kategori kue:
                        <strong>{{ $dataKategori->nama_kategori }}</strong></p>
                </div>
                <div>
                    <a href="{{ route('kategori.index') }}" class="secondary-default-btn"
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

                <form action="{{ route('kategori.update', $dataKategori->kategori_id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- Kode Kategori --}}
                    <div style="margin-bottom: 22px;">
                        <label for="kode_kategori" class="form-label"
                            style="display: block; font-weight: 600; margin-bottom: 8px; color: #2E1A0F; font-size: 14px;">
                            Kode Kategori <span style="color: #e11d48;">*</span>
                        </label>
                        <input type="text" id="kode_kategori" name="kode_kategori" class="form-input"
                            placeholder="Contoh: KTG-01" value="{{ old('kode_kategori', $dataKategori->kode_kategori) }}"
                            autofocus
                            style="
                    width: 100%;
                    padding: 12px 16px;
                    border: 1.5px solid {{ $errors->has('kode_kategori') ? '#e11d48' : '#e5e7eb' }};
                    border-radius: 8px;
                    font-size: 14px;
                    background: #FAF8F5;
                    color: #2E1A0F;
                    box-sizing: border-box;
                    transition: all 0.2s ease;
                  ">
                        @error('kode_kategori')
                            <span
                                style="color: #e11d48; font-size: 13px; margin-top: 6px; display: block;">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Nama Kategori --}}
                    <div style="margin-bottom: 22px;">
                        <label for="nama_kategori" class="form-label"
                            style="display: block; font-weight: 600; margin-bottom: 8px; color: #2E1A0F; font-size: 14px;">
                            Nama Kategori <span style="color: #e11d48;">*</span>
                        </label>
                        <input type="text" id="nama_kategori" name="nama_kategori" class="form-input"
                            placeholder="Contoh: Kue Basah Tradisional"
                            value="{{ old('nama_kategori', $dataKategori->nama_kategori) }}"
                            style="
                    width: 100%;
                    padding: 12px 16px;
                    border: 1.5px solid {{ $errors->has('nama_kategori') ? '#e11d48' : '#e5e7eb' }};
                    border-radius: 8px;
                    font-size: 14px;
                    background: #FAF8F5;
                    color: #2E1A0F;
                    box-sizing: border-box;
                  ">
                        @error('nama_kategori')
                            <span
                                style="color: #e11d48; font-size: 13px; margin-top: 6px; display: block;">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Status --}}
                    <div style="margin-bottom: 22px;">
                        <label for="status" class="form-label"
                            style="display: block; font-weight: 600; margin-bottom: 8px; color: #2E1A0F; font-size: 14px;">
                            Status Kategori <span style="color: #e11d48;">*</span>
                        </label>
                        <select id="status" name="status" class="form-input"
                            style="
                    width: 100%;
                    padding: 12px 16px;
                    border: 1.5px solid {{ $errors->has('status') ? '#e11d48' : '#e5e7eb' }};
                    border-radius: 8px;
                    font-size: 14px;
                    background: #FAF8F5;
                    color: #2E1A0F;
                    box-sizing: border-box;
                    cursor: pointer;
                  ">
                            <option value="Aktif" {{ old('status', $dataKategori->status) == 'Aktif' ? 'selected' : '' }}>
                                Aktif</option>
                            <option value="Nonaktif"
                                {{ old('status', $dataKategori->status) == 'Nonaktif' ? 'selected' : '' }}>Nonaktif
                            </option>
                        </select>
                        @error('status')
                            <span
                                style="color: #e11d48; font-size: 13px; margin-top: 6px; display: block;">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Deskripsi --}}
                    <div style="margin-bottom: 30px;">
                        <label for="deskripsi" class="form-label"
                            style="display: block; font-weight: 600; margin-bottom: 8px; color: #2E1A0F; font-size: 14px;">
                            Deskripsi Kategori
                        </label>
                        <textarea id="deskripsi" name="deskripsi" rows="4" class="form-input"
                            placeholder="Keterangan singkat mengenai kategori kue ini..."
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
                  ">{{ old('deskripsi', $dataKategori->deskripsi) }}</textarea>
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

                        <a href="{{ route('kategori.index') }}" class="secondary-default-btn"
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
