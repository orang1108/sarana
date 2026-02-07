<?php
// Migration untuk menambahkan kolom profil siswa
// Menambahkan: foto, kelas, alamat, no_telp

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migration
     * Menambahkan kolom-kolom baru ke tabel siswas
     */
    public function up()
    {
        Schema::table('siswas', function (Blueprint $table) {
            // CEK DULU apakah kolom sudah ada sebelum menambahkan
            // Ini mencegah error jika migration dijalankan lebih dari sekali

            // Kolom foto: path file foto profil siswa
            if (!Schema::hasColumn('siswas', 'foto')) {
                $table->string('foto')->nullable()->after('nama');
            }

            // Kolom kelas: kelas siswa (misal: XI RPL 1)
            if (!Schema::hasColumn('siswas', 'kelas')) {
                $table->string('kelas')->nullable()->after('foto');
            }

            // Kolom alamat: alamat lengkap siswa (tipe text untuk data panjang)
            if (!Schema::hasColumn('siswas', 'alamat')) {
                $table->text('alamat')->nullable()->after('kelas');
            }

            // Kolom no_telp: nomor telepon siswa
            if (!Schema::hasColumn('siswas', 'no_telp')) {
                $table->string('no_telp')->nullable()->after('alamat');
            }
        });
    }

    /**
     * Rollback migration
     * Menghapus kolom-kolom yang ditambahkan
     */
    public function down()
    {
        Schema::table('siswas', function (Blueprint $table) {
            // Daftar kolom yang akan dihapus
            $columns = ['foto', 'kelas', 'alamat', 'no_telp'];

            // Loop dan hapus satu per satu jika kolom ada
            foreach ($columns as $column) {
                if (Schema::hasColumn('siswas', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
