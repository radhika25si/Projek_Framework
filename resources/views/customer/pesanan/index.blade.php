@extends('layouts.customer.app')

@section('title', 'Pesanan Saya - ' . config('toko.nama'))

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-4">
    <div>
        <h1 class="h3 mb-1">Pesanan Saya</h1>
        <p class="text-muted small mb-0">Pantau status pesanan dan buka nota untuk konfirmasi via WhatsApp.</p>
    </div>
    <a href="{{ route('beranda') }}#produk" class="btn btn-primary rounded-pill px-4 align-self-start">
        <i class="fa fa-plus me-1" aria-hidden="true"></i> Pesan Kue Lagi
    </a>
</div>

@if ($pesanans->isEmpty())
    <div class="wabi-surface-card p-5 text-center shadow-sm">
        <div class="mb-3">
            <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-light border" style="width: 72px; height: 72px;">
                <i class="fa fa-receipt fa-2x text-primary" aria-hidden="true"></i>
            </span>
        </div>
        <h2 class="h4 mb-2">Belum Ada Riwayat Pesanan</h2>
        <p class="text-muted mb-4">Pesanan yang Anda buat akan muncul di sini lengkap dengan kode order dan status terbarunya.</p>
        <a href="{{ route('beranda') }}#produk" class="btn btn-primary rounded-pill px-5 py-2">
            Lihat Katalog Kue
        </a>
    </div>
@else
    <div class="d-flex flex-column gap-3">
        @foreach ($pesanans as $item)
            @php
                $statusBadgeClass = match ($item->status_pesanan) {
                    \App\Models\Pesanan::STATUS_SELESAI => 'bg-success text-white',
                    \App\Models\Pesanan::STATUS_DIBATALKAN => 'bg-danger text-white',
                    \App\Models\Pesanan::STATUS_MENUNGGU_KONFIRMASI => 'badge-preorder',
                    default => 'badge-ready-stock',
                };
            @endphp
            <div class="wabi-surface-card p-4 shadow-sm">
                <div class="row g-3 align-items-center">
                    <div class="col-md-5">
                        <div class="d-flex align-items-center flex-wrap gap-2 mb-1">
                            <span class="fw-bold text-dark fs-5">{{ $item->kode_pesanan }}</span>
                            <span class="badge rounded-pill {{ $item->tipe_pesanan === \App\Models\Pesanan::TIPE_PO ? 'badge-preorder' : 'badge-ready-stock' }}" style="font-size: 11px;">
                                {{ $item->tipe_label }}
                            </span>
                        </div>
                        <div class="small text-muted">
                            {{ $item->details->count() }} jenis kue &middot;
                            {{ $item->metode_pengambilan_label }} &middot;
                            Jadwal: <strong>{{ $item->tanggal_dibutuhkan?->format('d/m/Y') }}</strong> ({{ $item->waktu_dibutuhkan }})
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="d-flex flex-wrap gap-2">
                            <span class="badge rounded-pill px-3 py-2 {{ $statusBadgeClass }}">
                                {{ $item->status_label }}
                            </span>
                            <span class="badge rounded-pill px-3 py-2 {{ $item->status_pembayaran === \App\Models\Pesanan::STATUS_PEMBAYARAN_LUNAS ? 'bg-success text-white' : 'bg-light text-dark border' }}">
                                {{ $item->status_pembayaran_label }}
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3 text-md-end">
                        <div class="fw-bold text-primary fs-5 mb-2">
                            Rp {{ number_format($item->total_harga, 0, ',', '.') }}
                        </div>
                        <a href="{{ route('pesanan.nota', $item->kode_pesanan) }}" class="btn btn-outline-matcha btn-sm rounded-pill px-3">
                            <i class="fa fa-file-invoice me-1" aria-hidden="true"></i> Lihat Nota
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection
