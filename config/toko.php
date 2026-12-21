<?php

return [
    'nama' => env('TOKO_NAMA', 'Berkah Kue'),
    'no_wa' => env('TOKO_WA', '6281234567890'),          // format internasional tanpa '+'
    'no_wa_tampil' => env('TOKO_WA_TAMPIL', '0812-3456-7890'),
    'email' => env('TOKO_EMAIL', 'info@berkahkue.com'),
    'jam_buka' => env('TOKO_JAM_BUKA', '07.00 – 21.00 WIB'),
    'alamat' => env('TOKO_ALAMAT', 'Jl. Roti Manis No. 123, Kota Anda'),
    'maps_url' => env('TOKO_MAPS_URL', 'https://maps.google.com/?q=-6.200000,106.816666'),
    'pembayaran' => [
        'bank' => env('TOKO_BANK', 'BCA'),
        'no_rekening' => env('TOKO_NO_REKENING', '1234567890'),
        'atas_nama' => env('TOKO_ATAS_NAMA', 'Berkah Kue (Bunda)'),
        'qris_catatan' => env('TOKO_QRIS_CATATAN', 'QRIS tersedia saat serah terima atau dikirim admin via WhatsApp setelah konfirmasi.'),
    ],
];
