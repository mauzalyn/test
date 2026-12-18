{{-- resources/views/partials/pengaturan-akun.blade.php --}}
@php
    $temaAktif = session('tema', 'terang');
    $prefPeta = auth()->user()->prefPeta();
    $prefNotif = auth()->user()->prefNotif();
    $buka = fn (...$kolom) => collect($kolom)->contains(fn ($k) => $errors->has($k)) ? 'open' : '';
@endphp

<style>
/* ===== Pengaturan Akun: semua warna lewat variabel supaya tema gelap konsisten ===== */
.pa{
  --pa-bg:#ffffff;--pa-text:#142050;--pa-muted:#5b6784;--pa-border:#dfe7f6;
  --pa-row-hover:#f1f6ff;--pa-row-open:#eaf2ff;--pa-icon-bg:#e4eeff;--pa-icon:#1f56d6;
  --pa-field-bg:#ffffff;--pa-field-border:#c9d5ee;--pa-focus:#2563eb;
  --pa-danger:#b42318;--pa-danger-bg:#fff1f0;--pa-danger-border:#f6c9c4;--pa-danger-hover:#ffe2df;
  padding:18px;
}
body.gelap .pa{
  --pa-bg:#172242;--pa-text:#eef2ff;--pa-muted:#a8b6dc;--pa-border:#2f3f6e;
  --pa-row-hover:#1e2d57;--pa-row-open:#1b2a54;--pa-icon-bg:#243670;--pa-icon:#9cc2ff;
  --pa-field-bg:#0f1a36;--pa-field-border:#3d5088;--pa-focus:#7db0ff;
  --pa-danger:#ffb4ab;--pa-danger-bg:#3a1c26;--pa-danger-border:#6b2f3b;--pa-danger-hover:#47222e;
  color-scheme:dark;
}
.pa,.pa *{color:var(--pa-text)}
.pa h2{display:flex;align-items:center;gap:10px;margin:0 0 14px;font-size:17px}
.pa h2 i{color:var(--pa-icon)}
.pa .pa-muted,.pa .pa-sub{color:var(--pa-muted)}
.pa-list{display:grid;gap:10px}

.pa-item{border:1px solid var(--pa-border);border-radius:14px;background:var(--pa-bg);overflow:hidden;transition:border-color .2s,background .2s}
.pa-item[open]{background:var(--pa-row-open);border-color:var(--pa-focus)}
.pa-row{display:flex;align-items:center;gap:14px;width:100%;padding:12px 14px;cursor:pointer;list-style:none;text-decoration:none;border:0;background:none;border-radius:0;box-shadow:none;font:inherit;text-align:left}
.pa-row::-webkit-details-marker{display:none}
.pa-item:not([open])>.pa-row:hover,a.pa-row:hover{background:var(--pa-row-hover);filter:none}
.pa-row:focus-visible,.pa-field:focus-visible,.pa-btn:focus-visible{outline:2px solid var(--pa-focus);outline-offset:2px}
.pa-ikon{flex:none;display:grid;place-items:center;width:38px;height:38px;border-radius:11px;background:var(--pa-icon-bg);font-size:17px}
.pa-ikon i{color:var(--pa-icon)}
.pa-teks{flex:1;min-width:0}
.pa-teks b{display:block;font-size:14px;line-height:1.3}
.pa-teks span{display:block;font-size:12px;line-height:1.35}
.pa-panah{flex:none;font-size:13px;color:var(--pa-muted);transition:transform .2s}
.pa-item[open]>.pa-row .pa-panah{transform:rotate(90deg)}
.pa-item.pa-statis{display:flex;align-items:center;gap:14px;padding:12px 14px}
.pa-item.pa-statis:hover{background:var(--pa-row-hover)}

.pa .pa-field,.pa select.pa-field{display:block;width:100%;max-width:none;margin:0;padding:9px 12px;border:1px solid var(--pa-field-border);border-radius:10px;background:var(--pa-field-bg);color:var(--pa-text);font:inherit;font-size:13px}
.pa select.pa-field{width:auto;min-width:122px;padding-right:30px;cursor:pointer}
.pa select.pa-field option{background:var(--pa-field-bg);color:var(--pa-text)}
.pa .pa-field::placeholder{color:var(--pa-muted);opacity:.85}
.pa .pa-field:hover{border-color:var(--pa-focus)}
.pa input[type=checkbox]{display:inline-block;width:18px;height:18px;max-width:none;margin:0;padding:0;accent-color:var(--pa-focus);cursor:pointer}

