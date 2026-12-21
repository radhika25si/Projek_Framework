@extends('layouts.admin.app')

@section('title', 'Kategori Artikel | Berkah Kue Admin')

@section('content')
<main class="main" id="skip-target">
    <div class="container wabi-page-wrap">
        <div class="wabi-page-header">
            <div>
                <h1 class="main-title" style="margin-bottom: 5px;">Kategori Artikel</h1>
                <p class="wabi-page-subtitle">Kelola kategori artikel &amp; blog edukasi Berkah Kue.</p>
            </div>
            <div>
                <a href="{{ route('kategori-artikel.create') }}" class="primary-default-btn" style="padding: 12px 22px; font-size: 14px;">
                    <i data-feather="plus" aria-hidden="true" style="width: 18px; height: 18px;"></i>
                    <span>Tambah Kategori</span>
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="wabi-flash-success" role="status">
                <i data-feather="check-circle" aria-hidden="true" style="width: 20px; height: 20px;"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="wabi-flash-error" role="alert">
                <i data-feather="alert-circle" aria-hidden="true" style="width: 18px; height: 18px;"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        {{-- Filter --}}
        <div class="wabi-card" style="padding: 18px 20px; margin-bottom: 20px;">
            <form action="{{ route('kategori-artikel.index') }}" method="GET" data-loading-form style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
                <div style="flex: 1; min-width: 260px; position: relative;">
                    <i data-feather="search" aria-hidden="true" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); width: 16px; height: 16px; color: #63584F;"></i>
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama kategori atau deskripsi..."
                        aria-label="Cari kategori artikel" class="wabi-input" style="padding-left: 40px;">
                </div>
                <button type="submit" class="wabi-btn-filter">
                    <i data-feather="filter" aria-hidden="true" style="width: 14px; height: 14px;"></i>
                    <span>Filter</span>
                </button>
                @if(request('q'))
                    <a href="{{ route('kategori-artikel.index') }}" class="wabi-btn-outline" style="padding: 10px 16px; font-size: 14px;">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        {{-- Table Data Kategori Artikel --}}
        <div class="wabi-card">
            <div class="users-table table-wrapper" style="box-shadow: none !important; border: none !important;">
                <table class="posts-table wabi-table" style="width: 100%;">
                    <thead>
                        <tr class="users-table-info">
                            <th style="width: 60px; text-align: center;">No</th>
                            <th>Nama Kategori</th>
                            <th>Slug</th>
                            <th>Deskripsi</th>
                            <th style="text-align: center;">Jumlah Artikel</th>
                            <th style="width: 120px; text-align: center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($dataKategori as $index => $item)
                            <tr>
                                <td style="text-align: center; font-weight: 500; color: #63584F;">
                                    {{ $dataKategori->firstItem() + $index }}
                                </td>
                                <td style="font-weight: 700; color: #482A1B;">
                                    {{ $item->nama_kategori }}
                                </td>
                                <td>
                                    <code style="background: #FBF3E8; color: #9A5612; padding: 3px 8px; border-radius: 6px; font-size: 12px; border: 1px solid #E6E0D9;">{{ $item->slug }}</code>
                                </td>
                                <td style="color: #63584F; max-width: 280px;">
                                    {{ $item->deskripsi ?: '-' }}
                                </td>
                                <td style="text-align: center;">
                                    <span class="{{ ($item->total_artikel ?? 0) > 0 ? 'badge-active' : '' }}"
                                        style="{{ ($item->total_artikel ?? 0) == 0 ? 'background: #EFECE6; color: #63584F; padding: 4px 10px; border-radius: 999px; font-size: 12px; font-weight: 600;' : '' }}">
                                        {{ $item->total_artikel ?? 0 }} Artikel
                                    </span>
                                </td>
                                <td style="text-align: center;">
                                    <div style="display: inline-flex; gap: 8px;">
                                        <a href="{{ route('kategori-artikel.edit', $item->id) }}" class="wabi-action-edit" title="Edit Kategori" aria-label="Edit kategori {{ $item->nama_kategori }}">
                                            <i data-feather="edit-2" aria-hidden="true" style="width: 15px; height: 15px;"></i>
                                        </a>
                                        <form action="{{ route('kategori-artikel.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ini?');" style="display: inline; margin: 0;">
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
                                <td colspan="6" style="padding: 40px; text-align: center; color: #63584F;">
                                    <i data-feather="inbox" aria-hidden="true" style="width: 44px; height: 44px; stroke-width: 1.5; margin-bottom: 10px;"></i>
                                    @if(request('q'))
                                        <p style="margin: 0 0 6px; font-size: 15px; font-weight: 600; color: var(--wabi-chestnut);">Kategori "{{ request('q') }}" tidak ditemukan.</p>
                                        <p class="wabi-page-subtitle" style="margin-bottom: 12px;">Ubah kata kunci pencarian atau reset filter untuk melihat semua kategori.</p>
                                        <a href="{{ route('kategori-artikel.index') }}" class="wabi-btn-outline" style="padding: 8px 18px; font-size: 13px;">
                                            Reset Filter
                                        </a>
                                    @else
                                        <p style="margin: 0 0 6px; font-size: 15px; font-weight: 600; color: var(--wabi-chestnut);">Belum ada data kategori artikel.</p>
                                        <p class="wabi-page-subtitle" style="margin-bottom: 12px;">Tambahkan kategori pertama untuk mengelompokkan artikel blog.</p>
                                        <a href="{{ route('kategori-artikel.create') }}" class="primary-default-btn" style="padding: 8px 18px; font-size: 13px;">
                                            <i data-feather="plus" aria-hidden="true" style="width: 14px; height: 14px;"></i> Tambah Kategori
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($dataKategori->hasPages())
                <div style="padding-top: 16px; border-top: 1px solid #E6E0D9; margin-top: 12px;">
                    {{ $dataKategori->links() }}
                </div>
            @endif
        </div>
    </div>
</main>
@endsection
