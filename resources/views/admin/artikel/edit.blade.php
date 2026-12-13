@extends('layouts.admin.app')

@section('title', 'Edit Artikel | Berkah Kue Admin')

@section('content')
<main class="main" id="skip-target">
<div class="container wabi-page-wrap" style="max-width: 900px;">
    <div class="wabi-page-header">
        <div>
            <a href="{{ route('artikel.index') }}" style="color: #9A5612; text-decoration: none; font-size: 14px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; margin-bottom: 8px;">
                <i data-feather="arrow-left" aria-hidden="true" style="width: 16px; height: 16px;"></i> Kembali ke Daftar Artikel
            </a>
            <h1 class="main-title" style="font-size: 24px; margin: 0;">Edit Artikel</h1>
            <p class="wabi-page-subtitle" style="margin-top: 4px;">
                Edit informasi artikel blog Berkah Kue.
            </p>
        </div>
    </div>

    @if ($errors->any())
        <div class="wabi-flash-error" role="alert">
            <ul style="margin: 0; padding-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="wabi-card" style="padding: 28px;">
        <form action="{{ route('artikel.update', $artikel->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div>
                    <label for="judul" style="display: block; font-weight: 600; font-size: 14px; color: #482A1B; margin-bottom: 8px;">
                        Judul Artikel <span style="color: #DC2626;">*</span>
                    </label>
                    <input type="text" id="judul" name="judul" value="{{ old('judul', $artikel->judul) }}" required class="wabi-input" style="padding: 12px 16px;">
                </div>

                <div>
                    <label for="kategori_artikel_id" style="display: block; font-weight: 600; font-size: 14px; color: #482A1B; margin-bottom: 8px;">
                        Kategori Artikel <span style="color: #DC2626;">*</span>
                    </label>
                    <select id="kategori_artikel_id" name="kategori_artikel_id" required class="wabi-input" style="padding: 12px 16px;">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($kategoriList as $kat)
                            <option value="{{ $kat->id }}" {{ old('kategori_artikel_id', $artikel->kategori_artikel_id) == $kat->id ? 'selected' : '' }}>
                                {{ $kat->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div style="margin-bottom: 20px;">
                <label for="ringkasan" style="display: block; font-weight: 600; font-size: 14px; color: #482A1B; margin-bottom: 8px;">
                    Ringkasan Singkat
                </label>
                <textarea id="ringkasan" name="ringkasan" rows="2" class="wabi-input" style="padding: 12px 16px;">{{ old('ringkasan', $artikel->ringkasan) }}</textarea>
            </div>

            <div style="margin-bottom: 20px;">
                <label for="konten" style="display: block; font-weight: 600; font-size: 14px; color: #482A1B; margin-bottom: 8px;">
                    Isi Konten Artikel Lengkap <span style="color: #DC2626;">*</span>
                </label>
                <textarea id="konten" name="konten" rows="8" required class="wabi-input" style="padding: 12px 16px;">{{ old('konten', $artikel->konten) }}</textarea>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px; margin-bottom: 24px;">
                <div>
                    <label for="penulis" style="display: block; font-weight: 600; font-size: 14px; color: #482A1B; margin-bottom: 8px;">
                        Nama Penulis <span style="color: #DC2626;">*</span>
                    </label>
                    <input type="text" id="penulis" name="penulis" value="{{ old('penulis', $artikel->penulis) }}" required class="wabi-input" style="padding: 12px 16px;">
                </div>

                <div>
                    <label for="status" style="display: block; font-weight: 600; font-size: 14px; color: #482A1B; margin-bottom: 8px;">
                        Status Publikasi <span style="color: #DC2626;">*</span>
                    </label>
                    <select id="status" name="status" required class="wabi-input" style="padding: 12px 16px;">
                        <option value="Publish" {{ old('status', $artikel->status) == 'Publish' ? 'selected' : '' }}>Publish (Tampil di Guest)</option>
                        <option value="Draft" {{ old('status', $artikel->status) == 'Draft' ? 'selected' : '' }}>Draft (Hanya di Admin)</option>
                    </select>
                </div>

                <div>
                    <label for="gambar" style="display: block; font-weight: 600; font-size: 14px; color: #482A1B; margin-bottom: 8px;">
                        Ganti Cover (Opsional)
                    </label>
                    <input type="file" id="gambar" name="gambar" accept="image/*" class="wabi-input" style="padding: 9px 14px;">
                    @if($artikel->gambar)
                        <small style="color: #63584F; font-size: 12px; margin-top: 4px; display: block;">File saat ini: <a href="{{ asset($artikel->gambar) }}" target="_blank" style="color: #9A5612;">Lihat Cover</a></small>
                    @endif
                </div>
            </div>

            <div style="display: flex; gap: 12px; justify-content: flex-end; border-top: 1px solid #E6E0D9; padding-top: 20px;">
                <a href="{{ route('artikel.index') }}" class="wabi-btn-outline" style="padding: 12px 20px; font-size: 14px;">
                    Batal
                </a>
                <button type="submit" class="primary-default-btn" style="padding: 12px 24px; font-size: 14px;">
                    <i data-feather="save" aria-hidden="true" style="width: 16px; height: 16px;"></i>
                    <span>Update Artikel</span>
                </button>
            </div>
        </form>
    </div>
</div>
</main>
@endsection
