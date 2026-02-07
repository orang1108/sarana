<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Model Aspirasi
 * Representasi tabel aspirasis di database
 * Menangani: data aspirasi siswa, relasi dengan siswa dan kategori
 */
class Aspirasi extends Model
{
    /**
     * Nama tabel di database
     * Default: 'aspirasis' (plural dari nama class)
     *
     * @var string
     */
    protected $table = 'aspirasis';

    /**
     * Kolom yang bisa diisi secara mass assignment
     *
     * @var array
     */
    protected $fillable = [
        'siswa_id',    // Foreign key ke tabel siswas
        'nis',         // NIS siswa (denormalisasi untuk query cepat)
        'pelapor',     // Nama pelapor
        'kategori_id', // Foreign key ke tabel kategoris
        'lokasi',      // Lokasi kejadian
        'keterangan',  // Detail keluhan/saran
        'status',      // Status: pending, proses, selesai
        'feedback',    // Tanggapan dari admin (nullable)
    ];

    /**
     * Relasi: Aspirasi dimiliki oleh satu Siswa
     * (belongsTo = many-to-one)
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    /**
     * Relasi: Aspirasi memiliki satu Kategori
     * (belongsTo = many-to-one)
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }
}
