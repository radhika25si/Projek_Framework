@extends('layouts.admin.app')

@section('content')
    {{-- Konten Halaman --}}
    <main class="main" id="skip-target">
        <div class="container" style="max-width: 900px; padding-top: 25px; padding-bottom: 40px;">

            {{-- Header Judul & Breadcrumb --}}
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
                <div>
                    <h2 class="main-title" style="margin-bottom: 5px;">Edit Data Pelanggan</h2>
                    <p style="color: #8C593B; font-size: 14px;">Perbarui data pelanggan
                        #PLG-{{ str_pad($dataPelanggan->pelanggan_id, 4, '0', STR_PAD_LEFT) }}</p>
                </div>
                <div>
                    <a href="{{ route('pelanggan.index') }}" class="secondary-default-btn"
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

                <form action="{{ route('pelanggan.update', $dataPelanggan->pelanggan_id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- Nama Lengkap --}}
                    <div style="margin-bottom: 22px;">
                        <label for="nama" class="form-label"
                            style="display: block; font-weight: 600; margin-bottom: 8px; color: #2E1A0F; font-size: 14px;">
                            Nama Lengkap <span style="color: #e11d48;">*</span>
                        </label>
                        <input type="text" id="nama" name="nama" class="form-input"
                            placeholder="Masukkan nama lengkap pelanggan" value="{{ old('nama', $dataPelanggan->nama) }}"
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
                  ">
                        @error('nama')
                            <span
                                style="color: #e11d48; font-size: 13px; margin-top: 6px; display: block;">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Jenis Kelamin --}}
                    <div style="margin-bottom: 22px;">
                        <label for="jenis_kelamin" class="form-label"
                            style="display: block; font-weight: 600; margin-bottom: 8px; color: #2E1A0F; font-size: 14px;">
                            Jenis Kelamin <span style="color: #e11d48;">*</span>
                        </label>
                        <select id="jenis_kelamin" name="jenis_kelamin" class="form-input"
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
                  ">
                            <option value="">-- Pilih Jenis Kelamin --</option>
                            <option value="Laki-laki"
                                {{ old('jenis_kelamin', $dataPelanggan->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>
                                Laki-laki</option>
                            <option value="Perempuan"
                                {{ old('jenis_kelamin', $dataPelanggan->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>
                                Perempuan</option>
                        </select>
                        @error('jenis_kelamin')
                            <span
                                style="color: #e11d48; font-size: 13px; margin-top: 6px; display: block;">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div style="margin-bottom: 22px;">
                        <label for="email" class="form-label"
                            style="display: block; font-weight: 600; margin-bottom: 8px; color: #2E1A0F; font-size: 14px;">
                            Alamat Email <span style="color: #e11d48;">*</span>
                        </label>
                        <input type="email" id="email" name="email" class="form-input"
                            placeholder="contoh@gmail.com" value="{{ old('email', $dataPelanggan->email) }}"
                            style="
                    width: 100%;
                    padding: 12px 16px;
                    border: 1.5px solid {{ $errors->has('email') ? '#e11d48' : '#e5e7eb' }};
                    border-radius: 8px;
                    font-size: 14px;
                    background: #FAF8F5;
                    color: #2E1A0F;
                    box-sizing: border-box;
                  ">
                        @error('email')
                            <span
                                style="color: #e11d48; font-size: 13px; margin-top: 6px; display: block;">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Nomor Telepon --}}
                    <div style="margin-bottom: 22px;">
                        <label for="nomor_telepon" class="form-label"
                            style="display: block; font-weight: 600; margin-bottom: 8px; color: #2E1A0F; font-size: 14px;">
                            Nomor Telepon / WhatsApp <span style="color: #e11d48;">*</span>
                        </label>
                        <input type="text" id="nomor_telepon" name="nomor_telepon" class="form-input"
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
                  ">
                        @error('nomor_telepon')
                            <span
                                style="color: #e11d48; font-size: 13px; margin-top: 6px; display: block;">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Alamat --}}
                    <div style="margin-bottom: 30px;">
                        <label for="alamat" class="form-label"
                            style="display: block; font-weight: 600; margin-bottom: 8px; color: #2E1A0F; font-size: 14px;">
                            Alamat Lengkap
                        </label>
                        <textarea id="alamat" name="alamat" rows="4" class="form-input"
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
                  ">{{ old('alamat', $dataPelanggan->alamat) }}</textarea>
                        @error('alamat')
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

                        <a href="{{ route('pelanggan.index') }}" class="secondary-default-btn"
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
