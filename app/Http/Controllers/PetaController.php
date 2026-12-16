<?php
namespace App\Http\Controllers;

use App\Models\{Fasilitas, HasilAnalisis, KawasanRawanBanjir, KejadianBanjir, Wilayah};

class PetaController extends Controller
{
    public function index()
    {
        $hasil = HasilAnalisis::with('kategori')->get()->keyBy('wilayah_id');

        $wilayah = Wilayah::whereNotNull('geojson')->get()->map(fn ($w) => [
            'nama' => 'Wilayah '.$w->nama,
            'warna' => $hasil->get($w->id)?->kategori->warna ?? '#2563eb',
            'geo' => json_decode($w->geojson),
        ]);

        $zona = KawasanRawanBanjir::with('kategori')->whereNotNull('geojson')->get()->map(fn ($k) => [
            'nama' => $k->nama.' ('.$k->kategori->nama.')',
            'warna' => $k->kategori->warna,
            'geo' => json_decode($k->geojson),
        ]);

        $banjir = KejadianBanjir::with('wilayah')->whereNotNull('latitude')->whereNotNull('longitude')->get()->map(fn ($k) => [
            'nama' => "Banjir {$k->wilayah->nama}, {$k->tinggi_air} cm",
            'warna' => '#dc2626', 'lat' => $k->latitude, 'lng' => $k->longitude,
        ]);

        $fasilitas = Fasilitas::whereNotNull('latitude')->whereNotNull('longitude')->get()->map(fn ($f) => [
            'nama' => "{$f->jenis}: {$f->nama}",
            'warna' => '#15803d', 'lat' => $f->latitude, 'lng' => $f->longitude,
        ]);

        return view('peta.index', [
            'kawasan' => $wilayah->concat($zona),
            'titik' => $banjir->concat($fasilitas),
        ]);
    }
}