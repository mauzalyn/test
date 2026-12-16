<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Petugas extends Model
{
    protected $table = 'petugas';

    protected $fillable = ['nama', 'telepon', 'wilayah_id'];

    public function wilayah()
    {
        return $this->belongsTo(Wilayah::class);
    }
}

