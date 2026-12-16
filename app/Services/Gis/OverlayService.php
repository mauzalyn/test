<?php
namespace App\Services\Gis;

class OverlayService
{
    public function __construct(private SpatialQueryService $query = new SpatialQueryService) {}

    /** Overlay titik dengan polygon: saring data (punya latitude & longitude) yang ada di dalam area. */
    public function titikDalamArea(iterable $titik, ?string $geojson): array
    {
        $hasil = [];
        foreach ($titik as $t) {
            if ($t->latitude === null || $t->longitude === null) continue;
            if ($this->query->contains($geojson, (float) $t->latitude, (float) $t->longitude)) $hasil[] = $t;
        }
        return $hasil;
    }
}
