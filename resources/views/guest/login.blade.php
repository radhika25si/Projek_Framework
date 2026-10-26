@extends('layouts.guest.app')

@section('title', 'Login - Berkah Kue')

@section('content')
<div class="container" style="max-width: 520px; padding-top: 35px; padding-bottom: 50px;">
    {{-- Card Login --}}
    <div style="background: #FFFFFF; border-radius: 16px; padding: 35px 30px; box-shadow: 0 4px 20px rgba(46, 26, 15, 0.08); border: 1px solid rgba(140, 89, 59, 0.12);">

        {{-- Header Form --}}
        <div style="text-align: center; margin-bottom: 25px;">
            <img src="{{ asset('assets/images/Mentahan logo .jpeg') }}" alt="Logo Berkah Kue"
                style="width: 65px; height: 65px; object-fit: contain; border-radius: 50%; margin-bottom: 12px; box-shadow: 0 2px 10px rgba(232, 117, 26, 0.2);">
            <h2 class="main-title" style="margin-bottom: 6px; font-size: 24px;">Login Pengguna</h2>
            <p style="color: #8C593B; font-size: 14px;">Masukkan kredensial Anda untuk melanjutkan</p>
        </div>

        {{-- Alert Notifikasi Error (Untuk Soal 2) --}}
        @if (session('error'))
            <div style="background-color: #fff1f2; border-left: 4px solid #e11d48; border-radius: 8px; padding: 14px 18px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; color: #be123c;">
                <i data-feather="alert-circle" style="width: 20px; height: 20px; flex-shrink: 0;"></i>
                <span style="font-weight: 500; font-size: 14px;">{{ session('error') }}</span>
            </div>
        @endif

        @if (session('success'))
            <div style="background-color: #ecfdf5; border-left: 4px solid #10b981; border-radius: 8px; padding: 14px 18px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; color: #065f46;">
                <i data-feather="check-circle" style="width: 20px; height: 20px; flex-shrink: 0;"></i>
                <span style="font-weight: 500; font-size: 14px;">{{ session('success') }}</span>
            </div>
        @endif

        {{-- Form Login --}}
        <form action="{{ route('auth.login') }}" method="POST">
            @csrf

            {{-- Inputan: Username --}}
            <div style="margin-bottom: 18px;">
                <label for="username" class="form-label" style="font-weight: 600; font-size: 14px; margin-bottom: 8px; display: block; color: #2E1A0F;">
                    Username <span style="color: #e11d48;">*</span>
                </label>
                <input type="text"
                       id="username"
                       name="username"
                       class="form-input"
                       value="{{ old('username') }}"
                       placeholder="Masukkan username"
                       required
                       autofocus
                       style="width: 100%; padding: 10px 14px; border-radius: 8px; border: 1px solid #d1d5db; font-size: 14px;">
                @error('username')
                    <small style="color: #e11d48; font-size: 12px; margin-top: 4px; display: block;">{{ $message }}</small>
                @enderror
            </div>

            {{-- Inputan: Password --}}
            <div style="margin-bottom: 24px;">
                <label for="password" class="form-label" style="font-weight: 600; font-size: 14px; margin-bottom: 8px; display: block; color: #2E1A0F;">
                    Password <span style="color: #e11d48;">*</span>
                </label>
                <input type="password"
                       id="password"
                       name="password"
                       class="form-input"
                       placeholder="Masukkan password"
                       required
                       style="width: 100%; padding: 10px 14px; border-radius: 8px; border: 1px solid #d1d5db; font-size: 14px;">
                @error('password')
                    <small style="color: #e11d48; font-size: 12px; margin-top: 4px; display: block;">{{ $message }}</small>
                @enderror
            </div>

            {{-- Tombol Submit --}}
            <button type="submit" class="primary-default-btn" style="width: 100%; padding: 12px; border-radius: 8px; font-weight: 600; font-size: 15px; border: none; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px;">
                <i data-feather="log-in" style="width: 18px; height: 18px;"></i> Masuk
            </button>
        </form>

        {{-- Footer Form --}}
        <div style="margin-top: 22px; text-align: center; font-size: 14px; color: #8C593B;">
            Belum punya akun?
            <a href="{{ url('/register') }}" style="color: #E8751A; font-weight: 600; text-decoration: none;">Daftar di sini</a>
        </div>
    </div>
</div>
@endsection
