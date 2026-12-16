<?php
namespace App\Services\Gis;

class GeoJsonService
{
    /** Ambil semua polygon dari Polygon, MultiPolygon, Feature, atau FeatureCollection. */
    public function polygons(string|array|null $geo): array
    {
        $g = is_string($geo) ? json_decode($geo, true) : $geo;
        return match ($g['type'] ?? null) {
            'Polygon' => [$g['coordinates']],
            'MultiPolygon' => $g['coordinates'],
            'Feature' => $this->polygons($g['geometry'] ?? null),
            'FeatureCollection' => array_merge([], ...array_map(fn ($f) => $this->polygons($f), $g['features'])),
            default => [],
        };
    }

    public function featureCollection(iterable $items): array
    {
        $features = [];
        foreach ($items as $item) {
            foreach ($this->polygons($item->geojson) as $p) {
                $features[] = ['type' => 'Feature', 'properties' => ['id' => $item->id, 'nama' => $item->nama],
                    'geometry' => ['type' => 'Polygon', 'coordinates' => $p]];
            }
        }
        return ['type' => 'FeatureCollection', 'features' => $features];
    }
}
