@extends('layouts.customer.app')

@section('title', 'Keranjang & Checkout - ' . config('toko.nama'))

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-4">
    <div>
        <h1 class="h3 mb-1">Keranjang &amp; Checkout</h1>
        <p class="text-muted small mb-0">Periksa rincian kue dan lengkapi jadwal pengambilan atau pengantaran dalam satu layar.</p>
    </div>
    <a href="{{ route('beranda') }}#produk" class="btn btn-outline-matcha rounded-pill px-4 align-self-start">
        <i class="fa fa-plus me-1" aria-hidden="true"></i> Tambah Kue Lain
    </a>
</div>

@if (empty($cart['items']))
    <div class="wabi-surface-card p-5 text-center shadow-sm">
        <div class="mb-3">
            <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-light border" style="width: 72px; height: 72px;">
                <i class="fa fa-shopping-basket fa-2x text-primary" aria-hidden="true"></i>
            </span>
        </div>
        <h2 class="h4 mb-2">Keranjang Belanja Anda Masih Kosong</h2>
        <p class="text-muted mb-4">Yuk pilih kue favorit Anda dari katalog Berkah Kue — tersedia pilihan Ready Stock maupun Pre-Order (PO).</p>
        <a href="{{ route('beranda') }}#produk" class="btn btn-primary rounded-pill px-5 py-2">
            <i class="fa fa-bread-slice me-2" aria-hidden="true"></i>Jelajahi Katalog Kue
        </a>
    </div>
