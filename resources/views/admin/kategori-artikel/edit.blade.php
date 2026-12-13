@extends('layouts.admin.app')

@section('title', 'Edit Kategori Artikel | Berkah Kue Admin')

@section('content')
<main class="main" id="skip-target">
<div class="container wabi-page-wrap" style="max-width: 800px;">
    <div class="wabi-page-header">
        <div>
            <a href="{{ route('kategori-artikel.index') }}" style="color: #9A5612; text-decoration: none; font-size: 14px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; margin-bottom: 8px;">
                <i data-feather="arrow-left" aria-hidden="true" style="width: 16px; height: 16px;"></i> Kembali ke Daftar
            </a>
            <h1 class="main-title" style="font-size: 24px; margin: 0;">Edit Kategori Artikel</h1>
            <p class="wabi-page-subtitle" style="margin-top: 4px;">
                Edit informasi kategori artikel.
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
        <form action="{{ route('kategori-artikel.update', $kategori->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div style="margin-bottom: 20px;">
                <label for="nama_kategori" style="display: block; font-weight: 600; font-size: 14px; color: #482A1B; margin-bottom: 8px;">
                    Nama Kategori <span style="color: #DC2626;">*</span>
                </label>
                <input type="text" id="nama_kategori" name="nama_kategori" value="{{ old('nama_kategori', $kategori->nama_kategori) }}" required class="wabi-input" style="padding: 12px 16px;">
            </div>

            <div style="margin-bottom: 24px;">
                <label for="deskripsi" style="display: block; font-weight: 600; font-size: 14px; color: #482A1B; margin-bottom: 8px;">
                    Deskripsi Kategori
                </label>
                <textarea id="deskripsi" name="deskripsi" rows="4" class="wabi-input" style="padding: 12px 16px;">{{ old('deskripsi', $kategori->deskripsi) }}</textarea>
            </div>

            <div style="display: flex; gap: 12px; justify-content: flex-end; border-top: 1px solid #E6E0D9; padding-top: 20px;">
                <a href="{{ route('kategori-artikel.index') }}" class="wabi-btn-outline" style="padding: 12px 20px; font-size: 14px;">
                    Batal
                </a>
                <button type="submit" class="primary-default-btn" style="padding: 12px 24px; font-size: 14px;">
                    <i data-feather="save" aria-hidden="true" style="width: 16px; height: 16px;"></i>
                    <span>Update Kategori</span>
                </button>
            </div>
        </form>
    </div>
</div>
</main>
@endsection
