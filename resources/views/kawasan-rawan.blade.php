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
        str_contains($n, 'wilayah') => 'Pilih kecamatan tempat kelurahan ini berada. Kecamatan harus sudah diinput di halaman Wilayah.',
        str_contains($n, 'kategori') => 'Pilih tingkat kerawanan kelurahan. Warna kelurahan di peta mengikuti kategori ini.',
        $n === 'nama' => 'Masukkan nama kelurahan, misalnya Simpang Tiga. Nama ini juga dipakai untuk mencari batasnya.',
        default => null,
    };
    $contoh = fn (string $n) => $n === 'nama' ? 'Contoh: Simpang Tiga' : null;

    $cols = collect($fields)->reject(fn ($f, $n) => in_array($n, ['password', 'geojson']));

    // Data untuk JavaScript: kecamatan induk (nama, kota, batas) dan warna tiap kategori
    $wilayahJs = ($wilayahs ?? collect())->mapWithKeys(fn ($w) => [$w->id => [
        'kec' => $w->kecamatan,
        'kota' => $w->kota,
        'geo' => filled($w->geojson) ? json_decode($w->geojson) : null,
    ]]);
    $warnaJs = ($warnaKategori ?? collect());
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
.fw #pratinjau-kotak{display:none;margin-top:14px}
.fw #pratinjau{height:300px;border-radius:10px;overflow:hidden;isolation:isolate}

