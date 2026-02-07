<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('admins', function (Blueprint $table) {

            if (!Schema::hasColumn('admins', 'foto')) {
                $table->string('foto')->nullable()->after('nama');
            }

            if (!Schema::hasColumn('admins', 'jabatan')) {
                $table->string('jabatan')->nullable()->after('foto');
            }

            if (!Schema::hasColumn('admins', 'no_telp')) {
                $table->string('no_telp')->nullable()->after('jabatan');
            }

        });
    }

    public function down(): void
    {
        Schema::table('admins', function (Blueprint $table) {

            if (Schema::hasColumn('admins', 'foto')) {
                $table->dropColumn('foto');
            }

            if (Schema::hasColumn('admins', 'jabatan')) {
                $table->dropColumn('jabatan');
            }

            if (Schema::hasColumn('admins', 'no_telp')) {
                $table->dropColumn('no_telp');
            }

        });
    }
};
