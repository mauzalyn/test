@extends('layouts.app')
@section('content')
@php
    $total = \App\Models\Wilayah::count();
    $adaPeta = \App\Models\Wilayah::whereNotNull('geojson')->where('geojson', '!=', '')->count();
@endphp
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<style>
/* Halaman Wilayah */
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
.fw .fw-tiga{display:grid;grid-template-columns:1fr 1fr 1fr;gap:14px}
.fw label.fw-l{display:block;margin-bottom:5px;font-weight:600;color:#0b2a66}
.fw label.fw-l b{color:#dc2626}
.fw input,.fw select,.fw textarea{max-width:none;margin-bottom:4px;background:#fff}
.fw input:focus,.fw select:focus,.fw textarea:focus{outline:2px solid #2563eb55;border-color:#2563eb}
.fw .fw-err{margin-bottom:10px;font-size:12px;color:#b91c1c}
.fw .tidak-valid{border-color:#dc2626}
.fw .fw-geo{border:1px dashed #b9cdf2;border-radius:12px;padding:16px;background:#f6f9ff}
.fw .fw-geo textarea{font-family:ui-monospace,Consolas,monospace;font-size:12px}
.fw .fw-aksi-geo{display:flex;flex-wrap:wrap;align-items:center;gap:10px;margin-top:6px}
.fw .fw-file{display:inline-flex;align-items:center;gap:6px;padding:7px 14px;border-radius:8px;cursor:pointer;color:#0b5cad;background:#e3effc;font-weight:600}
.fw input[type=file]{display:none}
.fw .fw-geo-link{color:#2563eb;text-decoration:none;font-size:13px}
.fw .fw-status{margin-top:10px;font-size:13px;color:#64708a}
.fw .fw-status.ok{color:#15803d}
.fw .fw-status.salah{color:#b91c1c}
.fw .fw-status.peringatan{color:#b45309}
.fw #pratinjau-kotak{display:none;margin-top:14px}
.fw #pratinjau{height:300px;border-radius:10px;overflow:hidden;isolation:isolate}

.fw .fw-info{display:flex;gap:10px;align-items:flex-start;margin-top:18px;padding:12px 14px;border-radius:10px;background:#e6f1ff;color:#0b3d85}
.fw .fw-info i{margin-top:2px}
.fw .tombol-simpan{display:block;width:100%;margin-top:16px;padding:12px;text-align:center;border-radius:10px;font-weight:600}
.fw .batal{display:block;width:100%;margin-top:10px;padding:11px;text-align:center;border-radius:10px;border:1px solid #d5dbee;background:#fff;color:#0b5cad;text-decoration:none;box-shadow:none}

.fw-cari-info{display:flex;justify-content:space-between;align-items:center;gap:10px;margin-bottom:12px;padding:10px 14px;border-radius:10px;background:#e6f1ff;color:#0b3d85}
.fw-lencana{display:inline-block;padding:2px 10px;border-radius:20px;font-size:12px;font-weight:600}
.fw-lencana.ada{background:#dcfce7;color:#15803d}
.fw-lencana.belum{background:#ffedd5;color:#ea580c}
tr.fw-sedang-ubah td{background:#eef4ff}
@media(max-width:700px){.fw .fw-tiga{grid-template-columns:1fr}}
</style>

<div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(220px,1fr))">
    <div class="panel fw-stat"><span class="ik"><i class="bi bi-geo-alt"></i></span><div><b>{{ $total }}</b><span>Total kecamatan</span></div></div>
    <div class="panel fw-stat"><span class="ik"><i class="bi bi-map"></i></span><div><b>{{ $adaPeta }} dari {{ $total }}</b><span>Sudah punya batas di peta</span></div></div>
</div>

<form class="fw" method="post" action="{{ $edit ? route('wilayah.update', $edit->id) : route('wilayah.store') }}">
    @csrf
    @if ($edit) @method('PUT') @endif

    <h2>{{ $edit ? 'Ubah Data Wilayah' : 'Input Data Wilayah' }}</h2>
    <p class="fw-sub">Wilayah dicatat per kecamatan. Kelurahan di dalamnya diinput lewat halaman Zona risiko. Tanda <b style="color:#dc2626">*</b> wajib diisi.</p>

    <div class="fw-bagian">
        <div class="fw-judul">
            <span class="fw-no">1</span>
            <div><h3>Identitas Wilayah</h3><small>Kecamatan, kota/kabupaten, dan provinsi.</small></div>
        </div>
        <div class="fw-tiga">
            <div>
                <label class="fw-l" for="kecamatan">Kecamatan <b>*</b></label>
                <input id="kecamatan" name="kecamatan" value="{{ old('kecamatan', $edit?->kecamatan) }}" placeholder="Contoh: Bukit Raya" @class(['tidak-valid' => $errors->has('kecamatan')]) required>
                @error('kecamatan') <div class="fw-err">{{ $message }}</div> @enderror
            </div>
            <div>
                <label class="fw-l" for="kota">Kota/Kabupaten <b>*</b></label>
                <input id="kota" name="kota" value="{{ old('kota', $edit?->kota ?? 'Pekanbaru') }}" placeholder="Contoh: Pekanbaru" @class(['tidak-valid' => $errors->has('kota')]) required>
                @error('kota') <div class="fw-err">{{ $message }}</div> @enderror
            </div>
            <div>
                <label class="fw-l" for="provinsi">Provinsi <b>*</b></label>
                <input id="provinsi" name="provinsi" value="{{ old('provinsi', $edit?->provinsi ?? 'Riau') }}" placeholder="Contoh: Riau" @class(['tidak-valid' => $errors->has('provinsi')]) required>
                @error('provinsi') <div class="fw-err">{{ $message }}</div> @enderror
            </div>
        </div>
    </div>

    <div class="fw-bagian">
        <div class="fw-judul">
            <span class="fw-no">2</span>
            <div><h3>Batas Kecamatan pada Peta</h3><small>Ambil otomatis dari data BIG, unggah file, atau tempel GeoJSON sendiri. Boleh dikosongkan dan dilengkapi nanti.</small></div>
        </div>

        {{-- Pencarian batas kecamatan: BIG -> BIG cadangan -> OpenStreetMap --}}
        @include('partials.cari-batas-wilayah', ['mode' => 'kecamatan', 'kecId' => 'kecamatan', 'kotaId' => 'kota', 'pakaiDetail' => true])

        <div class="fw-geo">
            <label class="fw-l" for="geojson"><i class="bi bi-braces"></i> Data GeoJSON</label>
            <textarea id="geojson" name="geojson" rows="7" placeholder="Hasil dari BIG akan terisi di sini, atau tempelkan kode GeoJSON sendiri..." @class(['tidak-valid' => $errors->has('geojson')])>{{ old('geojson', $edit?->geojson) }}</textarea>
            @error('geojson') <div class="fw-err">{{ $message }}</div> @enderror
            <div class="fw-aksi-geo">
                <label class="fw-file"><i class="bi bi-upload"></i> Unggah file .geojson
                    <input type="file" id="geo-file" accept=".geojson,.json,application/geo+json,application/json">
                </label>
                <a class="fw-geo-link" href="https://geoservices.big.go.id/rbi/rest/services/BATASWILAYAH/BATAS_DESAKEL_AR/MapServer/0/query" target="_blank" rel="noopener">Cari sendiri di BIG Service →</a>
            </div>
            <div id="geo-status" class="fw-status"></div>
            <div id="pratinjau-kotak">
                <label class="fw-l">Pratinjau kecamatan</label>
                <div id="pratinjau"></div>
            </div>
        </div>
    </div>

    <div class="fw-info">
        <i class="bi bi-info-circle"></i>
        <span>Satu kecamatan akan tampil utuh di peta. Warna per kelurahan baru muncul setelah zona risiko kelurahan diinput.</span>
    </div>

    <button class="tombol-simpan"><i class="bi bi-floppy"></i> {{ $edit ? 'Simpan Perubahan' : 'Simpan Data Wilayah' }}</button>
    @if ($edit)
        <a class="batal" href="{{ route('wilayah.index') }}">Batal</a>
    @else
        <button type="reset" class="batal">Batal</button>
    @endif
</form>

<div class="panel" style="padding:20px">
    <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;margin-bottom:12px">
        <div>
            <b style="font-size:16px">Daftar Wilayah</b><br>
            <span style="color:#64708a">Seluruh kecamatan yang sudah tercatat di sistem.</span>
        </div>
        <span style="background:#e8f0ff;color:#2563eb;padding:3px 10px;border-radius:20px;font-size:12px">{{ $items->total() }} kecamatan</span>
    </div>

    @if (request()->filled('q'))
        <div class="fw-cari-info">
            <span><i class="bi bi-search"></i> Hasil pencarian untuk <b>"{{ request('q') }}"</b></span>
            <a href="{{ route('wilayah.index') }}" style="color:#2563eb;text-decoration:none">Hapus pencarian ✕</a>
        </div>
    @endif

    <div class="scroll">
        <table>
            <tr style="font-size:12px;text-transform:uppercase;color:#64708a">
                <th>No</th><th>Kecamatan</th><th>Kota/Kabupaten</th><th>Provinsi</th><th>Batas peta</th><th>Aksi</th>
            </tr>
            @forelse ($items as $item)
                @php $punyaPeta = filled($item->geojson); @endphp
                <tr @class(['fw-sedang-ubah' => $edit && $edit->id === $item->id])>
                    <td>{{ $items->firstItem() + $loop->index }}</td>
                    <td><b>{{ $item->kecamatan }}</b></td>
                    <td>{{ $item->kota }}</td>
                    <td>{{ $item->provinsi }}</td>
                    <td><span class="fw-lencana {{ $punyaPeta ? 'ada' : 'belum' }}">{{ $punyaPeta ? 'Tersedia' : 'Belum ada' }}</span></td>
                    <td>
                        <div style="display:flex;gap:8px">
                            <a href="{{ route('wilayah.index', ['edit' => $item->id]) }}" style="padding:7px 14px;border-radius:8px;background:#f59e0b;color:#fff;text-decoration:none;white-space:nowrap"><i class="bi bi-pencil-square"></i> Ubah</a>
                            <form method="post" action="{{ route('wilayah.destroy', $item->id) }}" data-pesan="Hapus kecamatan {{ $item->kecamatan }} beserta zona risiko di dalamnya?" onsubmit="return confirm(this.dataset.pesan)">
                                @csrf @method('DELETE')
                                <button style="background:#dc2626;box-shadow:none;white-space:nowrap"><i class="bi bi-trash"></i> Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6">{{ request()->filled('q') ? 'Kecamatan tidak ditemukan.' : 'Belum ada data. Isi formulir di atas.' }}</td></tr>
            @endforelse
        </table>
    </div>

    @if ($items->hasPages())
        <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;margin-top:14px">
            <span style="color:#64708a;font-size:12px">Menampilkan {{ $items->firstItem() }}-{{ $items->lastItem() }} dari {{ $items->total() }} kecamatan</span>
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
  const ta = document.getElementById('geojson'), st = document.getElementById('geo-status'), file = document.getElementById('geo-file');
  const kotakPrev = document.getElementById('pratinjau-kotak');
  let peta, lapisan, timer;

  function ukuran(teks) {
    const kb = new Blob([teks]).size / 1024;
    return kb >= 1024 ? (kb / 1024).toFixed(1) + ' MB' : Math.round(kb) + ' KB';
  }
  function tampilPratinjau(g) {
    kotakPrev.style.display = 'block';
    if (!peta) {
      peta = L.map('pratinjau', { scrollWheelZoom: false }).setView([0.5071, 101.4478], 12);
      L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '&copy; OpenStreetMap' }).addTo(peta);
    }
    lapisan?.remove();
    lapisan = L.geoJSON(g, { style: { color: '#2563eb', weight: 2, fillOpacity: .15 } }).addTo(peta);
    peta.invalidateSize();
    const b = lapisan.getBounds();
    if (b.isValid()) peta.fitBounds(b, { padding: [20, 20] });
  }
  function cekGeo() {
    const v = ta.value.trim();
    st.className = 'fw-status';
    if (!v) { st.textContent = 'Belum diisi. Kecamatan tanpa batas tidak akan tampil di peta.'; kotakPrev.style.display = 'none'; return; }
    try {
      const g = JSON.parse(v);
      const tipe = g?.type === 'FeatureCollection'
        ? [...new Set(g.features.map(f => f.geometry?.type).filter(Boolean))].join(', ')
        : g?.type === 'Feature' ? g.geometry?.type : g?.type;
      if (!tipe) throw new Error('bukan GeoJSON');
      const besar = new Blob([v]).size > 60 * 1024;
      st.classList.add(besar ? 'peringatan' : 'ok');
      st.textContent = '✓ Format GeoJSON valid (' + tipe + '), ukuran ' + ukuran(v) + '.'
        + (besar ? ' Ukuran cukup besar. Jika gagal disimpan, pilih tingkat detail "Kasar" lalu cari lagi.' : '');
      tampilPratinjau(g);
    } catch (e) {
      st.classList.add('salah');
      st.textContent = '✗ Format GeoJSON belum valid. Periksa kembali kode yang ditempel.';
      kotakPrev.style.display = 'none';
    }
  }

  ta.addEventListener('input', () => { clearTimeout(timer); timer = setTimeout(cekGeo, 400); }); // juga terpicu saat hasil pencarian ditulis ke kolom ini
  file.addEventListener('change', () => {
    const f = file.files[0];
    if (!f) return;
    const r = new FileReader();
    r.onload = () => { ta.value = r.result; cekGeo(); };
    r.readAsText(f);
    file.value = '';
  });
  ta.form.addEventListener('reset', () => setTimeout(cekGeo));

  cekGeo();
})();
</script>
@endpush