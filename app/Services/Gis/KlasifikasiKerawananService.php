<?php
namespace App\Services\Gis;

class KlasifikasiKerawananService
{
    /** Rata-rata berbobot. $nilai: koleksi NilaiParameter beserta relasi parameter. */
    public function skor(iterable $nilai): float
    {
        $total = $bobot = 0;
        foreach ($nilai as $n) {
            $total += $n->skor * $n->parameter->bobot;
            $bobot += $n->parameter->bobot;
        }
        return $bobot > 0 ? round($total / $bobot, 2) : 0;
    }

    /** Kategori dengan skor_min tertinggi yang masih terpenuhi. */
    public function kategori(float $skor, iterable $daftar): ?object
    {
        $pilih = null;
        foreach ($daftar as $k) {
            if ($skor >= $k->skor_min && (! $pilih || $k->skor_min > $pilih->skor_min)) $pilih = $k;
        }
        return $pilih;
    }
}