.fw .fw-tips{display:flex;gap:10px;align-items:flex-start;margin-top:18px;padding:12px 14px;border-radius:10px;background:#e6f1ff;color:#0b3d85}
.fw .fw-tips i{margin-top:2px}
.fw .tombol-simpan{display:block;width:100%;margin-top:16px;padding:12px;text-align:center;border-radius:10px;font-weight:600}
.fw .batal{display:block;width:100%;margin-top:10px;padding:11px;text-align:center;border-radius:10px;border:1px solid #d5dbee;background:#fff;color:#0b5cad;text-decoration:none;box-shadow:none}

.fw-lencana{display:inline-block;padding:2px 10px;border-radius:20px;font-size:12px;font-weight:600}
.fw-lencana.ada{background:#dcfce7;color:#15803d}
.fw-lencana.belum{background:#ffedd5;color:#ea580c}
tr.fw-sedang-ubah td{background:#eef4ff}
@media(max-width:700px){.fw .fw-dua{grid-template-columns:1fr}}
</style>

<div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(220px,1fr))">
    <div class="panel fw-stat"><span class="ik"><i class="bi bi-exclamation-triangle"></i></span><div><b>{{ $total }}</b><span>Total zona risiko (kelurahan)</span></div></div>
    <div class="panel fw-stat"><span class="ik"><i class="bi bi-map"></i></span><div><b>{{ $adaPeta }} dari {{ $total }}</b><span>Sudah punya batas di peta</span></div></div>
</div>

<form class="fw" method="post" action="{{ $edit ? route($route.'.update', $edit->id) : route($route.'.store') }}">
    @csrf
    @if ($edit) @method('PUT') @endif

    <h2>{{ $edit ? 'Ubah Zona Risiko' : 'Input Zona Risiko' }}</h2>
    <p class="fw-sub">Zona risiko dicatat per kelurahan di dalam sebuah kecamatan. Di peta, kecamatan terbagi menjadi kelurahan yang diwarnai sesuai kategori risikonya. Tanda <b style="color:#dc2626">*</b> wajib diisi.</p>

    {{-- 1. Informasi kelurahan --}}
    <div class="fw-bagian">
        <div class="fw-judul">
            <span class="fw-no">1</span>
            <div><h3>Informasi Kelurahan</h3><small>Kecamatan induk, nama kelurahan, dan tingkat kerawanan.</small></div>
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

    {{-- 2. Batas kelurahan pada peta --}}
    @foreach ($fGeo as $name => $f)
        <div class="fw-bagian">
            <div class="fw-judul">
                <span class="fw-no">2</span>
                <div><h3>Batas Kelurahan pada Peta</h3><small>Ambil otomatis dari BIG berdasarkan nama kelurahan dan kecamatan yang dipilih. Boleh dikosongkan dan dilengkapi nanti.</small></div>
            </div>

            {{-- Kecamatan dan kota diisi otomatis dari pilihan Kecamatan di atas --}}
            <input type="hidden" id="kec-induk">
            <input type="hidden" id="kota-induk">

            @include('partials.cari-batas-wilayah', ['mode' => 'kelurahan', 'desaId' => 'nama', 'kecId' => 'kec-induk', 'kotaId' => 'kota-induk', 'pakaiDetail' => true])

            <div class="fw-geo">
                <label class="fw-l" for="{{ $name }}"><i class="bi bi-braces"></i> Data GeoJSON</label>
                <textarea id="{{ $name }}" name="{{ $name }}" rows="7" placeholder="Hasil dari BIG akan terisi di sini, atau tempelkan kode GeoJSON sendiri..." @class(['tidak-valid' => $errors->has($name)])>{{ old($name, $edit?->$name) }}</textarea>
                @error($name) <div class="fw-err">{{ $message }}</div> @enderror
                <div class="fw-aksi-geo">
                    <label class="fw-file"><i class="bi bi-upload"></i> Unggah file .geojson
                        <input type="file" id="geo-file" accept=".geojson,.json,application/geo+json,application/json">
                    </label>
                    <a class="fw-geo-link" href="https://geoservices.big.go.id/rbi/rest/services/BATASWILAYAH/BATAS_DESAKEL_AR/MapServer/0/query" target="_blank" rel="noopener">Cari sendiri di BIG Service →</a>
                </div>
                <div id="geo-status" class="fw-status"></div>
                <div id="pratinjau-kotak">
                    <label class="fw-l">Pratinjau (garis abu-abu = kecamatan, area berwarna = kelurahan)</label>
                    <div id="pratinjau"></div>
                </div>
            </div>
        </div>
    @endforeach

    <div class="fw-tips">
        <i class="bi bi-lightbulb"></i>
        <span><b>Tips pengisian.</b> Isi nama kelurahan persis seperti di data BIG (tanpa kata "Kelurahan"), lalu pilih kecamatannya. Setiap kelurahan hanya perlu diinput sekali.</span>
    </div>

    <button class="tombol-simpan"><i class="bi bi-floppy"></i> {{ $edit ? 'Simpan Perubahan' : 'Simpan Zona Risiko' }}</button>
    @if ($edit)
        <a class="batal" href="{{ route($route.'.index') }}">Batal</a>
    @else
        <button type="reset" class="batal">Batal</button>
    @endif
</form>

<div class="panel" style="padding:20px">
    <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;margin-bottom:12px">
        <div>
            <b style="font-size:16px">Daftar Zona Risiko</b><br>
            <span style="color:#64708a">Seluruh kelurahan yang sudah tercatat di sistem.</span>
        </div>
        <span style="background:#e8f0ff;color:#2563eb;padding:3px 10px;border-radius:20px;font-size:12px">{{ $items->total() }} kelurahan</span>
    </div>

    <div class="scroll">
        <table>
            <tr style="font-size:12px;text-transform:uppercase;color:#64708a">
                <th>No</th>
                @foreach ($cols as $name => $f) <th>{{ $f[0] }}</th> @endforeach
                <th>Batas peta</th><th>Aksi</th>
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
                            <form method="post" action="{{ route($route.'.destroy', $item->id) }}" onsubmit="return confirm('Hapus zona risiko ini beserta data terkait?')">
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
            <span style="color:#64708a;font-size:12px">Menampilkan {{ $items->firstItem() }}-{{ $items->lastItem() }} dari {{ $items->total() }} kelurahan</span>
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
  const WIL = @json($wilayahJs);      // id kecamatan => {kec, kota, geo}
  const WARNA = @json($warnaJs);      // id kategori => warna
  const stGeo = document.getElementById('geo-status'), file = document.getElementById('geo-file');
  const kotakPrev = document.getElementById('pratinjau-kotak');
  const selWilayah = document.getElementById('wilayah_id');
  const selKategori = document.getElementById('kategori_id');
  let peta, lapKec, lapKel, timer;

  function ukuran(teks) {
    const kb = new Blob([teks]).size / 1024;
    return kb >= 1024 ? (kb / 1024).toFixed(1) + ' MB' : Math.round(kb) + ' KB';
  }
  const warnaDipilih = () => WARNA[selKategori?.value] || '#dc2626';

  // Gambar latar kecamatan (abu-abu) dan kelurahan (warna kategori). g boleh null.
  function gambar(g) {
    const kec = WIL[selWilayah?.value]?.geo;
    if (!g && !kec) { kotakPrev.style.display = 'none'; return; }
    kotakPrev.style.display = 'block';
    if (!peta) {
      peta = L.map('pratinjau', { scrollWheelZoom: false }).setView([0.5071, 101.4478], 12);
      L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '&copy; OpenStreetMap' }).addTo(peta);
    }
    lapKec?.remove(); lapKel?.remove();
    lapKec = kec ? L.geoJSON(kec, { style: { color: '#64748b', weight: 2, fillOpacity: .05, dashArray: '4' }, interactive: false }).addTo(peta) : null;
    lapKel = g ? L.geoJSON(g, { style: { color: warnaDipilih(), weight: 2, fillOpacity: .45 } }).addTo(peta) : null;
    peta.invalidateSize();
    const b = (lapKel || lapKec).getBounds();
    if (b.isValid()) peta.fitBounds(b, { padding: [20, 20] });
  }

  function cekGeo() {
    const v = ta.value.trim();
    stGeo.className = 'fw-status';
    if (!v) { stGeo.textContent = 'Belum diisi. Kelurahan tanpa batas tidak akan berwarna di peta.'; gambar(null); return; }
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
      gambar(g);
    } catch (e) {
      stGeo.classList.add('salah');
      stGeo.textContent = '✗ Format GeoJSON belum valid. Periksa kembali kode yang ditempel.';
      gambar(null);
    }
  }

  // Kecamatan dan kota untuk pencarian batas diambil dari pilihan Kecamatan
  function sinkronWilayah() {
    const w = WIL[selWilayah?.value];
    document.getElementById('kec-induk').value = w?.kec || '';
    document.getElementById('kota-induk').value = w?.kota || '';
    cekGeo();
  }

  ta.addEventListener('input', () => { clearTimeout(timer); timer = setTimeout(cekGeo, 400); });
  file.addEventListener('change', () => {
    const f = file.files[0]; if (!f) return;
    const r = new FileReader();
    r.onload = () => { ta.value = r.result; cekGeo(); };
    r.readAsText(f); file.value = '';
  });
  ta.form.addEventListener('reset', () => setTimeout(sinkronWilayah));
  selWilayah?.addEventListener('change', sinkronWilayah);
  selKategori?.addEventListener('change', cekGeo);

  sinkronWilayah();
})();
</script>
@endpush