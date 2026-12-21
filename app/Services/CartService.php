<?php

namespace App\Services;

use App\Models\Pesanan;
use App\Models\Produk;

class CartService
{
    public const SESSION_KEY = 'keranjang';

    /**
     * @return array<int, array{produk_id: int, jumlah: int}>
     */
    public function getRawCart(): array
    {
        $raw = session(self::SESSION_KEY, []);

        return is_array($raw) ? $raw : [];
    }

    /**
     * Hydrate session cart from live database records and prune deleted products.
     *
     * @return array{
     *     items: array<int, array{
     *         produk: Produk,
     *         produk_id: int,
     *         jumlah: int,
     *         harga_satuan: int,
     *         subtotal: int,
     *         tipe_item: string,
     *         is_ready: bool
     *     }>,
     *     pruned: bool,
     *     total_harga: int,
     *     total_qty: int,
     *     has_po: bool,
     *     tipe_pesanan: string
     * }
     */
    public function getCartData(): array
    {
        $raw = $this->getRawCart();

        if ($raw === []) {
            return [
                'items' => [],
                'pruned' => false,
                'total_harga' => 0,
                'total_qty' => 0,
                'has_po' => false,
                'tipe_pesanan' => Pesanan::TIPE_READY,
            ];
        }

        $produkIds = collect($raw)
            ->pluck('produk_id')
            ->map(fn ($id) => (int) $id)
            ->filter(fn (int $id) => $id > 0)
            ->unique()
            ->values();

        $produks = Produk::with('images')
            ->whereIn('produk_id', $produkIds)
            ->get()
            ->keyBy('produk_id');

        $items = [];
        $cleanedSession = [];
        $pruned = false;
        $totalHarga = 0;
        $totalQty = 0;
        $hasPo = false;

        foreach ($raw as $entry) {
            $produkId = (int) ($entry['produk_id'] ?? 0);
            $jumlah = max(1, min(100, (int) ($entry['jumlah'] ?? 1)));

            if ($produkId <= 0 || ! $produks->has($produkId)) {
                $pruned = true;
                continue;
            }

            /** @var Produk $produk */
            $produk = $produks->get($produkId);
            $hargaSatuan = (int) round((float) $produk->harga);
            $subtotal = $hargaSatuan * $jumlah;
            $isReady = $produk->isReadyStock();
            $tipeItem = $isReady ? Pesanan::TIPE_READY : Pesanan::TIPE_PO;

            if (! $isReady) {
                $hasPo = true;
            }

            $totalHarga += $subtotal;
            $totalQty += $jumlah;

            $cleanedSession[$produkId] = [
                'produk_id' => $produkId,
                'jumlah' => $jumlah,
            ];

            $items[] = [
                'produk' => $produk,
                'produk_id' => $produkId,
                'jumlah' => $jumlah,
                'harga_satuan' => $hargaSatuan,
                'subtotal' => $subtotal,
                'tipe_item' => $tipeItem,
                'is_ready' => $isReady,
            ];
        }

        if ($pruned) {
            if ($cleanedSession === []) {
                session()->forget(self::SESSION_KEY);
            } else {
                session([self::SESSION_KEY => $cleanedSession]);
            }
        }

        return [
            'items' => $items,
            'pruned' => $pruned,
            'total_harga' => $totalHarga,
            'total_qty' => $totalQty,
            'has_po' => $hasPo,
            'tipe_pesanan' => $hasPo ? Pesanan::TIPE_PO : Pesanan::TIPE_READY,
        ];
    }

