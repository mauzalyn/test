<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<style>
.cari-lokasi{border:1px solid #e6eaf6;border-radius:12px;padding:16px;margin-bottom:16px;background:#fff}
.cari-lokasi #cari-hasil{list-style:none;margin:10px 0 0;padding:0}
.cari-lokasi #cari-hasil li{margin:0}
.cari-lokasi #cari-hasil button{display:block;width:100%;text-align:left;padding:9px 12px;margin-bottom:6px;border:1px solid #d5dbee;border-radius:8px;background:#f6f9ff;color:#0b2a66;box-shadow:none;font-size:13px;cursor:pointer}
.cari-lokasi #cari-hasil button:hover{background:#e6f1ff;border-color:#2563eb}
.cari-lokasi #cari-peta{height:280px;margin-top:12px;border-radius:10px;overflow:hidden;isolation:isolate}
</style>

<div class="cari-lokasi">
    <b style="color:#0b2a66"><i class="bi bi-geo-alt"></i> Tentukan lokasi kejadian</b>
    <p style="margin:4px 0 12px;font-size:12px;color:#64708a">Sumber: OpenStreetMap. Cari nama jalan atau tempat, lalu pilih hasilnya. Kalau tidak ketemu, klik langsung di peta atau geser penandanya.</p>

    <div class="fw-dua">
        <div>
            <label class="fw-l" for="cari-jalan">Nama jalan / lokasi</label>
            <input id="cari-jalan" type="text" placeholder="Contoh: Jalan Sudirman" autocomplete="off">
        </div>
        <div>
            <label class="fw-l" for="cari-kota">Kota / kecamatan (opsional)</label>
            <input id="cari-kota" type="text" placeholder="Contoh: Pekanbaru" value="Pekanbaru" autocomplete="off">
        </div>
    </div>

    {{-- type="button" wajib, supaya klik tidak mengirim form --}}
    <button type="button" id="cari-tombol" class="tombol-simpan" style="margin-top:12px">
        <i class="bi bi-search"></i> Cari lokasi
    </button>

    <div id="cari-status" class="fw-status"></div>
    <ul id="cari-hasil"></ul>
    <div id="cari-peta"></div>
</div>

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
(() => {
  const PUSAT = [0.5071, 101.4478]; // Pekanbaru
  const jalan = document.getElementById('cari-jalan');
  const kota = document.getElementById('cari-kota');
  const tombol = document.getElementById('cari-tombol');
  const status = document.getElementById('cari-status');
  const daftar = document.getElementById('cari-hasil');
  const inLat = document.getElementById('latitude');
  const inLng = document.getElementById('longitude');

  const peta = L.map('cari-peta', { scrollWheelZoom: false }).setView(PUSAT, 12);
  L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19, attribution: '&copy; OpenStreetMap'
  }).addTo(peta);

  let marker;

  function pesan(teks, kelas) {
    status.className = 'fw-status' + (kelas ? ' ' + kelas : '');
    status.textContent = teks;
  }

  function isiKoordinat(lat, lng) {
    if (inLat) inLat.value = lat.toFixed(6);
    if (inLng) inLng.value = lng.toFixed(6);
  }

  function taruhMarker(lat, lng, zoom) {
    if (!marker) {
      marker = L.marker([lat, lng], { draggable: true }).addTo(peta);
      marker.on('dragend', () => {
        const p = marker.getLatLng();
        isiKoordinat(p.lat, p.lng);
        pesan('✓ Titik digeser. Koordinat diperbarui.', 'ok');
      });
    } else {
      marker.setLatLng([lat, lng]);
    }
    if (zoom) peta.setView([lat, lng], zoom);
  }

  function dariInput() {
    const a = parseFloat(inLat?.value), b = parseFloat(inLng?.value);
    if (!isNaN(a) && !isNaN(b)) { taruhMarker(a, b); peta.setView([a, b], 15); }
    else if (marker) { marker.remove(); marker = null; }
  }

  // Klik peta = pilih titik
  peta.on('click', e => {
    taruhMarker(e.latlng.lat, e.latlng.lng);
    isiKoordinat(e.latlng.lat, e.latlng.lng);
    pesan('✓ Titik dipilih dari peta. Koordinat sudah terisi.', 'ok');
  });

  async function cari() {
    const nama = jalan.value.trim();
    if (!nama) { pesan('Isi nama jalan atau lokasi dulu.', 'peringatan'); jalan.focus(); return; }

    const q = [nama, kota.value.trim()].filter(Boolean).join(', ');
    const url = 'https://nominatim.openstreetmap.org/search?format=jsonv2&limit=5&countrycodes=id&accept-language=id&q=' + encodeURIComponent(q);

    tombol.disabled = true;
    daftar.innerHTML = '';
    pesan('Mencari lokasi...');
    try {
      const res = await fetch(url);
      if (!res.ok) throw new Error('HTTP ' + res.status);
      const data = await res.json();

      if (!data.length) {
        pesan('Lokasi tidak ditemukan. Coba nama lain, atau klik langsung di peta.', 'peringatan');
        return;
      }

      pesan('Ditemukan ' + data.length + ' hasil. Pilih yang sesuai:', 'ok');
      data.forEach(h => {
        const li = document.createElement('li');
        const b = document.createElement('button');
        b.type = 'button';
        b.textContent = h.display_name;
        b.addEventListener('click', () => {
          const lat = parseFloat(h.lat), lng = parseFloat(h.lon);
          taruhMarker(lat, lng, 16);
          isiKoordinat(lat, lng);
          daftar.innerHTML = '';
          pesan('✓ Lokasi dipilih. Koordinat sudah terisi, geser penanda kalau kurang tepat.', 'ok');
        });
        li.appendChild(b);
        daftar.appendChild(li);
      });
    } catch (e) {
      pesan('Pencarian gagal. Periksa koneksi internet, atau klik langsung di peta.', 'salah');
      console.error('Pencarian Nominatim:', e);
    } finally {
      // jeda singkat sesuai batas penggunaan Nominatim (maks 1 permintaan/detik)
      setTimeout(() => { tombol.disabled = false; }, 1000);
    }
  }

  tombol.addEventListener('click', cari);
  [jalan, kota].forEach(el => el.addEventListener('keydown', e => {
    if (e.key === 'Enter') { e.preventDefault(); cari(); }
  }));

  // Sinkron dengan kolom latitude/longitude (mode ubah data atau diketik manual)
  [inLat, inLng].forEach(el => el?.addEventListener('change', dariInput));
  inLat?.form.addEventListener('reset', () => setTimeout(() => { dariInput(); daftar.innerHTML = ''; pesan(''); }));
  dariInput();
})();
</script>
@endpush