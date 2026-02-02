<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aspirasi extends Model
{
    protected $table = 'aspirasis';

    protected $fillable = [
        'siswa_id',
        'nis',
        'pelapor',
        'kategori_id',
        'lokasi',
        'keterangan',
        'status',
        'feedback',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }
}
