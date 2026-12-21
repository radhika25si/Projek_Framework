@extends('layouts.admin.app')

@section('title', 'Daftar Data Pengguna / User | Berkah Kue Admin')

@section('content')
<main class="main" id="skip-target">
    <div class="container wabi-page-wrap">
        <div class="wabi-page-header">
            <div>
                <h1 class="main-title" style="margin-bottom: 5px;">Daftar Data Pengguna / User</h1>
                <p class="wabi-page-subtitle">Kelola akun admin dan staf sistem Berkah Kue</p>
            </div>
            <div>
                <a href="{{ route('user.create') }}" class="primary-default-btn" style="padding: 12px 22px; font-size: 14px;">
                    <i data-feather="plus" aria-hidden="true" style="width: 18px; height: 18px;"></i>
                    <span>Tambah User</span>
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
                            <th>Nama Lengkap</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Terdaftar Pada</th>
                            <th style="text-align: center; width: 120px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($dataUser as $item)
                            <tr>
                                <td style="text-align: center; font-weight: 500; color: #63584F;">
                                    {{ $loop->iteration }}
                                </td>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 10px;">
                                        @if ($item->profile_picture)
                                            <img src="{{ asset('storage/' . $item->profile_picture) }}" alt="Foto {{ $item->name }}" width="38" height="38" style="width: 38px; height: 38px; border-radius: 50%; object-fit: cover; border: 1.5px solid var(--wabi-border);">
                                        @else
                                            <div style="width: 38px; height: 38px; border-radius: 50%; background: #FBF3E8; color: #9A5612; border: 1px solid #E6E0D9; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 14px;">
                                                {{ strtoupper(substr($item->name, 0, 1)) }}
                                            </div>
                                        @endif
                                        <div>
                                            <strong style="color: #482A1B; font-size: 14px;">{{ $item->name }}</strong>
                                            <div class="wabi-id-sub">ID: #USR-{{ str_pad($item->id, 3, '0', STR_PAD_LEFT) }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td style="color: #63584F; font-size: 14px;">{{ $item->email }}</td>
                                <td>
                                    <x-status-badge :status="$item->role ?? 'Pelanggan'" />
                                </td>
                                <td style="color: #63584F; font-size: 13px;">
                                    {{ $item->created_at ? $item->created_at->format('d M Y, H:i') : '-' }}
                                </td>
                                <td style="text-align: center;">
                                    <div style="display: inline-flex; gap: 8px;">
                                        <a href="{{ route('user.edit', $item->id) }}" class="wabi-action-edit" title="Edit User" aria-label="Edit user {{ $item->name }}">
                                            <i data-feather="edit-2" aria-hidden="true" style="width: 15px; height: 15px;"></i>
                                        </a>
                                        <form action="{{ route('user.destroy', $item->id) }}" method="POST" style="display: inline-block; margin: 0;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus user ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="wabi-action-delete" title="Hapus User" aria-label="Hapus user {{ $item->name }}">
                                                <i data-feather="trash-2" aria-hidden="true" style="width: 15px; height: 15px;"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 40px 20px; color: #63584F;">
                                    <i data-feather="user-x" aria-hidden="true" style="width: 44px; height: 44px; stroke-width: 1.5; margin-bottom: 12px;"></i>
                                    @if(request('q'))
                                        <p style="font-weight: 600; font-size: 15px; margin-bottom: 6px; color: var(--wabi-chestnut);">User "{{ request('q') }}" tidak ditemukan</p>
                                        <p class="wabi-page-subtitle" style="margin-bottom: 10px;">Coba kata kunci lain atau tampilkan semua pengguna.</p>
                                        <a href="{{ route('user.index') }}" class="wabi-btn-outline" style="padding: 8px 18px; font-size: 13px; margin-top: 4px;">
                                            Reset Pencarian
                                        </a>
                                    @else
                                        <p style="font-weight: 600; font-size: 15px; margin-bottom: 6px; color: var(--wabi-chestnut);">Belum ada data user</p>
                                        <p class="wabi-page-subtitle" style="margin-bottom: 10px;">Tambahkan akun pengelola atau staf untuk mengakses panel.</p>
                                        <a href="{{ route('user.create') }}" class="primary-default-btn" style="padding: 8px 18px; font-size: 13px; margin-top: 4px;">
                                            <i data-feather="plus" aria-hidden="true" style="width: 14px; height: 14px;"></i> Tambah User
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
