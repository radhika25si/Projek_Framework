<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Artikel extends Model
{
    protected $table = 'artikel';

    protected $fillable = [
        'kategori_artikel_id',
        'judul',
        'slug',
        'ringkasan',
        'konten',
        'penulis',
        'status',
        'gambar',
    ];

    /**
     * Relasi Eloquent ORM: Satu Artikel milik Satu Kategori (Many to One)
     */
    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriArtikel::class, 'kategori_artikel_id');
    }
}
