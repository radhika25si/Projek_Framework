@extends('layouts.admin.app')

@section('title', 'Data Artikel - Berkah Kue')

@section('content')
<div class="header-container" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 15px;">
    <div>
        <h1 style="font-size: 24px; font-weight: 700; color: #2E1A0F; margin-bottom: 4px;">Data Artikel</h1>
        <p style="color: #6C757D; font-size: 14px; margin: 0;">
            <span style="background: #FEF3C7; color: #92400E; padding: 2px 8px; border-radius: 6px; font-weight: 600; font-size: 12px; margin-right: 6px;">
                <i data-feather="layers" style="width: 12px; height: 12px; vertical-align: middle;"></i> Artikel
            </span>
            Kelola konten artikel edukasi & tips kue untuk pembaca dan tamu.
        </p>
    </div>
    <div style="display: flex; gap: 10px; align-items: center;">
        <a href="{{ route('artikel.create') }}" style="background: linear-gradient(135deg, #8C593B, #A06847); color: white; padding: 10px 18px; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 14px; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 12px rgba(140, 89, 59, 0.2);">
            <i data-feather="plus" style="width: 16px; height: 16px;"></i> Tulis Artikel Baru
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

<!-- Filter & Pencarian -->
<div style="background: white; border-radius: 12px; padding: 18px 20px; margin-bottom: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.04); border: 1px solid #EFEAE6;">
    <form action="{{ route('artikel.index') }}" method="GET" style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
        <div style="flex: 2; min-width: 240px; position: relative;">
            <i data-feather="search" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); width: 16px; height: 16px; color: #8C593B;"></i>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul, ringkasan, atau penulis..." 
                style="width: 100%; padding: 10px 14px 10px 40px; border-radius: 8px; border: 1px solid #D8CFC8; font-size: 14px; outline: none; background: #FAF8F5;">
        </div>

        <div style="flex: 1; min-width: 180px;">
            <select name="kategori_id" style="width: 100%; padding: 10px 14px; border-radius: 8px; border: 1px solid #D8CFC8; font-size: 14px; outline: none; background: #FAF8F5; color: #333;">
                <option value="">-- Semua Kategori --</option>
                @foreach($kategoriList as $kat)
                    <option value="{{ $kat->id }}" {{ request('kategori_id') == $kat->id ? 'selected' : '' }}>
                        {{ $kat->nama_kategori }}
                    </option>
                @endforeach
            </select>
        </div>

        <div style="flex: 1; min-width: 140px;">
            <select name="status" style="width: 100%; padding: 10px 14px; border-radius: 8px; border: 1px solid #D8CFC8; font-size: 14px; outline: none; background: #FAF8F5; color: #333;">
                <option value="">-- Semua Status --</option>
                <option value="Publish" {{ request('status') == 'Publish' ? 'selected' : '' }}>Publish</option>
                <option value="Draft" {{ request('status') == 'Draft' ? 'selected' : '' }}>Draft</option>
            </select>
        </div>

        <button type="submit" style="background: #8C593B; color: white; padding: 10px 18px; border: none; border-radius: 8px; font-weight: 600; font-size: 14px; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
            <i data-feather="filter" style="width: 14px; height: 14px;"></i> Filter
        </button>
        @if(request('q') || request('kategori_id') || request('status'))
            <a href="{{ route('artikel.index') }}" style="background: #EAE6E1; color: #5C4A3E; padding: 10px 16px; border-radius: 8px; font-size: 14px; text-decoration: none; font-weight: 500;">
                Reset
            </a>
        @endif
    </form>

</div>

