@extends('layouts.guest.app')

@section('title', 'Login - Berkah Kue')

@section('content')
<div class="container" style="max-width: 500px; padding-top: 35px; padding-bottom: 50px;">
    <div style="background: #FFFFFF; border-radius: 16px; padding: 36px 32px; box-shadow: 0 8px 28px rgba(46, 26, 15, 0.08); border: 1px solid #FDE68A;">

        {{-- Header Form --}}
        <div style="text-align: center; margin-bottom: 26px;">
            <img src="{{ asset('assets/images/Mentahan logo .jpeg') }}" alt="Logo Berkah Kue"
                style="width: 68px; height: 68px; object-fit: contain; border-radius: 50%; margin-bottom: 12px; box-shadow: 0 4px 12px rgba(146, 64, 14, 0.18);">
            <h2 class="main-title" style="margin-bottom: 6px; font-size: 24px; color: #2E1A0F;">Masuk ke Berkah Kue</h2>
            <p style="color: #78350F; font-size: 14px; margin: 0;">Gunakan email dan password akun Anda</p>
        </div>

        {{-- Alert Sukses --}}
        @if (session('success'))
            <div role="alert" style="background-color: #ecfdf5; border-left: 4px solid #10b981; border-radius: 8px; padding: 14px 16px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; color: #065f46;">
                <i data-feather="check-circle" aria-hidden="true" style="width: 20px; height: 20px; flex-shrink: 0;"></i>
                <span style="font-weight: 500; font-size: 14px;">{{ session('success') }}</span>
            </div>
        @endif

        {{-- Alert Error / Validasi --}}
        @if (session('error') || $errors->any())
            <div role="alert" tabindex="-1" style="background-color: #fff1f2; border-left: 4px solid #DC2626; border-radius: 8px; padding: 14px 16px; margin-bottom: 20px; color: #991b1b;">
                <div style="display: flex; align-items: center; gap: 10px; font-weight: 600; font-size: 14px;">
                    <i data-feather="alert-circle" aria-hidden="true" style="width: 20px; height: 20px; flex-shrink: 0;"></i>
                    <span>{{ session('error') ?? 'Periksa kembali email dan password Anda.' }}</span>
                </div>
                @if ($errors->any())
                    <ul style="margin: 8px 0 0 28px; padding: 0; font-size: 13px; line-height: 1.5;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                @endif
            </div>
        @endif

        {{-- Form Login --}}
        <form action="{{ route('auth.login') }}" method="POST" novalidate>
            @csrf

            {{-- Email --}}
            <div style="margin-bottom: 18px;">
                <label for="email" class="form-label" style="font-weight: 600; font-size: 14px; margin-bottom: 8px; display: block; color: #2E1A0F;">
                    Alamat Email <span style="color: #DC2626;">*</span>
                </label>
                <input type="email"
                       id="email"
                       name="email"
                       class="form-input"
                       value="{{ old('email') }}"
                       placeholder="contoh@berkahkue.com"
                       autocomplete="email"
                       required
                       autofocus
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
                           placeholder="Masukkan password"
                           autocomplete="current-password"
                           required
                           style="width: 100%; padding: 11px 44px 11px 14px; border-radius: 8px; border: 1.5px solid {{ $errors->has('password') ? '#DC2626' : '#d1d5db' }}; font-size: 14px; background: #FAF8F5; color: #2E1A0F; box-sizing: border-box;">
                    <button type="button"
                            onclick="togglePasswordVisibility('password', this)"
                            aria-label="Tampilkan atau sembunyikan password"
                            style="position: absolute; right: 6px; width: 36px; height: 36px; border: none; background: transparent; color: #78350F; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; border-radius: 6px;">
                        <i data-feather="eye" aria-hidden="true" style="width: 18px; height: 18px;"></i>
                    </button>
                </div>
                @error('password')
                    <small style="color: #DC2626; font-size: 12px; margin-top: 5px; display: block;">{{ $message }}</small>
                @enderror
            </div>

            {{-- Remember Me & Lupa Password --}}
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; gap: 12px; flex-wrap: wrap;">
                <label for="remember" style="display: inline-flex; align-items: center; gap: 8px; font-size: 13px; color: #475569; cursor: pointer;">
                    <input type="checkbox" id="remember" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}
                           style="width: 16px; height: 16px; accent-color: #92400E; cursor: pointer;">
                    <span>Ingat saya</span>
                </label>
                <a href="{{ route('password.request') }}" style="font-size: 13px; font-weight: 600; color: #92400E; text-decoration: none;">
                    Lupa Password?
                </a>
            </div>

            {{-- Tombol Submit --}}
            <button type="submit" class="primary-default-btn"
                style="width: 100%; min-height: 44px; padding: 12px; border-radius: 8px; font-weight: 600; font-size: 15px; border: none; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px; background: #92400E; color: #FFFFFF; transition: background 0.2s ease;">
                <i data-feather="log-in" aria-hidden="true" style="width: 18px; height: 18px;"></i>
                <span>Masuk</span>
            </button>
        </form>

        {{-- Footer Form --}}
        <div style="margin-top: 22px; text-align: center; font-size: 14px; color: #78350F;">
            Belum punya akun?
            <a href="{{ route('register') }}" style="color: #92400E; font-weight: 700; text-decoration: underline;">Daftar di sini</a>
        </div>
    </div>
</div>

<script>
function togglePasswordVisibility(inputId, btn) {
    var input = document.getElementById(inputId);
    if (!input) return;
    var isHidden = input.type === 'password';
    input.type = isHidden ? 'text' : 'password';
    btn.setAttribute('aria-label', isHidden ? 'Sembunyikan password' : 'Tampilkan password');
}
</script>
@endsection
