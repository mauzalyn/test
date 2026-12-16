<?php
// app/Models/Petugas.php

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

/* ====================================================================
   routes/web.php  (tambahkan di bagian atas: use App\Http\Controllers\PetugasController;)
   ====================================================================

Route::resource('petugas', PetugasController::class)
    ->except(['create', 'show'])
    ->parameters(['petugas' => 'petugas']);


   ====================================================================
   MIGRATION
   Jika tabel petugas belum ada, buat dengan:
       php artisan make:migration create_petugas_table
   lalu isi fungsi up() dengan:
   ====================================================================

Schema::create('petugas', function (Blueprint $table) {
    $table->id();
    $table->string('nama', 100);
    $table->string('telepon', 20);
    $table->foreignId('wilayah_id')->constrained('wilayahs')->cascadeOnDelete();
    $table->timestamps();
});

   Jika tabel petugas SUDAH ada tetapi kolomnya kurang, buat migration tambahan:
       php artisan make:migration tambah_kolom_pada_petugas_table
   isi up() dengan (hapus baris untuk kolom yang sudah ada):

Schema::table('petugas', function (Blueprint $table) {
    $table->string('telepon', 20)->nullable();
    $table->foreignId('wilayah_id')->nullable()->constrained('wilayahs')->nullOnDelete();
});

   lalu jalankan:
       php artisan migrate
*/