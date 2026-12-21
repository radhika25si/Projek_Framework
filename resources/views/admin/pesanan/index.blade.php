@extends('layouts.admin.app')

@section('title', 'Daftar Pesanan | Berkah Kue Admin')

@section('content')
@php
    $filters = [
        'semua' => 'Semua',
        'perlu_konfirmasi' => 'Perlu Konfirmasi',
        'hari_ini' => 'Hari Ini',
        'besok' => 'Besok',
        'belum_lunas' => 'Belum Lunas',
    ];
@endphp

<main class="main" id="skip-target">
    <div class="container wabi-page-wrap">
        <div class="wabi-page-header">
            <div>
                <h1 class="main-title" style="margin-bottom: 5px;">Daftar Pesanan</h1>
                <p class="wabi-page-subtitle">Pantau antrean Ready Stock &amp; Pre-Order (PO), konfirmasi jadwal dapur, serta status pembayaran.</p>
            </div>
            <div class="wabi-header-actions">
                <a href="{{ route('admin.pesanan.index', ['filter' => 'perlu_konfirmasi']) }}" class="wabi-btn-outline" style="padding: 10px 16px; font-size: 13.5px;">
                    <i data-feather="bell" aria-hidden="true" style="width: 16px; height: 16px;"></i>
                    <span>Perlu Konfirmasi ({{ $perluKonfirmasiCount }})</span>
                </a>
            </div>
        </div>

        <x-alert />

        {{-- Ringkasan Antrean per Tanggal & Status --}}
        <section class="wabi-kpi-grid" aria-label="Ringkasan antrean pesanan">
            <x-stat-card
                title="Hari Ini"
                :value="$hariIniCount . ' Pesanan'"
                icon="calendar"
                color="success"
                :featured="true"
                :href="route('admin.pesanan.index', ['filter' => 'hari_ini'])"
                subtitle="Jadwal dibutuhkan hari ini"
            />
            <x-stat-card
                title="Besok"
                :value="$besokCount . ' Pesanan'"
                icon="clock"
                color="primary"
                :href="route('admin.pesanan.index', ['filter' => 'besok'])"
                subtitle="Persiapan antrean besok"
            />
            <x-stat-card
                title="Perlu Konfirmasi"
                :value="$perluKonfirmasiCount . ' Pesanan'"
                icon="alert-circle"
                color="warning"
                :href="route('admin.pesanan.index', ['filter' => 'perlu_konfirmasi'])"
                subtitle="Status Menunggu Konfirmasi"
            />
            <x-stat-card
                title="Belum Lunas"
                :value="$belumLunasCount . ' Pesanan'"
                icon="credit-card"
                color="neutral"
                :href="route('admin.pesanan.index', ['filter' => 'belum_lunas'])"
                subtitle="Menunggu verifikasi pembayaran"
            />
        </section>

        {{-- Filter Cepat & Pencarian --}}
        <section class="wabi-card" style="margin-bottom: 20px; padding: 16px 20px;">
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
                <div style="display: flex; align-items: center; flex-wrap: wrap; gap: 8px;" role="navigation" aria-label="Filter cepat pesanan">
                    @foreach ($filters as $key => $label)
                        @php
                            $isCurrent = $activeFilter === $key;
                            $urlParams = array_filter([
                                'filter' => $key === 'semua' ? null : $key,
                                'q' => $searchQuery !== '' ? $searchQuery : null,
                            ]);
                        @endphp
                        <a
                            href="{{ route('admin.pesanan.index', $urlParams) }}"
                            class="{{ $isCurrent ? 'primary-default-btn' : 'wabi-btn-outline' }}"
                            style="padding: 8px 14px; min-height: 38px; font-size: 13px; border-radius: 999px !important;"
                        >
                            <span>{{ $label }}</span>
                            @if ($key === 'perlu_konfirmasi' && $perluKonfirmasiCount > 0)
                                <span style="background: rgba(255,255,255,0.22); padding: 1px 7px; border-radius: 999px; font-size: 11px;">
                                    {{ $perluKonfirmasiCount }}
                                </span>
                            @endif
                        </a>
                    @endforeach
                </div>

                <form action="{{ route('admin.pesanan.index') }}" method="GET" style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                    @if ($activeFilter !== 'semua')
                        <input type="hidden" name="filter" value="{{ $activeFilter }}">
                    @endif
                    <input
                        type="search"
                        name="q"
                        value="{{ $searchQuery }}"
                        class="wabi-input"
                        placeholder="Cari kode, nama, atau WA..."
                        aria-label="Cari pesanan"
                        style="width: 240px; min-height: 38px; padding: 8px 12px;"
                    >
                    <button type="submit" class="wabi-btn-filter" style="min-height: 38px; padding: 8px 14px !important;">
                        <i data-feather="search" aria-hidden="true" style="width: 15px; height: 15px;"></i>
                        <span>Cari</span>
                    </button>
                    @if ($searchQuery !== '' || $activeFilter !== 'semua')
                        <a href="{{ route('admin.pesanan.index') }}" class="wabi-btn-outline" style="min-height: 38px; padding: 8px 12px; font-size: 13px;">
                            Reset
                        </a>
                    @endif
                </form>
            </div>
        </section>

        {{-- Tabel Pesanan --}}
        <section class="wabi-card" style="padding: 0;" aria-label="Daftar pesanan masuk">
            <div class="wabi-table-scroll">
                <table class="posts-table wabi-table">
                    <thead>
                        <tr class="users-table-info">
                            <th>Kode Order</th>
                            <th>Penerima</th>
                            <th>Tipe</th>
                            <th>Jadwal Dibutuhkan</th>
                            <th>Pengambilan</th>
                            <th>Total</th>
                            <th>Status &amp; Pembayaran</th>
                            <th style="text-align: center; width: 110px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pesanans as $item)
                            @php
                                $statusVariant = match ($item->status_pesanan) {
                                    \App\Models\Pesanan::STATUS_SELESAI => 'success',
                                    \App\Models\Pesanan::STATUS_DIBATALKAN => 'danger',
                                    default => 'warning',
                                };
                                $paymentVariant = $item->status_pembayaran === \App\Models\Pesanan::STATUS_PEMBAYARAN_LUNAS ? 'success' : 'neutral';
                            @endphp
                            <tr>
                                <td>
                                    <a href="{{ route('admin.pesanan.show', $item->id) }}" style="font-weight: 700; color: var(--wabi-espresso); text-decoration: none;">
                                        {{ $item->kode_pesanan }}
                                    </a>
                                    <div class="wabi-id-sub">
                                        {{ $item->details->count() }} item &middot; {{ $item->created_at?->format('d M H:i') }}
                                    </div>
                                </td>
                                <td>
                                    <strong style="color: var(--wabi-chestnut); font-size: 13.5px;">{{ $item->nama_penerima }}</strong>
                                    <div class="wabi-id-sub">{{ $item->no_wa }}</div>
                                </td>
                                <td>
                                    <x-status-badge
                                        :status="$item->tipe_label"
                                        :variant="$item->tipe_pesanan === \App\Models\Pesanan::TIPE_PO ? 'warning' : 'success'"
                                    />
                                </td>
                                <td>
                                    <strong style="font-size: 13.5px;">{{ $item->tanggal_dibutuhkan?->format('d M Y') }}</strong>
                                    <div class="wabi-id-sub">{{ $item->waktu_dibutuhkan }}</div>
                                </td>
                                <td style="font-size: 13px;">
                                    {{ $item->metode_pengambilan_label }}
                                </td>
                                <td style="font-weight: 700; font-size: 13.5px;">
                                    Rp {{ number_format($item->total_harga, 0, ',', '.') }}
                                </td>
                                <td>
                                    <div style="display: flex; flex-direction: column; align-items: flex-start; gap: 5px;">
                                        <x-status-badge :status="$item->status_label" :variant="$statusVariant" />
                                        <x-status-badge :status="$item->status_pembayaran_label" :variant="$paymentVariant" />
                                    </div>
                                </td>
                                <td style="text-align: center;">
                                    <a href="{{ route('admin.pesanan.show', $item->id) }}" class="wabi-btn-outline" style="min-height: 36px; padding: 6px 12px; font-size: 12.5px;">
                                        <i data-feather="eye" aria-hidden="true" style="width: 14px; height: 14px;"></i>
                                        <span>Detail</span>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="wabi-empty-cell">
                                    <i data-feather="shopping-bag" aria-hidden="true" style="width: 40px; height: 40px; margin-bottom: 10px;"></i>
                                    @if ($searchQuery !== '' || $activeFilter !== 'semua')
                                        <p class="wabi-empty-title">Tidak ada pesanan yang sesuai filter atau pencarian</p>
                                        <p class="wabi-page-subtitle" style="margin-bottom: 12px;">Coba ubah filter antrean atau hapus kata kunci pencarian.</p>
                                        <a href="{{ route('admin.pesanan.index') }}" class="wabi-btn-outline" style="padding: 8px 16px; font-size: 13px;">
                                            Tampilkan Semua Pesanan
                                        </a>
                                    @else
                                        <p class="wabi-empty-title">Belum ada pesanan masuk</p>
                                        <p class="wabi-page-subtitle">Pesanan pelanggan yang dibuat melalui katalog akan tampil di antrean ini.</p>
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($pesanans->hasPages())
                <div style="padding: 16px 20px; border-top: 1px solid var(--wabi-border); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
                    <span class="wabi-id-sub">
                        Menampilkan {{ $pesanans->firstItem() }}–{{ $pesanans->lastItem() }} dari {{ $pesanans->total() }} pesanan
                    </span>
                    <div style="display: flex; gap: 8px;">
                        @if ($pesanans->onFirstPage())
                            <span class="wabi-btn-outline" style="opacity: 0.5; pointer-events: none; min-height: 36px; padding: 6px 12px; font-size: 12.5px;">Sebelumnya</span>
                        @else
                            <a href="{{ $pesanans->previousPageUrl() }}" class="wabi-btn-outline" style="min-height: 36px; padding: 6px 12px; font-size: 12.5px;">Sebelumnya</a>
                        @endif

                        @if ($pesanans->hasMorePages())
                            <a href="{{ $pesanans->nextPageUrl() }}" class="wabi-btn-outline" style="min-height: 36px; padding: 6px 12px; font-size: 12.5px;">Berikutnya</a>
                        @else
                            <span class="wabi-btn-outline" style="opacity: 0.5; pointer-events: none; min-height: 36px; padding: 6px 12px; font-size: 12.5px;">Berikutnya</span>
                        @endif
                    </div>
                </div>
            @endif
        </section>
    </div>
</main>
@endsection
