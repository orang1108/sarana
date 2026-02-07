<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Model User
 * Representasi tabel users di database
 * Menangani: autentikasi, relasi dengan siswa, accessor foto
 */
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Kolom yang bisa diisi secara mass assignment
     * (create, update, fill)
     *
     * @var array
     */
    protected $fillable = [
        'name',      // Nama user
        'email',     // Email (unique, untuk login)
        'password',  // Password (di-hash)
        'role',      // Role: admin atau siswa
        'foto',      // Path foto profil
        'no_telp',   // Nomor telepon
    ];

    /**
     * Kolom yang disembunyikan saat serialisasi
     * (toArray, toJson)
     *
     * @var array
     */
    protected $hidden = [
        'password',        // Password tidak boleh terlihat
        'remember_token',  // Token remember me
    ];

    /**
     * Cast tipe data kolom tertentu
     *
     * @return array
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime', // Cast ke Carbon datetime
            'password' => 'hashed',            // Otomatis hash password saat set
        ];
    }

    /**
     * Relasi: User memiliki satu Siswa
     * (hanya untuk user dengan role siswa)
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function siswa()
    {
        return $this->hasOne(Siswa::class);
    }

    /**
     * Accessor: Generate URL foto profil dengan fallback
     * Diakses dengan: $user->foto_url
     *
     * @return string - URL foto profil atau avatar default
     */
    public function getFotoUrlAttribute()
    {
        // Jika user punya foto, return URL foto dari storage
        if ($this->foto) {
            return asset('storage/' . $this->foto);
        }

        // Jika tidak ada foto, gunakan UI Avatars sebagai fallback
        // Generate avatar berdasarkan nama dengan background ungu
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&size=200&background=7c3aed&color=fff';
    }
}