@else
    <div class="row g-4 align-items-start">
        {{-- Kolom Kiri: Daftar Item Keranjang --}}
        <div class="col-lg-7">
            <div class="wabi-surface-card p-4 shadow-sm">
                <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                    <h2 class="h5 mb-0">Daftar Kue ({{ $cart['total_qty'] }} item)</h2>
                    @if ($cart['has_po'])
                        <span class="badge rounded-pill badge-preorder px-3 py-2">
                            <i class="fa fa-clock me-1" aria-hidden="true"></i>Pre-Order (PO)
                        </span>
                    @else
                        <span class="badge rounded-pill badge-ready-stock px-3 py-2">
                            <i class="fa fa-check-circle me-1" aria-hidden="true"></i>Ready Stock
                        </span>
                    @endif
                </div>

                <div class="d-flex flex-column gap-3">
                    @foreach ($cart['items'] as $item)
                        @php
                            $produk = $item['produk'];
                            $thumb = $produk->images->first()
                                ? asset('storage/' . $produk->images->first()->image_path)
                                : asset('assets-guest/img/product-v2-1.jpg');
                            $maxQty = $item['is_ready'] ? min(100, (int) $produk->stok) : 100;
                        @endphp
                        <div class="border rounded-3 p-3 bg-light">
                            <div class="row g-3 align-items-center">
                                <div class="col-3 col-sm-2">
                                    <img src="{{ $thumb }}" alt="{{ $produk->nama_produk }}" class="img-fluid rounded-2 w-100" style="height: 68px; object-fit: cover;">
                                </div>
                                <div class="col-9 col-sm-5">
                                    <h3 class="h6 mb-1">{{ $produk->nama_produk }}</h3>
                                    <div class="small text-muted mb-1">
                                        Rp {{ number_format($item['harga_satuan'], 0, ',', '.') }} / {{ $produk->satuan }}
                                    </div>
                                    @if ($item['is_ready'])
                                        <span class="badge rounded-pill badge-ready-stock" style="font-size: 11px;">
                                            Ready Stock (Sisa {{ $produk->stok }})
                                        </span>
                                    @else
                                        <span class="badge rounded-pill badge-preorder" style="font-size: 11px;">
                                            Pre-Order (PO)
                                        </span>
                                    @endif
                                </div>
                                <div class="col-12 col-sm-5">
                                    <div class="d-flex flex-wrap align-items-center justify-content-sm-end gap-2">
                                        <form method="POST" action="{{ route('keranjang.update', $item['produk_id']) }}" class="d-flex align-items-center gap-1 m-0">
                                            @csrf
                                            @method('PATCH')
                                            <label for="qty-{{ $item['produk_id'] }}" class="visually-hidden">Jumlah {{ $produk->nama_produk }}</label>
                                            <input type="number"
                                                   id="qty-{{ $item['produk_id'] }}"
                                                   name="jumlah"
                                                   value="{{ $item['jumlah'] }}"
                                                   min="1"
                                                   max="{{ $maxQty }}"
                                                   class="form-control form-control-sm text-center"
                                                   style="width: 68px;"
                                                   required>
                                            <button type="submit" class="btn btn-outline-matcha btn-sm rounded-pill px-2" title="Perbarui jumlah">
                                                Ubah
                                            </button>
                                        </form>

                                        <form method="POST" action="{{ route('keranjang.hapus', $item['produk_id']) }}" class="m-0">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-2" aria-label="Hapus {{ $produk->nama_produk }}">
                                                <i class="fa fa-trash-alt" aria-hidden="true"></i>
                                            </button>
                                        </form>
                                    </div>
                                    <div class="text-sm-end mt-2 fw-bold text-dark">
                                        Subtotal: Rp {{ number_format($item['subtotal'], 0, ',', '.') }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-4 pt-3 border-top d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted small d-block">Total Perkiraan Pesanan</span>
                        <span class="small text-muted">Belum termasuk ongkir jika diantar kurir</span>
                    </div>
                    <div class="fs-4 fw-bold text-primary">
                        Rp {{ number_format($cart['total_harga'], 0, ',', '.') }}
                    </div>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Form Checkout 1 Layar --}}
        <div class="col-lg-5">
            <div class="wabi-surface-card p-4 shadow-sm">
                <h2 class="h5 mb-3 pb-2 border-bottom">Detail Pemesan &amp; Pengiriman</h2>

                @if ($cart['has_po'])
                    <div class="alert border-0 rounded-3 mb-3 d-flex align-items-start gap-2" style="background-color: var(--kinako-tint); color: var(--chestnut); border-left: 4px solid var(--primary-accessible) !important;">
                        <i class="fa fa-info-circle text-primary mt-1 flex-shrink-0" aria-hidden="true"></i>
                        <div class="small">
                            <strong>Pesanan ini diproses sebagai Pre-Order (PO)</strong> karena ada item PO. Jadwal akan dikonfirmasi Admin via WhatsApp.
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('checkout.store') }}" id="checkoutForm">
                    @csrf

                    <div class="mb-3">
                        <label for="nama_penerima" class="form-label fw-semibold small">Nama Penerima <span class="text-danger">*</span></label>
                        <input type="text"
                               id="nama_penerima"
                               name="nama_penerima"
                               class="form-control @error('nama_penerima') is-invalid @enderror"
                               value="{{ old('nama_penerima', $user->name) }}"
                               maxlength="150"
                               required>
                        @error('nama_penerima')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="no_wa" class="form-label fw-semibold small">Nomor WhatsApp Aktif <span class="text-danger">*</span></label>
                        <input type="text"
                               id="no_wa"
                               name="no_wa"
                               class="form-control @error('no_wa') is-invalid @enderror"
                               value="{{ old('no_wa', $user->no_wa) }}"
                               placeholder="Contoh: 081234567890"
                               maxlength="25"
                               required>
                        @error('no_wa')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    @php
                        $selectedPengambilan = old('metode_pengambilan', 'antar');
                    @endphp
                    <div class="mb-3">
                        <span class="form-label fw-semibold small d-block">Metode Pengambilan <span class="text-danger">*</span></span>
                        <div class="row g-2">
                            <div class="col-6">
                                <label class="d-block border rounded-3 p-2 h-100 cursor-pointer bg-light">
                                    <div class="form-check mb-0">
                                        <input class="form-check-input" type="radio" name="metode_pengambilan" id="pengambilanAntar" value="antar" {{ $selectedPengambilan === 'antar' ? 'checked' : '' }}>
                                        <span class="form-check-label small fw-semibold">
                                            <i class="fa fa-motorcycle me-1 text-primary" aria-hidden="true"></i>Diantar Kurir Kami
                                        </span>
                                    </div>
                                </label>
                            </div>
                            <div class="col-6">
                                <label class="d-block border rounded-3 p-2 h-100 cursor-pointer bg-light">
                                    <div class="form-check mb-0">
                                        <input class="form-check-input" type="radio" name="metode_pengambilan" id="pengambilanJemput" value="jemput" {{ $selectedPengambilan === 'jemput' ? 'checked' : '' }}>
                                        <span class="form-check-label small fw-semibold">
                                            <i class="fa fa-store me-1 text-matcha" aria-hidden="true"></i>Jemput di Rumah
                                        </span>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div id="panelAlamatAntar" class="mb-3 {{ $selectedPengambilan === 'antar' ? '' : 'd-none' }}">
                        <label for="alamat_antar" class="form-label fw-semibold small">Alamat Lengkap &amp; Patokan <span class="text-danger">*</span></label>
                        <textarea id="alamat_antar"
                                  name="alamat_antar"
                                  rows="2"
                                  class="form-control @error('alamat_antar') is-invalid @enderror"
                                  placeholder="Contoh: Jl. Melati No. 12, dekat masjid / pagar putih"
                                  maxlength="500">{{ old('alamat_antar', $user->alamat) }}</textarea>
                        @error('alamat_antar')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text small">Ongkir kurir kami dikonfirmasi Admin via WhatsApp sesuai jarak.</div>
                    </div>

                    <div id="panelJemputToko" class="mb-3 p-3 rounded-3 border bg-matcha-tint {{ $selectedPengambilan === 'jemput' ? '' : 'd-none' }}">
                        <div class="small fw-semibold mb-1">
                            <i class="fa fa-map-marker-alt me-1" aria-hidden="true"></i> Lokasi Penjemputan ({{ $toko['nama'] }})
                        </div>
                        <p class="small mb-2 text-dark">{{ $toko['alamat'] }}</p>
                        <a href="{{ $toko['maps_url'] }}" target="_blank" rel="noopener" class="btn btn-sm btn-matcha rounded-pill px-3">
                            <i class="fa fa-map-marked-alt me-1" aria-hidden="true"></i> Buka Titik Maps Toko
                        </a>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-sm-6">
                            <label for="tanggal_dibutuhkan" class="form-label fw-semibold small">Tanggal Dibutuhkan <span class="text-danger">*</span></label>
                            @if ($cart['has_po'])
                                <input type="date"
                                       id="tanggal_dibutuhkan"
                                       name="tanggal_dibutuhkan"
                                       min="{{ $todayDate }}"
                                       value="{{ old('tanggal_dibutuhkan', $defaultTanggalPo) }}"
                                       class="form-control @error('tanggal_dibutuhkan') is-invalid @enderror"
                                       required>
                                @error('tanggal_dibutuhkan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            @else
                                <input type="hidden" name="tanggal_dibutuhkan" value="{{ $todayDate }}">
                                <div id="tanggal_dibutuhkan" class="form-control bg-light text-dark fw-semibold">
                                    Hari Ini ({{ now()->format('d/m/Y') }})
                                </div>
                            @endif
                        </div>
                        <div class="col-sm-6">
                            <label for="waktu_dibutuhkan" class="form-label fw-semibold small">Waktu / Jam <span class="text-danger">*</span></label>
                            @php
                                $waktuOptions = [
                                    'Secepatnya',
                                    'Pagi (08.00 - 11.00)',
                                    'Siang (11.00 - 15.00)',
                                    'Sore (15.00 - 18.00)',
                                ];
                                $selectedWaktu = old('waktu_dibutuhkan', $cart['has_po'] ? 'Pagi (08.00 - 11.00)' : 'Secepatnya');
                            @endphp
                            <select id="waktu_dibutuhkan" name="waktu_dibutuhkan" class="form-select @error('waktu_dibutuhkan') is-invalid @enderror" required>
                                @foreach ($waktuOptions as $opt)
                                    <option value="{{ $opt }}" {{ $selectedWaktu === $opt ? 'selected' : '' }}>{{ $opt }}</option>
                                @endforeach
                            </select>
                            @error('waktu_dibutuhkan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    @php
                        $selectedPembayaran = old('metode_pembayaran', 'bayar_di_tempat');
                    @endphp
                    <div class="mb-3">
                        <span class="form-label fw-semibold small d-block">Metode Pembayaran <span class="text-danger">*</span></span>
                        <div class="d-flex flex-column gap-2">
                            <label class="border rounded-3 p-2 cursor-pointer bg-light">
                                <div class="form-check mb-0">
                                    <input class="form-check-input" type="radio" name="metode_pembayaran" id="bayarDiTempat" value="bayar_di_tempat" {{ $selectedPembayaran === 'bayar_di_tempat' ? 'checked' : '' }}>
                                    <span class="form-check-label small fw-semibold">Bayar di Tempat (COD / Saat Jemput)</span>
                                </div>
                            </label>
                            <label class="border rounded-3 p-2 cursor-pointer bg-light">
                                <div class="form-check mb-0">
                                    <input class="form-check-input" type="radio" name="metode_pembayaran" id="bayarTransfer" value="transfer" {{ $selectedPembayaran === 'transfer' ? 'checked' : '' }}>
                                    <span class="form-check-label small fw-semibold">Transfer / QRIS</span>
                                </div>
                            </label>
                        </div>

                        <div id="panelInfoTransfer" class="mt-2 p-3 rounded-3 border bg-light small {{ $selectedPembayaran === 'transfer' ? '' : 'd-none' }}">
                            <div class="fw-semibold text-dark mb-1">Informasi Rekening / QRIS:</div>
                            <div>Bank: <strong>{{ $toko['pembayaran']['bank'] }}</strong></div>
                            <div>No. Rekening: <strong>{{ $toko['pembayaran']['no_rekening'] }}</strong></div>
                            <div>Atas Nama: <strong>{{ $toko['pembayaran']['atas_nama'] }}</strong></div>
                            <div class="text-muted mt-1">{{ $toko['pembayaran']['qris_catatan'] }}</div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="catatan" class="form-label fw-semibold small">Catatan Tambahan (Opsional)</label>
                        <textarea id="catatan"
                                  name="catatan"
                                  rows="2"
                                  class="form-control @error('catatan') is-invalid @enderror"
                                  placeholder="Contoh: Tulisan ucapan ulang tahun, tingkat kemanisan, dll."
                                  maxlength="500">{{ old('catatan') }}</textarea>
                        @error('catatan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary w-100 rounded-pill py-3 fw-bold shadow-sm">
                        <i class="fa fa-check-circle me-2" aria-hidden="true"></i>Buat Pesanan
                    </button>
                </form>
            </div>
        </div>
    </div>
@endif
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var radioAntar = document.getElementById('pengambilanAntar');
    var radioJemput = document.getElementById('pengambilanJemput');
    var panelAntar = document.getElementById('panelAlamatAntar');
    var panelJemput = document.getElementById('panelJemputToko');
    var alamatInput = document.getElementById('alamat_antar');

    function syncPengambilan() {
        if (!radioAntar || !radioJemput) return;
        var isAntar = radioAntar.checked;
        if (panelAntar) panelAntar.classList.toggle('d-none', !isAntar);
        if (panelJemput) panelJemput.classList.toggle('d-none', isAntar);
        if (alamatInput) {
            if (isAntar) {
                alamatInput.setAttribute('required', 'required');
            } else {
                alamatInput.removeAttribute('required');
            }
        }
    }

    if (radioAntar) radioAntar.addEventListener('change', syncPengambilan);
    if (radioJemput) radioJemput.addEventListener('change', syncPengambilan);
    syncPengambilan();

    var radioCod = document.getElementById('bayarDiTempat');
    var radioTransfer = document.getElementById('bayarTransfer');
    var panelTransfer = document.getElementById('panelInfoTransfer');

    function syncPembayaran() {
        if (!radioTransfer || !panelTransfer) return;
        panelTransfer.classList.toggle('d-none', !radioTransfer.checked);
    }

    if (radioCod) radioCod.addEventListener('change', syncPembayaran);
    if (radioTransfer) radioTransfer.addEventListener('change', syncPembayaran);
    syncPembayaran();
});
</script>
@endpush
