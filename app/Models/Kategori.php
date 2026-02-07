<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Model Kategori
 * Representasi tabel kategoris di database
 * Menangani: kategori aspirasi (Sarana Prasarana, Kebersihan, dll)
 */
class Kategori extends Model
{
    /**
     * Kolom yang bisa diisi secara mass assignment
     *
     * @var array
     */
    protected $fillable = ['nama']; // Nama kategori (unique)

    /**
     * Relasi: Kategori memiliki banyak Aspirasi
     * (hasMany = one-to-many)
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function aspirasis()
    {
        return $this->hasMany(Aspirasi::class);
    }
}
