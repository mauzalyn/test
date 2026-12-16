<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KawasanRawanBanjir extends Model
{
    protected $table = 'kawasan_rawan_banjir';
    protected $fillable = ['wilayah_id', 'kategori_id', 'nama', 'geojson'];
    public function wilayah() { return $this->belongsTo(Wilayah::class); }
    public function kategori() { return $this->belongsTo(KategoriKerawanan::class, 'kategori_id'); }
}
