<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProdukImage extends Model
{
    protected $table = 'produk_images';

    protected $fillable = [
        'produk_id',
        'image_path',
        'original_name',
    ];

    /**
     * Relasi Many-to-One ke model Produk.
     */
    public function produk(): BelongsTo
    {
        return $this->belongsTo(Produk::class, 'produk_id', 'produk_id');
    }

    /**
     * URL publik gambar produk melalui symlink storage.
     */
    public function getImageUrlAttribute(): string
    {
        return asset('storage/' . $this->image_path);
    }
}
