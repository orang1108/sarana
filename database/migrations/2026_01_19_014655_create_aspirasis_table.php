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
       Schema::create('aspirasis', function (Blueprint $table) {
        $table->id(); // PRIMARY KEY WAJIB
        $table->foreignId('siswa_id')->constrained()->cascadeOnDelete();
        $table->integer('nis');
        $table->string('pelapor', 100);
        $table->foreignId('kategori_id')->constrained('kategoris')->cascadeOnDelete();
        $table->string('lokasi', 50);
        $table->string('keterangan', 255);
        $table->enum('status', ['pending','proses','selesai'])->default('pending');
        $table->text('feedback')->nullable();
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aspirasis');
    }
};
