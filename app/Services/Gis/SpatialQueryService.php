<?php
namespace App\Services\Gis;

class SpatialQueryService
{
    public function __construct(private GeoJsonService $geo = new GeoJsonService) {}

    /** Apakah titik berada di dalam area GeoJSON (lubang polygon diperhitungkan). */
    public function contains(string|array|null $geojson, float $lat, float $lng): bool
    {
        foreach ($this->geo->polygons($geojson) as $rings) {
            $outer = array_shift($rings);
            if (! $this->inRing($outer, $lat, $lng)) continue;
            foreach ($rings as $hole) {
                if ($this->inRing($hole, $lat, $lng)) continue 2;
            }
            return true;
        }
        return false;
    }

    private function inRing(array $ring, float $lat, float $lng): bool
    {
        $inside = false;
        for ($i = 0, $j = count($ring) - 1; $i < count($ring); $j = $i++) {
            [$xi, $yi] = $ring[$i];
            [$xj, $yj] = $ring[$j];
            if (($yi > $lat) !== ($yj > $lat) && $lng < ($xj - $xi) * ($lat - $yi) / ($yj - $yi) + $xi) {
                $inside = ! $inside;
            }
        }
        return $inside;
    }
}
