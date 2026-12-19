<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KejadianBanjir extends Model
{
    protected $table = 'kejadian_banjir';
    protected $fillable = ['wilayah_id', 'tanggal', 'tinggi_air', 'latitude', 'longitude', 'geojson', 'keterangan'];
    public function wilayah() { return $this->belongsTo(Wilayah::class); }
}