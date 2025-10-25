<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aduan extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'rt_id',
        'judul',
        'pesan',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Aduan milik RT
    public function rt()
    {
        return $this->belongsTo(RT::class, 'rt_id');
    }
}
