@extends('layouts.admin.app')

@section('title', 'Daftar Kue / Produk | Berkah Kue Admin')

@section('content')
<main class="main" id="skip-target">
    <div class="container wabi-page-wrap">
        <div class="wabi-page-header">
            <div>
                <h1 class="main-title" style="margin-bottom: 5px;">Daftar Kue / Produk</h1>
                <p class="wabi-page-subtitle">Kelola stok, harga, dan informasi produk kue Berkah Kue</p>
            </div>
            <div>
                <a href="{{ route('produk.create') }}" class="primary-default-btn" style="padding: 12px 22px; font-size: 14px;">
                    <i data-feather="plus" aria-hidden="true" style="width: 18px; height: 18px;"></i>
                    <span>Tambah Produk</span>
                </a>
            </div>
        </div>

        <x-alert />

        <div class="wabi-card">
            <div class="users-table table-wrapper" style="box-shadow: none !important; border: none !important;">
                <table class="posts-table wabi-table" style="width: 100%;">
                    <thead>
                        <tr class="users-table-info">
                            <th style="width: 50px; text-align: center;">No</th>
                            <th style="width: 120px;">Kode</th>
                            <th>Nama Kue</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th style="text-align: center;">Stok</th>
                            <th>Satuan</th>
                            <th style="text-align: center; width: 120px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($dataProduk as $item)
                            <tr>
                                <td style="text-align: center; font-weight: 500; color: #63584F;">
                                    {{ $loop->iteration }}
                                </td>
                                <td>
                                    <span style="display: inline-block; background: #FAF9F6; border: 1px solid #E6E0D9; padding: 4px 8px; border-radius: 6px; font-weight: 600; font-size: 12px; color: #63584F;">
                                        {{ $item->kode_produk }}
                                    </span>
                                </td>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 10px;">
                                        @if ($item->images->first())
                                            <img src="{{ asset('storage/' . $item->images->first()->image_path) }}" alt="{{ $item->nama_produk }}" width="44" height="44" style="width: 44px; height: 44px; border-radius: 8px; object-fit: cover; border: 1px solid #E6E0D9;">
                                        @else
                                            <div style="width: 44px; height: 44px; border-radius: 8px; background: #FBF3E8; color: #9A5612; border: 1px solid #E6E0D9; display: flex; align-items: center; justify-content: center;">
                                                <i data-feather="box" aria-hidden="true" style="width: 18px; height: 18px;"></i>
                                            </div>
                                        @endif
                                        <div>
                                            <strong style="color: #482A1B; font-size: 14px;">{{ $item->nama_produk }}</strong>
                                            <div class="wabi-id-sub" style="display: flex; align-items: center; gap: 6px; margin-top: 2px;">
                                                <span>ID: #PRD-{{ str_pad($item->produk_id, 4, '0', STR_PAD_LEFT) }}</span>
                                                <span style="background: #EAF2ED; color: #385B47; border: 1px solid #C6DFCE; padding: 1px 7px; border-radius: 999px; font-size: 11px; font-weight: 600;">
                                                    {{ $item->images->count() }} foto
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="wabi-cat-pill">{{ $item->kategori }}</span>
                                </td>
                                <td style="font-weight: 700; color: #482A1B; font-size: 14px;">
                                    Rp {{ number_format($item->harga, 0, ',', '.') }}
                                </td>
                                <td style="text-align: center;">
                                    @if ($item->stok > 10)
                                        <span class="badge-active">{{ $item->stok }}</span>
                                    @elseif ($item->stok > 0)
                                        <span class="badge-pending">{{ $item->stok }} (Menipis)</span>
                                    @else
                                        <span style="display: inline-flex; padding: 4px 10px; border-radius: 999px; font-size: 12px; font-weight: 600; color: #DC2626; background: #FEECEB; border: 1px solid #FECACA;">
                                            Habis
                                        </span>
                                    @endif
                                </td>
                                <td style="color: #63584F; font-size: 13px;">
                                    {{ $item->satuan }}
                                </td>
                                <td style="text-align: center;">
                                    <div style="display: inline-flex; gap: 8px;">
                                        <a href="{{ route('produk.edit', $item->produk_id) }}" class="wabi-action-edit" title="Edit Produk" aria-label="Edit produk {{ $item->nama_produk }}">
                                            <i data-feather="edit-2" aria-hidden="true" style="width: 15px; height: 15px;"></i>
                                        </a>
                                        <form action="{{ route('produk.destroy', $item->produk_id) }}" method="POST" style="display: inline-block; margin: 0;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="wabi-action-delete" title="Hapus Produk" aria-label="Hapus produk {{ $item->nama_produk }}">
                                                <i data-feather="trash-2" aria-hidden="true" style="width: 15px; height: 15px;"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" style="text-align: center; padding: 40px 20px; color: #63584F;">
                                    <i data-feather="box" aria-hidden="true" style="width: 44px; height: 44px; stroke-width: 1.5; margin-bottom: 12px;"></i>
                                    @if(request('q'))
                                        <p style="font-weight: 600; font-size: 15px; margin-bottom: 6px; color: var(--wabi-chestnut);">Produk "{{ request('q') }}" tidak ditemukan</p>
                                        <p class="wabi-page-subtitle" style="margin-bottom: 10px;">Coba kata kunci lain atau tampilkan semua produk.</p>
                                        <a href="{{ route('produk.index') }}" class="wabi-btn-outline" style="padding: 8px 18px; font-size: 13px; margin-top: 4px;">
                                            Reset Pencarian
                                        </a>
                                    @else
                                        <p style="font-weight: 600; font-size: 15px; margin-bottom: 6px; color: var(--wabi-chestnut);">Belum ada data produk kue</p>
                                        <p class="wabi-page-subtitle" style="margin-bottom: 10px;">Tambahkan menu kue pertama agar katalog produk mulai terisi.</p>
                                        <a href="{{ route('produk.create') }}" class="primary-default-btn" style="padding: 8px 18px; font-size: 13px; margin-top: 4px;">
                                            <i data-feather="plus" aria-hidden="true" style="width: 14px; height: 14px;"></i> Tambah Produk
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
