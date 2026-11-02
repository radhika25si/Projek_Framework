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
        Schema::create('artikel', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategori_artikel_id')->constrained('kategori_artikel')->onDelete('cascade');
            $table->string('judul', 200);
            $table->string('slug', 220)->unique();
            $table->text('ringkasan')->nullable();
            $table->longText('konten');
            $table->string('penulis', 100)->default('Admin Berkah Kue');
            $table->enum('status', ['Publish', 'Draft'])->default('Publish');
            $table->string('gambar', 255)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('artikel');
    }
};
