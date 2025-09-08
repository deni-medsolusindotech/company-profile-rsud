<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Portalberita extends Model
{
    protected $table = 'portalberitas';

    protected $fillable = [
        'judul',
        'isi',
        'gambar',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
