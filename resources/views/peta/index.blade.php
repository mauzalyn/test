@extends('layouts.app')
@section('content')
<h1>Peta kawasan banjir</h1>
<div id="map"></div>
@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
const P = window.PETA_PREF; // preferensi peta pengguna (lihat partials/peta-pref)
const map = L.map('map').setView([P.lat, P.lng], P.zoom);
map.attributionControl.setPrefix(false); // hilangkan tulisan "Leaflet", kredit peta tetap tampil

// Peta dasar: yang aktif sesuai preferensi, dua lainnya bisa dipilih lewat kontrol di kanan atas
const dasar = {
    'Jalan': window.petaTileLayer('osm'),
    'Satelit': window.petaTileLayer('satelit'),
    'Gelap': window.petaTileLayer('gelap')
};
dasar[{ osm: 'Jalan', satelit: 'Satelit', gelap: 'Gelap' }[P.basemap] || 'Jalan'].addTo(map);
L.control.layers(dasar, null, { position: 'topright' }).addTo(map);

const teks = s => Object.assign(document.createElement('span'), { textContent: s });

// Layer sesuai preferensi: zona risiko = "kawasan"; titik tampil jika "fasilitas" atau "kejadian" aktif
const lapisan = [];
if (P.layers.includes('kawasan')) {
    @json($kawasan).forEach(k => lapisan.push(L.geoJSON(k.geo, { style: { color: k.warna, fillOpacity: .4 } }).bindPopup(teks(k.nama)).addTo(map)));
}
if (P.layers.includes('fasilitas') || P.layers.includes('kejadian')) {
    @json($titik).forEach(t => L.circleMarker([t.lat, t.lng], { color: t.warna }).bindPopup(teks(t.nama)).addTo(map));
}

// Jika pengguna sudah menyimpan posisi awal, hormati posisi itu; jika belum, pas-kan ke area data
if (lapisan.length && !window.PETA_TERSIMPAN) map.fitBounds(L.featureGroup(lapisan).getBounds());
</script>
@endpush
@endsection