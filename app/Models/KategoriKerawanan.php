<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriKerawanan extends Model
{
    protected $table = 'kategori_kerawanan';
    protected $fillable = ['nama', 'warna', 'skor_min', 'skor_max'];
}
