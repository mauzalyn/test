<?php

namespace App\Http\Controllers;

use App\Models\KejadianBanjir;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $dari   = $request->input('dari');
        $sampai = $request->input('sampai');

        // Validasi manual agar halaman tetap tampil (tidak redirect) saat tanggal salah
        $validator = Validator::make(
            ['dari' => $dari, 'sampai' => $sampai],
            [
                'dari'   => ['nullable', 'date'],
                'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
            ],
            [
                'dari.date'              => 'Tanggal mulai tidak valid.',
                'sampai.date'            => 'Tanggal selesai tidak valid.',
                'sampai.after_or_equal'  => 'Tanggal selesai tidak boleh lebih awal dari tanggal mulai.',
            ]
        );
        $galat = $validator->errors();

        if ($validator->fails()) {
            $dari = $sampai = null;
        }

        $kejadian = KejadianBanjir::with('wilayah')
            ->when($dari, fn ($q) => $q->whereDate('tanggal', '>=', $dari))
            ->when($sampai, fn ($q) => $q->whereDate('tanggal', '<=', $sampai))
            ->orderBy('tanggal')
            ->get();

        $kejadian->each(fn ($k) => $k->tanggal_label = $this->tanggal($k->tanggal));

        $total            = $kejadian->count();
        $wilayahTerdampak = $kejadian->pluck('wilayah_id')->unique()->count();
        $rata             = $total ? round($kejadian->avg('tinggi_air')) : 0;
        $tertinggi        = $kejadian->sortByDesc('tinggi_air')->first();

        $sebaran = [
            'tinggi' => $kejadian->where('tinggi_air', '>=', 100)->count(),
            'sedang' => $kejadian->where('tinggi_air', '>=', 50)->where('tinggi_air', '<', 100)->count(),
            'rendah' => $kejadian->where('tinggi_air', '<', 50)->count(),
        ];

        $sering = $kejadian->groupBy('wilayah_id')
            ->map(fn ($g) => ['nama' => $g->first()->wilayah->nama ?? '-', 'jumlah' => $g->count()])
            ->sortByDesc('jumlah')
            ->take(5)
            ->values();

        if ($total === 0) {
            $kesimpulan = 'Tidak ada kejadian banjir yang tercatat pada periode ini.';
        } else {
            $namaSering = $sering->first()['nama'];
            $namaTinggi = $tertinggi->wilayah->nama ?? '-';
            $kesimpulan = "Wilayah {$namaSering} termasuk yang paling sering banjir. "
                . "Air tertinggi tercatat di {$namaTinggi}, sehingga perlu diprioritaskan dalam pemantauan.";
        }

        return view('laporan.index', [
            'kejadian'         => $kejadian,
            'total'            => $total,
            'wilayahTerdampak' => $wilayahTerdampak,
            'rata'             => $rata,
            'tertinggi'        => $tertinggi,
            'sebaran'          => $sebaran,
            'sering'           => $sering,
            'kesimpulan'       => $kesimpulan,
            'periode'          => $this->periode($dari, $sampai, $kejadian),
            'dicetak'          => $this->tanggal(now()),
            'dari'             => $dari,
            'sampai'           => $sampai,
            'galat'            => $galat,
        ]);
    }

    // Contoh hasil: 16 Desember 2026
    private function tanggal($nilai): string
    {
        return Carbon::parse($nilai)->locale('id')->translatedFormat('j F Y');
    }

    private function periode(?string $dari, ?string $sampai, $kejadian): string
    {
        if ($dari && $sampai) {
            return $dari === $sampai
                ? $this->tanggal($dari)
                : $this->tanggal($dari) . ' s.d. ' . $this->tanggal($sampai);
        }
        if ($dari) {
            return 'Mulai ' . $this->tanggal($dari);
        }
        if ($sampai) {
            return 'Sampai ' . $this->tanggal($sampai);
        }
        if ($kejadian->isEmpty()) {
            return 'Semua data';
        }

        $awal  = $this->tanggal($kejadian->min('tanggal'));
        $akhir = $this->tanggal($kejadian->max('tanggal'));

        return $awal === $akhir ? $awal : "Semua data ({$awal} s.d. {$akhir})";
    }
}