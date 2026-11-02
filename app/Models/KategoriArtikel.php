<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KategoriArtikel extends Model
{
    protected $table = 'kategori_artikel';

    protected $fillable = [
        'nama_kategori',
        'slug',
        'deskripsi',
    ];

    /**
     * Relasi Eloquent ORM: Satu Kategori punya banyak Artikel (One to Many)
     */
    public function artikels(): HasMany
    {
        return $this->hasMany(Artikel::class, 'kategori_artikel_id');
    }
}