    /**
     * @return array{ok: bool, message?: string, jumlah?: int}
     */
    public function addItem(Produk $produk, int $jumlah = 1): array
    {
        $jumlah = max(1, min(100, $jumlah));
        $cart = $this->getRawCart();
        $produkId = (int) $produk->produk_id;

        $existingJumlah = (int) ($cart[$produkId]['jumlah'] ?? 0);
        $newJumlah = $existingJumlah + $jumlah;

        if ($newJumlah > 100) {
            return [
                'ok' => false,
                'message' => "Jumlah {$produk->nama_produk} di keranjang maksimal 100 {$produk->satuan}.",
            ];
        }

        if ((int) $produk->stok > 0 && $newJumlah > (int) $produk->stok) {
            return [
                'ok' => false,
                'message' => "Stok {$produk->nama_produk} hanya tersisa {$produk->stok} {$produk->satuan}.",
            ];
        }

        $cart[$produkId] = [
            'produk_id' => $produkId,
            'jumlah' => $newJumlah,
        ];

        session([self::SESSION_KEY => $cart]);

        return [
            'ok' => true,
            'jumlah' => $newJumlah,
        ];
    }

    /**
     * @return array{ok: bool, message?: string, jumlah?: int}
     */
    public function updateItem(Produk $produk, int $jumlah): array
    {
        if ($jumlah < 1 || $jumlah > 100) {
            return [
                'ok' => false,
                'message' => 'Jumlah item harus antara 1 sampai 100.',
            ];
        }

        if ((int) $produk->stok > 0 && $jumlah > (int) $produk->stok) {
            return [
                'ok' => false,
                'message' => "Stok {$produk->nama_produk} hanya tersisa {$produk->stok} {$produk->satuan}.",
            ];
        }

        $cart = $this->getRawCart();
        $produkId = (int) $produk->produk_id;

        $cart[$produkId] = [
            'produk_id' => $produkId,
            'jumlah' => $jumlah,
        ];

        session([self::SESSION_KEY => $cart]);

        return [
            'ok' => true,
            'jumlah' => $jumlah,
        ];
    }

    public function removeItem(int $produkId): void
    {
        $cart = $this->getRawCart();
        unset($cart[$produkId]);

        if ($cart === []) {
            session()->forget(self::SESSION_KEY);
        } else {
            session([self::SESSION_KEY => $cart]);
        }
    }

    public function clear(): void
    {
        session()->forget(self::SESSION_KEY);
    }

    /**
     * @param  array{produk_id?: int|string, jumlah?: int|string, mode?: string}|null  $action
     * @return array{ok: bool, produk: Produk, mode: string, message?: string}|null
     */
    public function applyPendingAction(?array $action): ?array
    {
        if (! is_array($action) || empty($action['produk_id'])) {
            return null;
        }

        $produk = Produk::find((int) $action['produk_id']);
        if (! $produk) {
            return null;
        }

        $requestedJumlah = max(1, min(100, (int) ($action['jumlah'] ?? 1)));
        $mode = ($action['mode'] ?? 'tambah') === 'beli' ? 'beli' : 'tambah';

        $cart = $this->getRawCart();
        $produkId = (int) $produk->produk_id;
        $existingJumlah = (int) ($cart[$produkId]['jumlah'] ?? 0);

        $targetJumlah = $existingJumlah + $requestedJumlah;
        $targetJumlah = min(100, $targetJumlah);

        if ((int) $produk->stok > 0) {
            if ($existingJumlah >= (int) $produk->stok) {
                return [
                    'ok' => false,
                    'produk' => $produk,
                    'mode' => $mode,
                    'message' => "Stok {$produk->nama_produk} di keranjang sudah mencapai batas stok tersedia ({$produk->stok} {$produk->satuan}).",
                ];
            }

            $targetJumlah = min($targetJumlah, (int) $produk->stok);
        }

        $cart[$produkId] = [
            'produk_id' => $produkId,
            'jumlah' => $targetJumlah,
        ];

        session([self::SESSION_KEY => $cart]);

        return [
            'ok' => true,
            'produk' => $produk,
            'mode' => $mode,
        ];
    }

    public function hasPreOrderItem(): bool
    {
        return $this->getCartData()['has_po'];
    }

    public function totalHarga(): int
    {
        return $this->getCartData()['total_harga'];
    }

    public function totalQuantity(): int
    {
        $raw = $this->getRawCart();
        if ($raw === []) {
            return 0;
        }

        return (int) collect($raw)->sum(fn ($entry) => max(0, (int) ($entry['jumlah'] ?? 0)));
    }
}
