<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class Kategoriseeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            ['nama' => 'Sarana Prasarana'],
            ['nama' => 'Kebersihan'],
            ['nama' => 'Keamanan'],
        ];

        foreach ($data as $item) {
            Kategori::create($item);
        }
    }
}
