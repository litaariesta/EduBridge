<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kuis extends Model
{
    protected $fillable = [
        'judul',
        'deskripsi',
        'jenis',
        'durasi',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
