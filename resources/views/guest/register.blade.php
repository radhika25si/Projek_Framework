@extends('layouts.guest.app')

@section('title', 'Register - Berkah Kue')

@section('content')
<div class="container" style="max-width: 600px; padding-top: 35px; padding-bottom: 50px;">
    {{-- Card Register --}}
    <div style="background: #FFFFFF; border-radius: 16px; padding: 35px 30px; box-shadow: 0 4px 20px rgba(46, 26, 15, 0.08); border: 1px solid rgba(140, 89, 59, 0.12);">
        
        {{-- Header Form --}}
        <div style="text-align: center; margin-bottom: 25px;">
            <img src="{{ asset('assets/images/Mentahan logo .jpeg') }}" alt="Logo Berkah Kue"
                style="width: 65px; height: 65px; object-fit: contain; border-radius: 50%; margin-bottom: 12px; box-shadow: 0 2px 10px rgba(232, 117, 26, 0.2);">
            <h2 class="main-title" style="margin-bottom: 6px; font-size: 24px;">Pendaftaran Akun Baru</h2>
            <p style="color: #8C593B; font-size: 14px;">Lengkapi data di bawah ini untuk membuat akun baru</p>
        </div>

        {{-- Form Register --}}
        <form action="{{ route('register.submit') }}" method="POST">
            @csrf

            {{-- Inputan: Name --}}
            <div style="margin-bottom: 16px;">
                <label for="name" class="form-label" style="font-weight: 600; font-size: 14px; margin-bottom: 8px; display: block; color: #2E1A0F;">
                    Name <span style="color: #e11d48;">*</span>
                </label>
                <input type="text" 
                       id="name" 
                       name="name" 
                       class="form-input" 
                       value="{{ old('name') }}" 
                       placeholder="Masukkan nama lengkap Anda" 
                       required 
                       autofocus 
                       style="width: 100%; padding: 10px 14px; border-radius: 8px; border: 1px solid #d1d5db; font-size: 14px;">
                @error('name')
                    <small style="color: #e11d48; font-size: 12px; margin-top: 4px; display: block;">{{ $message }}</small>
                @enderror
            </div>

            {{-- Inputan: Email --}}
            <div style="margin-bottom: 16px;">
                <label for="email" class="form-label" style="font-weight: 600; font-size: 14px; margin-bottom: 8px; display: block; color: #2E1A0F;">
                    Email <span style="color: #e11d48;">*</span>
                </label>
                <input type="email" 
                       id="email" 
                       name="email" 
                       class="form-input" 
                       value="{{ old('email') }}" 
                       placeholder="contoh@domain.com" 
                       required 
                       style="width: 100%; padding: 10px 14px; border-radius: 8px; border: 1px solid #d1d5db; font-size: 14px;">
                @error('email')
                    <small style="color: #e11d48; font-size: 12px; margin-top: 4px; display: block;">{{ $message }}</small>
                @enderror
            </div>

            {{-- Inputan: Password --}}
            <div style="margin-bottom: 16px;">
                <label for="password" class="form-label" style="font-weight: 600; font-size: 14px; margin-bottom: 8px; display: block; color: #2E1A0F;">
                    Password <span style="color: #e11d48;">*</span>
                </label>
                <input type="password" 
                       id="password" 
                       name="password" 
                       class="form-input" 
                       placeholder="Minimal 8 karakter" 
                       required 
                       style="width: 100%; padding: 10px 14px; border-radius: 8px; border: 1px solid #d1d5db; font-size: 14px;">
                @error('password')
                    <small style="color: #e11d48; font-size: 12px; margin-top: 4px; display: block;">{{ $message }}</small>
                @enderror
            </div>

            {{-- Inputan: Confirm Password --}}
            <div style="margin-bottom: 24px;">
                <label for="password_confirmation" class="form-label" style="font-weight: 600; font-size: 14px; margin-bottom: 8px; display: block; color: #2E1A0F;">
                    Confirm Password <span style="color: #e11d48;">*</span>
                </label>
                <input type="password" 
                       id="password_confirmation" 
                       name="password_confirmation" 
                       class="form-input" 
                       placeholder="Ulangi password di atas" 
                       required 
                       style="width: 100%; padding: 10px 14px; border-radius: 8px; border: 1px solid #d1d5db; font-size: 14px;">
            </div>

            {{-- Tombol Submit --}}
            <button type="submit" class="primary-default-btn" style="width: 100%; padding: 12px; border-radius: 8px; font-weight: 600; font-size: 15px; border: none; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px;">
                <i data-feather="user-plus" style="width: 18px; height: 18px;"></i> Daftar Sekarang
            </button>
        </form>

        {{-- Footer Form --}}
        <div style="margin-top: 22px; text-align: center; font-size: 14px; color: #8C593B;">
            Sudah memiliki akun? 
            <a href="{{ url('/auth') }}" style="color: #E8751A; font-weight: 600; text-decoration: none;">Login di sini</a>
        </div>
    </div>
</div>
@endsection
