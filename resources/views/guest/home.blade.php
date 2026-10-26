@extends('layouts.guest.app')

@section('title', 'Home - Berkah Kue')

@section('content')
<div class="container" style="padding-top: 25px; padding-bottom: 40px;">
    {{-- Hero Card Sambutan --}}
    <div style="background: linear-gradient(135deg, #FFFFFF 0%, #FFF8F0 100%); border-radius: 16px; padding: 40px; box-shadow: 0 4px 20px rgba(46, 26, 15, 0.06); border: 1px solid rgba(232, 117, 26, 0.15); margin-bottom: 30px;">
        <div style="max-width: 700px;">
            <span style="background-color: #FDF3EB; color: #E8751A; font-weight: 700; font-size: 13px; padding: 6px 14px; border-radius: 20px; display: inline-block; margin-bottom: 15px;">
                Selamat Datang di Berkah Kue 🍰
            </span>
            <h1 class="main-title" style="font-size: 32px; color: #2E1A0F; margin-bottom: 12px; line-height: 1.3;">
                Sistem Manajemen & Pemesanan Kue Homemade Berkualitas
            </h1>
            <p style="color: #8C593B; font-size: 16px; line-height: 1.6; margin-bottom: 25px;">
                Nikmati kemudahan eksplorasi menu roti dan kue premium. Silakan masuk atau buat akun baru untuk pengalaman terbaik.
            </p>
            <div style="display: flex; gap: 15px; flex-wrap: wrap;">
                <a href="{{ url('/auth') }}" class="primary-default-btn" style="text-decoration: none; display: inline-flex; align-items: center; gap: 8px; padding: 12px 24px; border-radius: 10px; font-weight: 600;">
                    <i data-feather="log-in" style="width: 18px; height: 18px;"></i> Masuk ke Akun
                </a>
                <a href="{{ url('/register') }}" class="secondary-default-btn" style="text-decoration: none; display: inline-flex; align-items: center; gap: 8px; padding: 12px 24px; border-radius: 10px; font-weight: 600;">
                    <i data-feather="user-plus" style="width: 18px; height: 18px;"></i> Daftar Sekarang
                </a>
            </div>
        </div>
    </div>

    {{-- Kartu Info Fitur Guest --}}
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 20px;">
        <div style="background: #FFFFFF; border-radius: 12px; padding: 25px; box-shadow: 0 2px 12px rgba(46, 26, 15, 0.05); border: 1px solid rgba(140, 89, 59, 0.1);">
            <div style="width: 48px; height: 48px; border-radius: 10px; background-color: #FDF3EB; display: flex; align-items: center; justify-content: center; margin-bottom: 15px;">
                <i data-feather="home" style="color: #E8751A; width: 24px; height: 24px;"></i>
            </div>
            <h3 style="font-size: 18px; font-weight: 700; color: #2E1A0F; margin-bottom: 8px;">Halaman Utama</h3>
            <p style="color: #8C593B; font-size: 14px; line-height: 1.5;">Halaman beranda publik dengan tampilan partial view yang terstruktur dan responsif.</p>
        </div>

        <div style="background: #FFFFFF; border-radius: 12px; padding: 25px; box-shadow: 0 2px 12px rgba(46, 26, 15, 0.05); border: 1px solid rgba(140, 89, 59, 0.1);">
            <div style="width: 48px; height: 48px; border-radius: 10px; background-color: #FDF3EB; display: flex; align-items: center; justify-content: center; margin-bottom: 15px;">
                <i data-feather="unlock" style="color: #E8751A; width: 24px; height: 24px;"></i>
            </div>
            <h3 style="font-size: 18px; font-weight: 700; color: #2E1A0F; margin-bottom: 8px;">Autentikasi Login</h3>
            <p style="color: #8C593B; font-size: 14px; line-height: 1.5;">Tersedia form login di route <code>/auth</code> dengan validasi username dan password.</p>
        </div>

        <div style="background: #FFFFFF; border-radius: 12px; padding: 25px; box-shadow: 0 2px 12px rgba(46, 26, 15, 0.05); border: 1px solid rgba(140, 89, 59, 0.1);">
            <div style="width: 48px; height: 48px; border-radius: 10px; background-color: #FDF3EB; display: flex; align-items: center; justify-content: center; margin-bottom: 15px;">
                <i data-feather="user-check" style="color: #E8751A; width: 24px; height: 24px;"></i>
            </div>
            <h3 style="font-size: 18px; font-weight: 700; color: #2E1A0F; margin-bottom: 8px;">Pendaftaran User</h3>
            <p style="color: #8C593B; font-size: 14px; line-height: 1.5;">Tersedia form registrasi di <code>/register</code> dengan input Name, Email, Password, dan Confirm Password.</p>
        </div>
    </div>
</div>
@endsection
