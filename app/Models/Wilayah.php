<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Wilayah extends Model
{
    protected $table = 'wilayah';
    protected $fillable = ['kecamatan', 'kota', 'provinsi', 'geojson'];

    // Satu kecamatan punya banyak zona risiko (kelurahan)
    public function kawasan()
    {
        return $this->hasMany(KawasanRawanBanjir::class, 'wilayah_id');
    }

    // Kolom "nama" sudah dihapus. Kode lama yang memanggil $wilayah->nama
    // (dashboard, laporan, observer, dropdown) tetap jalan dan mendapat nama kecamatan.
    public function getNamaAttribute(): string
    {
        return (string) $this->kecamatan;
    }
}