<?php
namespace App\Http\Controllers;

use App\Models\Wilayah;
use Illuminate\Http\Request;

class WilayahController extends CrudController
{
    protected string $model = Wilayah::class;
    protected string $route = 'wilayah';
    protected string $title = 'Wilayah';
    protected string $view = 'wilayah';

    protected function fields(?int $id = null): array
    {
        return [
            'kecamatan' => ['Kecamatan', 'text', 'required|string|max:255'],
            'kota' => ['Kota/Kabupaten', 'text', 'required|string|max:255'],
            'provinsi' => ['Provinsi', 'text', 'required|string|max:255'],
            'geojson' => ['GeoJSON', 'textarea', 'nullable|json'],
        ];
    }

    // Pencarian nama kecamatan (kunci "nama" dipertahankan untuk kode JavaScript lama)
    public function cari(Request $request)
    {
        $q = trim($request->query('q', ''));
        if ($q === '') return response()->json([]);

        return Wilayah::where('kecamatan', 'like', '%' . addcslashes($q, '%_\\') . '%')
            ->orderBy('kecamatan')
            ->limit(8)
            ->selectRaw('id, kecamatan as nama')
            ->get();
    }
}