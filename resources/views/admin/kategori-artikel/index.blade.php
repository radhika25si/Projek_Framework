@extends('layouts.admin.app')

@section('title', 'Kategori Artikel - Berkah Kue')

@section('content')
<div class="header-container" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 15px;">
    <div>
        <h1 style="font-size: 24px; font-weight: 700; color: #2E1A0F; margin-bottom: 4px;">Kategori Artikel</h1>
        <p style="color: #6C757D; font-size: 14px; margin: 0;">
            Kelola kategori artikel & blog edukasi Berkah Kue.
        </p>
    </div>
    <div style="display: flex; gap: 10px; align-items: center;">
        <a href="{{ route('kategori-artikel.create') }}" style="background: linear-gradient(135deg, #8C593B, #A06847); color: white; padding: 10px 18px; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 14px; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 12px rgba(140, 89, 59, 0.2);">
            <i data-feather="plus" style="width: 16px; height: 16px;"></i> Tambah Kategori
        </a>
    </div>
</div>

@if(session('success'))
    <div style="background: #E8F8EE; border-left: 4px solid #28A745; color: #1E6B37; padding: 12px 16px; border-radius: 6px; margin-bottom: 20px; font-size: 14px; display: flex; align-items: center; gap: 10px;">
        <i data-feather="check-circle" style="width: 18px; height: 18px;"></i>
        <span>{{ session('success') }}</span>
    </div>
@endif

@if(session('error'))
    <div style="background: #FEECEB; border-left: 4px solid #DC3545; color: #A72828; padding: 12px 16px; border-radius: 6px; margin-bottom: 20px; font-size: 14px; display: flex; align-items: center; gap: 10px;">
        <i data-feather="alert-circle" style="width: 18px; height: 18px;"></i>
        <span>{{ session('error') }}</span>
    </div>
@endif

<!-- Card Search & Filter -->
<div style="background: white; border-radius: 12px; padding: 18px 20px; margin-bottom: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.04); border: 1px solid #EFEAE6;">
    <form action="{{ route('kategori-artikel.index') }}" method="GET" style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
        <div style="flex: 1; min-width: 260px; position: relative;">
            <i data-feather="search" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); width: 16px; height: 16px; color: #8C593B;"></i>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama kategori atau deskripsi..." 
                style="width: 100%; padding: 10px 14px 10px 40px; border-radius: 8px; border: 1px solid #D8CFC8; font-size: 14px; outline: none; background: #FAF8F5;">
        </div>
        <button type="submit" style="background: #8C593B; color: white; padding: 10px 18px; border: none; border-radius: 8px; font-weight: 600; font-size: 14px; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
            <i data-feather="filter" style="width: 14px; height: 14px;"></i> Filter
        </button>
        @if(request('q'))
            <a href="{{ route('kategori-artikel.index') }}" style="background: #EAE6E1; color: #5C4A3E; padding: 10px 16px; border-radius: 8px; font-size: 14px; text-decoration: none; font-weight: 500;">
                Reset
            </a>
        @endif
    </form>

</div>

<!-- Table Data Kategori -->
<div style="background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.05); border: 1px solid #EFEAE6;">
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 14px;">
            <thead>
                <tr style="background: #FAF6F2; border-bottom: 2px solid #EAE3DC; color: #5C4A3E;">
                    <th style="padding: 14px 18px; width: 60px; font-weight: 600;">No</th>
                    <th style="padding: 14px 18px; font-weight: 600;">Nama Kategori</th>
                    <th style="padding: 14px 18px; font-weight: 600;">Slug</th>
                    <th style="padding: 14px 18px; font-weight: 600;">Deskripsi</th>
                    <th style="padding: 14px 18px; font-weight: 600; text-align: center;">Jumlah Artikel</th>
                    <th style="padding: 14px 18px; width: 140px; font-weight: 600; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($dataKategori as $index => $item)
                    <tr style="border-bottom: 1px solid #F0EAE4; transition: background 0.2s;">
                        <td style="padding: 14px 18px; color: #6C757D;">
                            {{ $dataKategori->firstItem() + $index }}
                        </td>
                        <td style="padding: 14px 18px; font-weight: 600; color: #2E1A0F;">
                            {{ $item->nama_kategori }}
                        </td>
                        <td style="padding: 14px 18px;">
                            <code style="background: #FAF4EE; color: #8C593B; padding: 2px 6px; border-radius: 4px; font-size: 12px;">{{ $item->slug }}</code>
                        </td>
                        <td style="padding: 14px 18px; color: #555; max-width: 250px;">
                            {{ $item->deskripsi ?: '-' }}
                        </td>
                        <td style="padding: 14px 18px; text-align: center;">
                            <span style="background: {{ ($item->total_artikel ?? 0) > 0 ? '#E8F8EE' : '#F3F4F6' }}; color: {{ ($item->total_artikel ?? 0) > 0 ? '#1E6B37' : '#6B7280' }}; font-weight: 600; font-size: 12px; padding: 3px 10px; border-radius: 12px;">
                                {{ $item->total_artikel ?? 0 }} Artikel
                            </span>
                        </td>
                        <td style="padding: 14px 18px; text-align: center;">
                            <div style="display: inline-flex; gap: 8px;">
                                <a href="{{ route('kategori-artikel.edit', $item->id) }}" style="background: #EAF4FF; color: #0066CC; padding: 6px 10px; border-radius: 6px; text-decoration: none; font-size: 12px; font-weight: 600; display: inline-flex; align-items: center; gap: 4px;" title="Edit Kategori">
                                    <i data-feather="edit-2" style="width: 14px; height: 14px;"></i>
                                </a>
                                <form action="{{ route('kategori-artikel.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ini? Semua artikel dalam kategori ini juga akan ikut terhapus!');" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="background: #FEECEB; color: #DC3545; border: none; padding: 6px 10px; border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 4px;" title="Hapus Kategori">
                                        <i data-feather="trash-2" style="width: 14px; height: 14px;"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="padding: 40px; text-align: center; color: #888;">
                            <i data-feather="inbox" style="width: 48px; height: 48px; stroke-width: 1.5; color: #C4B5A5; margin-bottom: 8px;"></i>
                            <p style="margin: 0; font-size: 15px;">Belum ada data kategori artikel.</p>
                            @if(request('q'))
                                <p style="font-size: 13px; color: #A06847; margin-top: 4px;">Pencarian "{{ request('q') }}" tidak menemukan hasil.</p>
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($dataKategori->hasPages())
        <div style="padding: 16px 20px; border-top: 1px solid #EFEAE6; background: #FAF8F5;">
            {{ $dataKategori->links() }}
        </div>
    @endif
</div>
@endsection
