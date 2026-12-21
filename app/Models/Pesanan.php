<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class Pesanan extends Model
{
    public const STATUS_MENUNGGU_KONFIRMASI = 'menunggu_konfirmasi';
    public const STATUS_DIJADWALKAN = 'dijadwalkan';
    public const STATUS_SEDANG_DIBUAT = 'sedang_dibuat';
    public const STATUS_SIAP_DIJEMPUT = 'siap_dijemput';
    public const STATUS_SEDANG_DIANTAR = 'sedang_diantar';
    public const STATUS_SELESAI = 'selesai';
    public const STATUS_DIBATALKAN = 'dibatalkan';

    public const TIPE_READY = 'ready';
    public const TIPE_PO = 'po';

    public const PENGAMBILAN_ANTAR = 'antar';
    public const PENGAMBILAN_JEMPUT = 'jemput';

    public const PEMBAYARAN_BAYAR_DI_TEMPAT = 'bayar_di_tempat';
    public const PEMBAYARAN_TRANSFER = 'transfer';

    public const STATUS_PEMBAYARAN_BELUM_LUNAS = 'belum_lunas';
    public const STATUS_PEMBAYARAN_LUNAS = 'lunas';

    protected $table = 'pesanan';

    protected $fillable = [
        'kode_pesanan',
        'user_id',
        'nama_penerima',
        'no_wa',
        'tipe_pesanan',
        'metode_pengambilan',
        'alamat_antar',
        'tanggal_dibutuhkan',
        'waktu_dibutuhkan',
        'metode_pembayaran',
        'status_pesanan',
        'status_pembayaran',
        'total_harga',
        'catatan',
        'alasan_batal',
        'stok_dikurangi',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_dibutuhkan' => 'date',
            'total_harga' => 'integer',
            'stok_dikurangi' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function details(): HasMany
    {
        return $this->hasMany(PesananDetail::class, 'pesanan_id', 'id');
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status_pesanan) {
            self::STATUS_MENUNGGU_KONFIRMASI => 'Menunggu Konfirmasi',
            self::STATUS_DIJADWALKAN => 'Dijadwalkan',
            self::STATUS_SEDANG_DIBUAT => 'Sedang Dibuat',
            self::STATUS_SIAP_DIJEMPUT => 'Siap Dijemput',
            self::STATUS_SEDANG_DIANTAR => 'Sedang Diantar',
            self::STATUS_SELESAI => 'Selesai',
            self::STATUS_DIBATALKAN => 'Dibatalkan',
            default => ucfirst(str_replace('_', ' ', (string) $this->status_pesanan)),
        };
    }

    public function getTipeLabelAttribute(): string
    {
        return match ($this->tipe_pesanan) {
            self::TIPE_READY => 'Ready Stock',
            self::TIPE_PO => 'Pre-Order (PO)',
            default => strtoupper((string) $this->tipe_pesanan),
        };
    }

    public function getMetodePengambilanLabelAttribute(): string
    {
        return match ($this->metode_pengambilan) {
            self::PENGAMBILAN_ANTAR => 'Diantar Kurir Kami',
            self::PENGAMBILAN_JEMPUT => 'Jemput di Rumah',
            default => ucfirst((string) $this->metode_pengambilan),
        };
    }

    public function getMetodePembayaranLabelAttribute(): string
    {
        return match ($this->metode_pembayaran) {
            self::PEMBAYARAN_BAYAR_DI_TEMPAT => 'Bayar di Tempat (COD / Saat Jemput)',
            self::PEMBAYARAN_TRANSFER => 'Transfer / QRIS',
            default => ucfirst((string) $this->metode_pembayaran),
        };
    }

    public function getStatusPembayaranLabelAttribute(): string
    {
        return match ($this->status_pembayaran) {
            self::STATUS_PEMBAYARAN_LUNAS => 'Lunas',
            self::STATUS_PEMBAYARAN_BELUM_LUNAS => 'Belum Lunas',
            default => ucfirst(str_replace('_', ' ', (string) $this->status_pembayaran)),
        };
    }

    public static function generateKodePesanan(): string
    {
        return DB::transaction(function (): string {
            $prefix = 'BK-' . now()->format('Ymd') . '-';

            $latest = static::query()
                ->where('kode_pesanan', 'like', $prefix . '%')
                ->orderByDesc('id')
                ->lockForUpdate()
                ->first();

            $nextNumber = 1;
            if ($latest) {
                $suffix = substr($latest->kode_pesanan, strlen($prefix));
                if (is_numeric($suffix)) {
                    $nextNumber = ((int) $suffix) + 1;
                }
            }

            return $prefix . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
        });
    }
}
