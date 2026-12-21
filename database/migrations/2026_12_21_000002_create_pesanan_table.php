<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pesanan', function (Blueprint $table) {
            $table->id();
            $table->string('kode_pesanan', 30)->unique();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('nama_penerima', 150);
            $table->string('no_wa', 25);
            $table->enum('tipe_pesanan', ['ready', 'po']);
            $table->enum('metode_pengambilan', ['antar', 'jemput']);
            $table->text('alamat_antar')->nullable();
            $table->date('tanggal_dibutuhkan')->index();
            $table->string('waktu_dibutuhkan', 50);
            $table->enum('metode_pembayaran', ['bayar_di_tempat', 'transfer'])->default('bayar_di_tempat');
            $table->string('status_pesanan', 30)->default('menunggu_konfirmasi')->index();
            $table->enum('status_pembayaran', ['belum_lunas', 'lunas'])->default('belum_lunas')->index();
            $table->unsignedBigInteger('total_harga');
            $table->text('catatan')->nullable();
            $table->text('alasan_batal')->nullable();
            $table->boolean('stok_dikurangi')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pesanan');
    }
};
