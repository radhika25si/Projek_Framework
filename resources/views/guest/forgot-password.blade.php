@extends('layouts.guest.app')

@section('title', 'Reset Password - Berkah Kue')

@section('content')
<div style="width: 100%; max-width: 480px;">
    <div class="wabi-auth-card">
        <a href="{{ route('beranda') }}" class="wabi-auth-back">
            <i data-feather="arrow-left" aria-hidden="true" style="width: 16px; height: 16px;"></i>
            <span>Kembali ke Beranda</span>
        </a>

        <div style="text-align: center; margin-bottom: 24px;">
            <img src="{{ asset('assets/images/Mentahan logo .jpeg') }}" alt="Logo Berkah Kue" width="66" height="66"
                style="width: 66px; height: 66px; object-fit: contain; border-radius: 50%; margin-bottom: 12px; border: 2px solid #E6E0D9;">
            <h2 class="wabi-auth-title">Reset Password</h2>
            <p class="wabi-auth-sub">Masukkan email terdaftar dan atur password baru Anda</p>
        </div>

        @if ($errors->any())
            <div role="alert" style="background-color: #FEECEB; border-left: 4px solid #DC2626; border-radius: 8px; padding: 12px 16px; margin-bottom: 18px; color: #991B1B;">
                <div style="display: flex; align-items: center; gap: 8px; font-weight: 600; font-size: 14px;">
                    <i data-feather="alert-circle" aria-hidden="true" style="width: 18px; height: 18px;"></i>
                    <span>Gagal mereset password:</span>
                </div>
                <ul style="margin: 6px 0 0 22px; padding: 0; font-size: 13px; line-height: 1.5;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('password.reset.submit') }}" method="POST">
            @csrf

            <div style="margin-bottom: 16px;">
                <label for="email" class="wabi-auth-label">
                    Email Terdaftar <span style="color: #DC2626;">*</span>
                </label>
                <input type="email"
                       id="email"
                       name="email"
                       class="wabi-auth-input"
                       value="{{ old('email') }}"
                       placeholder="contoh@berkahkue.com"
                       autocomplete="email"
                       required
                       autofocus>
                @error('email')
                    <small style="color: #DC2626; font-size: 12px; margin-top: 4px; display: block;">{{ $message }}</small>
                @enderror
            </div>

            <div style="margin-bottom: 16px;">
                <label for="password" class="wabi-auth-label">
                    Password Baru <span style="color: #DC2626;">*</span>
                </label>
                <div style="position: relative;">
                    <input type="password"
                           id="password"
                           name="password"
                           class="wabi-auth-input"
                           placeholder="Minimal 8 karakter"
                           autocomplete="new-password"
                           style="padding-right: 46px;"
                           required>
                    <button type="button" class="wabi-eye-btn" onclick="toggleResetPassword('password')" aria-label="Tampilkan atau sembunyikan password baru">
                        <i data-feather="eye" aria-hidden="true" style="width: 17px; height: 17px;"></i>
                    </button>
                </div>
                @error('password')
                    <small style="color: #DC2626; font-size: 12px; margin-top: 4px; display: block;">{{ $message }}</small>
                @enderror
            </div>

            <div style="margin-bottom: 24px;">
                <label for="password_confirmation" class="wabi-auth-label">
                    Konfirmasi Password Baru <span style="color: #DC2626;">*</span>
                </label>
                <div style="position: relative;">
                    <input type="password"
                           id="password_confirmation"
                           name="password_confirmation"
                           class="wabi-auth-input"
                           placeholder="Ulangi password baru"
                           autocomplete="new-password"
                           style="padding-right: 46px;"
                           required>
                    <button type="button" class="wabi-eye-btn" onclick="toggleResetPassword('password_confirmation')" aria-label="Tampilkan atau sembunyikan konfirmasi password baru">
                        <i data-feather="eye" aria-hidden="true" style="width: 17px; height: 17px;"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="wabi-auth-submit">
                <i data-feather="key" aria-hidden="true" style="width: 18px; height: 18px;"></i>
                <span>Simpan Password Baru</span>
            </button>
        </form>

        <div style="margin-top: 22px; text-align: center; font-size: 14px; color: #63584F;">
            Ingat password Anda?
            <a href="{{ route('login') }}" class="wabi-auth-link">Kembali ke Login</a>
        </div>
    </div>
</div>
@endsection

@section('js')
<script>
function toggleResetPassword(id) {
    var el = document.getElementById(id);
    if (el) el.type = el.type === 'password' ? 'text' : 'password';
}
</script>
@endsection
