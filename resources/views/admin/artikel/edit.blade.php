@extends('layouts.admin.app')

@section('title', 'Edit Artikel - Berkah Kue')

@section('content')
<div style="max-width: 900px; margin: 0 auto;">
    <div style="margin-bottom: 24px; display: flex; align-items: center; justify-content: space-between;">
        <div>
            <a href="{{ route('artikel.index') }}" style="color: #8C593B; text-decoration: none; font-size: 14px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; margin-bottom: 8px;">
                <i data-feather="arrow-left" style="width: 16px; height: 16px;"></i> Kembali ke Daftar Artikel
            </a>
            <h1 style="font-size: 24px; font-weight: 700; color: #2E1A0F; margin: 0;">Edit Artikel</h1>
            <p style="color: #6C757D; font-size: 14px; margin: 4px 0 0 0;">
                Edit informasi artikel blog Berkah Kue.
            </p>
        </div>
    </div>

    @if ($errors->any())
        <div style="background: #FEECEB; border-left: 4px solid #DC3545; color: #A72828; padding: 12px 16px; border-radius: 6px; margin-bottom: 20px; font-size: 14px;">
            <ul style="margin: 0; padding-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div style="background: white; border-radius: 12px; padding: 28px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); border: 1px solid #EFEAE6;">
        <form action="{{ route('artikel.update', $artikel->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div>
                    <label for="judul" style="display: block; font-weight: 600; font-size: 14px; color: #2E1A0F; margin-bottom: 8px;">
                        Judul Artikel <span style="color: #DC3545;">*</span>
                    </label>
                    <input type="text" id="judul" name="judul" value="{{ old('judul', $artikel->judul) }}" required 
                        style="width: 100%; padding: 12px 16px; border: 1px solid #D8CFC8; border-radius: 8px; font-size: 14px; background: #FAF8F5; outline: none;">
                </div>

                <div>
                    <label for="kategori_artikel_id" style="display: block; font-weight: 600; font-size: 14px; color: #2E1A0F; margin-bottom: 8px;">
                        Kategori Artikel <span style="color: #DC3545;">*</span>
                    </label>
                    <select id="kategori_artikel_id" name="kategori_artikel_id" required 
                        style="width: 100%; padding: 12px 16px; border: 1px solid #D8CFC8; border-radius: 8px; font-size: 14px; background: #FAF8F5; outline: none; color: #333;">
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
                <label for="ringkasan" style="display: block; font-weight: 600; font-size: 14px; color: #2E1A0F; margin-bottom: 8px;">
                    Ringkasan Singkat
                </label>
                <textarea id="ringkasan" name="ringkasan" rows="2" 
                    style="width: 100%; padding: 12px 16px; border: 1px solid #D8CFC8; border-radius: 8px; font-size: 14px; background: #FAF8F5; outline: none; font-family: inherit;">{{ old('ringkasan', $artikel->ringkasan) }}</textarea>
            </div>

            <div style="margin-bottom: 20px;">
                <label for="konten" style="display: block; font-weight: 600; font-size: 14px; color: #2E1A0F; margin-bottom: 8px;">
                    Isi Konten Artikel Lengkap <span style="color: #DC3545;">*</span>
                </label>
                <textarea id="konten" name="konten" rows="8" required 
                    style="width: 100%; padding: 12px 16px; border: 1px solid #D8CFC8; border-radius: 8px; font-size: 14px; background: #FAF8F5; outline: none; font-family: inherit;">{{ old('konten', $artikel->konten) }}</textarea>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px; margin-bottom: 24px;">
                <div>
                    <label for="penulis" style="display: block; font-weight: 600; font-size: 14px; color: #2E1A0F; margin-bottom: 8px;">
                        Nama Penulis <span style="color: #DC3545;">*</span>
                    </label>
                    <input type="text" id="penulis" name="penulis" value="{{ old('penulis', $artikel->penulis) }}" required 
                        style="width: 100%; padding: 12px 16px; border: 1px solid #D8CFC8; border-radius: 8px; font-size: 14px; background: #FAF8F5; outline: none;">
                </div>

                <div>
                    <label for="status" style="display: block; font-weight: 600; font-size: 14px; color: #2E1A0F; margin-bottom: 8px;">
                        Status Publikasi <span style="color: #DC3545;">*</span>
                    </label>
                    <select id="status" name="status" required 
                        style="width: 100%; padding: 12px 16px; border: 1px solid #D8CFC8; border-radius: 8px; font-size: 14px; background: #FAF8F5; outline: none; color: #333;">
                        <option value="Publish" {{ old('status', $artikel->status) == 'Publish' ? 'selected' : '' }}>Publish (Tampil di Guest)</option>
                        <option value="Draft" {{ old('status', $artikel->status) == 'Draft' ? 'selected' : '' }}>Draft (Hanya di Admin)</option>
                    </select>
                </div>

                <div>
                    <label for="gambar" style="display: block; font-weight: 600; font-size: 14px; color: #2E1A0F; margin-bottom: 8px;">
                        Ganti Cover (Opsional)
                    </label>
                    <input type="file" id="gambar" name="gambar" accept="image/*" 
                        style="width: 100%; padding: 9px 14px; border: 1px solid #D8CFC8; border-radius: 8px; font-size: 13px; background: #FAF8F5; outline: none;">
                    @if($artikel->gambar)
                        <small style="color: #666; font-size: 12px; margin-top: 4px; display: block;">File saat ini: <a href="{{ asset($artikel->gambar) }}" target="_blank" style="color: #8C593B;">Lihat Cover</a></small>
                    @endif
                </div>
            </div>

            <div style="display: flex; gap: 12px; justify-content: flex-end; border-top: 1px solid #EFEAE6; padding-top: 20px;">
                <a href="{{ route('artikel.index') }}" style="background: #EAE6E1; color: #5C4A3E; padding: 12px 20px; border-radius: 8px; text-decoration: none; font-size: 14px; font-weight: 600;">
                    Batal
                </a>
                <button type="submit" style="background: #8C593B; color: white; padding: 12px 24px; border: none; border-radius: 8px; font-weight: 600; font-size: 14px; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 10px rgba(140,89,59,0.2);">
                    <i data-feather="save" style="width: 16px; height: 16px;"></i> Update Artikel
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
