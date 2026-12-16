<?php
namespace App\Services\Gis;

class LuasWilayahService
{
    public function __construct(private GeoJsonService $geo = new GeoJsonService) {}

    /** Perkiraan luas area dalam hektare (model bumi bulat). */
    public function hektare(?string $geojson): float
    {
        $total = 0;
        foreach ($this->geo->polygons($geojson) as $rings) {
            foreach ($rings as $i => $ring) {
                $total += ($i === 0 ? 1 : -1) * $this->luasRing($ring);
            }
        }
        return round($total / 10000, 2);
    }

    private function luasRing(array $ring): float
    {
        $sum = 0;
        for ($i = 0, $n = count($ring); $i < $n; $i++) {
            [$x1, $y1] = $ring[$i];
            [$x2, $y2] = $ring[($i + 1) % $n];
            $sum += deg2rad($x2 - $x1) * (2 + sin(deg2rad($y1)) + sin(deg2rad($y2)));
        }
        return abs($sum) * 6378137 ** 2 / 2;
    }
}
