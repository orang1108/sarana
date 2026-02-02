<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;              // ✅ WAJIB
use Illuminate\Support\Facades\Hash; // ✅ WAJIB

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Siswa',
            'email' => 'siswa@gmail.com',
            'password' => Hash::make('siswa123'),
            'role' => 'siswa',
        ]);
    }
}




