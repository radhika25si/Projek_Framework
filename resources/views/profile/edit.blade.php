@extends(Auth::user()->role === 'Admin' ? 'layouts.admin.app' : 'layouts.guest.app')

@section('title', 'Update Photo Profile | Berkah Kue')

@section('content')
    <main class="main" id="skip-target" style="width: 100%;">
        <div class="container" style="max-width: 780px; padding-top: 25px; padding-bottom: 40px; margin: 0 auto;">

            {{-- Header Judul & Tombol Kembali --}}
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 12px;">
                <div>
                    <h2 class="main-title" style="margin-bottom: 5px; color: #482A1B;">Profil Saya &amp; Photo Profile</h2>
                    <p style="color: #63584F; font-size: 14px; margin: 0;">Perbarui foto profil akun <strong>{{ $user->email }}</strong> (Single File Upload)</p>
                </div>
                <div>
                    <a href="{{ Auth::user()->role === 'Admin' ? route('dashboard') : route('beranda') }}" class="secondary-default-btn"
                        style="text-decoration: none; display: inline-flex; align-items: center; gap: 6px; padding: 10px 18px; border-radius: 8px; font-weight: 500; background: #fff; border: 1px solid #E6E0D9; color: #482A1B;">
                        <i data-feather="arrow-left" style="width: 16px; height: 16px;"></i> Kembali
                    </a>
                </div>
            </div>

            {{-- Flash Message Success --}}
            @if (session('success'))
                <div style="background-color: #ecfdf5; border-left: 4px solid #10b981; border-radius: 8px; padding: 14px 18px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; color: #065f46;">
                    <i data-feather="check-circle" style="width: 20px; height: 20px; color: #10b981;"></i>
                    <span style="font-weight: 600; font-size: 14px;">{{ session('success') }}</span>
                </div>
            @endif

            {{-- Alert Error Validasi --}}
            @if ($errors->any())
                <div style="background-color: #fff1f2; border-left: 4px solid #e11d48; border-radius: 8px; padding: 14px 18px; margin-bottom: 20px; color: #be123c;">
                    <div style="font-weight: 600; margin-bottom: 6px; font-size: 14px;">Harap periksa kembali file yang diunggah:</div>
                    <ul style="margin: 0; padding-left: 20px; font-size: 13px; line-height: 1.6;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Card Profil --}}
            <div style="background: #ffffff; border-radius: 16px; box-shadow: 0 4px 20px rgba(72, 42, 27, 0.05); border: 1px solid #E6E0D9; padding: 32px 36px;">

                {{-- Preview Foto Profil Saat Ini --}}
                <div style="display: flex; align-items: center; gap: 24px; padding-bottom: 24px; margin-bottom: 24px; border-bottom: 1px solid #E6E0D9; flex-wrap: wrap;">
                    <div style="position: relative;">
                        <img
                            id="profilePreview"
                            src="{{ $user->profile_picture_url }}"
                            alt="Foto Profil {{ $user->name }}"
                            style="width: 112px; height: 112px; border-radius: 50%; object-fit: cover; border: 3px solid #D97706; box-shadow: 0 4px 12px rgba(72, 42, 27, 0.12);"
                        >
                    </div>
                    <div style="flex: 1; min-width: 200px;">
                        <h3 style="margin: 0 0 4px; font-size: 19px; color: #482A1B;">{{ $user->name }}</h3>
                        <p style="margin: 0 0 8px; font-size: 14px; color: #63584F;">{{ $user->email }}</p>
                        <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                            <span style="display: inline-block; padding: 3px 12px; border-radius: 999px; font-size: 12px; font-weight: 600; background: #EAF2ED; color: #385B47; border: 1px solid #C6DFCE;">
                                Role: {{ $user->role }}
                            </span>
                            @if ($user->profile_picture)
                                <span style="font-size: 12px; color: #63584F; background: #FAF9F6; padding: 3px 10px; border-radius: 6px; border: 1px solid #E6E0D9;">
                                    Path: {{ $user->profile_picture }}
                                </span>
                            @endif
                        </div>
                    </div>
                    @if ($user->profile_picture)
                        <form action="{{ route('profile.photo.destroy') }}" method="POST" onsubmit="return confirm('Hapus foto profil saat ini?');" style="margin: 0;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="background: #fff1f2; color: #be123c; border: 1px solid #fecdd3; padding: 8px 14px; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer;">
                                Hapus Foto
                            </button>
                        </form>
                    @endif
                </div>

                {{-- Form Upload Single File --}}
                <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PATCH')

                    <div style="margin-bottom: 20px;">
                        <label for="name" style="display: block; font-weight: 600; margin-bottom: 8px; color: #482A1B; font-size: 14px;">
                            Nama Lengkap <span style="color: #e11d48;">*</span>
                        </label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name', $user->name) }}"
                            required
                            style="width: 100%; padding: 12px 16px; border: 1.5px solid #e5e7eb; border-radius: 8px; font-size: 14px; background: #FAF9F6; color: #482A1B; box-sizing: border-box;"
                        >
                        @error('name')
                            <span style="color: #e11d48; font-size: 13px; margin-top: 6px; display: block;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div style="margin-bottom: 24px;">
                        <label for="profile_picture" style="display: block; font-weight: 600; margin-bottom: 8px; color: #482A1B; font-size: 14px;">
                            Pilih Photo Profile Baru <span style="color: #e11d48;">*</span>
                        </label>
                        <input
                            type="file"
                            id="profile_picture"
                            name="profile_picture"
                            accept="image/jpeg,image/png,image/jpg,image/webp"
                            onchange="previewSinglePhoto(event)"
                            style="width: 100%; padding: 12px 14px; border: 1.5px dashed {{ $errors->has('profile_picture') ? '#e11d48' : '#D6CFC7' }}; border-radius: 10px; font-size: 14px; background: #FAF9F6; color: #482A1B; box-sizing: border-box; cursor: pointer;"
                        >
                        <small style="display: block; margin-top: 6px; color: #63584F; font-size: 12px;">
                            Format yang didukung: JPG, JPEG, PNG, WEBP. Ukuran maksimal 2 MB. Foto lama akan otomatis diganti.
                        </small>
                        @error('profile_picture')
                            <span style="color: #e11d48; font-size: 13px; margin-top: 6px; display: block;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div style="display: flex; justify-content: flex-end; gap: 12px; padding-top: 16px; border-top: 1px solid #f3f4f6;">
                        <button type="submit" class="primary-default-btn"
                            style="display: inline-flex; align-items: center; gap: 8px; padding: 12px 24px; border-radius: 8px; font-weight: 600; font-size: 14px; background: #9A5612; color: #fff; border: none; cursor: pointer;">
                            <i data-feather="upload" style="width: 16px; height: 16px;"></i> Upload Photo Profile
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <script>
        function previewSinglePhoto(event) {
            const file = event.target.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = function (e) {
                document.getElementById('profilePreview').src = e.target.result;
            };
            reader.readAsDataURL(file);
        }
    </script>
@endsection
