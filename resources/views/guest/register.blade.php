@extends('layouts.guest.app')

@section('title', 'Register - Berkah Kue')

@section('content')
<div class="container" style="max-width: 560px; padding-top: 35px; padding-bottom: 50px;">
    <div style="background: #FFFFFF; border-radius: 16px; padding: 36px 32px; box-shadow: 0 8px 28px rgba(46, 26, 15, 0.08); border: 1px solid #FDE68A;">

        {{-- Header Form --}}
        <div style="text-align: center; margin-bottom: 24px;">
            <img src="{{ asset('assets/images/Mentahan logo .jpeg') }}" alt="Logo Berkah Kue"
                style="width: 68px; height: 68px; object-fit: contain; border-radius: 50%; margin-bottom: 12px; box-shadow: 0 4px 12px rgba(146, 64, 14, 0.18);">
            <h2 class="main-title" style="margin-bottom: 6px; font-size: 24px; color: #2E1A0F;">Pendaftaran Akun Baru</h2>
            <p style="color: #78350F; font-size: 14px; margin: 0;">Akun baru otomatis terdaftar sebagai <strong>Pelanggan</strong></p>
        </div>

        {{-- Alert Error Validasi --}}
        @if ($errors->any())
            <div role="alert" tabindex="-1" style="background-color: #fff1f2; border-left: 4px solid #DC2626; border-radius: 8px; padding: 14px 16px; margin-bottom: 20px; color: #991b1b;">
                <div style="display: flex; align-items: center; gap: 10px; font-weight: 600; font-size: 14px;">
                    <i data-feather="alert-circle" aria-hidden="true" style="width: 20px; height: 20px; flex-shrink: 0;"></i>
                    <span>Harap periksa kembali data pendaftaran Anda:</span>
                </div>
                <ul style="margin: 8px 0 0 28px; padding: 0; font-size: 13px; line-height: 1.5;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Form Register --}}
        <form action="{{ route('register.submit') }}" method="POST" novalidate>
            @csrf

            {{-- Nama Lengkap --}}
            <div style="margin-bottom: 16px;">
                <label for="name" class="form-label" style="font-weight: 600; font-size: 14px; margin-bottom: 8px; display: block; color: #2E1A0F;">
                    Nama Lengkap <span style="color: #DC2626;">*</span>
                </label>
                <input type="text"
                       id="name"
                       name="name"
                       class="form-input"
                       value="{{ old('name') }}"
                       placeholder="Masukkan nama lengkap Anda"
                       autocomplete="name"
                       required
                       autofocus
                       style="width: 100%; padding: 11px 14px; border-radius: 8px; border: 1.5px solid {{ $errors->has('name') ? '#DC2626' : '#d1d5db' }}; font-size: 14px; background: #FAF8F5; color: #2E1A0F; box-sizing: border-box;">
                @error('name')
                    <small style="color: #DC2626; font-size: 12px; margin-top: 5px; display: block;">{{ $message }}</small>
                @enderror
            </div>

            {{-- Email --}}
            <div style="margin-bottom: 16px;">
                <label for="email" class="form-label" style="font-weight: 600; font-size: 14px; margin-bottom: 8px; display: block; color: #2E1A0F;">
                    Alamat Email <span style="color: #DC2626;">*</span>
                </label>
                <input type="email"
                       id="email"
                       name="email"
                       class="form-input"
                       value="{{ old('email') }}"
                       placeholder="contoh@domain.com"
                       autocomplete="email"
                       required
                       style="width: 100%; padding: 11px 14px; border-radius: 8px; border: 1.5px solid {{ $errors->has('email') ? '#DC2626' : '#d1d5db' }}; font-size: 14px; background: #FAF8F5; color: #2E1A0F; box-sizing: border-box;">
                @error('email')
                    <small style="color: #DC2626; font-size: 12px; margin-top: 5px; display: block;">{{ $message }}</small>
                @enderror
            </div>

            {{-- Password --}}
            <div style="margin-bottom: 16px;">
                <label for="password" class="form-label" style="font-weight: 600; font-size: 14px; margin-bottom: 8px; display: block; color: #2E1A0F;">
                    Password <span style="color: #DC2626;">*</span>
                </label>
                <div style="position: relative; display: flex; align-items: center;">
                    <input type="password"
                           id="password"
                           name="password"
                           class="form-input"
                           placeholder="Minimal 8 karakter"
                           autocomplete="new-password"
                           required
                           style="width: 100%; padding: 11px 44px 11px 14px; border-radius: 8px; border: 1.5px solid {{ $errors->has('password') ? '#DC2626' : '#d1d5db' }}; font-size: 14px; background: #FAF8F5; color: #2E1A0F; box-sizing: border-box;">
                    <button type="button"
                            onclick="toggleRegPassword('password', this)"
                            aria-label="Tampilkan atau sembunyikan password"
                            style="position: absolute; right: 6px; width: 36px; height: 36px; border: none; background: transparent; color: #78350F; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; border-radius: 6px;">
                        <i data-feather="eye" aria-hidden="true" style="width: 18px; height: 18px;"></i>
                    </button>
                </div>
                @error('password')
                    <small style="color: #DC2626; font-size: 12px; margin-top: 5px; display: block;">{{ $message }}</small>
                @enderror
            </div>

            {{-- Konfirmasi Password --}}
            <div style="margin-bottom: 24px;">
                <label for="password_confirmation" class="form-label" style="font-weight: 600; font-size: 14px; margin-bottom: 8px; display: block; color: #2E1A0F;">
                    Konfirmasi Password <span style="color: #DC2626;">*</span>
                </label>
                <div style="position: relative; display: flex; align-items: center;">
                    <input type="password"
                           id="password_confirmation"
                           name="password_confirmation"
                           class="form-input"
                           placeholder="Ulangi password di atas"
                           autocomplete="new-password"
                           required
                           style="width: 100%; padding: 11px 44px 11px 14px; border-radius: 8px; border: 1.5px solid #d1d5db; font-size: 14px; background: #FAF8F5; color: #2E1A0F; box-sizing: border-box;">
                    <button type="button"
                            onclick="toggleRegPassword('password_confirmation', this)"
                            aria-label="Tampilkan atau sembunyikan konfirmasi password"
                            style="position: absolute; right: 6px; width: 36px; height: 36px; border: none; background: transparent; color: #78350F; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; border-radius: 6px;">
                        <i data-feather="eye" aria-hidden="true" style="width: 18px; height: 18px;"></i>
                    </button>
                </div>
            </div>

            {{-- Tombol Submit --}}
            <button type="submit" class="primary-default-btn"
                style="width: 100%; min-height: 44px; padding: 12px; border-radius: 8px; font-weight: 600; font-size: 15px; border: none; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px; background: #92400E; color: #FFFFFF; transition: background 0.2s ease;">
                <i data-feather="user-plus" aria-hidden="true" style="width: 18px; height: 18px;"></i>
                <span>Daftar Sekarang</span>
            </button>
        </form>

        {{-- Footer Form --}}
        <div style="margin-top: 22px; text-align: center; font-size: 14px; color: #78350F;">
            Sudah memiliki akun?
            <a href="{{ route('login') }}" style="color: #92400E; font-weight: 700; text-decoration: underline;">Login di sini</a>
        </div>
    </div>
</div>

<script>
function toggleRegPassword(inputId, btn) {
    var input = document.getElementById(inputId);
    if (!input) return;
    var isHidden = input.type === 'password';
    input.type = isHidden ? 'text' : 'password';
    btn.setAttribute('aria-label', isHidden ? 'Sembunyikan password' : 'Tampilkan password');
}
</script>
@endsection
