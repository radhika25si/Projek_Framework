@extends('layouts.admin.app')

@section('title', 'Daftar Kategori Kue | Berkah Kue Admin')

@section('content')
<main class="main" id="skip-target">
    <div class="container wabi-page-wrap">
        <div class="wabi-page-header">
            <div>
                <h1 class="main-title" style="margin-bottom: 5px;">Daftar Kategori Kue</h1>
                <p class="wabi-page-subtitle">Kelola kelompok dan kategori produk kue di Berkah Kue</p>
            </div>
            <div>
                <a href="{{ route('kategori.create') }}" class="primary-default-btn" style="padding: 12px 22px; font-size: 14px;">
                    <i data-feather="plus" aria-hidden="true" style="width: 18px; height: 18px;"></i>
                    <span>Tambah Kategori</span>
                </a>
            </div>
        </div>

        <x-alert />

        <div class="wabi-card">
            <div class="users-table table-wrapper" style="box-shadow: none !important; border: none !important;">
                <table class="posts-table wabi-table" style="width: 100%;">
                    <thead>
                        <tr class="users-table-info">
                            <th style="width: 60px; text-align: center;">No</th>
                            <th style="width: 140px;">Kode Kategori</th>
                            <th>Nama Kategori</th>
                            <th>Deskripsi</th>
                            <th style="width: 120px; text-align: center;">Status</th>
                            <th style="text-align: center; width: 120px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($dataKategori as $item)
                            <tr>
                                <td style="text-align: center; font-weight: 500; color: #63584F;">
                                    {{ $loop->iteration }}
                                </td>
                                <td>
                                    <span style="display: inline-block; background: #FAF9F6; border: 1px solid #E6E0D9; padding: 4px 10px; border-radius: 6px; font-weight: 600; font-size: 12px; color: #63584F;">
                                        {{ $item->kode_kategori }}
                                    </span>
                                </td>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 10px;">
                                        <div style="width: 36px; height: 36px; border-radius: 8px; background: #FBF3E8; color: #9A5612; border: 1px solid #E6E0D9; display: flex; align-items: center; justify-content: center;">
                                            <i data-feather="tag" aria-hidden="true" style="width: 18px; height: 18px;"></i>
                                        </div>
                                        <div>
                                            <strong style="color: #482A1B; font-size: 14px;">{{ $item->nama_kategori }}</strong>
                                            <div class="wabi-id-sub">ID: #KTG-{{ str_pad($item->kategori_id, 3, '0', STR_PAD_LEFT) }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td style="color: #63584F; font-size: 14px; max-width: 280px;">
                                    {{ $item->deskripsi ?: '-' }}
                                </td>
                                <td style="text-align: center;">
                                    <x-status-badge :status="$item->status" />
                                </td>
                                <td style="text-align: center;">
                                    <div style="display: inline-flex; gap: 8px;">
                                        <a href="{{ route('kategori.edit', $item->kategori_id) }}" class="wabi-action-edit" title="Edit Kategori" aria-label="Edit kategori {{ $item->nama_kategori }}">
                                            <i data-feather="edit-2" aria-hidden="true" style="width: 15px; height: 15px;"></i>
                                        </a>
                                        <form action="{{ route('kategori.destroy', $item->kategori_id) }}" method="POST" style="display: inline-block; margin: 0;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="wabi-action-delete" title="Hapus Kategori" aria-label="Hapus kategori {{ $item->nama_kategori }}">
                                                <i data-feather="trash-2" aria-hidden="true" style="width: 15px; height: 15px;"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 40px 20px; color: #63584F;">
                                    <i data-feather="tag" aria-hidden="true" style="width: 44px; height: 44px; stroke-width: 1.5; margin-bottom: 12px;"></i>
                                    @if(request('q'))
                                        <p style="font-weight: 600; font-size: 15px; margin-bottom: 6px; color: var(--wabi-chestnut);">Kategori "{{ request('q') }}" tidak ditemukan</p>
                                        <p class="wabi-page-subtitle" style="margin-bottom: 10px;">Coba kata kunci lain atau tampilkan semua kategori.</p>
                                        <a href="{{ route('kategori.index') }}" class="wabi-btn-outline" style="padding: 8px 18px; font-size: 13px; margin-top: 4px;">
                                            Reset Pencarian
                                        </a>
                                    @else
                                        <p style="font-weight: 600; font-size: 15px; margin-bottom: 6px; color: var(--wabi-chestnut);">Belum ada data kategori</p>
                                        <p class="wabi-page-subtitle" style="margin-bottom: 10px;">Buat kategori pertama untuk mengelompokkan produk kue Anda.</p>
                                        <a href="{{ route('kategori.create') }}" class="primary-default-btn" style="padding: 8px 18px; font-size: 13px; margin-top: 4px;">
                                            <i data-feather="plus" aria-hidden="true" style="width: 14px; height: 14px;"></i> Tambah Kategori
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>
@endsection
