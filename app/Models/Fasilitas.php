<?php
// app/Models/Fasilitas.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fasilitas extends Model
{
    protected $table = 'fasilitas';

    protected $fillable = [
        'nama',
        'jenis',
        'wilayah_id',
        'latitude',
        'longitude',
    ];

    protected $casts = [
        'latitude'  => 'float',
        'longitude' => 'float',
    ];

    public function wilayah()
    {
        return $this->belongsTo(Wilayah::class);
    }
}