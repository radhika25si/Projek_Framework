@extends('layouts.guest.app')

@section('title', 'Pendaftaran Akun Baru - Berkah Kue')

@section('content')
<div style="width: 100%; max-width: 540px;">
    <div class="wabi-auth-card">
        <a href="{{ route('beranda') }}" class="wabi-auth-back">
            <i data-feather="arrow-left" aria-hidden="true" style="width: 16px; height: 16px;"></i>
            <span>Kembali ke Beranda</span>
        </a>

        <div style="text-align: center; margin-bottom: 24px;">
            <img src="{{ asset('assets/images/Mentahan logo .jpeg') }}" alt="Logo Berkah Kue" width="66" height="66"
                style="width: 66px; height: 66px; object-fit: contain; border-radius: 50%; margin-bottom: 12px; border: 2px solid #E6E0D9;">
            <h2 class="wabi-auth-title">Pendaftaran Akun Baru</h2>
            <p class="wabi-auth-sub">Lengkapi data di bawah ini untuk membuat akun baru</p>
        </div>

        <form action="{{ route('register.submit') }}" method="POST">
            @csrf

            <div style="margin-bottom: 16px;">
                <label for="name" class="wabi-auth-label">
                    Nama Lengkap <span style="color: #DC2626;">*</span>
                </label>
                <input type="text"
                       id="name"
                       name="name"
                       class="wabi-auth-input"
                       value="{{ old('name') }}"
                       placeholder="Masukkan nama lengkap Anda"
                       autocomplete="name"
                       required
                       autofocus>
                @error('name')
                    <small style="color: #DC2626; font-size: 12px; margin-top: 4px; display: block;">{{ $message }}</small>
                @enderror
            </div>

            <div style="margin-bottom: 16px;">
                <label for="email" class="wabi-auth-label">
                    Email <span style="color: #DC2626;">*</span>
                </label>
                <input type="email"
                       id="email"
                       name="email"
                       class="wabi-auth-input"
                       value="{{ old('email') }}"
                       placeholder="contoh@domain.com"
                       autocomplete="email"
                       required>
                @error('email')
                    <small style="color: #DC2626; font-size: 12px; margin-top: 4px; display: block;">{{ $message }}</small>
                @enderror
            </div>

            <div style="margin-bottom: 16px;">
                <label for="password" class="wabi-auth-label">
                    Password <span style="color: #DC2626;">*</span>
                </label>
                <input type="password"
                       id="password"
                       name="password"
                       class="wabi-auth-input"
                       placeholder="Minimal 8 karakter"
                       autocomplete="new-password"
                       required>
                @error('password')
                    <small style="color: #DC2626; font-size: 12px; margin-top: 4px; display: block;">{{ $message }}</small>
                @enderror
            </div>

            <div style="margin-bottom: 24px;">
                <label for="password_confirmation" class="wabi-auth-label">
                    Konfirmasi Password <span style="color: #DC2626;">*</span>
                </label>
                <input type="password"
                       id="password_confirmation"
                       name="password_confirmation"
                       class="wabi-auth-input"
                       placeholder="Ulangi password di atas"
                       autocomplete="new-password"
                       required>
            </div>

            <button type="submit" class="wabi-auth-submit">
                <i data-feather="user-plus" aria-hidden="true" style="width: 18px; height: 18px;"></i>
                <span>Daftar Sekarang</span>
            </button>
        </form>

        <div style="margin-top: 22px; text-align: center; font-size: 14px; color: #63584F;">
            Sudah memiliki akun?
            <a href="{{ route('login') }}" class="wabi-auth-link">Masuk di sini</a>
        </div>
    </div>
</div>
@endsection
