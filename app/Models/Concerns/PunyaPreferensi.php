<?php

namespace App\Models\Concerns;

/**
 * Tambahkan ke model User:  use PunyaPreferensi;
 * Menyimpan preferensi peta dan notifikasi per pengguna.
 *
 * @method $this mergeCasts(array $casts)
 * @property array|null $pref_peta
 * @property array|null $pref_notif
 */
trait PunyaPreferensi
{
    public function initializePunyaPreferensi(): void
    {
        $this->mergeCasts(['pref_peta' => 'array', 'pref_notif' => 'array']);
    }

    /** Pusat awal: Pekanbaru. */
    public function prefPeta(): array
    {
        return array_replace([
            'basemap' => 'osm',
            'lat' => 0.5071,
            'lng' => 101.4478,
            'zoom' => 12,
            'layers' => ['kawasan', 'fasilitas', 'kejadian'],
        ], $this->pref_peta ?? []);
    }

    /** ambang = tinggi air minimal (cm); 0 berarti semua kejadian baru. */
    public function prefNotif(): array
    {
        return array_replace(['aktif' => true, 'ambang' => 0], $this->pref_notif ?? []);
    }
}