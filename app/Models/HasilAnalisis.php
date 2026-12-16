<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HasilAnalisis extends Model
{
    protected $table = 'hasil_analisis';

    protected $fillable = [
        'wilayah_id',
        'kategori_id',
        'total_skor',
    ];

    protected $casts = [
        'total_skor' => 'float',
    ];

    public function wilayah()
    {
        return $this->belongsTo(Wilayah::class, 'wilayah_id');
    }

    public function kategori()
    {
        return $this->belongsTo(KategoriKerawanan::class, 'kategori_id');
    }
}