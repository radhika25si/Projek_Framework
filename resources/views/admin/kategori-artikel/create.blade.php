@extends('layouts.admin.app')

@section('title', 'Tambah Kategori Artikel - Berkah Kue')

@section('content')
<div style="max-width: 800px; margin: 0 auto;">
    <div style="margin-bottom: 24px; display: flex; align-items: center; justify-content: space-between;">
        <div>
            <a href="{{ route('kategori-artikel.index') }}" style="color: #8C593B; text-decoration: none; font-size: 14px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; margin-bottom: 8px;">
                <i data-feather="arrow-left" style="width: 16px; height: 16px;"></i> Kembali ke Daftar
            </a>
            <h1 style="font-size: 24px; font-weight: 700; color: #2E1A0F; margin: 0;">Tambah Kategori Artikel</h1>
            <p style="color: #6C757D; font-size: 14px; margin: 4px 0 0 0;">
                Tambahkan kategori baru untuk mengelompokkan artikel.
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
        <form action="{{ route('kategori-artikel.store') }}" method="POST">
            @csrf

            <div style="margin-bottom: 20px;">
                <label for="nama_kategori" style="display: block; font-weight: 600; font-size: 14px; color: #2E1A0F; margin-bottom: 8px;">
                    Nama Kategori <span style="color: #DC3545;">*</span>
                </label>
                <input type="text" id="nama_kategori" name="nama_kategori" value="{{ old('nama_kategori') }}" required placeholder="Contoh: Tips & Trik Baking, Resep Kue Kering" 
                    style="width: 100%; padding: 12px 16px; border: 1px solid #D8CFC8; border-radius: 8px; font-size: 14px; background: #FAF8F5; outline: none;">
                <small style="color: #8C593B; font-size: 12px; margin-top: 4px; display: block;">Slug URL akan otomatis digenerate dari nama kategori.</small>
            </div>

            <div style="margin-bottom: 24px;">
                <label for="deskripsi" style="display: block; font-weight: 600; font-size: 14px; color: #2E1A0F; margin-bottom: 8px;">
                    Deskripsi Kategori
                </label>
                <textarea id="deskripsi" name="deskripsi" rows="4" placeholder="Jelaskan topik yang dibahas dalam kategori ini..." 
                    style="width: 100%; padding: 12px 16px; border: 1px solid #D8CFC8; border-radius: 8px; font-size: 14px; background: #FAF8F5; outline: none; font-family: inherit;">{{ old('deskripsi') }}</textarea>
            </div>

            <div style="display: flex; gap: 12px; justify-content: flex-end; border-top: 1px solid #EFEAE6; padding-top: 20px;">
                <a href="{{ route('kategori-artikel.index') }}" style="background: #EAE6E1; color: #5C4A3E; padding: 12px 20px; border-radius: 8px; text-decoration: none; font-size: 14px; font-weight: 600;">
                    Batal
                </a>
                <button type="submit" style="background: #8C593B; color: white; padding: 12px 24px; border: none; border-radius: 8px; font-weight: 600; font-size: 14px; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 10px rgba(140,89,59,0.2);">
                    <i data-feather="save" style="width: 16px; height: 16px;"></i> Simpan Kategori
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
