<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InputAspirasi extends Model
{
    protected $table = 'input_aspirasis';

    protected $fillable = [
        'siswa_id',
        'kategori_id',
        'lokasi',
        'keluhan'
    ];

    public $timestamps = true;

    // Relasi: Input Aspirasi milik 1 Kategori
    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    // Relasi: Input Aspirasi milik 1 Siswa
    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }
}
