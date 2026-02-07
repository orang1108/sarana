<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Siswa;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class SiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
   public function run(): void
    {
        $user = User::firstOrCreate(
        ['email' => 'siswa@gmail.com'],
        [
            'name' => 'Siswa',
            'password' => Hash::make('siswa123'),
            'role' => 'siswa',
        ]
    );

    Siswa::firstOrCreate(
        ['user_id' => $user->id],
        [
            'nama' => 'Sutris',
            'nis' => '123456',
            'kelas' => 'X RPL 1',
        ]
    );
    }
    }

