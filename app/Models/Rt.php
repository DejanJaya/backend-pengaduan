<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rt extends Model
{
    protected $fillable = [
        'nama_rt',
    ];

    // Relasi ke User
    public function users()
    {
        return $this->hasMany(User::class, 'rt_id');
    }

    // Relasi ke Aduan
    public function aduan()
    {
        return $this->hasMany(Aduan::class, 'rt_id');
    }
}
