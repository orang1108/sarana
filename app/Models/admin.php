<?php
// app/Models/Admin.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    protected $fillable = ['email', 'password'];

    protected $hidden = ['password'];

      public function user()
    {
        return $this->belongsTo(User::class);
    }
}
