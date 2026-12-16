<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ParameterKerawanan extends Model
{
    protected $table = 'parameter_kerawanan';

    protected $fillable = [
        'nama',
        'bobot',
    ];

    protected $casts = [
        'bobot' => 'float',
    ];
}