<!-- Table Data Artikel -->
<div style="background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.05); border: 1px solid #EFEAE6;">
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 14px;">
            <thead>
                <tr style="background: #FAF6F2; border-bottom: 2px solid #EAE3DC; color: #5C4A3E;">
                    <th style="padding: 14px 18px; width: 60px; font-weight: 600;">No</th>
                    <th style="padding: 14px 18px; width: 90px; font-weight: 600;">Cover</th>
                    <th style="padding: 14px 18px; font-weight: 600;">Judul Artikel</th>
                    <th style="padding: 14px 18px; font-weight: 600;">Kategori (belongsTo)</th>
                    <th style="padding: 14px 18px; font-weight: 600;">Penulis</th>
                    <th style="padding: 14px 18px; font-weight: 600; text-align: center;">Status</th>
                    <th style="padding: 14px 18px; width: 140px; font-weight: 600; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($dataArtikel as $index => $item)
                    <tr style="border-bottom: 1px solid #F0EAE4; transition: background 0.2s;">
                        <td style="padding: 14px 18px; color: #6C757D;">
                            {{ $dataArtikel->firstItem() + $index }}
                        </td>
                        <td style="padding: 14px 18px;">
                            @if($item->gambar)
                                <img src="{{ asset($item->gambar) }}" alt="{{ $item->judul }}" style="width: 60px; height: 45px; object-fit: cover; border-radius: 6px; border: 1px solid #E5E7EB;">
                            @else
                                <div style="width: 60px; height: 45px; background: #FAF0E6; border-radius: 6px; display: flex; align-items: center; justify-content: center; color: #8C593B; font-size: 20px;">
                                    🍰
                                </div>
                            @endif
                        </td>
                        <td style="padding: 14px 18px;">
                            <div style="font-weight: 600; color: #2E1A0F; margin-bottom: 3px;">
                                {{ $item->judul }}
                            </div>
                            <div style="color: #777; font-size: 12px; max-width: 320px; line-height: 1.4;">
                                {{ Str::limit($item->ringkasan, 75) }}
                            </div>
                        </td>
                        <td style="padding: 14px 18px;">
                            @if($item->kategori)
                                <span style="background: #EAF4FF; color: #0066CC; padding: 4px 10px; border-radius: 12px; font-weight: 600; font-size: 12px;">
                                    {{ $item->kategori->nama_kategori }}
                                </span>
                            @else
                                <span style="color: #999; font-style: italic; font-size: 12px;">Tanpa Kategori</span>
                            @endif
                        </td>
                        <td style="padding: 14px 18px; color: #555; font-size: 13px;">
                            <div style="display: flex; align-items: center; gap: 6px;">
                                <i data-feather="user" style="width: 14px; height: 14px; color: #8C593B;"></i>
                                {{ $item->penulis }}
                            </div>
                        </td>
                        <td style="padding: 14px 18px; text-align: center;">
                            @if($item->status == 'Publish')
                                <span style="background: #E8F8EE; color: #1E6B37; padding: 4px 10px; border-radius: 12px; font-weight: 600; font-size: 12px;">
                                    Publish
                                </span>
                            @else
                                <span style="background: #F3F4F6; color: #6B7280; padding: 4px 10px; border-radius: 12px; font-weight: 600; font-size: 12px;">
                                    Draft
                                </span>
                            @endif
                        </td>
                        <td style="padding: 14px 18px; text-align: center;">
                            <div style="display: inline-flex; gap: 8px;">
                                <a href="{{ route('artikel.edit', $item->id) }}" style="background: #EAF4FF; color: #0066CC; padding: 6px 10px; border-radius: 6px; text-decoration: none; font-size: 12px; font-weight: 600; display: inline-flex; align-items: center; gap: 4px;" title="Edit Artikel">
                                    <i data-feather="edit-2" style="width: 14px; height: 14px;"></i>
                                </a>
                                <form action="{{ route('artikel.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus artikel ini?');" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="background: #FEECEB; color: #DC3545; border: none; padding: 6px 10px; border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 4px;" title="Hapus Artikel">
                                        <i data-feather="trash-2" style="width: 14px; height: 14px;"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="padding: 40px; text-align: center; color: #888;">
                            <i data-feather="book-open" style="width: 48px; height: 48px; stroke-width: 1.5; color: #C4B5A5; margin-bottom: 8px;"></i>
                            <p style="margin: 0; font-size: 15px;">Belum ada artikel yang ditambahkan.</p>
                            @if(request('q') || request('kategori_id'))
                                <p style="font-size: 13px; color: #A06847; margin-top: 4px;">Tidak ada artikel yang cocok dengan filter pencarian.</p>
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($dataArtikel->hasPages())
        <div style="padding: 16px 20px; border-top: 1px solid #EFEAE6; background: #FAF8F5;">
            {{ $dataArtikel->links() }}
        </div>
    @endif
</div>
@endsection
