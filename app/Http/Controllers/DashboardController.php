<?php
namespace App\Http\Controllers;

use App\Models\{Dokumentasi, Fasilitas, KawasanRawanBanjir, KejadianBanjir, Petugas, Wilayah};
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $dokumentasi = Dokumentasi::latest('tanggal')->take(6)->get();
        $semua = KejadianBanjir::with('wilayah')->orderByDesc('tanggal')->get();
        $kawasan = KawasanRawanBanjir::with('kategori')->get();
        $hitung = fn ($dari, $ke) => $semua->filter(fn ($k) => Carbon::parse($k->tanggal)->between(today()->subDays($dari), today()->subDays($ke)->endOfDay()))->count();
        $aktivitas = collect([['Kejadian banjir dicatat', $semua], ['Wilayah diperbarui', Wilayah::latest('updated_at')->take(4)->get()], ['Petugas diperbarui', Petugas::latest('updated_at')->take(4)->get()]])
            ->flatMap(fn ($g) => $g[1]->map(fn ($x) => ['judul' => $g[0], 'ket' => $x->nama ?? $x->wilayah->nama, 'waktu' => $x->updated_at]))
            ->sortByDesc('waktu')->take(4);

        return view('dashboard.index', [
            'dokumentasi' => $dokumentasi, // <- ini yang sebelumnya belum dikirim ke view
            'kartu' => [
                ['water', 'Total kejadian', $semua->count()],
                ['rulers', 'Rata-rata tinggi air', round($semua->avg('tinggi_air') ?? 0).' cm'],
                ['exclamation-triangle', 'Air tertinggi', ($semua->max('tinggi_air') ?? 0).' cm'],
                ['geo-alt', 'Wilayah terdampak', $semua->unique('wilayah_id')->count()],
            ],
            'cepat' => ['Wilayah' => Wilayah::count(), 'Kawasan rawan' => $kawasan->count(), 'Petugas' => Petugas::count(), 'Fasilitas' => Fasilitas::count()],
            'tanggal' => $semua->map(fn ($k) => Carbon::parse($k->tanggal)->toDateString())->values(),
            'kecamatan' => (object) $semua->groupBy(fn ($k) => $k->wilayah->kecamatan)->map->count()->sortDesc()->take(5)->all(),
            'kategori' => $kawasan->groupBy('kategori_id')->map(fn ($g) => ['nama' => $g[0]->kategori->nama, 'warna' => $g[0]->kategori->warna, 'jumlah' => $g->count()])->values(),
            'area' => $kawasan->whereNotNull('geojson')->map(fn ($k) => ['nama' => $k->nama, 'warna' => $k->kategori->warna, 'geo' => json_decode($k->geojson)])->values(),
            'titik' => $semua->whereNotNull('latitude')->whereNotNull('longitude')->map(fn ($k) => [$k->latitude, $k->longitude])->values(),
            'terbaru' => $semua->take(5),
            'aktivitas' => $aktivitas,
            'selisih' => $hitung(29, 0) - $hitung(59, 30),
            'rawanUtama' => $semua->groupBy('wilayah_id')->sortByDesc->count()->first()?->first()->wilayah->nama,
        ]);
    }
}