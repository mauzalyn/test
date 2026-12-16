@extends('layouts.app')
@section('content')
<h1>Peta kawasan banjir</h1>
<div id="map"></div>
@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
const map = L.map('map').setView([0.5071, 101.4478], 12); // ganti sesuai lokasi studi
map.attributionControl.setPrefix(false); // hilangkan tulisan "Leaflet", kredit OpenStreetMap tetap tampil
L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '&copy; OpenStreetMap' }).addTo(map);
const teks = s => Object.assign(document.createElement('span'), { textContent: s });
@json($kawasan).forEach(k => L.geoJSON(k.geo, { style: { color: k.warna, fillOpacity: .4 } }).bindPopup(teks(k.nama)).addTo(map));
@json($titik).forEach(t => L.circleMarker([t.lat, t.lng], { color: t.warna }).bindPopup(teks(t.nama)).addTo(map));
const lapisan = [];
map.eachLayer(l => { if (l instanceof L.GeoJSON) lapisan.push(l); });
if (lapisan.length) map.fitBounds(L.featureGroup(lapisan).getBounds());
</script>
@endpush
@endsection