@extends('layouts.admin.app')

@section('title', 'Data Artikel | Berkah Kue Admin')

@section('content')
<main class="main" id="skip-target">
    <div class="container wabi-page-wrap">
        <div class="wabi-page-header">
            <div>
                <h1 class="main-title" style="margin-bottom: 5px;">Data Artikel</h1>
                <p class="wabi-page-subtitle">Kelola konten artikel edukasi &amp; tips kue untuk pembaca dan tamu.</p>
            </div>
            <div>
                <a href="{{ route('artikel.create') }}" class="primary-default-btn" style="padding: 12px 22px; font-size: 14px;">
                    <i data-feather="plus" aria-hidden="true" style="width: 18px; height: 18px;"></i>
                    <span>Tulis Artikel Baru</span>
                </a>
            </div>
        </div>

        <x-alert />

        {{-- Filter & Pencarian --}}
        <div class="wabi-card" style="padding: 18px 20px; margin-bottom: 20px;">
            <form action="{{ route('artikel.index') }}" method="GET" data-loading-form style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
                <div style="flex: 2; min-width: 240px; position: relative;">
                    <i data-feather="search" aria-hidden="true" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); width: 16px; height: 16px; color: #63584F;"></i>
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul, ringkasan, atau penulis..."
                        aria-label="Cari judul, ringkasan, atau penulis artikel"
                        class="wabi-input" style="padding-left: 40px;">
                </div>

                <div style="flex: 1; min-width: 180px;">
                    <select name="kategori_id" aria-label="Filter kategori artikel" class="wabi-input">
                        <option value="">-- Semua Kategori --</option>
                        @foreach($kategoriList as $kat)
                            <option value="{{ $kat->id }}" {{ request('kategori_id') == $kat->id ? 'selected' : '' }}>
                                {{ $kat->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div style="flex: 1; min-width: 150px;">
                    <select name="status" aria-label="Filter status artikel" class="wabi-input">
                        <option value="">-- Semua Status --</option>
                        <option value="Publish" {{ request('status') == 'Publish' ? 'selected' : '' }}>Publish</option>
                        <option value="Draft" {{ request('status') == 'Draft' ? 'selected' : '' }}>Draft</option>
                    </select>
                </div>

                <button type="submit" class="wabi-btn-filter">
                    <i data-feather="filter" aria-hidden="true" style="width: 14px; height: 14px;"></i>
                    <span>Filter</span>
                </button>
                @if(request('q') || request('kategori_id') || request('status'))
                    <a href="{{ route('artikel.index') }}" class="wabi-btn-outline" style="padding: 10px 16px; font-size: 14px;">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        {{-- Table Data Artikel --}}
        <div class="wabi-card">
            <div class="users-table table-wrapper" style="box-shadow: none !important; border: none !important;">
                <table class="posts-table wabi-table" style="width: 100%;">
                    <thead>
                        <tr class="users-table-info">
                            <th style="width: 60px; text-align: center;">No</th>
                            <th style="width: 90px;">Cover</th>
                            <th>Judul Artikel</th>
                            <th>Kategori</th>
                            <th>Penulis</th>
                            <th style="text-align: center;">Status</th>
                            <th style="width: 120px; text-align: center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($dataArtikel as $index => $item)
                            <tr>
                                <td style="text-align: center; font-weight: 500; color: #63584F;">
                                    {{ $dataArtikel->firstItem() + $index }}
                                </td>
                                <td>
                                    @if($item->gambar)
                                        <img src="{{ asset($item->gambar) }}" alt="{{ $item->judul }}" width="64" height="46"
                                            style="width: 64px; height: 46px; object-fit: cover; border-radius: 8px; border: 1px solid #E6E0D9;">
                                    @else
                                        <div style="width: 64px; height: 46px; background: var(--wabi-matcha-tint); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: var(--wabi-matcha); border: 1px solid var(--wabi-border);">
                                            <i data-feather="image" aria-hidden="true" style="width: 18px; height: 18px;"></i>
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <div style="font-weight: 700; color: #482A1B; margin-bottom: 3px;">
                                        {{ $item->judul }}
                                    </div>
                                    <div class="wabi-id-sub" style="max-width: 340px; line-height: 1.4;">
                                        {{ Str::limit($item->ringkasan, 75) }}
                                    </div>
                                </td>
                                <td>
                                    @if($item->kategori)
                                        <span class="wabi-cat-pill">
                                            {{ $item->kategori->nama_kategori }}
                                        </span>
                                    @else
                                        <span class="wabi-id-sub" style="font-style: italic;">Tanpa Kategori</span>
                                    @endif
                                </td>
                                <td style="color: #482A1B; font-size: 13px;">
                                    <div style="display: flex; align-items: center; gap: 6px;">
                                        <i data-feather="user" aria-hidden="true" style="width: 14px; height: 14px; color: #63584F;"></i>
                                        <span>{{ $item->penulis }}</span>
                                    </div>
                                </td>
                                <td style="text-align: center;">
                                    <x-status-badge :status="$item->status" />
                                </td>
                                <td style="text-align: center;">
                                    <div style="display: inline-flex; gap: 8px;">
                                        <a href="{{ route('artikel.edit', $item->id) }}" class="wabi-action-edit" title="Edit Artikel" aria-label="Edit artikel {{ $item->judul }}">
                                            <i data-feather="edit-2" aria-hidden="true" style="width: 15px; height: 15px;"></i>
                                        </a>
                                        <form action="{{ route('artikel.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus artikel ini?');" style="display: inline; margin: 0;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="wabi-action-delete" title="Hapus Artikel" aria-label="Hapus artikel {{ $item->judul }}">
                                                <i data-feather="trash-2" aria-hidden="true" style="width: 15px; height: 15px;"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" style="padding: 40px; text-align: center; color: #63584F;">
                                    <i data-feather="book-open" aria-hidden="true" style="width: 44px; height: 44px; stroke-width: 1.5; margin-bottom: 10px;"></i>
                                    @if(request('q') || request('kategori_id') || request('status'))
                                        <p style="margin: 0 0 6px; font-size: 15px; font-weight: 600; color: var(--wabi-chestnut);">Tidak ada artikel yang cocok dengan filter saat ini.</p>
                                        <p class="wabi-page-subtitle" style="margin-bottom: 12px;">Coba ubah kata kunci atau reset filter untuk melihat seluruh artikel.</p>
                                        <a href="{{ route('artikel.index') }}" class="wabi-btn-outline" style="padding: 8px 18px; font-size: 13px;">
                                            Reset Filter
                                        </a>
                                    @else
                                        <p style="margin: 0 0 6px; font-size: 15px; font-weight: 600; color: var(--wabi-chestnut);">Belum ada artikel yang ditambahkan.</p>
                                        <p class="wabi-page-subtitle" style="margin-bottom: 12px;">Mulai bagikan tips dan resep kue pertama untuk pengunjung Berkah Kue.</p>
                                        <a href="{{ route('artikel.create') }}" class="primary-default-btn" style="padding: 8px 18px; font-size: 13px;">
                                            <i data-feather="plus" aria-hidden="true" style="width: 14px; height: 14px;"></i> Tulis Artikel Baru
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($dataArtikel->hasPages())
                <div style="padding-top: 16px; border-top: 1px solid #E6E0D9; margin-top: 12px;">
                    {{ $dataArtikel->links() }}
                </div>
            @endif
        </div>
    </div>
</main>
@endsection
