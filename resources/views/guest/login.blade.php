@extends('layouts.guest.app')

@section('title', 'Masuk Akun - Berkah Kue')

@section('css')
<style>
    .wabi-google-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        width: 100%;
        min-height: 46px;
        border-radius: 999px;
        background-color: #FFFFFF;
        border: 1.5px solid #E6E0D9;
        color: #2B180E;
        font-weight: 600;
        font-size: 14px;
        text-decoration: none;
        transition: all 0.2s ease;
    }
    .wabi-google-btn:hover {
        border-color: #D2852D;
        background-color: #FAF9F6;
    }
    .wabi-google-btn:focus-visible {
        outline: 2px solid var(--auth-focus);
        outline-offset: 2px;
    }
</style>
@endsection

@section('content')
<div style="width: 100%; max-width: 480px;">
    <div class="wabi-auth-card">
        <a href="{{ route('beranda') }}" class="wabi-auth-back">
            <i data-feather="arrow-left" aria-hidden="true" style="width: 16px; height: 16px;"></i>
            <span>Kembali ke Beranda</span>
        </a>

        {{-- Header Form --}}
        <div style="text-align: center; margin-bottom: 24px;">
            <img src="{{ asset('assets/images/Mentahan logo .jpeg') }}" alt="Logo Berkah Kue" width="66" height="66"
                style="width: 66px; height: 66px; object-fit: contain; border-radius: 50%; margin-bottom: 12px; border: 2px solid #E6E0D9;">
            <h2 class="wabi-auth-title">Login Pengguna</h2>
            <p class="wabi-auth-sub">Masukkan kredensial Anda untuk melanjutkan</p>
        </div>

        @if (session('error'))
            <div role="alert" style="background-color: #FEECEB; border-left: 4px solid #DC2626; border-radius: 8px; padding: 12px 16px; margin-bottom: 18px; display: flex; align-items: center; gap: 10px; color: #991B1B;">
                <i data-feather="alert-circle" aria-hidden="true" style="width: 18px; height: 18px; flex-shrink: 0;"></i>
                <span style="font-weight: 500; font-size: 13px;">{{ session('error') }}</span>
            </div>
        @endif

        @if (session('success'))
            <div role="status" style="background-color: #EAF2ED; border-left: 4px solid #385B47; border-radius: 8px; padding: 12px 16px; margin-bottom: 18px; display: flex; align-items: center; gap: 10px; color: #385B47;">
                <i data-feather="check-circle" aria-hidden="true" style="width: 18px; height: 18px; flex-shrink: 0;"></i>
                <span style="font-weight: 500; font-size: 13px;">{{ session('success') }}</span>
            </div>
        @endif

        <form action="{{ route('auth.login') }}" method="POST">
            @csrf

            <div style="margin-bottom: 16px;">
                <label for="email" class="wabi-auth-label">
                    Email <span style="color: #DC2626;">*</span>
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

            <div style="margin-bottom: 10px;">
                <label for="password" class="wabi-auth-label">
                    Password <span style="color: #DC2626;">*</span>
                </label>
                <div style="position: relative;">
                    <input type="password"
                           id="password"
                           name="password"
                           class="wabi-auth-input"
                           placeholder="Masukkan password"
                           autocomplete="current-password"
                           style="padding-right: 46px;"
                           required>
                    <button type="button" class="wabi-eye-btn" onclick="toggleAuthPwd('password')" aria-label="Tampilkan atau sembunyikan password">
                        <i data-feather="eye" aria-hidden="true" style="width: 17px; height: 17px;"></i>
                    </button>
                </div>
                @error('password')
                    <small style="color: #DC2626; font-size: 12px; margin-top: 4px; display: block;">{{ $message }}</small>
                @enderror
            </div>

            <div style="text-align: right; margin-bottom: 22px;">
                <a href="{{ route('password.request') }}" class="wabi-auth-link" style="font-size: 13px; font-weight: 600;">Lupa password?</a>
            </div>

            <button type="submit" class="wabi-auth-submit">
                <i data-feather="log-in" aria-hidden="true" style="width: 18px; height: 18px;"></i>
                <span>Masuk</span>
            </button>
        </form>

        <div style="display: flex; align-items: center; gap: 12px; margin: 18px 0;">
            <span style="flex: 1; height: 1px; background-color: #E6E0D9;"></span>
            <span style="color: #9A8D84; font-size: 13px;">atau</span>
            <span style="flex: 1; height: 1px; background-color: #E6E0D9;"></span>
        </div>

        <a href="{{ route('redirect.google') }}" class="wabi-google-btn">
            <svg width="18" height="18" viewBox="0 0 48 48" aria-hidden="true">
                <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
                <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/>
                <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/>
                <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
            </svg>
            <span>Login with Google</span>
        </a>

        <div style="margin-top: 22px; text-align: center; font-size: 14px; color: #63584F;">
            Belum punya akun?
            <a href="{{ route('register') }}" class="wabi-auth-link">Daftar di sini</a>
        </div>
    </div>
</div>
@endsection

@section('js')
<script>
function toggleAuthPwd(id) {
    var el = document.getElementById(id);
    if (el) el.type = el.type === 'password' ? 'text' : 'password';
}
</script>
@endsection
