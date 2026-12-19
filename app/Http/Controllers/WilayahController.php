<?php
namespace App\Http\Controllers;

use App\Models\Wilayah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class WilayahController extends CrudController
{
    protected string $model = Wilayah::class;
    protected string $route = 'wilayah';
    protected string $title = 'Wilayah';
    protected string $view = 'wilayah';

    private const BIG = 'https://geoservices.big.go.id/rbi/rest/services/BATASWILAYAH/BATAS_DESAKEL_AR/MapServer/0/query';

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

    // Cari desa/kelurahan di data BIG (tanpa geometri, hanya daftar)
    public function batasDesa(Request $request)
    {
        $data = $request->validate([
            'q' => 'required|string|min:3|max:100',
            'kecamatan' => 'nullable|string|max:100',
            'kota' => 'nullable|string|max:100',
            'provinsi' => 'nullable|string|max:100',
        ]);

        // buang awalan "Kelurahan"/"Desa" karena di BIG namanya tanpa awalan
        $nama = preg_replace('/^(kelurahan|kel\.?|desa)\s+/i', '', trim($data['q']));
        $like = fn (string $kolom, string $nilai) => "UPPER($kolom) LIKE '%".str_replace("'", "''", mb_strtoupper($nilai))."%'";

        $where = [$like('WADMKD', $nama)];
        if (filled($data['kecamatan'] ?? null)) $where[] = $like('WADMKC', $data['kecamatan']);
        if (filled($data['kota'] ?? null)) $where[] = $like('WADMKK', $data['kota']);

        try {
            $res = Http::timeout(25)->retry(1, 500)->acceptJson()->get(self::BIG, [
                'where' => implode(' AND ', $where),
                'outFields' => 'OBJECTID,WADMKD,WADMKC,WADMKK,WADMPR',
                'returnGeometry' => 'false',
                'orderByFields' => 'WADMKD',
                'resultRecordCount' => 15,
                'f' => 'json',
            ]);
        } catch (\Throwable $e) {
            report($e);   // tercatat di storage/logs/laravel.log
            return response()->json(['pesan' => 'Tidak bisa terhubung ke layanan BIG: '.$e->getMessage()], 502);
        }

        $json = $res->json();
        if (! $res->ok() || isset($json['error'])) {
            return response()->json(['pesan' => 'Layanan BIG tidak merespons. Coba lagi beberapa saat.'], 502);
        }

        return response()->json(collect($json['features'] ?? [])->map(fn ($f) => [
            'id' => $f['attributes']['OBJECTID'],
            'desa' => $f['attributes']['WADMKD'],
            'kecamatan' => $f['attributes']['WADMKC'],
            'kota' => $f['attributes']['WADMKK'],
            'provinsi' => $f['attributes']['WADMPR'],
        ])->when(filled($data['provinsi'] ?? null), fn ($c) => $c->filter(
            fn ($d) => str_contains(mb_strtoupper((string) $d['provinsi']), mb_strtoupper($data['provinsi']))
        ))->values());
    }

    // Ambil batas (polygon) satu desa/kelurahan dalam format GeoJSON
    public function batasDesaDetail(Request $request, int $id)
    {
        $offset = ['ringkas' => 0.0001, 'sedang' => 0.00004, 'detail' => 0.00001][$request->query('detail', 'sedang')] ?? 0.00004;

        try {
            $res = Http::timeout(40)->retry(1, 500)->get(self::BIG, [
                'where' => "OBJECTID = $id",
                'outFields' => 'WADMKD,WADMKC,WADMKK,WADMPR',
                'returnGeometry' => 'true',
                'returnZ' => 'false',
                'outSR' => 4326,
                'maxAllowableOffset' => $offset,
                'geometryPrecision' => 6,
                'f' => 'geojson',
            ]);
        } catch (\Throwable $e) {
            report($e);
            return response()->json(['pesan' => 'Tidak bisa terhubung ke layanan BIG: '.$e->getMessage()], 502);
        }

        $json = $res->json();
        if (! $res->ok() || isset($json['error']) || empty($json['features'])) {
            return response()->json(['pesan' => 'Batas wilayah tidak ditemukan atau layanan BIG tidak merespons.'], 502);
        }

        return response()->json($json);
    }
}