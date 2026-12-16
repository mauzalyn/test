<?php
namespace App\Services\Gis;

class BufferService
{
    /** Jarak dua titik dalam meter (haversine). */
    public function jarak(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $a = sin(deg2rad($lat2 - $lat1) / 2) ** 2
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin(deg2rad($lng2 - $lng1) / 2) ** 2;
        return 2 * 6371000 * asin(min(1, sqrt($a)));
    }

    /** Saring data yang berada dalam radius (meter) dari titik pusat. */
    public function dalamRadius(iterable $titik, float $lat, float $lng, float $radius): array
    {
        $hasil = [];
        foreach ($titik as $t) {
            if ($t->latitude === null || $t->longitude === null) continue;
            if ($this->jarak($lat, $lng, (float) $t->latitude, (float) $t->longitude) <= $radius) $hasil[] = $t;
        }
        return $hasil;
    }
}
