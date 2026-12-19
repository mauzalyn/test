<?php
namespace App\Http\Controllers;

use App\Models\KejadianBanjir;
use App\Models\Wilayah;

class KejadianBanjirController extends CrudController
{
    protected string $model = KejadianBanjir::class;
    protected string $route = 'kejadian-banjir';
    protected string $title = 'Kejadian banjir';
    protected string $view = 'kejadian-banjir';

    protected function fields(?int $id = null): array
    {
        return [
            'wilayah_id' => ['Wilayah', 'select', 'required|exists:wilayah,id', Wilayah::orderBy('kecamatan')->pluck('kecamatan', 'id')],
            'tanggal' => ['Tanggal', 'date', 'required|date'],
            'tinggi_air' => ['Tinggi air (cm)', 'number', 'required|integer|min:0'],
            'latitude' => ['Latitude', 'text', 'nullable|numeric|between:-90,90'],
            'longitude' => ['Longitude', 'text', 'nullable|numeric|between:-180,180'],
            'geojson' => ['Area terdampak (GeoJSON)', 'textarea', 'nullable|json'],
            'keterangan' => ['Keterangan', 'textarea', 'nullable|string'],
        ];
    }
}