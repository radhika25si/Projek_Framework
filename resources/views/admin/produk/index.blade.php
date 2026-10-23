@extends('layouts.admin.app')

@section('content')
      {{-- Konten Halaman --}}
      <main class="main" id="skip-target">
        <div class="container" style="padding-top: 25px; padding-bottom: 40px;">

          {{-- Header Judul & Tombol Tambah --}}
          <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; flex-wrap: wrap; gap: 15px;">
            <div>
              <h2 class="main-title" style="margin-bottom: 5px;">Daftar Kue / Produk</h2>
              <p style="color: #8C593B; font-size: 14px;">Kelola stok, harga, dan informasi produk kue Berkah Kue</p>
            </div>
            <div>
              <a href="{{ route('produk.create') }}" class="primary-default-btn" style="text-decoration: none; display: inline-flex; align-items: center; gap: 8px; padding: 12px 22px; border-radius: 8px; font-weight: 600; font-size: 14px;">
                <i data-feather="plus" style="width: 18px; height: 18px;"></i> Tambah Produk
              </a>
            </div>
          </div>

          {{-- ====== FLASH MESSAGE SUKSES ====== --}}
          @if (session('success'))
            <div style="
              background-color: #ecfdf5;
              border-left: 4px solid #10b981;
              border-radius: 8px;
              padding: 16px 20px;
              margin-bottom: 24px;
              box-shadow: 0 2px 8px rgba(16, 185, 129, 0.1);
              display: flex;
              align-items: center;
              gap: 12px;
              color: #065f46;
            ">
              <i data-feather="check-circle" style="width: 22px; height: 22px; color: #10b981;"></i>
              <span style="font-weight: 600; font-size: 14px;">{{ session('success') }}</span>
            </div>
          @endif
          {{-- ====== AKHIR FLASH MESSAGE ====== --}}

          {{-- Card Tabel Produk --}}
          <div style="
            background: #ffffff;
            border-radius: 14px;
            box-shadow: 0 4px 20px rgba(46, 26, 15, 0.06);
            border: 1px solid rgba(140, 89, 59, 0.12);
            padding: 25px;
          ">
            <div class="users-table table-wrapper">
              <table class="posts-table" style="width: 100%;">
                <thead>
                  <tr class="users-table-info">
                    <th style="width: 50px; text-align: center;">No</th>
                    <th style="width: 120px;">Kode</th>
                    <th>Nama Kue</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th style="text-align: center;">Stok</th>
                    <th>Satuan</th>
                    <th style="text-align: center; width: 140px;">Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse ($dataProduk as $item)
                    <tr>
                      <td style="text-align: center; font-weight: 500; color: #8C593B;">
                        {{ $loop->iteration }}
                      </td>
                      <td>
                        <span style="
                          display: inline-block;
                          background: #FAF8F5;
                          border: 1px solid rgba(140, 89, 59, 0.2);
                          padding: 4px 8px;
                          border-radius: 6px;
                          font-weight: 600;
                          font-size: 13px;
                          color: #8C593B;
                        ">
                          {{ $item->kode_produk }}
                        </span>
                      </td>
                      <td>
                        <div style="display: flex; align-items: center; gap: 10px;">
                          <div style="
                            width: 36px;
                            height: 36px;
                            border-radius: 8px;
                            background: rgba(232, 117, 26, 0.12);
                            color: #E8751A;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            font-weight: 700;
                            font-size: 14px;
                          ">
                            <i data-feather="box" style="width: 18px; height: 18px;"></i>
                          </div>
                          <div>
                            <strong style="color: #2E1A0F; font-size: 14px;">{{ $item->nama_produk }}</strong>
                            <div style="font-size: 12px; color: #9ca3af;">ID: #PRD-{{ str_pad($item->produk_id, 4, '0', STR_PAD_LEFT) }}</div>
                          </div>
                        </div>
                      </td>
                      <td>
                        <span style="
                          display: inline-block;
                          background: rgba(140, 89, 59, 0.08);
                          color: #8C593B;
                          padding: 3px 10px;
                          border-radius: 12px;
                          font-size: 12px;
                          font-weight: 500;
                        ">
                          {{ $item->kategori }}
                        </span>
                      </td>
                      <td style="font-weight: 600; color: #2E1A0F; font-size: 14px;">
                        Rp {{ number_format($item->harga, 0, ',', '.') }}
                      </td>
                      <td style="text-align: center;">
                        @if ($item->stok > 10)
                          <span class="badge-active" style="display: inline-flex; align-items: center; justify-content: center; border-radius: 20px; padding: 4px 12px; font-weight: 600;">
                            {{ $item->stok }}
                          </span>
                        @elseif ($item->stok > 0)
                          <span style="
                            display: inline-flex;
                            align-items: center;
                            justify-content: center;
                            border-radius: 20px;
                            padding: 4px 12px;
                            font-size: 12px;
                            font-weight: 600;
                            color: #d97706;
                            background-color: #fef3c7;
                          ">
                            {{ $item->stok }} (Menipis)
                          </span>
                        @else
                          <span style="
                            display: inline-flex;
                            align-items: center;
                            justify-content: center;
                            border-radius: 20px;
                            padding: 4px 12px;
                            font-size: 12px;
                            font-weight: 600;
                            color: #dc2626;
                            background-color: #fee2e2;
                          ">
                            Habis
                          </span>
                        @endif
                      </td>
                      <td style="color: #6b7280; font-size: 13px;">
                        {{ $item->satuan }}
                      </td>
                      <td style="text-align: center;">
                        <div style="display: inline-flex; gap: 8px;">
                          <a href="{{ route('produk.edit', $item->produk_id) }}" title="Edit Produk" style="
                            width: 32px;
                            height: 32px;
                            border-radius: 6px;
                            background: rgba(232, 117, 26, 0.1);
                            color: #E8751A;
                            display: inline-flex;
                            align-items: center;
                            justify-content: center;
                            text-decoration: none;
                          ">
                            <i data-feather="edit-2" style="width: 15px; height: 15px;"></i>
                          </a>
                          <form action="{{ route('produk.destroy', $item->produk_id) }}" method="POST" style="display: inline-block; margin: 0;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" title="Hapus Produk" style="
                              width: 32px;
                              height: 32px;
                              border-radius: 6px;
                              background: rgba(242, 100, 100, 0.1);
                              color: #f26464;
                              border: none;
                              display: inline-flex;
                              align-items: center;
                              justify-content: center;
                              cursor: pointer;
                              padding: 0;
                            ">
                              <i data-feather="trash-2" style="width: 15px; height: 15px;"></i>
                            </button>
                          </form>
                        </div>
                      </td>
                    </tr>
                  @empty
                    <tr>
                      <td colspan="8" style="text-align: center; padding: 40px 20px; color: #8C593B;">
                        <i data-feather="box" style="width: 44px; height: 44px; stroke-width: 1.5; margin-bottom: 12px; opacity: 0.6;"></i>
                        <p style="font-weight: 600; font-size: 15px; margin-bottom: 6px; color: #2E1A0F;">Belum ada data produk kue</p>
                        <p style="font-size: 13px; color: #6b7280; margin-bottom: 16px;">Silakan klik tombol di bawah untuk menambahkan data produk baru.</p>
                        <a href="{{ route('produk.create') }}" class="primary-default-btn" style="text-decoration: none; display: inline-flex; align-items: center; gap: 6px; padding: 8px 18px; border-radius: 6px; font-size: 13px;">
                          <i data-feather="plus" style="width: 14px; height: 14px;"></i> Tambah Produk
                        </a>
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