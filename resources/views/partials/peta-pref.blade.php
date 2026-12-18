{{-- resources/views/partials/peta-pref.blade.php
     Dipasang di layouts/app.blade.php, sebelum @stack('scripts') --}}
<style>
/* Sembunyikan tulisan + bendera "Leaflet" beserta pemisah "|" setelahnya.
   Kredit sumber peta (OpenStreetMap, Esri) sengaja dipertahankan. */
.leaflet-control-attribution a[href="https://leafletjs.com"],
.leaflet-control-attribution a[href="https://leafletjs.com"] + span{display:none!important}

/* Peta gelap tanpa API key: peta OpenStreetMap yang warnanya dibalik lewat CSS */
.leaflet-tile-pane .tile-gelap{filter:invert(1) hue-rotate(180deg) brightness(.92) contrast(.9) saturate(.8)}

/* Tema gelap: kotak kredit peta dan kontrol layer ikut gelap dan tetap terbaca */
body.gelap .leaflet-control-attribution{background:#172242cc;color:#a8b6dc}
body.gelap .leaflet-control-attribution a{color:#9cc2ff}
body.gelap .leaflet-control-layers{background:#172242;color:#eef2ff;border:1px solid #2f3f6e}
</style>

@auth
<script>
window.PETA_PREF = @json(auth()->user()->prefPeta());
/* true jika pengguna sudah pernah menyimpan preferensi peta */
window.PETA_TERSIMPAN = @json(! empty(auth()->user()->pref_peta));

/** Membuat tile layer Leaflet sesuai pilihan pengguna. Contoh: window.petaTileLayer().addTo(map) */
window.petaTileLayer = function (basemap) {
  const dict = {
    osm:     { url: 'https://tile.openstreetmap.org/{z}/{x}/{y}.png', attr: '&copy; OpenStreetMap' },
    gelap:   { url: 'https://tile.openstreetmap.org/{z}/{x}/{y}.png', attr: '&copy; OpenStreetMap', className: 'tile-gelap' },
    satelit: { url: 'https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', attr: 'Tiles &copy; Esri' }
  };
  const b = dict[basemap || window.PETA_PREF.basemap] || dict.osm;
  return L.tileLayer(b.url, { maxZoom: 19, attribution: b.attr, className: b.className || '' });
};
</script>
@endauth