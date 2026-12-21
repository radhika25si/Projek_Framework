<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Services\CartService;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function store(Request $request, CartService $cartService): RedirectResponse
    {
        $cart = $cartService->getCartData();

        if ($cart['pruned']) {
            return redirect()->route('keranjang.index')
                ->with('error', 'Beberapa produk di keranjang Anda sudah tidak tersedia dan telah dihapus. Silakan periksa kembali keranjang Anda.');
        }

        if ($cart['items'] === []) {
            return redirect()->route('keranjang.index')
                ->with('error', 'Keranjang belanja Anda masih kosong.');
        }

        $tipePesanan = $cart['has_po'] ? Pesanan::TIPE_PO : Pesanan::TIPE_READY;

        $tanggalRule = $tipePesanan === Pesanan::TIPE_PO
            ? 'required|date|after_or_equal:today'
            : 'nullable|date|after_or_equal:today';

        $validated = $request->validate([
            'nama_penerima' => 'required|string|max:150',
            'no_wa' => 'required|string|min:8|max:25',
            'metode_pengambilan' => 'required|in:antar,jemput',
            'alamat_antar' => 'required_if:metode_pengambilan,antar|nullable|string|max:500',
            'tanggal_dibutuhkan' => $tanggalRule,
            'waktu_dibutuhkan' => 'required|string|max:50',
            'metode_pembayaran' => 'required|in:bayar_di_tempat,transfer',
            'catatan' => 'nullable|string|max:500',
        ], [
            'nama_penerima.required' => 'Nama penerima wajib diisi.',
            'nama_penerima.max' => 'Nama penerima maksimal 150 karakter.',
            'no_wa.required' => 'Nomor WhatsApp wajib diisi.',
            'no_wa.min' => 'Nomor WhatsApp minimal 8 karakter.',
            'no_wa.max' => 'Nomor WhatsApp maksimal 25 karakter.',
            'metode_pengambilan.required' => 'Metode pengambilan wajib dipilih.',
            'metode_pengambilan.in' => 'Metode pengambilan tidak valid.',
            'alamat_antar.required_if' => 'Alamat antar wajib diisi untuk pengiriman kurir.',
            'alamat_antar.max' => 'Alamat antar maksimal 500 karakter.',
            'tanggal_dibutuhkan.required' => 'Tanggal dibutuhkan wajib diisi untuk pesanan Pre-Order (PO).',
            'tanggal_dibutuhkan.date' => 'Format tanggal dibutuhkan tidak valid.',
            'tanggal_dibutuhkan.after_or_equal' => 'Tanggal dibutuhkan minimal hari ini.',
            'waktu_dibutuhkan.required' => 'Waktu dibutuhkan wajib dipilih.',
            'waktu_dibutuhkan.max' => 'Waktu dibutuhkan maksimal 50 karakter.',
            'metode_pembayaran.required' => 'Metode pembayaran wajib dipilih.',
            'metode_pembayaran.in' => 'Metode pembayaran tidak valid.',
            'catatan.max' => 'Catatan maksimal 500 karakter.',
        ]);

        // Re-check Ready Stock quantity caps against live stock
        $detailPayloads = [];
        $totalHarga = 0;

        foreach ($cart['items'] as $item) {
            $produk = $item['produk'];
            $jumlah = (int) $item['jumlah'];

            if ((int) $produk->stok > 0 && $jumlah > (int) $produk->stok) {
                return back()
                    ->withInput()
                    ->withErrors(['keranjang' => "Stok {$produk->nama_produk} hanya tersisa {$produk->stok} {$produk->satuan}."])
                    ->with('error', "Stok {$produk->nama_produk} hanya tersisa {$produk->stok} {$produk->satuan}.");
            }

            $hargaSatuan = (int) round((float) $produk->harga);
            $subtotal = $hargaSatuan * $jumlah;
            $totalHarga += $subtotal;

            $detailPayloads[] = [
                'produk_id' => $produk->produk_id,
                'nama_produk' => $produk->nama_produk,
                'harga_satuan' => $hargaSatuan,
                'jumlah' => $jumlah,
                'subtotal' => $subtotal,
                'tipe_item' => $produk->isReadyStock() ? Pesanan::TIPE_READY : Pesanan::TIPE_PO,
            ];
        }

        $alamatAntar = $validated['metode_pengambilan'] === Pesanan::PENGAMBILAN_ANTAR
            ? trim((string) ($validated['alamat_antar'] ?? ''))
            : null;
        if ($alamatAntar === '') {
            $alamatAntar = null;
        }

        $tanggalDibutuhkan = $tipePesanan === Pesanan::TIPE_READY
            ? today()->toDateString()
            : Carbon::parse($validated['tanggal_dibutuhkan'])->toDateString();

        $catatan = isset($validated['catatan']) && trim((string) $validated['catatan']) !== ''
            ? trim((string) $validated['catatan'])
            : null;

        $user = Auth::user();
        $pesanan = null;
        $maxAttempts = 3;

        for ($attempt = 1; $attempt <= $maxAttempts; $attempt++) {
            try {
                $pesanan = DB::transaction(function () use (
                    $user,
                    $validated,
                    $tipePesanan,
                    $alamatAntar,
                    $tanggalDibutuhkan,
                    $totalHarga,
                    $catatan,
                    $detailPayloads
                ): Pesanan {
                    $kodePesanan = Pesanan::generateKodePesanan();

                    $created = Pesanan::create([
                        'kode_pesanan' => $kodePesanan,
                        'user_id' => $user->id,
                        'nama_penerima' => trim((string) $validated['nama_penerima']),
                        'no_wa' => trim((string) $validated['no_wa']),
                        'tipe_pesanan' => $tipePesanan,
                        'metode_pengambilan' => $validated['metode_pengambilan'],
                        'alamat_antar' => $alamatAntar,
                        'tanggal_dibutuhkan' => $tanggalDibutuhkan,
                        'waktu_dibutuhkan' => trim((string) $validated['waktu_dibutuhkan']),
                        'metode_pembayaran' => $validated['metode_pembayaran'],
                        'status_pesanan' => Pesanan::STATUS_MENUNGGU_KONFIRMASI,
                        'status_pembayaran' => Pesanan::STATUS_PEMBAYARAN_BELUM_LUNAS,
                        'total_harga' => $totalHarga,
                        'catatan' => $catatan,
                        'stok_dikurangi' => false,
                    ]);

                    foreach ($detailPayloads as $detail) {
                        $created->details()->create($detail);
                    }

                    $user->update([
                        'no_wa' => trim((string) $validated['no_wa']),
                        'alamat' => $alamatAntar ?? $user->alamat,
                    ]);

                    return $created;
                });

                break;
            } catch (QueryException $e) {
                $sqlState = $e->errorInfo[0] ?? null;
                $driverCode = $e->errorInfo[1] ?? null;
                $isUniqueViolation = $sqlState === '23000'
                    || $sqlState === '23505'
                    || $driverCode === 19
                    || $driverCode === 1062;

                if (! $isUniqueViolation || $attempt === $maxAttempts) {
                    throw $e;
                }
            }
        }

        $cartService->clear();

        return redirect()
            ->route('pesanan.nota', $pesanan->kode_pesanan)
            ->with('success', 'Pesanan berhasil dibuat! Silakan konfirmasi pesanan Anda ke WhatsApp toko.');
    }
}
