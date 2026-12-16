@extends('layouts.app')
@section('content')
@php
    use Illuminate\Support\Str;

    $total = $model::count();
    $adaPeta = $model::whereNotNull('geojson')->where('geojson', '!=', '')->count();

    $f1 = collect($fields)->except(['geojson', 'password']);
    $fGeo = collect($fields)->only(['geojson']);

    // Petunjuk per kolom (dicocokkan dari nama kolom)
    $petunjuk = fn (string $n) => match (true) {
        str_contains($n, 'wilayah') => 'Pilih wilayah administrasi tempat kawasan rawan banjir berada.',
        str_contains($n, 'kategori') => 'Pilih tingkat kerawanan berdasarkan hasil identifikasi atau data analisis yang ada.',
        $n === 'nama' => 'Masukkan nama kawasan yang berpotensi terdampak banjir. Gunakan nama jalan, lingkungan, permukiman, atau lokasi yang dikenal.',
        default => null,
    };
    $contoh = fn (string $n) => $n === 'nama' ? 'Contoh: Kawasan Permukiman Jalan Sudirman' : null;

    $cols = collect($fields)->reject(fn ($f, $n) => in_array($n, ['password', 'geojson']));
@endphp
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<style>
/* Halaman Zona risiko */
.fw-stat{display:flex;align-items:center;gap:12px}
.fw-stat .ik{width:44px;height:44px;flex:none;display:grid;place-items:center;border-radius:12px;font-size:20px;color:#fff;background:linear-gradient(135deg,#3b82f6,#0d52c9)}
.fw-stat b{display:block;font-size:22px;line-height:1.2;color:#0b1f4d}
.fw-stat span{font-size:12px;color:#64708a}

main>form.fw{padding:24px}
.fw h2{margin:0;color:#0b2a66}
.fw .fw-sub{margin:2px 0 0;color:#4a5a80}
.fw .fw-bagian{border-top:1px solid #e6eaf6;margin-top:20px;padding-top:18px}
.fw .fw-judul{display:flex;align-items:center;gap:12px;margin-bottom:14px}
.fw .fw-no{width:34px;height:34px;flex:none;display:grid;place-items:center;border-radius:10px;font-weight:700;color:#fff;background:linear-gradient(135deg,#3b82f6,#0d52c9)}
.fw .fw-judul h3{margin:0;font-size:16px;color:#0b2a66}
.fw .fw-judul small{display:block;color:#64708a}
.fw .fw-dua{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.fw .fw-tiga{display:grid;grid-template-columns:1.4fr 1fr 1fr;gap:10px}
.fw label.fw-l{display:block;margin-bottom:5px;font-weight:600;color:#0b2a66}
.fw label.fw-l b{color:#dc2626}
.fw input,.fw select,.fw textarea{max-width:none;margin-bottom:4px;background:#fff}
.fw input:focus,.fw select:focus,.fw textarea:focus{outline:2px solid #2563eb55;border-color:#2563eb}
.fw .fw-bantu{display:block;margin-bottom:12px;font-size:12px;color:#64708a}
.fw .fw-err{margin-bottom:10px;font-size:12px;color:#b91c1c}
.fw .tidak-valid{border-color:#dc2626}
.fw .fw-geo{border:1px dashed #b9cdf2;border-radius:12px;padding:16px;background:#f6f9ff}
.fw .fw-geo textarea{font-family:ui-monospace,Consolas,monospace;font-size:12px}
.fw .fw-aksi-geo{display:flex;flex-wrap:wrap;align-items:center;gap:10px;margin-top:6px}
.fw .fw-file{display:inline-flex;align-items:center;gap:6px;padding:7px 14px;border-radius:8px;cursor:pointer;color:#0b5cad;background:#e3effc;font-weight:600}
.fw input[type=file]{display:none}
.fw .fw-geo-link{color:#2563eb;text-decoration:none;font-size:13px}
.fw .fw-status{margin-top:8px;font-size:13px;color:#64708a}
.fw .fw-status.ok{color:#15803d}
.fw .fw-status.salah{color:#b91c1c}
.fw .fw-status.peringatan{color:#b45309}

/* Pencarian data BIG */
.fw .fw-big{margin-bottom:16px;padding:16px;border-radius:12px;background:#fff;border:1px solid #d5e2fb}
.fw .fw-big h4{margin:0 0 4px;color:#0b2a66}
.fw .fw-big .sumber{font-size:12px;color:#64708a;margin-bottom:12px}
.fw .fw-big .cari-big{display:flex;align-items:center;justify-content:center;gap:8px;width:100%;margin-top:8px;padding:10px;border-radius:10px;font-weight:600}
.fw .fw-hasil{list-style:none;margin:12px 0 0;padding:0}
.fw .fw-hasil li{display:flex;align-items:center;justify-content:space-between;gap:10px;padding:10px 12px;border:1px solid #e6eaf6;border-radius:10px;margin-bottom:8px;background:#f9fbff}
.fw .fw-hasil li b{display:block;color:#0b1f4d}
.fw .fw-hasil li small{color:#64708a}
.fw .fw-hasil li button{flex:none;padding:6px 12px;font-size:13px;white-space:nowrap}
.fw #pratinjau-kotak{display:none;margin-top:14px}
.fw #pratinjau{height:260px;border-radius:10px;overflow:hidden;isolation:isolate}

.fw .fw-tips{display:flex;gap:10px;align-items:flex-start;margin-top:18px;padding:12px 14px;border-radius:10px;background:#e6f1ff;color:#0b3d85}
.fw .fw-tips i{margin-top:2px}
.fw .tombol-simpan{display:block;width:100%;margin-top:16px;padding:12px;text-align:center;border-radius:10px;font-weight:600}
.fw .batal{display:block;width:100%;margin-top:10px;padding:11px;text-align:center;border-radius:10px;border:1px solid #d5dbee;background:#fff;color:#0b5cad;text-decoration:none;box-shadow:none}

.fw-lencana{display:inline-block;padding:2px 10px;border-radius:20px;font-size:12px;font-weight:600}
.fw-lencana.ada{background:#dcfce7;color:#15803d}
.fw-lencana.belum{background:#ffedd5;color:#ea580c}
tr.fw-sedang-ubah td{background:#eef4ff}
@media(max-width:700px){.fw .fw-dua,.fw .fw-tiga{grid-template-columns:1fr}}
</style>

<div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(220px,1fr))">
    <div class="panel fw-stat"><span class="ik"><i class="bi bi-exclamation-triangle"></i></span><div><b>{{ $total }}</b><span>Total kawasan rawan banjir</span></div></div>
    <div class="panel fw-stat"><span class="ik"><i class="bi bi-map"></i></span><div><b>{{ $adaPeta }} dari {{ $total }}</b><span>Sudah punya area di peta</span></div></div>
</div>

<form class="fw" method="post" action="{{ $edit ? route($route.'.update', $edit->id) : route($route.'.store') }}">
    @csrf
    @if ($edit) @method('PUT') @endif

    <h2>{{ $edit ? 'Ubah Data Kawasan Rawan Banjir' : 'Input Data Kawasan Rawan Banjir' }}</h2>
    <p class="fw-sub">Daftarkan lokasi yang memiliki potensi terdampak banjir untuk ditampilkan pada peta SIG Banjir. Tanda <b style="color:#dc2626">*</b> wajib diisi.</p>

    {{-- 1. Informasi kawasan --}}
    <div class="fw-bagian">
        <div class="fw-judul">
            <span class="fw-no">1</span>
            <div><h3>Informasi Kawasan</h3><small>Identitas dan tingkat kerawanan kawasan.</small></div>
        </div>
        <div class="fw-dua">
            @foreach ($f1 as $name => $f)
                @php
                    $val = old($name, $edit?->$name);
                    $wajib = str_contains($f[2], 'required');
                    $hint = $petunjuk($name);
                @endphp
                <div>
                    <label class="fw-l" for="{{ $name }}">{{ $f[0] }} @if ($wajib) <b>*</b> @endif</label>
                    @if ($f[1] === 'select')
                        <select id="{{ $name }}" name="{{ $name }}" @class(['tidak-valid' => $errors->has($name)]) @required($wajib)>
                            <option value="">Pilih {{ strtolower($f[0]) }}...</option>
                            @foreach ($f[3] as $id => $text) <option value="{{ $id }}" @selected($val == $id)>{{ $text }}</option> @endforeach
                        </select>
                    @elseif ($f[1] === 'textarea')
                        <textarea id="{{ $name }}" name="{{ $name }}" rows="3" @class(['tidak-valid' => $errors->has($name)])>{{ $val }}</textarea>
                    @else
                        <input id="{{ $name }}" name="{{ $name }}" type="{{ $f[1] }}" value="{{ $val }}" placeholder="{{ $contoh($name) ?? 'Masukkan '.strtolower($f[0]) }}" @class(['tidak-valid' => $errors->has($name)]) @required($wajib)>
                    @endif
                    @if ($hint) <span class="fw-bantu">{{ $hint }}</span> @endif
                    @error($name) <div class="fw-err">{{ $message }}</div> @enderror
                </div>
            @endforeach
        </div>
    </div>

    {{-- 2. Area kawasan pada peta --}}
    @foreach ($fGeo as $name => $f)
        <div class="fw-bagian">
            <div class="fw-judul">
                <span class="fw-no">2</span>
                <div><h3>Area Kawasan pada Peta</h3><small>Tentukan batas kawasan agar dapat ditampilkan sebagai area di peta. Boleh dikosongkan dan dilengkapi nanti.</small></div>
            </div>

            <div class="fw-big">
                <h4><i class="bi bi-cloud-download"></i> Ambil batas dari data BIG</h4>
                <div class="sumber">Sumber: Badan Informasi Geospasial (BIG), Batas Wilayah Administrasi Desa/Kelurahan.</div>
                <div class="fw-tiga">
                    <div><label class="fw-l" for="big-nama">Desa/Kelurahan</label><input id="big-nama" placeholder="Contoh: Simpang Tiga" autocomplete="off"></div>
                    <div><label class="fw-l" for="big-kec">Kecamatan</label><input id="big-kec" placeholder="Opsional" autocomplete="off"></div>
                    <div><label class="fw-l" for="big-kota">Kota/Kabupaten</label><input id="big-kota" placeholder="Contoh: Pekanbaru" autocomplete="off"></div>
                </div>
                <div style="max-width:260px;margin-top:6px">
                    <label class="fw-l" for="big-detail">Tingkat detail batas</label>
                    <select id="big-detail">
                        <option value="ringkas">Ringkas (file kecil)</option>
                        <option value="sedang" selected>Sedang (disarankan)</option>
                        <option value="detail">Detail (file besar)</option>
                    </select>
                </div>
                <button type="button" class="cari-big" id="big-cari"><i class="bi bi-search"></i> Cari di data BIG</button>
                <div id="big-status" class="fw-status"></div>
                <ul id="big-hasil" class="fw-hasil"></ul>
            </div>

            <div class="fw-geo">
                <label class="fw-l" for="{{ $name }}"><i class="bi bi-braces"></i> Data GeoJSON</label>
                <textarea id="{{ $name }}" name="{{ $name }}" rows="7" placeholder="Hasil dari BIG akan terisi di sini, atau tempelkan kode GeoJSON sendiri..." @class(['tidak-valid' => $errors->has($name)])>{{ old($name, $edit?->$name) }}</textarea>
                @error($name) <div class="fw-err">{{ $message }}</div> @enderror
                <div class="fw-aksi-geo">
                    <label class="fw-file"><i class="bi bi-upload"></i> Unggah file .geojson
                        <input type="file" id="geo-file" accept=".geojson,.json,application/geo+json,application/json">
                    </label>
                    <a class="fw-geo-link" href="https://geojson.io" target="_blank" rel="noopener">Gambar sendiri di geojson.io →</a>
                </div>
                <div id="geo-status" class="fw-status"></div>
                <div id="pratinjau-kotak">
                    <label class="fw-l">Pratinjau area</label>
                    <div id="pratinjau"></div>
                </div>
            </div>
        </div>
    @endforeach

    <div class="fw-tips">
        <i class="bi bi-lightbulb"></i>
        <span><b>Tips pengisian.</b> Pastikan data yang dimasukkan sesuai dengan kondisi sebenarnya, karena akan dipakai untuk analisis dan ditampilkan di peta. Batas desa/kelurahan dari BIG adalah batas administrasi, sehingga kawasan rawan yang lebih sempit sebaiknya digambar sendiri.</span>
    </div>

    <button class="tombol-simpan"><i class="bi bi-floppy"></i> {{ $edit ? 'Simpan Perubahan' : 'Simpan Data Kawasan Rawan' }}</button>
    @if ($edit)
        <a class="batal" href="{{ route($route.'.index') }}">Batal</a>
    @else
        <button type="reset" class="batal">Batal</button>
    @endif
</form>

<div class="panel" style="padding:20px">
    <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;margin-bottom:12px">
        <div>
            <b style="font-size:16px">Daftar Kawasan Rawan Banjir</b><br>
            <span style="color:#64708a">Seluruh kawasan yang sudah tercatat di sistem.</span>
        </div>
        <span style="background:#e8f0ff;color:#2563eb;padding:3px 10px;border-radius:20px;font-size:12px">{{ $items->total() }} kawasan</span>
    </div>

    <div class="scroll">
        <table>
            <tr style="font-size:12px;text-transform:uppercase;color:#64708a">
                <th>No</th>
                @foreach ($cols as $name => $f) <th>{{ $f[0] }}</th> @endforeach
                <th>Area peta</th><th>Aksi</th>
            </tr>
            @forelse ($items as $item)
                @php $punyaPeta = filled($item->geojson); @endphp
                <tr @class(['fw-sedang-ubah' => $edit && $edit->id === $item->id])>
                    <td>{{ $items->firstItem() + $loop->index }}</td>
                    @foreach ($cols as $name => $f)
                        <td>
                            @if ($f[1] === 'select') {{ $f[3][$item->$name] ?? '-' }}
                            @else {{ Str::limit((string) $item->$name, 50) }}
                            @endif
                        </td>
                    @endforeach
                    <td><span class="fw-lencana {{ $punyaPeta ? 'ada' : 'belum' }}">{{ $punyaPeta ? 'Tersedia' : 'Belum ada' }}</span></td>
                    <td>
                        <div style="display:flex;gap:8px">
                            <a href="{{ route($route.'.index', ['edit' => $item->id]) }}" style="padding:7px 14px;border-radius:8px;background:#f59e0b;color:#fff;text-decoration:none;white-space:nowrap"><i class="bi bi-pencil-square"></i> Ubah</a>
                            <form method="post" action="{{ route($route.'.destroy', $item->id) }}" onsubmit="return confirm('Hapus kawasan ini beserta data terkait?')">
                                @csrf @method('DELETE')
                                <button style="background:#dc2626;box-shadow:none;white-space:nowrap"><i class="bi bi-trash"></i> Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="{{ $cols->count() + 3 }}">Belum ada data. Isi formulir di atas.</td></tr>
            @endforelse
        </table>
    </div>

    @if ($items->hasPages())
        <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;margin-top:14px">
            <span style="color:#64708a;font-size:12px">Menampilkan {{ $items->firstItem() }}-{{ $items->lastItem() }} dari {{ $items->total() }} kawasan</span>
            <div style="display:flex;gap:12px;align-items:center">
                @if (! $items->onFirstPage()) <a href="{{ $items->previousPageUrl() }}" style="color:#2563eb;text-decoration:none">« Sebelumnya</a> @endif
                <span>Halaman {{ $items->currentPage() }} dari {{ $items->lastPage() }}</span>
                @if ($items->hasMorePages()) <a href="{{ $items->nextPageUrl() }}" style="color:#2563eb;text-decoration:none">Berikutnya »</a> @endif
            </div>
        </div>
    @endif
</div>
@endsection
@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
(() => {
  const ta = document.getElementById('geojson');
  if (!ta) return;
  const stGeo = document.getElementById('geo-status'), file = document.getElementById('geo-file');
  const kotakPrev = document.getElementById('pratinjau-kotak');
  const URL_CARI = @json(route('kawasan-rawan.batas-desa'));
  const URL_DETAIL = @json(url('kawasan-rawan/batas-desa'));
  let peta, lapisan, timer;

  /* ---------- Cek format + pratinjau ---------- */
  function ukuran(teks) {
    const kb = new Blob([teks]).size / 1024;
    return kb >= 1024 ? (kb / 1024).toFixed(1) + ' MB' : Math.round(kb) + ' KB';
  }
  function cekGeo() {
    const v = ta.value.trim();
    stGeo.className = 'fw-status';
    if (!v) { stGeo.textContent = 'Belum diisi. Kawasan tanpa area tidak akan tampil di peta.'; kotakPrev.style.display = 'none'; return; }
    try {
      const g = JSON.parse(v);
      const tipe = g?.type === 'FeatureCollection'
        ? [...new Set(g.features.map(f => f.geometry?.type).filter(Boolean))].join(', ')
        : g?.type === 'Feature' ? g.geometry?.type : g?.type;
      if (!tipe) throw new Error('bukan GeoJSON');
      const besar = new Blob([v]).size > 60 * 1024;
      stGeo.classList.add(besar ? 'peringatan' : 'ok');
      stGeo.textContent = '✓ Format GeoJSON valid (' + tipe + '), ukuran ' + ukuran(v) + '.'
        + (besar ? ' Ukuran cukup besar. Jika gagal disimpan, pilih tingkat detail yang lebih ringkas.' : '');
      tampilPratinjau(g);
    } catch (e) {
      stGeo.classList.add('salah');
      stGeo.textContent = '✗ Format GeoJSON belum valid. Periksa kembali kode yang ditempel.';
      kotakPrev.style.display = 'none';
    }
  }
  function tampilPratinjau(g) {
    kotakPrev.style.display = 'block';
    if (!peta) {
      peta = L.map('pratinjau', { scrollWheelZoom: false }).setView([0.5071, 101.4478], 12);
      L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '&copy; OpenStreetMap' }).addTo(peta);
    }
    lapisan?.remove();
    lapisan = L.geoJSON(g, { style: { color: '#dc2626', weight: 2, fillOpacity: .2 } }).addTo(peta);
    peta.invalidateSize();
    const b = lapisan.getBounds();
    if (b.isValid()) peta.fitBounds(b, { padding: [20, 20] });
  }
  ta.addEventListener('input', () => { clearTimeout(timer); timer = setTimeout(cekGeo, 400); });
  file.addEventListener('change', () => {
    const f = file.files[0]; if (!f) return;
    const r = new FileReader();
    r.onload = () => { ta.value = r.result; cekGeo(); };
    r.readAsText(f); file.value = '';
  });
  ta.form.addEventListener('reset', () => setTimeout(cekGeo));

  /* ---------- Pencarian data BIG ---------- */
  const nama = document.getElementById('big-nama'), kec = document.getElementById('big-kec'), kota = document.getElementById('big-kota');
  const detail = document.getElementById('big-detail'), tombol = document.getElementById('big-cari');
  const stBig = document.getElementById('big-status'), daftar = document.getElementById('big-hasil');

  function status(teks, kelas = '') { stBig.className = 'fw-status ' + kelas; stBig.textContent = teks; }

  async function cariBig() {
    const q = nama.value.trim();
    daftar.replaceChildren();
    if (q.length < 3) { status('Ketik minimal 3 huruf nama desa/kelurahan.', 'salah'); return; }
    status('Mencari di data BIG...');
    tombol.disabled = true;
    try {
      const p = new URLSearchParams({ q, kecamatan: kec.value.trim(), kota: kota.value.trim() });
      const res = await fetch(URL_CARI + '?' + p, { headers: { Accept: 'application/json' } });
      const data = await res.json();
      if (!res.ok) throw new Error(data.pesan || 'Gagal mencari.');
      if (!data.length) { status('Tidak ada hasil. Coba ejaan lain atau kosongkan filter kecamatan/kota.', 'peringatan'); return; }
      status(data.length + ' hasil ditemukan. Pilih yang sesuai.', 'ok');
      data.forEach(d => {
        const li = document.createElement('li');
        const info = document.createElement('div');
        const b = document.createElement('b'); b.textContent = d.desa;
        const s = document.createElement('small'); s.textContent = 'Kec. ' + d.kecamatan + ' · ' + d.kota + ' · ' + d.provinsi;
        info.append(b, s);
        const btn = document.createElement('button'); btn.type = 'button'; btn.textContent = 'Pakai batas ini';
        btn.onclick = () => ambilBatas(d, btn);
        li.append(info, btn);
        daftar.append(li);
      });
    } catch (e) {
      status(e.message, 'salah');
    } finally { tombol.disabled = false; }
  }

  async function ambilBatas(d, btn) {
    const awal = btn.textContent;
    btn.disabled = true; btn.textContent = 'Mengambil...';
    status('Mengambil batas ' + d.desa + '...');
    try {
      const res = await fetch(URL_DETAIL + '/' + d.id + '?detail=' + detail.value, { headers: { Accept: 'application/json' } });
      const geo = await res.json();
      if (!res.ok) throw new Error(geo.pesan || 'Gagal mengambil batas.');
      ta.value = JSON.stringify(geo);
      cekGeo();
      status('✓ Batas ' + d.desa + ' berhasil dimasukkan ke kolom GeoJSON.', 'ok');
    } catch (e) {
      status(e.message, 'salah');
    } finally { btn.disabled = false; btn.textContent = awal; }
  }

  tombol.addEventListener('click', cariBig);
  [nama, kec, kota].forEach(el => el.addEventListener('keydown', e => { if (e.key === 'Enter') { e.preventDefault(); cariBig(); } }));

  // Isi otomatis nama pencarian dari pilihan wilayah
  const pilihWilayah = document.querySelector('select[name*="wilayah"]');
  function isiDariWilayah() {
    if (!pilihWilayah || !pilihWilayah.value) return;
    const teks = pilihWilayah.options[pilihWilayah.selectedIndex].text;
    nama.value = teks.replace(/^(kelurahan|kel\.?|desa)\s+/i, '').trim();
  }
  pilihWilayah?.addEventListener('change', isiDariWilayah);
  if (!ta.value.trim()) isiDariWilayah();

  cekGeo();
})();
</script>
@endpush