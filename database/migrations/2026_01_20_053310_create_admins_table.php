<?php
// Migration untuk menambahkan kolom level ke tabel admins
// Kolom ini digunakan untuk membedakan tingkatan admin (superadmin/admin/petugas)

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migration
     * Menambahkan kolom level ke tabel admins
     */
    public function up()
    {
       Schema::table('admins', function (Blueprint $table) {
            // Tambah kolom level dengan 3 pilihan: superadmin, admin, petugas
            // Default: admin
            // Ditempatkan setelah kolom user_id
            $table->enum('level', ['superadmin','admin','petugas'])
                    ->default('admin')
                    ->after('user_id');
        });
    }

    /**
     * Rollback migration
     * Menghapus tabel admins jika rollback
     */
    public function down()
    {
        Schema::dropIfExists('admins');
    }
};