.pa-isi{padding:4px 14px 16px 66px;display:grid;gap:10px}
.pa-isi label{display:grid;gap:5px;font-size:12px;font-weight:600}
.pa-isi label.pa-cek{display:flex;align-items:center;gap:10px;font-size:13px;font-weight:500;cursor:pointer}
.pa-isi p{margin:0;font-size:12.5px;line-height:1.5}
.pa-isi hr{width:100%;border:0;border-top:1px solid var(--pa-border);margin:4px 0}
.pa-grup{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:8px}
.pa-info{display:grid;grid-template-columns:auto 1fr;gap:6px 16px;font-size:12.5px}
.pa-info dt{color:var(--pa-muted)}
.pa-info dd{margin:0;font-weight:600}
.pa-barisbtn{display:flex;flex-wrap:wrap;gap:8px}

/* Pratinjau peta */
.pa-peta{height:230px;border-radius:12px;border:1px solid var(--pa-field-border);overflow:hidden;isolation:isolate;background:var(--pa-field-bg)}
.pa-status{font-size:12px;color:var(--pa-muted)}

.pa .pa-btn{justify-self:start;padding:9px 18px;border-radius:10px;border:0;color:#fff;font-weight:600;font-size:13px;background:linear-gradient(135deg,#3b82f6,#0d52c9)}
.pa .pa-btn,.pa .pa-btn *{color:#fff}
.pa .pa-btn.pa-sekunder{background:transparent;border:1px solid var(--pa-field-border);box-shadow:none}
.pa .pa-btn.pa-sekunder,.pa .pa-btn.pa-sekunder *{color:var(--pa-text)}
.pa .pa-keluar{display:flex;align-items:center;justify-content:center;gap:8px;width:100%;margin-top:14px;padding:12px;border-radius:12px;font-weight:700;background:var(--pa-danger-bg);border:1px solid var(--pa-danger-border);box-shadow:none}
.pa .pa-keluar,.pa .pa-keluar *{color:var(--pa-danger)}
.pa .pa-keluar:hover{background:var(--pa-danger-hover);filter:none}

@media (max-width:520px){.pa-isi{padding-left:14px}.pa-row{gap:10px}.pa-grup{grid-template-columns:1fr}}
@media (prefers-reduced-motion:reduce){.pa-item,.pa-panah{transition:none}}
</style>

@once
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
@endonce

<section class="panel pa" aria-labelledby="judul-pengaturan">
    <h2 id="judul-pengaturan"><i class="bi bi-gear-fill"></i> Pengaturan Akun</h2>

    <div class="pa-list">

        {{-- Bahasa: dibaca oleh script di layouts/app.blade.php (name="bahasa") --}}
        <div class="pa-item pa-statis">
            <span class="pa-ikon"><i class="bi bi-globe2"></i></span>
            <label class="pa-teks" for="pilih-bahasa">
                <b>Bahasa</b>
                <span class="pa-sub">Mengatur bahasa aplikasi</span>
            </label>
            <select id="pilih-bahasa" name="bahasa" class="pa-field notranslate" aria-label="Pilih bahasa">
                <option value="id">Indonesia</option>
                <option value="en">English</option>
            </select>
        </div>

        {{-- Tampilan --}}
        <form method="post" action="{{ route('profil.preferensi') }}" class="pa-item pa-statis">
            @csrf
            <span class="pa-ikon"><i class="bi bi-palette2"></i></span>
            <label class="pa-teks" for="pilih-tema">
                <b>Tampilan</b>
                <span class="pa-sub">Tema terang atau gelap</span>
            </label>
            <select id="pilih-tema" name="tema" class="pa-field notranslate" onchange="this.form.submit()" aria-label="Pilih tema">
                <option value="terang" @selected($temaAktif === 'terang')>Terang</option>
                <option value="gelap" @selected($temaAktif === 'gelap')>Gelap</option>
            </select>
        </form>

        {{-- Preferensi Peta --}}
        <details class="pa-item" id="pa-det-peta" {{ $buka('basemap', 'lat', 'lng', 'zoom', 'layers') }}>
            <summary class="pa-row">
                <span class="pa-ikon"><i class="bi bi-map"></i></span>
                <span class="pa-teks">
                    <b>Preferensi Peta</b>
                    <span class="pa-sub">Peta dasar, layer, dan tampilan awal</span>
                </span>
                <i class="bi bi-chevron-right pa-panah"></i>
            </summary>
            <form method="post" action="{{ route('profil.peta') }}" id="pa-form-peta" class="pa-isi">
                @csrf
                <p class="pa-muted">Geser dan zoom peta di bawah sampai posisinya pas, lalu simpan. Halaman peta dan dashboard akan dibuka di posisi itu.</p>
                <div id="pa-peta" class="pa-peta notranslate"></div>
                <div class="pa-status notranslate" id="pa-peta-info" aria-live="polite"></div>
                <input type="hidden" name="lat" value="{{ $prefPeta['lat'] }}">
                <input type="hidden" name="lng" value="{{ $prefPeta['lng'] }}">
                <input type="hidden" name="zoom" value="{{ $prefPeta['zoom'] }}">

                <div class="pa-barisbtn">
                    <button type="button" class="pa-btn pa-sekunder" id="pa-lokasi"><i class="bi bi-crosshair"></i> Pakai lokasi saya</button>
                    <button type="button" class="pa-btn pa-sekunder" id="pa-reset"><i class="bi bi-arrow-counterclockwise"></i> Kembali ke Pekanbaru</button>
                </div>

                <label>Peta dasar
                    <select name="basemap" class="pa-field notranslate" style="width:100%">
                        <option value="osm" @selected($prefPeta['basemap'] === 'osm')>Jalan (OpenStreetMap)</option>
                        <option value="satelit" @selected($prefPeta['basemap'] === 'satelit')>Satelit</option>
                        <option value="gelap" @selected($prefPeta['basemap'] === 'gelap')>Gelap</option>
                    </select>
                </label>

                <div>
                    <b style="font-size:12px">Layer yang aktif saat peta dibuka</b>
                    <div class="pa-grup" style="margin-top:8px">
                        @foreach (['kawasan' => 'Zona risiko', 'fasilitas' => 'Fasilitas', 'kejadian' => 'Kejadian banjir', 'batas' => 'Batas desa'] as $kode => $nama)
                            <label class="pa-cek">
                                <input type="checkbox" name="layers[]" value="{{ $kode }}" @checked(in_array($kode, $prefPeta['layers'], true))> {{ $nama }}
                            </label>
                        @endforeach
                    </div>
                </div>
                <button class="pa-btn">Simpan preferensi peta</button>
            </form>
        </details>

        {{-- Notifikasi Bencana --}}
        <details class="pa-item" {{ $buka('ambang') }}>
            <summary class="pa-row">
                <span class="pa-ikon"><i class="bi bi-bell"></i></span>
                <span class="pa-teks">
                    <b>Notifikasi Bencana</b>
                    <span class="pa-sub">Pemberitahuan kejadian dan risiko banjir</span>
                </span>
                <i class="bi bi-chevron-right pa-panah"></i>
            </summary>
            <form method="post" action="{{ route('profil.notifikasi') }}" class="pa-isi">
                @csrf
                <label class="pa-cek">
                    <input type="checkbox" name="aktif" value="1" @checked($prefNotif['aktif'])> Aktifkan notifikasi kejadian banjir baru
                </label>
                <label>Beri tahu hanya jika tinggi air minimal (cm)
                    <input type="number" name="ambang" class="pa-field" min="0" max="1000" step="1" value="{{ $prefNotif['ambang'] }}" required>
                </label>
                <p class="pa-muted">Isi 0 untuk menerima semua kejadian baru. Notifikasi muncul di ikon lonceng dan diperbarui setiap menit.</p>
                <div class="pa-barisbtn">
                    <button class="pa-btn">Simpan pengaturan</button>
                    <button type="submit" class="pa-btn pa-sekunder" formaction="{{ route('profil.notifikasi.tes') }}" formnovalidate>
                        <i class="bi bi-send"></i> Kirim notifikasi uji
                    </button>
                </div>
            </form>
        </details>

        {{-- Layanan Bantuan --}}
        <a href="{{ route('profil.layanan') }}" class="pa-item pa-row">
            <span class="pa-ikon"><i class="bi bi-headset"></i></span>
            <span class="pa-teks">
                <b>Layanan Bantuan</b>
                <span class="pa-sub">Panduan penggunaan dan bantuan pengguna</span>
            </span>
            <i class="bi bi-chevron-right pa-panah"></i>
        </a>

        {{-- Keamanan --}}
        <details class="pa-item" {{ $buka('current_password', 'password') }}>
            <summary class="pa-row">
                <span class="pa-ikon"><i class="bi bi-shield-lock"></i></span>
                <span class="pa-teks">
                    <b>Keamanan Akun</b>
                    <span class="pa-sub">Ubah kata sandi</span>
                </span>
                <i class="bi bi-chevron-right pa-panah"></i>
            </summary>
            <form method="post" action="{{ route('profil.password') }}" class="pa-isi">
                @csrf @method('PUT')
                <label>Kata sandi saat ini
                    <input type="password" name="current_password" class="pa-field" autocomplete="current-password" required>
                </label>
                <label>Kata sandi baru
                    <input type="password" name="password" class="pa-field" autocomplete="new-password" required>
                </label>
                <label>Ulangi kata sandi baru
                    <input type="password" name="password_confirmation" class="pa-field" autocomplete="new-password" required>
                </label>
                <button class="pa-btn">Simpan kata sandi</button>
                <hr>
                <p class="pa-muted">Keluar dari semua perangkat lain yang masih memakai akun ini.</p>
                <button type="submit" class="pa-btn pa-sekunder" formaction="{{ route('profil.keluar-lain') }}" formnovalidate>
                    <i class="bi bi-laptop"></i> Keluar dari perangkat lain
                </button>
            </form>
        </details>

        {{-- Foto profil --}}
        <details class="pa-item" {{ $buka('foto') }}>
            <summary class="pa-row">
                <span class="pa-ikon"><i class="bi bi-image"></i></span>
                <span class="pa-teks">
                    <b>Foto Profil</b>
                    <span class="pa-sub">Mengubah foto profil, maksimal 2 MB</span>
                </span>
                <i class="bi bi-chevron-right pa-panah"></i>
            </summary>
            <form method="post" action="{{ route('profil.foto') }}" enctype="multipart/form-data" class="pa-isi">
                @csrf
                <label>Pilih gambar (JPG atau PNG)
                    <input type="file" name="foto" class="pa-field" accept="image/*" required>
                </label>
                <button class="pa-btn">Unggah foto</button>
            </form>
        </details>

        {{-- Tentang aplikasi --}}
        <details class="pa-item">
            <summary class="pa-row">
                <span class="pa-ikon"><i class="bi bi-info-circle"></i></span>
                <span class="pa-teks">
                    <b>Tentang Aplikasi</b>
                    <span class="pa-sub">Versi aplikasi dan informasi pengembang</span>
                </span>
                <i class="bi bi-chevron-right pa-panah"></i>
            </summary>
            <div class="pa-isi">
                <dl class="pa-info notranslate">
                    <dt>Aplikasi</dt><dd>SIG Banjir</dd>
                    <dt>Framework</dt><dd>Laravel {{ app()->version() }}</dd>
                    <dt>PHP</dt><dd>{{ PHP_VERSION }}</dd>
                </dl>
            </div>
        </details>
    </div>

    <form method="post" action="{{ route('logout') }}">
        @csrf
        <button class="pa-keluar"><i class="bi bi-box-arrow-right"></i> Keluar</button>
    </form>
</section>

<script>
/* Pratinjau Preferensi Peta: geser dan zoom, nilainya ikut tersimpan di form */
document.addEventListener('DOMContentLoaded', () => {
  const det = document.getElementById('pa-det-peta'), f = document.getElementById('pa-form-peta');
  if (!det || !f || typeof L === 'undefined') return;
  const el = f.elements, info = document.getElementById('pa-peta-info');
  const PEKANBARU = [0.5071, 101.4478, 12];
  let map, tiles;

  function sync() {
    const c = map.getCenter();
    el.lat.value = c.lat.toFixed(5); el.lng.value = c.lng.toFixed(5); el.zoom.value = map.getZoom();
    info.textContent = 'Posisi: ' + el.lat.value + ', ' + el.lng.value + ' (zoom ' + el.zoom.value + ')';
  }
  function init() {
    if (map) { map.invalidateSize(); return; }
    map = L.map('pa-peta', { attributionControl: false }).setView([+el.lat.value, +el.lng.value], +el.zoom.value);
L.control.attribution({ prefix: false }).addTo(map);
    tiles = window.petaTileLayer(el.basemap.value).addTo(map);
    map.on('moveend', sync); sync();
  }
  det.addEventListener('toggle', () => { if (det.open) init(); });
  if (det.open) init();

  el.basemap.addEventListener('change', () => {
    if (!map) return;
    map.removeLayer(tiles); tiles = window.petaTileLayer(el.basemap.value).addTo(map);
  });
  document.getElementById('pa-reset').addEventListener('click', () => { init(); map.setView([PEKANBARU[0], PEKANBARU[1]], PEKANBARU[2]); });
  document.getElementById('pa-lokasi').addEventListener('click', () => {
    init();
    if (!navigator.geolocation) { info.textContent = 'Browser tidak mendukung lokasi.'; return; }
    info.textContent = 'Mencari lokasi...';
    navigator.geolocation.getCurrentPosition(
      p => map.setView([p.coords.latitude, p.coords.longitude], 15),
      () => { info.textContent = 'Lokasi tidak bisa diakses. Izinkan akses lokasi di browser (perlu HTTPS atau localhost).'; }
    );
  });
});
</script>
