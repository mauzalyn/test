<?php
namespace Database\Seeders;

use App\Models\KategoriKerawanan;
use App\Models\Role;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Admin', 'Petugas'] as $nama) Role::firstOrCreate(['nama' => $nama]);
        foreach ([['Rendah', '#16a34a', 1, 2.33], ['Sedang', '#eab308', 2.34, 3.66], ['Tinggi', '#dc2626', 3.67, 5]] as [$nama, $warna, $min, $max]) {
            KategoriKerawanan::firstOrCreate(['nama' => $nama], ['warna' => $warna, 'skor_min' => $min, 'skor_max' => $max]);
        }
        \App\Models\User::firstOrCreate(['email' => 'admin@banjir.test'], [
            'name' => 'Admin', 'password' => 'admin12345', 'role_id' => Role::where('nama', 'Admin')->value('id'),
        ]);
    }
}
