<?php

namespace App\Support;

use App\Models\Pesanan;
use InvalidArgumentException;

class WhatsAppHelper
{
    public const TEMPLATE_ONGKIR = 'ongkir';
    public const TEMPLATE_TERIMA_PO = 'terima_po';
    public const TEMPLATE_GESER_TANGGAL = 'geser_tanggal';

    public static function normalizePhone(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', $phone) ?? '';

        if ($digits === '') {
            return '';
        }

        if (str_starts_with($digits, '0')) {
            return '62' . substr($digits, 1);
        }

        if (str_starts_with($digits, '8')) {
            return '62' . $digits;
        }

        return $digits;
    }

    public static function buildUrl(string $phone, string $message): string
    {
        return 'https://wa.me/' . self::normalizePhone($phone) . '?text=' . rawurlencode($message);
    }

    public static function customerNotaMessage(Pesanan $pesanan): string
    {
        $pesanan->loadMissing('details');

        $tokoNama = (string) config('toko.nama', 'Berkah Kue');
        $tanggal = $pesanan->tanggal_dibutuhkan?->format('d/m/Y') ?? '-';

        $lines = [
            "Halo {$tokoNama}, saya ingin konfirmasi pesanan:",
            '',
            "Kode Order: *{$pesanan->kode_pesanan}*",
            "Tipe Pesanan: {$pesanan->tipe_label}",
            "Nama Penerima: {$pesanan->nama_penerima}",
            "No. WhatsApp: {$pesanan->no_wa}",
            "Pengambilan: {$pesanan->metode_pengambilan_label}",
        ];

        if ($pesanan->metode_pengambilan === Pesanan::PENGAMBILAN_ANTAR && $pesanan->alamat_antar) {
            $lines[] = "Alamat Antar: {$pesanan->alamat_antar}";
        }

        $lines[] = "Jadwal Dibutuhkan: {$tanggal} ({$pesanan->waktu_dibutuhkan})";
        $lines[] = "Metode Pembayaran: {$pesanan->metode_pembayaran_label}";
        $lines[] = '';
        $lines[] = 'Rincian Pesanan:';

        foreach ($pesanan->details as $detail) {
            $subtotalFormatted = number_format((int) $detail->subtotal, 0, ',', '.');
            $lines[] = "- {$detail->nama_produk} [{$detail->tipe_item_label}] x{$detail->jumlah} = Rp {$subtotalFormatted}";
        }

        $totalFormatted = number_format((int) $pesanan->total_harga, 0, ',', '.');
        $lines[] = '';
        $lines[] = "*Total: Rp {$totalFormatted}*";

        if ($pesanan->catatan) {
            $lines[] = "Catatan: {$pesanan->catatan}";
        }

        $lines[] = '';
        $lines[] = 'Mohon konfirmasinya ya, terima kasih.';

        return implode("\n", $lines);
    }

    public static function customerNotaUrl(Pesanan $pesanan): string
    {
        return self::buildUrl(
            (string) config('toko.no_wa'),
            self::customerNotaMessage($pesanan)
        );
    }

    public static function adminQuickReplyMessage(Pesanan $pesanan, string $template): string
    {
        $tokoNama = (string) config('toko.nama', 'Berkah Kue');
        $tanggal = $pesanan->tanggal_dibutuhkan?->format('d/m/Y') ?? '-';
        $alamat = $pesanan->alamat_antar ?: 'alamat yang tertera';

        return match ($template) {
            self::TEMPLATE_ONGKIR => "Halo Kak {$pesanan->nama_penerima}, dari *{$tokoNama}*. Terkait pesanan *{$pesanan->kode_pesanan}* untuk pengiriman ke _{$alamat}_, estimasi ongkir kurir kami sebesar Rp .... Apakah pesanan bisa kami proses ya, Kak?",
            self::TEMPLATE_TERIMA_PO => "Halo Kak {$pesanan->nama_penerima}, dari *{$tokoNama}*. Pesanan *{$pesanan->kode_pesanan}* sudah kami terima dan jadwalkan untuk tanggal *{$tanggal}* ({$pesanan->waktu_dibutuhkan}). Terima kasih ya, Kak!",
            self::TEMPLATE_GESER_TANGGAL => "Halo Kak {$pesanan->nama_penerima}, dari *{$tokoNama}*. Mohon maaf, untuk pesanan *{$pesanan->kode_pesanan}* slot dapur kami pada tanggal *{$tanggal}* sedang penuh. Apakah berkenan jika jadwalnya digeser ke tanggal ...? Terima kasih pengertiannya, Kak.",
            default => throw new InvalidArgumentException("Template WhatsApp tidak dikenal: {$template}"),
        };
    }

    public static function adminQuickReplyUrl(Pesanan $pesanan, string $template): string
    {
        return self::buildUrl(
            (string) $pesanan->no_wa,
            self::adminQuickReplyMessage($pesanan, $template)
        );
    }

    /**
     * @return array<string, array{label: string, message: string, url: string}>
     */
    public static function adminQuickReplyLinks(Pesanan $pesanan): array
    {
        return [
            self::TEMPLATE_ONGKIR => [
                'label' => 'Konfirmasi Ongkir',
                'message' => self::adminQuickReplyMessage($pesanan, self::TEMPLATE_ONGKIR),
                'url' => self::adminQuickReplyUrl($pesanan, self::TEMPLATE_ONGKIR),
            ],
            self::TEMPLATE_TERIMA_PO => [
                'label' => 'Terima & Jadwalkan PO',
                'message' => self::adminQuickReplyMessage($pesanan, self::TEMPLATE_TERIMA_PO),
                'url' => self::adminQuickReplyUrl($pesanan, self::TEMPLATE_TERIMA_PO),
            ],
            self::TEMPLATE_GESER_TANGGAL => [
                'label' => 'Tawar Geser Tanggal',
                'message' => self::adminQuickReplyMessage($pesanan, self::TEMPLATE_GESER_TANGGAL),
                'url' => self::adminQuickReplyUrl($pesanan, self::TEMPLATE_GESER_TANGGAL),
            ],
        ];
    }
}
