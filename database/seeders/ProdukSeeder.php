<?php

namespace Database\Seeders;

use App\Models\Produk;
use Illuminate\Database\Seeder;

class ProdukSeeder extends Seeder
{
    /**
     * Seed data produk kue katalog Berkah Kue.
     */
    public function run(): void
    {
        $produks = [
            [
                'kode_produk' => 'BK-001',
                'nama_produk' => 'Fudgy Brownies Sekat Premium',
                'kategori'    => 'Brownies & Cake',
                'harga'       => 85000,
                'stok'        => 24,
                'satuan'      => 'Box',
                'deskripsi'   => 'Brownies panggang dark chocolate dengan shiny crust dan topping almond, keju, serta chocochips.',
            ],
            [
                'kode_produk' => 'BK-002',
                'nama_produk' => 'Bolu Gulung Pandan Keju',
                'kategori'    => 'Brownies & Cake',
                'harga'       => 65000,
                'stok'        => 18,
                'satuan'      => 'Box',
                'deskripsi'   => 'Bolu gulung lembut aroma pandan suji asli dengan isian buttercream ringan dan parutan keju cheddar.',
            ],
            [
                'kode_produk' => 'BK-003',
                'nama_produk' => 'Nastar Wisjman Klasik',
                'kategori'    => 'Kue Kering',
                'harga'       => 95000,
                'stok'        => 30,
                'satuan'      => 'Toples',
                'deskripsi'   => 'Kue nastar lumer berbahan mentega pilihan dengan isian selai nanas madu buatan sendiri.',
            ],
            [
                'kode_produk' => 'BK-004',
                'nama_produk' => 'Kastengel Keju Edam',
                'kategori'    => 'Kue Kering',
                'harga'       => 105000,
                'stok'        => 20,
                'satuan'      => 'Toples',
                'deskripsi'   => 'Kue kering gurih dan renyah dengan perpaduan keju edam dan keju cheddar melimpah.',
            ],
            [
                'kode_produk' => 'BK-005',
                'nama_produk' => 'Butter Croissant Artisan',
                'kategori'    => 'Pastry & Bakery',
                'harga'       => 28000,
                'stok'        => 35,
                'satuan'      => 'Pcs',
                'deskripsi'   => 'Croissant berlapis renyah di luar dan lembut beraroma mentega di dalam, dipanggang fresh setiap pagi.',
            ],
            [
                'kode_produk' => 'BK-006',
                'nama_produk' => 'Lapis Legit Spikoe Premium',
                'kategori'    => 'Kue Tradisional',
                'harga'       => 145000,
                'stok'        => 12,
                'satuan'      => 'Box',
                'deskripsi'   => 'Kue lapis legit aroma rempah spekoek lembut, cocok untuk hantaran keluarga dan acara spesial.',
            ],
        ];

        foreach ($produks as $data) {
            Produk::updateOrCreate(
                ['kode_produk' => $data['kode_produk']],
                $data
            );
        }
    }
}
