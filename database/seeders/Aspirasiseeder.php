<?php

namespace Database\Seeders;

use App\Models\Siswa;
use App\Models\Kategori;
use App\Models\Aspirasi;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class Aspirasiseeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $siswa    = Siswa::first();
        $kategori = Kategori::first();

        if (!$siswa || !$kategori) {
            $this->command->error('Siswa atau Kategori belum ada');
            return;
        }

        Aspirasi::create([
            'siswa_id'    => $siswa->id,
            'nis'         => $siswa->nis,
            'pelapor'     => $siswa->user->name,
            'kategori_id' => $kategori->id,
            'lokasi'      => 'Ruang Kelas',
            'keterangan'  => 'Kipas angin rusak',
            'status'      => 'pending',
        ]);
    }
}
