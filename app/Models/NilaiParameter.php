<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NilaiParameter extends Model
{
    protected $table = 'nilai_parameter';

    protected $fillable = [
        'wilayah_id',
        'parameter_id',
        'skor',
    ];

    protected $casts = [
        'skor' => 'integer',
    ];

    public function wilayah()
    {
        return $this->belongsTo(Wilayah::class, 'wilayah_id');
    }

    public function parameter()
    {
        return $this->belongsTo(ParameterKerawanan::class, 'parameter_id');
    }
}