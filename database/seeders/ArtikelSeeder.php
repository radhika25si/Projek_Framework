<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Artikel;
use App\Models\KategoriArtikel;
use Illuminate\Support\Str;

class ArtikelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Seed Kategori Artikel via Query Builder (DB::table)
        DB::table('kategori_artikel')->insertOrIgnore([
            [
                'id' => 1,
                'nama_kategori' => 'Tips & Trik Baking',
                'slug' => 'tips-dan-trik-baking',
                'deskripsi' => 'Kumpulan panduan teknis, rahasia adonan kalis, dan pengaturan suhu oven sempurna.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'nama_kategori' => 'Resep & Kreasi Kue',
                'slug' => 'resep-dan-kreasi-kue',
                'deskripsi' => 'Inspirasi resep kue bolu, brownies lumer, pastry renyah, dan kue tradisional modern.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 3,
                'nama_kategori' => 'Seputar Bahan Kue',
                'slug' => 'seputar-bahan-kue',
                'deskripsi' => 'Mengenal karakteristik tepung terigu, perbedaan mentega vs margarin, dan cokelat murni.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // 2. Seed Artikel via Eloquent ORM (Artikel::firstOrCreate)
        $artikels = [
            [
                'kategori_artikel_id' => 1,
                'judul' => '5 Kesalahan Fatal Saat Membuat Chiffon Cake yang Bikin Bantat',
                'slug' => '5-kesalahan-fatal-saat-membuat-chiffon-cake-yang-bikin-bantat',
                'ringkasan' => 'Pelajari penyebab utama chiffon cake kempes setelah keluar oven dan cara mengocok meringue yang pas.',
                'konten' => "Membuat chiffon cake memerlukan ketelitian ekstra pada stabilitas putih telur (meringue).\n\n1. Mengolesi Loyang dengan Mentega: Loyang chiffon TIDAK BOLEH diolesi margarin/minyak agar adonan bisa memanjat naik pada dinding loyang.\n2. Meringue Terlalu Kaku (Overwhipped): Kocokan putih telur yang terlalu kaku menyebabkan tekstur kue mudah retak dan kempes seketika.\n3. Tidak Membalikkan Loyang Segera: Begitu matang, loyang wajib dibalik di atas leher botol agar struktur pori cake tidak runtuh oleh gravitasi saat mendingin.\n\nPraktekkan tips ini di dapur Anda untuk hasil chiffon setinggi awan!",
                'penulis' => 'Chef Nafisa',
                'status' => 'Publish',
                'gambar' => 'uploads/artikel/artikel-chiffon.png',
            ],
            [
                'kategori_artikel_id' => 1,
                'judul' => 'Rahasia Fudgy Brownies Shiny Crust Berkilau Tanpa Gagal',
                'slug' => 'rahasia-fudgy-brownies-shiny-crust-berkilau-tanpa-gagal',
                'ringkasan' => 'Trik melarutkan gula dan mentega cokelat leleh agar lapisan tipis mengkilap muncul di permukaan.',
                'konten' => "Banyak baker pemula mendambakan lapisan shiny crust tipis di atas brownies cokelat leleh.\n\nKuncinya ada pada kelarutan gula kastor bersama telur saat dikocok hangat dengan mentega leleh. Suhu adonan cokelat saat dituang ke telur tidak boleh dingin, harus hangat suam-suam kuku agar emulsi gula larut sempurna membentuk lapisan gelatin tipis saat dipanggang pada suhu 175 derajat celcius.",
                'penulis' => 'Radhika SI',
                'status' => 'Publish',
                'gambar' => 'uploads/artikel/artikel-brownies.png',
            ],
            [
                'kategori_artikel_id' => 2,
                'judul' => 'Inovasi Bolu Gulung Pandan Keju dengan Metode All-in-One Cepat',
                'slug' => 'inovasi-bolu-gulung-pandan-keju-dengan-metode-all-in-one-cepat',
                'ringkasan' => 'Resep bolu gulung lembut hemat waktu tanpa risiko retak saat digulung panas.',
                'konten' => "Bolu gulung pandan Berkah Kue dibuat menggunakan pasta daun pandan suji asli dikombinasikan dengan metode all-in-one cake emulsifier. Teksturnya yang lentur dan moist membuat kue tidak pecah meskipun digulung dengan isian butter cream tebal dan taburan keju cheddar melimpah.",
                'penulis' => 'Dapur Berkah',
                'status' => 'Publish',
                'gambar' => 'uploads/artikel/artikel-pandan.png',
            ],
            [
                'kategori_artikel_id' => 3,
                'judul' => 'Mentega vs Margarin: Mana yang Paling Tepat untuk Kue Kering?',
                'slug' => 'mentega-vs-margarin-mana-yang-paling-tepat-untuk-kue-kering',
                'ringkasan' => 'Ulasan mendalam kadar air, aroma susu, dan kekokohan nastar serta kastengel.',
                'konten' => "Mentega (Butter) berasal dari lemak hewani (susu sapi) yang memberikan aroma harum istimewa dan tekstur lumer di mulut (melt-in-the-mouth), namun memiliki titik leleh rendah sehingga kue lebih rapuh.\n\nSebaliknya, margarin terbuat dari lemak nabati yang menjaga kukis tetap kokoh dan renyah. Trik rahasia toko kue adalah mengombinasikan keduanya dengan rasio 50:50 atau 60:40 untuk aroma wangi sekaligus kerenyahan tahan lama.",
                'penulis' => 'Tim Edukasi',
                'status' => 'Publish',
                'gambar' => 'uploads/artikel/artikel-mentega.png',
            ],
        ];

        foreach ($artikels as $data) {
            Artikel::updateOrCreate(
                ['slug' => $data['slug']],
                $data
            );
        }
    }
}
