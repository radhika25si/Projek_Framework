@extends('layouts.admin.app')

@section('title', 'Daftar Data Pelanggan | Berkah Kue Admin')

@section('content')
<main class="main" id="skip-target">
    <div class="container wabi-page-wrap">
        <div class="wabi-page-header">
            <div>
                <h1 class="main-title" style="margin-bottom: 5px;">Daftar Data Pelanggan</h1>
                <p class="wabi-page-subtitle">Kelola seluruh data pelanggan toko Berkah Kue</p>
            </div>
            <div>
                <a href="{{ route('pelanggan.create') }}" class="primary-default-btn" style="padding: 12px 22px; font-size: 14px;">
                    <i data-feather="plus" aria-hidden="true" style="width: 18px; height: 18px;"></i>
                    <span>Tambah Pelanggan</span>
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
                            <th>Nama Pelanggan</th>
                            <th>Jenis Kelamin</th>
                            <th>Email</th>
                            <th>No. Telepon</th>
                            <th>Alamat</th>
                            <th style="text-align: center; width: 120px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($dataPelanggan as $item)
                            <tr>
                                <td style="text-align: center; font-weight: 500; color: #63584F;">
                                    {{ $loop->iteration }}
                                </td>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 10px;">
                                        <div style="width: 36px; height: 36px; border-radius: 50%; background: #FBF3E8; color: #9A5612; border: 1px solid #E6E0D9; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 14px;">
                                            {{ strtoupper(substr($item->nama, 0, 1)) }}
                                        </div>
                                        <div>
                                            <strong style="color: #482A1B; font-size: 14px;">{{ $item->nama }}</strong>
                                            <div class="wabi-id-sub">ID: #PLG-{{ str_pad($item->pelanggan_id, 4, '0', STR_PAD_LEFT) }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if ($item->jenis_kelamin == 'Laki-laki')
                                        <span class="badge-active">Laki-laki</span>
                                    @else
                                        <span class="wabi-gender-female">Perempuan</span>
                                    @endif
                                </td>
                                <td style="color: #63584F; font-size: 14px;">{{ $item->email }}</td>
                                <td style="color: #63584F; font-size: 14px;">{{ $item->nomor_telepon }}</td>
                                <td style="color: #63584F; font-size: 14px; max-width: 250px;">{{ $item->alamat ?: '-' }}</td>
                                <td style="text-align: center;">
                                    <div style="display: inline-flex; gap: 8px;">
                                        <a href="{{ route('pelanggan.edit', $item->pelanggan_id) }}" class="wabi-action-edit" title="Edit Pelanggan" aria-label="Edit pelanggan {{ $item->nama }}">
                                            <i data-feather="edit-2" aria-hidden="true" style="width: 15px; height: 15px;"></i>
                                        </a>
                                        <form action="{{ route('pelanggan.destroy', $item->pelanggan_id) }}" method="POST" style="display: inline-block; margin: 0;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data pelanggan ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="wabi-action-delete" title="Hapus Pelanggan" aria-label="Hapus pelanggan {{ $item->nama }}">
                                                <i data-feather="trash-2" aria-hidden="true" style="width: 15px; height: 15px;"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" style="text-align: center; padding: 40px 20px; color: #63584F;">
                                    <i data-feather="users" aria-hidden="true" style="width: 44px; height: 44px; stroke-width: 1.5; margin-bottom: 12px;"></i>
                                    @if(request('q'))
                                        <p style="font-weight: 600; font-size: 15px; margin-bottom: 6px; color: var(--wabi-chestnut);">Pelanggan "{{ request('q') }}" tidak ditemukan</p>
                                        <p class="wabi-page-subtitle" style="margin-bottom: 10px;">Coba kata kunci lain atau tampilkan semua pelanggan.</p>
                                        <a href="{{ route('pelanggan.index') }}" class="wabi-btn-outline" style="padding: 8px 18px; font-size: 13px; margin-top: 4px;">
                                            Reset Pencarian
                                        </a>
                                    @else
                                        <p style="font-weight: 600; font-size: 15px; margin-bottom: 6px; color: var(--wabi-chestnut);">Belum ada data pelanggan</p>
                                        <p class="wabi-page-subtitle" style="margin-bottom: 10px;">Tambahkan pelanggan pertama untuk mulai mencatat kontak pembeli.</p>
                                        <a href="{{ route('pelanggan.create') }}" class="primary-default-btn" style="padding: 8px 18px; font-size: 13px; margin-top: 4px;">
                                            <i data-feather="plus" aria-hidden="true" style="width: 14px; height: 14px;"></i> Tambah Pelanggan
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
