@extends('layouts.admin.app')

@section('title', 'Detail Pesanan ' . $pesanan->kode_pesanan . ' | Berkah Kue Admin')

@section('content')
@php
    $isTerminal = in_array($pesanan->status_pesanan, [
        \App\Models\Pesanan::STATUS_SELESAI,
        \App\Models\Pesanan::STATUS_DIBATALKAN,
    ], true);

    $statusVariant = match ($pesanan->status_pesanan) {
        \App\Models\Pesanan::STATUS_SELESAI => 'success',
        \App\Models\Pesanan::STATUS_DIBATALKAN => 'danger',
        default => 'warning',
    };

    $paymentVariant = $pesanan->status_pembayaran === \App\Models\Pesanan::STATUS_PEMBAYARAN_LUNAS ? 'success' : 'neutral';

    $waktuOptions = [
        'Secepatnya',
        'Pagi (08.00 - 11.00)',
        'Siang (11.00 - 15.00)',
        'Sore (15.00 - 18.00)',
    ];
@endphp

<main class="main" id="skip-target">
    <div class="container wabi-page-wrap">
        <div style="margin-bottom: 14px;">
            <a href="{{ route('admin.pesanan.index') }}" class="wabi-text-link" style="display: inline-flex; align-items: center; gap: 6px;">
                <i data-feather="arrow-left" aria-hidden="true" style="width: 15px; height: 15px;"></i>
                <span>Kembali ke Daftar Pesanan</span>
            </a>
        </div>

        <div class="wabi-page-header">
            <div>
                <h1 class="main-title" style="margin-bottom: 6px;">Pesanan {{ $pesanan->kode_pesanan }}</h1>
                <p class="wabi-page-subtitle">
                    Dibuat {{ $pesanan->created_at?->format('d M Y H:i') }} WIB
                    @if ($pesanan->user)
                        &middot; Akun: {{ $pesanan->user->name }} ({{ $pesanan->user->email }})
                    @endif
                </p>
            </div>
            <div class="wabi-header-actions">
                <x-status-badge
                    :status="$pesanan->tipe_label"
                    :variant="$pesanan->tipe_pesanan === \App\Models\Pesanan::TIPE_PO ? 'warning' : 'success'"
                />
                <x-status-badge :status="$pesanan->status_label" :variant="$statusVariant" />
                <x-status-badge :status="$pesanan->status_pembayaran_label" :variant="$paymentVariant" />
            </div>
        </div>

        <x-alert />

        @if ($pesanan->status_pesanan === \App\Models\Pesanan::STATUS_DIBATALKAN)
            <div class="wabi-flash-error" role="alert" style="display: flex; align-items: flex-start; gap: 12px;">
                <i data-feather="x-circle" aria-hidden="true" style="width: 20px; height: 20px; flex-shrink: 0; margin-top: 2px;"></i>
                <div>
                    <strong style="display: block; margin-bottom: 2px;">Pesanan Dibatalkan</strong>
                    <span>Alasan pembatalan: {{ $pesanan->alasan_batal ?: 'Tidak ada alasan tercatat.' }}</span>
                </div>
            </div>
        @endif

        <div class="wabi-dashboard-grid">
            {{-- Kolom Kiri: Info Pelanggan, Pengambilan & Rincian Kue --}}
            <div class="wabi-dashboard-main">
                <section class="wabi-card" aria-label="Informasi pelanggan dan jadwal pesanan">
                    <div style="display: flex; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 16px; padding-bottom: 12px; border-bottom: 1px solid var(--wabi-border);">
                        <h2 class="wabi-section-title" style="margin: 0;">Ringkasan Penerima &amp; Pengiriman</h2>
                        @if ($pesanan->stok_dikurangi)
                            <span class="badge-active">Stok Ready Terpotong</span>
                        @else
                            <span class="wabi-id-sub">Stok belum dipotong</span>
                        @endif
                    </div>

                    <div class="wabi-grid-2-1" style="margin-bottom: 0;">
                        <div style="display: flex; flex-direction: column; gap: 10px; font-size: 13.5px;">
                            <div>
                                <span class="wabi-id-sub" style="display: block;">Nama Penerima</span>
                                <strong>{{ $pesanan->nama_penerima }}</strong>
                            </div>
                            <div>
                                <span class="wabi-id-sub" style="display: block;">No. WhatsApp</span>
                                <strong>{{ $pesanan->no_wa }}</strong>
                            </div>
                            <div>
                                <span class="wabi-id-sub" style="display: block;">Metode Pengambilan</span>
                                <strong>{{ $pesanan->metode_pengambilan_label }}</strong>
                                @if ($pesanan->metode_pengambilan === \App\Models\Pesanan::PENGAMBILAN_ANTAR)
                                    <div style="margin-top: 4px; color: var(--wabi-chestnut);">{{ $pesanan->alamat_antar ?: '-' }}</div>
                                @else
                                    <div class="wabi-id-sub" style="margin-top: 4px;">Jemput di: {{ $toko['alamat'] ?? '-' }}</div>
                                @endif
                            </div>
                        </div>

                        <div style="display: flex; flex-direction: column; gap: 10px; font-size: 13.5px;">
                            <div>
                                <span class="wabi-id-sub" style="display: block;">Jadwal Dibutuhkan</span>
                                <strong>{{ $pesanan->tanggal_dibutuhkan?->format('d M Y') }}</strong>
                                <div class="wabi-id-sub">{{ $pesanan->waktu_dibutuhkan }}</div>
                            </div>
                            <div>
                                <span class="wabi-id-sub" style="display: block;">Metode Pembayaran</span>
                                <strong>{{ $pesanan->metode_pembayaran_label }}</strong>
                            </div>
                            @if ($pesanan->catatan)
                                <div>
                                    <span class="wabi-id-sub" style="display: block;">Catatan Pembeli</span>
                                    <span>{{ $pesanan->catatan }}</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </section>

                <section class="wabi-panel" aria-label="Rincian kue yang dipesan">
                    <div class="wabi-table-headbar">
                        <div>
                            <h2 class="wabi-section-title">Rincian Item Pesanan</h2>
                            <p class="wabi-page-subtitle">Hanya item bertipe Ready Stock yang memotong dan mengembalikan stok produk.</p>
                        </div>
                    </div>
                    <div class="wabi-table-scroll">
                        <table class="posts-table wabi-table">
                            <thead>
                                <tr class="users-table-info">
                                    <th>Produk</th>
                                    <th>Tipe Item</th>
                                    <th style="text-align: right;">Harga</th>
                                    <th style="text-align: center;">Jumlah</th>
                                    <th style="text-align: right;">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($pesanan->details as $detail)
                                    <tr>
                                        <td>
                                            <strong>{{ $detail->nama_produk }}</strong>
                                            @if ($detail->produk)
                                                <div class="wabi-id-sub">Stok saat ini: {{ $detail->produk->stok }} {{ $detail->produk->satuan }}</div>
                                            @else
                                                <div class="wabi-id-sub">Produk katalog telah dihapus</div>
                                            @endif
                                        </td>
                                        <td>
                                            <x-status-badge
                                                :status="$detail->tipe_item_label"
                                                :variant="$detail->tipe_item === \App\Models\Pesanan::TIPE_PO ? 'warning' : 'success'"
                                            />
                                        </td>
                                        <td style="text-align: right;">Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</td>
                                        <td style="text-align: center; font-weight: 600;">{{ $detail->jumlah }}</td>
                                        <td style="text-align: right; font-weight: 700;">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="4" style="text-align: right; font-weight: 700; font-size: 14.5px;">Total Pesanan</td>
                                    <td style="text-align: right; font-weight: 700; font-size: 16px; color: var(--wabi-matcha) !important;">
                                        Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </section>
            </div>

            {{-- Kolom Kanan: Chat WA, Progres Status, Pembayaran, & Ubah Jadwal --}}
            <aside class="wabi-dashboard-side" style="display: flex; flex-direction: column; gap: 18px;" aria-label="Panel tindakan pesanan admin">
                {{-- 1. Chat WA Pembeli --}}
                <section class="wabi-card">
                    <h2 class="wabi-section-title" style="margin-bottom: 4px;">Chat WA Pembeli</h2>
                    <p class="wabi-page-subtitle" style="margin-bottom: 14px;">Kirim template pesan cepat langsung ke {{ $pesanan->no_wa }}.</p>

                    <div style="display: flex; flex-direction: column; gap: 10px;">
                        <a href="{{ $quickReplies['ongkir']['url'] }}" target="_blank" rel="noopener" class="wabi-btn-outline" style="justify-content: flex-start; padding: 10px 14px; font-size: 13.5px;">
                            <i data-feather="message-circle" aria-hidden="true" style="width: 16px; height: 16px; color: var(--wabi-matcha);"></i>
                            <span>Konfirmasi Ongkir</span>
                        </a>
                        <a href="{{ $quickReplies['terima_po']['url'] }}" target="_blank" rel="noopener" class="wabi-btn-outline" style="justify-content: flex-start; padding: 10px 14px; font-size: 13.5px;">
                            <i data-feather="check-square" aria-hidden="true" style="width: 16px; height: 16px; color: var(--wabi-matcha);"></i>
                            <span>Terima PO</span>
                        </a>
                        <a href="{{ $quickReplies['geser_tanggal']['url'] }}" target="_blank" rel="noopener" class="wabi-btn-outline" style="justify-content: flex-start; padding: 10px 14px; font-size: 13.5px;">
                            <i data-feather="calendar" aria-hidden="true" style="width: 16px; height: 16px; color: var(--wabi-kinako-acc);"></i>
                            <span>Tawar Geser Tanggal</span>
                        </a>
                    </div>
                </section>

                {{-- 2. Progres Status --}}
                <section class="wabi-card">
                    <h2 class="wabi-section-title" style="margin-bottom: 4px;">Progres Status</h2>
                    <p class="wabi-page-subtitle" style="margin-bottom: 14px;">Status saat ini: <strong>{{ $pesanan->status_label }}</strong></p>

                    @if (! $isTerminal)
                        <div style="display: flex; flex-direction: column; gap: 10px; margin-bottom: 16px;">
                            @if ($pesanan->status_pesanan === \App\Models\Pesanan::STATUS_MENUNGGU_KONFIRMASI)
                                <form action="{{ route('admin.pesanan.status', $pesanan->id) }}" method="POST" style="margin: 0;">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status_pesanan" value="{{ \App\Models\Pesanan::STATUS_DIJADWALKAN }}">
                                    <button type="submit" class="primary-default-btn" style="width: 100%; padding: 10px 14px; font-size: 13.5px;">
                                        <i data-feather="check" aria-hidden="true" style="width: 16px; height: 16px;"></i>
                                        <span>Terima &amp; Jadwalkan</span>
                                    </button>
                                </form>

                                <form action="{{ route('admin.pesanan.status', $pesanan->id) }}" method="POST" style="margin: 0;">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status_pesanan" value="{{ \App\Models\Pesanan::STATUS_SEDANG_DIBUAT }}">
                                    <button type="submit" class="wabi-btn-outline" style="width: 100%; padding: 10px 14px; font-size: 13.5px;">
                                        <i data-feather="coffee" aria-hidden="true" style="width: 16px; height: 16px;"></i>
                                        <span>Langsung Sedang Dibuat</span>
                                    </button>
                                </form>
                            @elseif ($pesanan->status_pesanan === \App\Models\Pesanan::STATUS_DIJADWALKAN)
                                <form action="{{ route('admin.pesanan.status', $pesanan->id) }}" method="POST" style="margin: 0;">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status_pesanan" value="{{ \App\Models\Pesanan::STATUS_SEDANG_DIBUAT }}">
                                    <button type="submit" class="primary-default-btn" style="width: 100%; padding: 10px 14px; font-size: 13.5px;">
                                        <i data-feather="coffee" aria-hidden="true" style="width: 16px; height: 16px;"></i>
                                        <span>Sedang Dibuat</span>
                                    </button>
                                </form>
                            @elseif ($pesanan->status_pesanan === \App\Models\Pesanan::STATUS_SEDANG_DIBUAT)
                                @if ($pesanan->metode_pengambilan === \App\Models\Pesanan::PENGAMBILAN_JEMPUT)
                                    <form action="{{ route('admin.pesanan.status', $pesanan->id) }}" method="POST" style="margin: 0;">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status_pesanan" value="{{ \App\Models\Pesanan::STATUS_SIAP_DIJEMPUT }}">
                                        <button type="submit" class="primary-default-btn" style="width: 100%; padding: 10px 14px; font-size: 13.5px;">
                                            <i data-feather="shopping-bag" aria-hidden="true" style="width: 16px; height: 16px;"></i>
                                            <span>Siap Dijemput</span>
                                        </button>
                                    </form>
                                @else
                                    <form action="{{ route('admin.pesanan.status', $pesanan->id) }}" method="POST" style="margin: 0;">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status_pesanan" value="{{ \App\Models\Pesanan::STATUS_SEDANG_DIANTAR }}">
                                        <button type="submit" class="primary-default-btn" style="width: 100%; padding: 10px 14px; font-size: 13.5px;">
                                            <i data-feather="truck" aria-hidden="true" style="width: 16px; height: 16px;"></i>
                                            <span>Sedang Diantar</span>
                                        </button>
                                    </form>
                                @endif
                            @elseif (in_array($pesanan->status_pesanan, [\App\Models\Pesanan::STATUS_SIAP_DIJEMPUT, \App\Models\Pesanan::STATUS_SEDANG_DIANTAR], true))
                                <form action="{{ route('admin.pesanan.status', $pesanan->id) }}" method="POST" style="margin: 0;">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status_pesanan" value="{{ \App\Models\Pesanan::STATUS_SELESAI }}">
                                    <button type="submit" class="primary-default-btn" style="width: 100%; padding: 10px 14px; font-size: 13.5px;">
                                        <i data-feather="check-circle" aria-hidden="true" style="width: 16px; height: 16px;"></i>
                                        <span>Tandai Lunas &amp; Selesai</span>
                                    </button>
                                </form>
                            @endif
                        </div>

                        <div style="padding-top: 14px; border-top: 1px solid var(--wabi-border);">
                            <form action="{{ route('admin.pesanan.status', $pesanan->id) }}" method="POST" style="margin: 0;" onsubmit="return confirm('Yakin ingin membatalkan pesanan ini? Stok Ready Stock (jika sudah terpotong) akan dikembalikan.');">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status_pesanan" value="{{ \App\Models\Pesanan::STATUS_DIBATALKAN }}">
                                <label for="alasan_batal" class="wabi-sub-label" style="display: block; margin-bottom: 6px;">Batalkan Pesanan</label>
                                <input
                                    type="text"
                                    id="alasan_batal"
                                    name="alasan_batal"
                                    class="wabi-input"
                                    placeholder="Alasan batal (opsional)"
                                    value="{{ old('alasan_batal') }}"
                                    style="margin-bottom: 10px;"
                                >
                                <button type="submit" class="wabi-btn-outline" style="width: 100%; padding: 10px 14px; font-size: 13.5px; color: var(--wabi-danger) !important; border-color: var(--wabi-danger-border) !important; background-color: var(--wabi-danger-bg) !important;">
                                    <i data-feather="x-circle" aria-hidden="true" style="width: 16px; height: 16px;"></i>
                                    <span>Batalkan</span>
                                </button>
                            </form>
                        </div>
                    @else
                        <p class="wabi-id-sub" style="margin: 0;">Pesanan berstatus final ({{ $pesanan->status_label }}) dan tidak dapat diubah lagi.</p>
                    @endif
                </section>

                {{-- 3. Status Pembayaran --}}
                <section class="wabi-card">
                    <h2 class="wabi-section-title" style="margin-bottom: 4px;">Status Pembayaran</h2>
                    <p class="wabi-page-subtitle" style="margin-bottom: 12px;">
                        {{ $pesanan->metode_pembayaran_label }} &middot; <strong>{{ $pesanan->status_pembayaran_label }}</strong>
                    </p>

                    @if (! $isTerminal)
                        @if ($pesanan->status_pembayaran !== \App\Models\Pesanan::STATUS_PEMBAYARAN_LUNAS)
                            <form action="{{ route('admin.pesanan.pembayaran', $pesanan->id) }}" method="POST" style="margin: 0;">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status_pembayaran" value="{{ \App\Models\Pesanan::STATUS_PEMBAYARAN_LUNAS }}">
                                <button type="submit" class="primary-default-btn" style="width: 100%; padding: 10px 14px; font-size: 13.5px;">
                                    <i data-feather="check-circle" aria-hidden="true" style="width: 16px; height: 16px;"></i>
                                    <span>Tandai Lunas</span>
                                </button>
                            </form>
                        @else
                            <form action="{{ route('admin.pesanan.pembayaran', $pesanan->id) }}" method="POST" style="margin: 0;">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status_pembayaran" value="{{ \App\Models\Pesanan::STATUS_PEMBAYARAN_BELUM_LUNAS }}">
                                <button type="submit" class="wabi-btn-outline" style="width: 100%; padding: 10px 14px; font-size: 13px;">
                                    <span>Kembalikan ke Belum Lunas</span>
                                </button>
                            </form>
                        @endif
                    @else
                        <p class="wabi-id-sub" style="margin: 0;">Status pembayaran terkunci karena pesanan sudah {{ strtolower($pesanan->status_label) }}.</p>
                    @endif
                </section>

                {{-- 4. Ubah Jadwal PO / Pesanan --}}
                @if (! $isTerminal)
                    <section class="wabi-card">
                        <h2 class="wabi-section-title" style="margin-bottom: 4px;">Ubah Jadwal PO</h2>
                        <p class="wabi-page-subtitle" style="margin-bottom: 12px;">Sesuaikan tanggal atau slot waktu pengambilan/pengantaran.</p>

                        <form action="{{ route('admin.pesanan.tanggal', $pesanan->id) }}" method="POST" style="display: flex; flex-direction: column; gap: 10px; margin: 0;">
                            @csrf
                            @method('PATCH')
                            <div>
                                <label for="tanggal_dibutuhkan" class="wabi-sub-label" style="display: block; margin-bottom: 6px;">Tanggal Dibutuhkan</label>
                                <input
                                    type="date"
                                    id="tanggal_dibutuhkan"
                                    name="tanggal_dibutuhkan"
                                    class="wabi-input"
                                    min="{{ today()->toDateString() }}"
                                    value="{{ old('tanggal_dibutuhkan', $pesanan->tanggal_dibutuhkan?->toDateString()) }}"
                                    required
                                >
                            </div>
                            <div>
                                <label for="waktu_dibutuhkan" class="wabi-sub-label" style="display: block; margin-bottom: 6px;">Slot Waktu</label>
                                <select id="waktu_dibutuhkan" name="waktu_dibutuhkan" class="wabi-input">
                                    @foreach ($waktuOptions as $slot)
                                        <option value="{{ $slot }}" @selected(old('waktu_dibutuhkan', $pesanan->waktu_dibutuhkan) === $slot)>{{ $slot }}</option>
                                    @endforeach
                                    @if (!in_array($pesanan->waktu_dibutuhkan, $waktuOptions, true))
                                        <option value="{{ $pesanan->waktu_dibutuhkan }}" selected>{{ $pesanan->waktu_dibutuhkan }}</option>
                                    @endif
                                </select>
                            </div>
                            <button type="submit" class="wabi-btn-outline" style="width: 100%; padding: 10px 14px; font-size: 13.5px;">
                                <i data-feather="calendar" aria-hidden="true" style="width: 16px; height: 16px;"></i>
                                <span>Simpan Jadwal Baru</span>
                            </button>
                        </form>
                    </section>
                @endif
            </aside>
        </div>
    </div>
</main>
@endsection
