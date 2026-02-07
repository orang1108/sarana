<?php
// Migration untuk membuat tabel input_aspirasis
// CATATAN: Tabel ini sepertinya tidak digunakan lagi (replaced by tabel aspirasis)

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migration
     * Membuat tabel input_aspirasis untuk menyimpan input aspirasi siswa
     */
    public function up(): void
    {
        Schema::create('input_aspirasis', function (Blueprint $table) {
            // Primary key
            $table->id();

            // Foreign key ke tabel siswas
            // Jika siswa dihapus, aspirasi ikut terhapus (cascade)
            $table->foreignId('siswa_id')->constrained('siswas')->onDelete('cascade');

            // Foreign key ke tabel kategoris
            // Jika kategori dihapus, aspirasi ikut terhapus (cascade)
            $table->foreignId('kategori_id')->constrained('kategoris')->onDelete('cascade');

            // Lokasi kejadian (max 50 karakter)
            $table->string('lokasi', 50);

            // Detail keluhan (max 255 karakter)
            $table->string('keluhan', 255);

            // Timestamp: created_at dan updated_at
            $table->timestamps();
        });
    }

    /**
     * Rollback migration
     * Menghapus tabel input_aspirasis
     */
    public function down(): void
    {
        Schema::dropIfExists('input_aspirasis');
    }
};
