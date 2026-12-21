@extends('layouts.customer.app')

@section('title', 'Nota Pesanan ' . $pesanan->kode_pesanan . ' - ' . config('toko.nama'))

@section('content')
@php
    $statusBadgeClass = match ($pesanan->status_pesanan) {
        \App\Models\Pesanan::STATUS_SELESAI => 'bg-success text-white',
        \App\Models\Pesanan::STATUS_DIBATALKAN => 'bg-danger text-white',
        \App\Models\Pesanan::STATUS_MENUNGGU_KONFIRMASI => 'badge-preorder',
        default => 'badge-ready-stock',
    };
@endphp

<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="wabi-surface-card p-4 p-md-5 shadow-sm">
            {{-- Header Nota --}}
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 pb-4 mb-4 border-bottom">
                <div>
                    <span class="text-uppercase small fw-semibold text-matcha d-block mb-1">Nota Pesanan {{ $toko['nama'] }}</span>
                    <h1 class="h3 mb-1">{{ $pesanan->kode_pesanan }}</h1>
                    <p class="text-muted small mb-0">Dibuat pada {{ $pesanan->created_at?->format('d/m/Y H:i') }} WIB</p>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <span class="badge rounded-pill px-3 py-2 {{ $pesanan->tipe_pesanan === \App\Models\Pesanan::TIPE_PO ? 'badge-preorder' : 'badge-ready-stock' }}">
                        {{ $pesanan->tipe_label }}
                    </span>
                    <span class="badge rounded-pill px-3 py-2 {{ $statusBadgeClass }}">
                        {{ $pesanan->status_label }}
                    </span>
                    <span class="badge rounded-pill px-3 py-2 {{ $pesanan->status_pembayaran === \App\Models\Pesanan::STATUS_PEMBAYARAN_LUNAS ? 'bg-success text-white' : 'bg-light text-dark border' }}">
                        {{ $pesanan->status_pembayaran_label }}
                    </span>
                </div>
            </div>

            {{-- Notice Pembatalan --}}
            @if ($pesanan->status_pesanan === \App\Models\Pesanan::STATUS_DIBATALKAN)
                <div class="alert alert-danger rounded-3 d-flex align-items-start gap-2 mb-4" role="alert">
                    <i class="fa fa-times-circle mt-1 flex-shrink-0" aria-hidden="true"></i>
                    <div>
                        <strong class="d-block">Pesanan Dibatalkan</strong>
                        <span class="small">{{ $pesanan->alasan_batal ?: 'Pesanan ini dibatalkan oleh pihak toko.' }}</span>
                    </div>
                </div>
            @endif

            {{-- CTA Konfirmasi WhatsApp --}}
            @if ($pesanan->status_pesanan !== \App\Models\Pesanan::STATUS_DIBATALKAN)
                <div class="p-3 p-md-4 rounded-3 mb-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3" style="background-color: var(--matcha-tint); border: 1px solid var(--matcha);">
                    <div>
                        <h2 class="h6 mb-1 text-matcha fw-bold">Konfirmasi Pesanan ke WhatsApp Toko</h2>
                        <p class="small mb-0 text-dark">Klik tombol di samping untuk mengirim nota pesanan ini otomatis ke WhatsApp {{ $toko['nama'] }}.</p>
                    </div>
                    <a href="{{ $waConfirmUrl }}" target="_blank" rel="noopener" class="btn btn-matcha rounded-pill px-4 py-2 fw-bold text-nowrap shadow-sm">
                        <i class="fab fa-whatsapp me-2" aria-hidden="true"></i>Konfirmasi ke WhatsApp
                    </a>
                </div>
            @endif

            {{-- Ringkasan Pemesan, Pengambilan & Pembayaran --}}
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <div class="p-3 rounded-3 bg-light border h-100">
                        <h3 class="h6 mb-2 text-dark">Informasi Pemesan &amp; Pengambilan</h3>
                        <dl class="row small mb-0">
                            <dt class="col-5 text-muted">Nama Penerima</dt>
                            <dd class="col-7 fw-semibold text-dark">{{ $pesanan->nama_penerima }}</dd>

                            <dt class="col-5 text-muted">No. WhatsApp</dt>
                            <dd class="col-7 fw-semibold text-dark">{{ $pesanan->no_wa }}</dd>

                            <dt class="col-5 text-muted">Pengambilan</dt>
                            <dd class="col-7 fw-semibold text-dark">{{ $pesanan->metode_pengambilan_label }}</dd>

                            @if ($pesanan->metode_pengambilan === \App\Models\Pesanan::PENGAMBILAN_ANTAR)
                                <dt class="col-5 text-muted">Alamat Antar</dt>
                                <dd class="col-7 text-dark mb-0">{{ $pesanan->alamat_antar }}</dd>
                            @else
                                <dt class="col-5 text-muted">Lokasi Jemput</dt>
                                <dd class="col-7 text-dark mb-0">
                                    {{ $toko['alamat'] }}
                                    <a href="{{ $toko['maps_url'] }}" target="_blank" rel="noopener" class="d-inline-block mt-1 text-matcha fw-semibold">
                                        <i class="fa fa-map-marked-alt me-1" aria-hidden="true"></i>Lihat Maps
                                    </a>
                                </dd>
                            @endif
                        </dl>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 rounded-3 bg-light border h-100">
                        <h3 class="h6 mb-2 text-dark">Jadwal &amp; Pembayaran</h3>
                        <dl class="row small mb-0">
                            <dt class="col-5 text-muted">Tanggal</dt>
                            <dd class="col-7 fw-semibold text-dark">{{ $pesanan->tanggal_dibutuhkan?->format('d/m/Y') }}</dd>

                            <dt class="col-5 text-muted">Waktu</dt>
                            <dd class="col-7 fw-semibold text-dark">{{ $pesanan->waktu_dibutuhkan }}</dd>

                            <dt class="col-5 text-muted">Pembayaran</dt>
                            <dd class="col-7 fw-semibold text-dark">{{ $pesanan->metode_pembayaran_label }}</dd>

                            @if ($pesanan->metode_pembayaran === \App\Models\Pesanan::PEMBAYARAN_TRANSFER)
                                <dt class="col-5 text-muted">Rekening Toko</dt>
                                <dd class="col-7 text-dark">
                                    {{ $toko['pembayaran']['bank'] }} &middot; {{ $toko['pembayaran']['no_rekening'] }}<br>
                                    <span class="text-muted">a.n. {{ $toko['pembayaran']['atas_nama'] }}</span>
                                </dd>
                            @endif

                            @if ($pesanan->catatan)
                                <dt class="col-5 text-muted">Catatan</dt>
                                <dd class="col-7 text-dark mb-0">{{ $pesanan->catatan }}</dd>
                            @endif
                        </dl>
                    </div>
                </div>
            </div>

            {{-- Rincian Item --}}
            <h3 class="h6 mb-3">Rincian Kue Dipesan</h3>
            <div class="table-responsive mb-4">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Produk</th>
                            <th>Jenis</th>
                            <th class="text-end">Harga</th>
                            <th class="text-center">Jumlah</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pesanan->details as $detail)
                            <tr>
                                <td class="fw-semibold text-dark">{{ $detail->nama_produk }}</td>
                                <td>
                                    <span class="badge rounded-pill {{ $detail->tipe_item === \App\Models\Pesanan::TIPE_PO ? 'badge-preorder' : 'badge-ready-stock' }}" style="font-size: 11px;">
                                        {{ $detail->tipe_item_label }}
                                    </span>
                                </td>
                                <td class="text-end">Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</td>
                                <td class="text-center">{{ $detail->jumlah }}</td>
                                <td class="text-end fw-semibold">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="4" class="text-end fs-5">Total Pesanan</th>
                            <th class="text-end fs-5 text-primary">Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</th>
                        </tr>
                    </tfoot>
                </table>
            </div>

            {{-- Navigasi Bawah --}}
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pt-3 border-top">
                <a href="{{ route('pesanan-saya.index') }}" class="btn btn-outline-matcha rounded-pill px-4">
                    <i class="fa fa-receipt me-1" aria-hidden="true"></i> Lihat Pesanan Saya
                </a>
                <a href="{{ route('beranda') }}#produk" class="btn btn-primary rounded-pill px-4">
                    <i class="fa fa-arrow-left me-1" aria-hidden="true"></i> Kembali ke Katalog
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
