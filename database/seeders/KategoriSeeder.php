<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    /**
     * Seed data kategori produk kue Berkah Kue.
     */
    public function run(): void
    {
        $kategoris = [
            [
                'kode_kategori' => 'KTG-BRW',
                'nama_kategori' => 'Brownies & Cake',
                'deskripsi'     => 'Aneka brownies panggang fudgy, chiffon cake, dan bolu lembut.',
                'status'        => 'Aktif',
            ],
            [
                'kode_kategori' => 'KTG-KRT',
                'nama_kategori' => 'Kue Kering',
                'deskripsi'     => 'Nastar, kastengel, putri salju, dan cookies renyah untuk hampers.',
                'status'        => 'Aktif',
            ],
            [
                'kode_kategori' => 'KTG-PST',
                'nama_kategori' => 'Pastry & Bakery',
                'deskripsi'     => 'Croissant, danish pastry, dan roti artisan hangat setiap pagi.',
                'status'        => 'Aktif',
            ],
            [
                'kode_kategori' => 'KTG-TRD',
                'nama_kategori' => 'Kue Tradisional',
                'deskripsi'     => 'Lapis legit, kue lumpur, dan jajanan pasar modern berkualitas.',
                'status'        => 'Aktif',
            ],
        ];

        foreach ($kategoris as $data) {
            Kategori::updateOrCreate(
                ['kode_kategori' => $data['kode_kategori']],
                $data
            );
        }
    }
}
