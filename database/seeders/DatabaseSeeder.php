<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@berkahkue.com'],
            [
                'name' => 'Admin Berkah Kue',
                'password' => 'password123',
                'role' => 'Admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'pelanggan@berkahkue.com'],
            [
                'name' => 'Pelanggan Berkah Kue',
                'password' => 'password123',
                'role' => 'Pelanggan',
            ]
        );

        $this->call([
            KategoriSeeder::class,
            ProdukSeeder::class,
            ArtikelSeeder::class,
        ]);
    }
}
