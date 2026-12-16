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
            'nama' => ['Nama', 'text', 'required|string|max:255'],
            'kecamatan' => ['Kecamatan', 'text', 'required|string|max:255'],
            'luas' => ['Luas (ha)', 'text', 'required|numeric|min:0'],
            'geojson' => ['GeoJSON', 'textarea', 'nullable|json'],
        ];
    }

    public function cari(Request $request)
    {
        $q = trim($request->query('q', ''));
        if ($q === '') return response()->json([]);

        return Wilayah::where('nama', 'like', '%' . addcslashes($q, '%_\\') . '%')
            ->orderBy('nama')
            ->limit(8)
            ->get(['id', 'nama']);
    }
}