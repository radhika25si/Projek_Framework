@extends('layouts.admin.app')

@section('content')
    <main class="main" id="skip-target">
        <div class="container" style="max-width: 900px; padding-top: 25px; padding-bottom: 40px;">

            {{-- Header Judul & Tombol Kembali --}}
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
                <div>
                    <h1 class="main-title" style="margin-bottom: 5px;">Edit Data Pengguna / User</h1>
                    <p style="color: #63584F; font-size: 14px;">Perbarui data akun user: <strong>{{ $dataUser->name }}</strong></p>
                </div>
                <div>
                    <a href="{{ route('user.index') }}" class="secondary-default-btn"
                        style="text-decoration: none; display: inline-flex; align-items: center; gap: 6px; padding: 10px 18px; border-radius: 8px; font-weight: 500;">
                        <i data-feather="arrow-left" style="width: 16px; height: 16px;"></i> Kembali
                    </a>
                </div>
            </div>

            {{-- ====== FLASH DATA SUCCESS / ERROR ====== --}}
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

            @if (session('error'))
                <div style="
                    background-color: #fff1f2;
                    border-left: 4px solid #e11d48;
                    border-radius: 8px;
                    padding: 16px 20px;
                    margin-bottom: 24px;
                    box-shadow: 0 2px 8px rgba(225, 29, 72, 0.08);
                    display: flex;
                    align-items: center;
                    gap: 12px;
                    color: #be123c;
                ">
                    <i data-feather="alert-triangle" style="width: 22px; height: 22px; color: #e11d48;"></i>
                    <span style="font-weight: 600; font-size: 14px;">{{ session('error') }}</span>
                </div>
            @endif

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

            {{-- Card Form --}}
            <div style="
                background: #ffffff;
                border-radius: 14px;
                box-shadow: 0 4px 20px rgba(72, 42, 27, 0.04);
                border: 1px solid #E6E0D9;
                padding: 35px 40px;
            ">
                <form action="{{ route('user.update', $dataUser->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    {{-- Nama Lengkap --}}
                    <div style="margin-bottom: 22px;">
                        <label for="name" class="form-label" style="display: block; font-weight: 600; margin-bottom: 8px; color: #482A1B; font-size: 14px;">
                            Nama Lengkap <span style="color: #e11d48;">*</span>
                        </label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            class="form-input"
                            placeholder="Masukkan nama lengkap user"
                            value="{{ old('name', $dataUser->name) }}"
                            autofocus
                            style="
                                width: 100%;
                                padding: 12px 16px;
                                border: 1.5px solid {{ $errors->has('name') ? '#e11d48' : '#e5e7eb' }};
                                border-radius: 8px;
                                font-size: 14px;
                                background: #FAF9F6;
                                color: #482A1B;
                                box-sizing: border-box;
                            "
                        >
                        @error('name')
                            <span style="color: #e11d48; font-size: 13px; margin-top: 6px; display: block;">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div style="margin-bottom: 22px;">
                        <label for="email" class="form-label" style="display: block; font-weight: 600; margin-bottom: 8px; color: #482A1B; font-size: 14px;">
                            Alamat Email <span style="color: #e11d48;">*</span>
                        </label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="form-input"
                            placeholder="contoh: admin@berkahkue.com"
                            value="{{ old('email', $dataUser->email) }}"
                            style="
                                width: 100%;
                                padding: 12px 16px;
                                border: 1.5px solid {{ $errors->has('email') ? '#e11d48' : '#e5e7eb' }};
                                border-radius: 8px;
                                font-size: 14px;
                                background: #FAF9F6;
                                color: #482A1B;
                                box-sizing: border-box;
                            "
                        >
                        @error('email')
                            <span style="color: #e11d48; font-size: 13px; margin-top: 6px; display: block;">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Role --}}
                    <div style="margin-bottom: 22px;">
                        <label for="role" class="form-label" style="display: block; font-weight: 600; margin-bottom: 8px; color: #482A1B; font-size: 14px;">
                            Role <span style="color: #e11d48;">*</span>
                        </label>
                        <select
                            id="role"
                            name="role"
                            class="form-input"
                            style="
                                width: 100%;
                                padding: 12px 16px;
                                border: 1.5px solid {{ $errors->has('role') ? '#e11d48' : '#e5e7eb' }};
                                border-radius: 8px;
                                font-size: 14px;
                                background: #FAF9F6;
                                color: #482A1B;
                                box-sizing: border-box;
                            "
                        >
                            <option value="Pelanggan" {{ old('role', $dataUser->role) === 'Pelanggan' ? 'selected' : '' }}>Pelanggan</option>
                            <option value="Admin" {{ old('role', $dataUser->role) === 'Admin' ? 'selected' : '' }}>Admin</option>
                        </select>
                        @error('role')
                            <span style="color: #e11d48; font-size: 13px; margin-top: 6px; display: block;">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Photo Profile (Single File Upload) --}}
                    <div style="margin-bottom: 22px;">
                        <label for="profile_picture" class="form-label" style="display: block; font-weight: 600; margin-bottom: 8px; color: #482A1B; font-size: 14px;">
                            Photo Profile <span style="font-weight: 400; font-size: 12px; color: #63584F;">(Kosongkan jika tidak ingin mengubah foto)</span>
                        </label>
                        <div style="display: flex; align-items: center; gap: 16px; margin-bottom: 10px;">
                            <img src="{{ $dataUser->profile_picture_url }}" alt="Foto {{ $dataUser->name }}" width="64" height="64" style="width: 64px; height: 64px; border-radius: 50%; object-fit: cover; border: 2px solid var(--wabi-border);">
                            <div style="font-size: 12px; color: #63584F;">
                                @if ($dataUser->profile_picture)
                                    File tersimpan: <code>{{ $dataUser->profile_picture }}</code>
                                @else
                                    Belum mengunggah foto profil (menggunakan avatar default).
                                @endif
                            </div>
                        </div>
                        <input
                            type="file"
                            id="profile_picture"
                            name="profile_picture"
                            accept="image/jpeg,image/png,image/jpg,image/webp"
                            class="form-input"
                            style="
                                width: 100%;
                                padding: 10px 14px;
                                border: 1.5px dashed {{ $errors->has('profile_picture') ? '#e11d48' : '#D6CFC7' }};
                                border-radius: 8px;
                                font-size: 14px;
                                background: #FAF9F6;
                                color: #482A1B;
                                box-sizing: border-box;
                            "
                        >
                        @error('profile_picture')
                            <span style="color: #e11d48; font-size: 13px; margin-top: 6px; display: block;">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Password Baru --}}
                    <div style="margin-bottom: 22px;">
                        <label for="password" class="form-label" style="display: block; font-weight: 600; margin-bottom: 8px; color: #482A1B; font-size: 14px;">
                            Password Baru <span style="font-weight: 400; font-size: 12px; color: #63584F;">(Kosongkan jika tidak ingin mengubah password)</span>
                        </label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-input"
                            placeholder="Minimal 8 karakter (opsional)"
                            style="
                                width: 100%;
                                padding: 12px 16px;
                                border: 1.5px solid {{ $errors->has('password') ? '#e11d48' : '#e5e7eb' }};
                                border-radius: 8px;
                                font-size: 14px;
                                background: #FAF9F6;
                                color: #482A1B;
                                box-sizing: border-box;
                            "
                        >
                        @error('password')
                            <span style="color: #e11d48; font-size: 13px; margin-top: 6px; display: block;">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Konfirmasi Password --}}
                    <div style="margin-bottom: 28px;">
                        <label for="password_confirmation" class="form-label" style="display: block; font-weight: 600; margin-bottom: 8px; color: #482A1B; font-size: 14px;">
                            Konfirmasi Password Baru
                        </label>
                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            class="form-input"
                            placeholder="Ulangi password baru jika diisi"
                            style="
                                width: 100%;
                                padding: 12px 16px;
                                border: 1.5px solid #e5e7eb;
                                border-radius: 8px;
                                font-size: 14px;
                                background: #FAF9F6;
                                color: #482A1B;
                                box-sizing: border-box;
                            "
                        >
                    </div>

                    {{-- Tombol Aksi --}}
                    <div style="display: flex; gap: 12px; justify-content: flex-end; padding-top: 15px; border-top: 1px solid #f3f4f6;">
                        <a href="{{ route('user.index') }}" class="secondary-default-btn"
                            style="text-decoration: none; padding: 12px 24px; border-radius: 8px; font-weight: 600; font-size: 14px;">
                            Batal
                        </a>
                        <button type="submit" class="primary-default-btn"
                            style="display: inline-flex; align-items: center; gap: 8px; padding: 12px 24px; border-radius: 8px; font-weight: 600; font-size: 14px;">
                            <i data-feather="check" style="width: 16px; height: 16px;"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </main>
@endsection
