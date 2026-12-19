<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class LokasiGoogleController extends Controller
{
    private const URL = 'https://maps.googleapis.com/maps/api/geocode/json';

    // Cari jalan / tempat / kelurahan lewat Google Maps (Geocoding API).
    // Kunci API disimpan di server, tidak pernah dikirim ke browser.
    public function cari(Request $request)
    {
        $data = $request->validate([
            'q' => 'required|string|min:3|max:150',
            'wilayah' => 'nullable|string|max:100',   // mis. "Pekanbaru" untuk mempersempit hasil
        ]);

        $kunci = config('services.google_maps.key');
        if (blank($kunci)) {
            return response()->json(['pesan' => 'Kunci Google Maps belum diatur di file .env.'], 500);
        }

        $res = Http::timeout(15)->retry(1, 500)->get(self::URL, [
            'address' => trim($data['q'].' '.($data['wilayah'] ?? '')),
            'components' => 'country:ID',
            'language' => 'id',
            'region' => 'id',
            'key' => $kunci,
        ]);

        $json = $res->json();
        $status = $json['status'] ?? null;

        if ($status === 'ZERO_RESULTS') return response()->json([]);

        if (! $res->ok() || $status !== 'OK') {
            return response()->json([
                'pesan' => 'Google Maps menolak permintaan ('.($status ?? 'tidak merespons').'). Periksa kunci API dan pastikan Geocoding API sudah diaktifkan.',
            ], 502);
        }

        return response()->json(collect($json['results'])->take(8)->map(function ($r) {
            $g = $r['geometry'];
            $kotak = $g['bounds'] ?? $g['viewport'];   // batas area; viewport selalu ada

            return [
                'place_id' => $r['place_id'],
                'nama' => $r['formatted_address'],
                'tipe' => $r['types'][0] ?? '',
                'lat' => $g['location']['lat'],
                'lng' => $g['location']['lng'],
                'barat' => $kotak['southwest']['lng'],
                'selatan' => $kotak['southwest']['lat'],
                'timur' => $kotak['northeast']['lng'],
                'utara' => $kotak['northeast']['lat'],
            ];
        })->values());
    }
}