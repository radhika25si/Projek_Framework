<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Support\WhatsAppHelper;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PesananController extends Controller
{
    public function index(Request $request): View
    {
        $today = today();
        $tomorrow = today()->addDay();

        $hariIniCount = Pesanan::query()
            ->whereDate('tanggal_dibutuhkan', $today)
            ->where('status_pesanan', '!=', Pesanan::STATUS_DIBATALKAN)
            ->count();

        $besokCount = Pesanan::query()
            ->whereDate('tanggal_dibutuhkan', $tomorrow)
            ->where('status_pesanan', '!=', Pesanan::STATUS_DIBATALKAN)
            ->count();

        $perluKonfirmasiCount = Pesanan::query()
            ->where('status_pesanan', Pesanan::STATUS_MENUNGGU_KONFIRMASI)
            ->count();

        $belumLunasCount = Pesanan::query()
            ->where('status_pembayaran', Pesanan::STATUS_PEMBAYARAN_BELUM_LUNAS)
            ->where('status_pesanan', '!=', Pesanan::STATUS_DIBATALKAN)
            ->count();

        $filter = (string) $request->query('filter', 'semua');
        $allowedFilters = ['semua', 'perlu_konfirmasi', 'hari_ini', 'besok', 'belum_lunas'];
        if (!in_array($filter, $allowedFilters, true)) {
            $filter = 'semua';
        }

        $query = Pesanan::query()->with(['details', 'user']);

        match ($filter) {
            'perlu_konfirmasi' => $query->where('status_pesanan', Pesanan::STATUS_MENUNGGU_KONFIRMASI),
            'hari_ini' => $query->whereDate('tanggal_dibutuhkan', $today)
                ->where('status_pesanan', '!=', Pesanan::STATUS_DIBATALKAN),
            'besok' => $query->whereDate('tanggal_dibutuhkan', $tomorrow)
                ->where('status_pesanan', '!=', Pesanan::STATUS_DIBATALKAN),
            'belum_lunas' => $query->where('status_pembayaran', Pesanan::STATUS_PEMBAYARAN_BELUM_LUNAS)
                ->where('status_pesanan', '!=', Pesanan::STATUS_DIBATALKAN),
            default => null,
        };

        $keyword = trim((string) $request->query('q', ''));
        if ($keyword !== '') {
            $query->where(function ($subQuery) use ($keyword) {
                $subQuery->where('kode_pesanan', 'like', "%{$keyword}%")
                    ->orWhere('nama_penerima', 'like', "%{$keyword}%")
                    ->orWhere('no_wa', 'like', "%{$keyword}%");
            });
        }

        $pesanans = $query
            ->orderByRaw("CASE
                WHEN status_pesanan = 'menunggu_konfirmasi' THEN 0
                WHEN status_pesanan IN ('dijadwalkan', 'sedang_dibuat', 'siap_dijemput', 'sedang_diantar') THEN 1
                ELSE 2
            END")
            ->orderBy('tanggal_dibutuhkan')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.pesanan.index', [
            'pesanans' => $pesanans,
            'activeFilter' => $filter,
            'searchQuery' => $keyword,
            'hariIniCount' => $hariIniCount,
            'besokCount' => $besokCount,
            'perluKonfirmasiCount' => $perluKonfirmasiCount,
            'belumLunasCount' => $belumLunasCount,
        ]);
    }

    public function show(Pesanan $pesanan): View
    {
        $pesanan->load(['details.produk', 'user']);

        return view('admin.pesanan.show', [
            'pesanan' => $pesanan,
            'quickReplies' => WhatsAppHelper::adminQuickReplyLinks($pesanan),
            'toko' => config('toko'),
        ]);
    }

    public function updateStatus(Request $request, Pesanan $pesanan): RedirectResponse
    {
        $validated = $request->validate([
            'status_pesanan' => [
                'required',
                Rule::in([
                    Pesanan::STATUS_DIJADWALKAN,
                    Pesanan::STATUS_SEDANG_DIBUAT,
                    Pesanan::STATUS_SIAP_DIJEMPUT,
                    Pesanan::STATUS_SEDANG_DIANTAR,
                    Pesanan::STATUS_SELESAI,
                    Pesanan::STATUS_DIBATALKAN,
                ]),
            ],
            'alasan_batal' => ['nullable', 'string', 'max:500'],
        ], [
            'status_pesanan.required' => 'Status pesanan wajib dipilih.',
            'status_pesanan.in' => 'Status pesanan tidak valid.',
            'alasan_batal.max' => 'Alasan pembatalan maksimal 500 karakter.',
        ]);

        $newStatus = $validated['status_pesanan'];
        $alasanBatal = $request->filled('alasan_batal') ? trim((string) $validated['alasan_batal']) : null;

        try {
            $updatedOrder = DB::transaction(function () use ($pesanan, $newStatus, $alasanBatal): Pesanan {
                $order = Pesanan::query()
                    ->whereKey($pesanan->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $order->load('details');

                if (in_array($order->status_pesanan, [Pesanan::STATUS_SELESAI, Pesanan::STATUS_DIBATALKAN], true)) {
                    throw new DomainException('Pesanan sudah berstatus final dan tidak dapat diubah lagi.');
                }

                if ($order->status_pesanan === Pesanan::STATUS_SEDANG_DIBUAT) {
                    if ($newStatus === Pesanan::STATUS_SIAP_DIJEMPUT && $order->metode_pengambilan !== Pesanan::PENGAMBILAN_JEMPUT) {
                        throw new DomainException('Status Siap Dijemput hanya untuk pesanan Jemput di Rumah.');
                    }

                    if ($newStatus === Pesanan::STATUS_SEDANG_DIANTAR && $order->metode_pengambilan !== Pesanan::PENGAMBILAN_ANTAR) {
                        throw new DomainException('Status Sedang Diantar hanya untuk pesanan Diantar Kurir Kami.');
                    }
                }

                $allowedNext = match ($order->status_pesanan) {
                    Pesanan::STATUS_MENUNGGU_KONFIRMASI => [
                        Pesanan::STATUS_DIJADWALKAN,
                        Pesanan::STATUS_SEDANG_DIBUAT,
                        Pesanan::STATUS_DIBATALKAN,
                    ],
                    Pesanan::STATUS_DIJADWALKAN => [
                        Pesanan::STATUS_SEDANG_DIBUAT,
                        Pesanan::STATUS_DIBATALKAN,
                    ],
                    Pesanan::STATUS_SEDANG_DIBUAT => [
                        $order->metode_pengambilan === Pesanan::PENGAMBILAN_JEMPUT
                            ? Pesanan::STATUS_SIAP_DIJEMPUT
                            : Pesanan::STATUS_SEDANG_DIANTAR,
                        Pesanan::STATUS_DIBATALKAN,
                    ],
                    Pesanan::STATUS_SIAP_DIJEMPUT,
                    Pesanan::STATUS_SEDANG_DIANTAR => [
                        Pesanan::STATUS_SELESAI,
                        Pesanan::STATUS_DIBATALKAN,
                    ],
                    default => [],
                };

                if (!in_array($newStatus, $allowedNext, true)) {
                    throw new DomainException("Perubahan status dari {$order->status_label} ke status tersebut tidak diizinkan.");
                }

                if (
                    $newStatus !== Pesanan::STATUS_DIBATALKAN
                    && $order->status_pesanan === Pesanan::STATUS_MENUNGGU_KONFIRMASI
                    && !$order->stok_dikurangi
                ) {
                    foreach ($order->details as $detail) {
                        if ($detail->tipe_item !== Pesanan::TIPE_READY) {
                            continue;
                        }

                        if (!$detail->produk_id) {
                            throw new DomainException("Stok {$detail->nama_produk} tidak mencukupi untuk dikonfirmasi.");
                        }

                        $produk = Produk::query()
                            ->where('produk_id', $detail->produk_id)
                            ->lockForUpdate()
                            ->first();

                        if (!$produk || $produk->stok < $detail->jumlah) {
                            throw new DomainException("Stok {$detail->nama_produk} tidak mencukupi untuk dikonfirmasi.");
                        }

                        $produk->decrement('stok', $detail->jumlah);
                    }

                    $order->stok_dikurangi = true;
                }

                if ($newStatus === Pesanan::STATUS_DIBATALKAN) {
                    if ($order->stok_dikurangi) {
                        foreach ($order->details as $detail) {
                            if ($detail->tipe_item === Pesanan::TIPE_READY && $detail->produk_id) {
                                $produk = Produk::query()
                                    ->where('produk_id', $detail->produk_id)
                                    ->lockForUpdate()
                                    ->first();

                                if ($produk) {
                                    $produk->increment('stok', $detail->jumlah);
                                }
                            }
                        }

                        $order->stok_dikurangi = false;
                    }

                    $order->alasan_batal = $alasanBatal;
                }

                if ($newStatus === Pesanan::STATUS_SELESAI) {
                    $order->status_pembayaran = Pesanan::STATUS_PEMBAYARAN_LUNAS;
                }

                $order->status_pesanan = $newStatus;
                $order->save();

                return $order;
            });
        } catch (DomainException $e) {
            return redirect()
                ->route('admin.pesanan.show', $pesanan->id)
                ->with('error', $e->getMessage());
        }

        return redirect()
            ->route('admin.pesanan.show', $updatedOrder->id)
            ->with('success', "Status pesanan {$updatedOrder->kode_pesanan} berhasil diperbarui menjadi {$updatedOrder->status_label}.");
    }

    public function updatePembayaran(Request $request, Pesanan $pesanan): RedirectResponse
    {
        $validated = $request->validate([
            'status_pembayaran' => [
                'required',
                Rule::in([
                    Pesanan::STATUS_PEMBAYARAN_BELUM_LUNAS,
                    Pesanan::STATUS_PEMBAYARAN_LUNAS,
                ]),
            ],
        ], [
            'status_pembayaran.required' => 'Status pembayaran wajib dipilih.',
            'status_pembayaran.in' => 'Status pembayaran tidak valid.',
        ]);

        $newPaymentStatus = $validated['status_pembayaran'];

        try {
            $updatedOrder = DB::transaction(function () use ($pesanan, $newPaymentStatus): Pesanan {
                $order = Pesanan::query()
                    ->whereKey($pesanan->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($order->status_pesanan === Pesanan::STATUS_DIBATALKAN) {
                    throw new DomainException('Status pembayaran pesanan yang dibatalkan tidak dapat diubah.');
                }

                if (
                    $order->status_pesanan === Pesanan::STATUS_SELESAI
                    && $newPaymentStatus === Pesanan::STATUS_PEMBAYARAN_BELUM_LUNAS
                ) {
                    throw new DomainException('Pesanan yang sudah selesai tidak dapat dikembalikan ke Belum Lunas.');
                }

                $order->status_pembayaran = $newPaymentStatus;
                $order->save();

                return $order;
            });
        } catch (DomainException $e) {
            return redirect()
                ->route('admin.pesanan.show', $pesanan->id)
                ->with('error', $e->getMessage());
        }

        return redirect()
            ->route('admin.pesanan.show', $updatedOrder->id)
            ->with('success', "Status pembayaran {$updatedOrder->kode_pesanan} diperbarui menjadi {$updatedOrder->status_pembayaran_label}.");
    }

    public function updateTanggal(Request $request, Pesanan $pesanan): RedirectResponse
    {
        $validated = $request->validate([
            'tanggal_dibutuhkan' => ['required', 'date', 'after_or_equal:today'],
            'waktu_dibutuhkan' => ['nullable', 'string', 'max:50'],
        ], [
            'tanggal_dibutuhkan.required' => 'Tanggal dibutuhkan wajib diisi.',
            'tanggal_dibutuhkan.date' => 'Format tanggal tidak valid.',
            'tanggal_dibutuhkan.after_or_equal' => 'Tanggal jadwal tidak boleh sebelum hari ini.',
            'waktu_dibutuhkan.max' => 'Waktu dibutuhkan maksimal 50 karakter.',
        ]);

        try {
            $updatedOrder = DB::transaction(function () use ($request, $pesanan, $validated): Pesanan {
                $order = Pesanan::query()
                    ->whereKey($pesanan->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if (in_array($order->status_pesanan, [Pesanan::STATUS_SELESAI, Pesanan::STATUS_DIBATALKAN], true)) {
                    throw new DomainException('Jadwal pesanan yang sudah selesai atau dibatalkan tidak dapat diubah.');
                }

                $order->tanggal_dibutuhkan = $validated['tanggal_dibutuhkan'];
                if ($request->filled('waktu_dibutuhkan')) {
                    $order->waktu_dibutuhkan = trim((string) $validated['waktu_dibutuhkan']);
                }
                $order->save();

                return $order;
            });
        } catch (DomainException $e) {
            return redirect()
                ->route('admin.pesanan.show', $pesanan->id)
                ->with('error', $e->getMessage());
        }

        return redirect()
            ->route('admin.pesanan.show', $updatedOrder->id)
            ->with('success', "Jadwal pesanan {$updatedOrder->kode_pesanan} berhasil diperbarui.");
    }
}
