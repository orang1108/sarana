<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Model Siswa
 * Representasi tabel siswas di database
 * Menangani: data siswa, relasi dengan user dan aspirasi
 */
class Siswa extends Model
{
    use HasFactory;

    /**
     * Kolom yang bisa diisi secara mass assignment
     *
     * @var array
     */
    protected $fillable = [
        'user_id',  // Foreign key ke tabel users
        'nis',      // Nomor Induk Siswa (unique)
        'nama',     // Nama lengkap siswa
        'foto',     // Path foto profil siswa
        'kelas',    // Kelas siswa (misal: XI RPL 1)
        'alamat',   // Alamat lengkap
        'no_telp',  // Nomor telepon
    ];

    /**
     * Relasi: Siswa dimiliki oleh satu User
     * (belongsTo = many-to-one)
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi: Siswa memiliki banyak Aspirasi
     * (hasMany = one-to-many)
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function aspirasis()
    {
        return $this->hasMany(Aspirasi::class);
    }

    /**
     * Accessor: Generate URL foto profil dengan fallback
     * Diakses dengan: $siswa->foto_url
     *
     * @return string - URL foto profil atau avatar default
     */
    public function getFotoUrlAttribute()
    {
        // Jika siswa punya foto, return URL foto dari storage
        if ($this->foto) {
            return asset('storage/' . $this->foto);
        }

        // Jika tidak ada foto, gunakan UI Avatars sebagai fallback
        // Generate avatar berdasarkan nama dengan background ungu
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->nama) . '&size=200&background=7c3aed&color=fff';
    }
}
