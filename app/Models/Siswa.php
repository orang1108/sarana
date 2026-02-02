<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    use HasFactory;

    protected $table = 'siswas';

    protected $fillable = [
        'user_id',
        'nis',
        'nama',
        'kelas',
    ];

    // ✅ RELASI KE USER
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // ✅ RELASI KE ASPIRASI
    public function aspirasis()
    {
        return $this->hasMany(Aspirasi::class);
    }

    public function siswa()
{
    return $this->hasOne(Siswa::class);
}

}
