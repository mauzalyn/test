<?php
namespace App\Http\Controllers;

use App\Models\KawasanRawanBanjir;
use App\Models\KategoriKerawanan;
use App\Models\Wilayah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class KawasanRawanBanjirController extends CrudController
{
    protected string $model = KawasanRawanBanjir::class;
    protected string $route = 'kawasan-rawan';
    protected string $title = 'Zona risiko';
    protected string $view = 'kawasan-rawan';

    protected function fields(?int $id = null): array
    {
        return [
            // "nama" kini berisi nama kelurahan
            'nama' => ['Kelurahan', 'text', 'required|string|max:255'],
            'wilayah_id' => ['Kecamatan', 'select', 'required|exists:wilayah,id', Wilayah::orderBy('kecamatan')->pluck('kecamatan', 'id')],
            'kategori_id' => ['Kategori', 'select', 'required|exists:kategori_kerawanan,id', KategoriKerawanan::pluck('nama', 'id')],
            'geojson' => ['GeoJSON', 'textarea', 'nullable|json'],
        ];
    }

    // Tambahan data untuk view: batas kecamatan (latar pratinjau) dan warna tiap kategori
    public function index(Request $request)
    {
        return parent::index($request)->with([
            'wilayahs' => Wilayah::orderBy('kecamatan')->get(['id', 'kecamatan', 'kota', 'geojson']),
            'warnaKategori' => Schema::hasColumn('kategori_kerawanan', 'warna')
                ? KategoriKerawanan::pluck('warna', 'id')
                : collect(),
        ]);
    }
}