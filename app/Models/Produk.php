<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Produk extends Model
{
    protected $table = 'produk';
    protected $primaryKey = 'produk_id';

    protected $fillable = [
        'kode_produk',
        'nama_produk',
        'kategori',
        'harga',
        'stok',
        'satuan',
        'deskripsi',
    ];

    /**
     * Relasi One-to-Many: satu produk memiliki banyak gambar.
     */
    public function images(): HasMany
    {
        return $this->hasMany(ProdukImage::class, 'produk_id', 'produk_id');
    }

    public function pesananDetails(): HasMany
    {
        return $this->hasMany(PesananDetail::class, 'produk_id', 'produk_id');
    }

    public function isReadyStock(): bool
    {
        return (int) $this->stok > 0;
    }
}
