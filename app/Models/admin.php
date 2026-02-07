<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
      use HasFactory;

        protected $fillable = [
            'user_id',
            'nama',
            'username',
            'jabatan',
            'no_telp',
            'foto',
        ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // accessor foto
    public function getFotoUrlAttribute()
    {
        if ($this->foto) {
            return asset('storage/' . $this->foto);
        }

        return 'https://ui-avatars.com/api/?name='
            . urlencode($this->nama)
            . '&size=200&background=7c3aed&color=fff';
    }
}

