@extends('layouts.app')
@section('content')
@php
    $total = \App\Models\Wilayah::count();
    $totalLuas = (float) \App\Models\Wilayah::sum('luas');
    $adaPeta = \App\Models\Wilayah::whereNotNull('geojson')->where('geojson', '!=', '')->count();
@endphp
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
.fw .fw-dua{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.fw .fw-tiga{display:grid;grid-template-columns:1.4fr 1fr 1fr;gap:10px}
.fw label.fw-l{display:block;margin-bottom:5px;font-weight:600;color:#0b2a66}
.fw label.fw-l b{color:#dc2626}
.fw input,.fw select,.fw textarea{max-width:none;margin-bottom:4px;background:#fff}
.fw input:focus,.fw select:focus,.fw textarea:focus{outline:2px solid #2563eb55;border-color:#2563eb}
.fw .fw-bantu{display:block;margin-bottom:12px;font-size:12px;color:#64708a}
.fw .fw-err{margin-bottom:10px;font-size:12px;color:#b91c1c}
.fw .tidak-valid{border-color:#dc2626}
.fw .fw-satuan{position:relative;max-width:220px}
.fw .fw-satuan input{padding-right:48px}
.fw .fw-satuan span{position:absolute;right:14px;top:10px;color:#64708a}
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

.fw .fw-info{display:flex;gap:10px;align-items:flex-start;margin-top:18px;padding:12px 14px;border-radius:10px;background:#e6f1ff;color:#0b3d85}
.fw .fw-info i{margin-top:2px}
.fw .tombol-simpan{display:block;width:100%;margin-top:16px;padding:12px;text-align:center;border-radius:10px;font-weight:600}
.fw .batal{display:block;width:100%;margin-top:10px;padding:11px;text-align:center;border-radius:10px;border:1px solid #d5dbee;background:#fff;color:#0b5cad;text-decoration:none;box-shadow:none}

.fw-cari-info{display:flex;justify-content:space-between;align-items:center;gap:10px;margin-bottom:12px;padding:10px 14px;border-radius:10px;background:#e6f1ff;color:#0b3d85}
.fw-lencana{display:inline-block;padding:2px 10px;border-radius:20px;font-size:12px;font-weight:600}
.fw-lencana.ada{background:#dcfce7;color:#15803d}
.fw-lencana.belum{background:#ffedd5;color:#ea580c}
tr.fw-sedang-ubah td{background:#eef4ff}
@media(max-width:700px){.fw .fw-dua,.fw .fw-tiga{grid-template-columns:1fr}}
</style>

<div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(220px,1fr))">
    <div class="panel fw-stat"><span class="ik"><i class="bi bi-geo-alt"></i></span><div><b>{{ $total }}</b><span>Total wilayah</span></div></div>
    <div class="panel fw-stat"><span class="ik"><i class="bi bi-rulers"></i></span><div><b>{{ number_format($totalLuas, 2, ',', '.') }} ha</b><span>Total luas wilayah</span></div></div>
    <div class="panel fw-stat"><span class="ik"><i class="bi bi-map"></i></span><div><b>{{ $adaPeta }} dari {{ $total }}</b><span>Sudah punya batas di peta</span></div></div>
</div>

<form class="fw" method="post" action="{{ $edit ? route('wilayah.update', $edit->id) : route('wilayah.store') }}">
    @csrf
    @if ($edit) @method('PUT') @endif

    <h2>{{ $edit ? 'Ubah Data Wilayah' : 'Input Data Wilayah' }}</h2>
    <p class="fw-sub">Lengkapi informasi wilayah yang akan digunakan dalam pemetaan dan analisis risiko banjir. Tanda <b style="color:#dc2626">*</b> wajib diisi.</p>

    <div class="fw-bagian">
        <div class="fw-judul">
            <span class="fw-no">1</span>
            <div><h3>Identitas Wilayah</h3><small>Informasi dasar mengenai lokasi wilayah.</small></div>
        </div>
        <div class="fw-dua">
            <div>
                <label class="fw-l" for="nama">Nama Desa/Kelurahan <b>*</b></label>
                <input id="nama" name="nama" value="{{ old('nama', $edit?->nama) }}" placeholder="Contoh: Kelurahan Simpang Tiga" @class(['tidak-valid' => $errors->has('nama')]) required>
                @error('nama') <div class="fw-err">{{ $message }}</div> @enderror
            </div>
            <div>
                <label class="fw-l" for="kecamatan">Kecamatan <b>*</b></label>
                <input id="kecamatan" name="kecamatan" value="{{ old('kecamatan', $edit?->kecamatan) }}" placeholder="Contoh: Bukit Raya" @class(['tidak-valid' => $errors->has('kecamatan')]) required>
                @error('kecamatan') <div class="fw-err">{{ $message }}</div> @enderror
            </div>
        </div>
    </div>

    <div class="fw-bagian">
        <div class="fw-judul">
            <span class="fw-no">2</span>
            <div><h3>Informasi Luas Wilayah</h3><small>Masukkan luas keseluruhan wilayah dalam hektare.</small></div>
        </div>
        <label class="fw-l" for="luas">Luas Wilayah (ha) <b>*</b></label>
        <div class="fw-satuan">
            <input id="luas" name="luas" inputmode="decimal" value="{{ old('luas', $edit?->luas) }}" placeholder="Contoh: 250.5" @class(['tidak-valid' => $errors->has('luas')]) required>
            <span>ha</span>
        </div>
        <span class="fw-bantu">Gunakan titik sebagai pemisah desimal, misalnya 250.5. Tidak boleh bernilai negatif.</span>
        @error('luas') <div class="fw-err">{{ $message }}</div> @enderror
    </div>

    <div class="fw-bagian">
        <div class="fw-judul">
            <span class="fw-no">3</span>
            <div><h3>Batas Wilayah pada Peta</h3><small>Ambil otomatis dari data BIG, unggah file, atau tempel GeoJSON sendiri. Boleh dikosongkan dan dilengkapi nanti.</small></div>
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
            <label class="fw-l" for="geojson"><i class="bi bi-braces"></i> Data GeoJSON</label>
            <textarea id="geojson" name="geojson" rows="7" placeholder="Hasil dari BIG akan terisi di sini, atau tempelkan kode GeoJSON sendiri..." @class(['tidak-valid' => $errors->has('geojson')])>{{ old('geojson', $edit?->geojson) }}</textarea>
            @error('geojson') <div class="fw-err">{{ $message }}</div> @enderror
            <div class="fw-aksi-geo">
                <label class="fw-file"><i class="bi bi-upload"></i> Unggah file .geojson
                    <input type="file" id="geo-file" accept=".geojson,.json,application/geo+json,application/json">
                </label>
                <a class="fw-geo-link" href="https://geojson.io" target="_blank" rel="noopener">Gambar sendiri di geojson.io →</a>
            </div>
            <div id="geo-status" class="fw-status"></div>
        </div>
    </div>

    <div class="fw-info">
        <i class="bi bi-info-circle"></i>
        <span>Pastikan data yang dimasukkan sesuai dengan batas administrasi wilayah yang sebenarnya, karena akan dipakai untuk analisis kerawanan banjir.</span>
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
            <span style="color:#64708a">Seluruh wilayah yang sudah tercatat di sistem.</span>
        </div>
        <span style="background:#e8f0ff;color:#2563eb;padding:3px 10px;border-radius:20px;font-size:12px">{{ $items->total() }} wilayah</span>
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
                <th>No</th><th>Nama</th><th>Kecamatan</th><th>Luas</th><th>Batas peta</th><th>Aksi</th>
            </tr>
            @forelse ($items as $item)
                @php $punyaPeta = filled($item->geojson); @endphp
                <tr @class(['fw-sedang-ubah' => $edit && $edit->id === $item->id])>
                    <td>{{ $items->firstItem() + $loop->index }}</td>
                    <td><b>{{ $item->nama }}</b></td>
                    <td>{{ $item->kecamatan }}</td>
                    <td>{{ number_format((float) $item->luas, 2, ',', '.') }} ha</td>
                    <td><span class="fw-lencana {{ $punyaPeta ? 'ada' : 'belum' }}">{{ $punyaPeta ? 'Tersedia' : 'Belum ada' }}</span></td>
                    <td>
                        <div style="display:flex;gap:8px">
                            <a href="{{ route('wilayah.index', ['edit' => $item->id]) }}" style="padding:7px 14px;border-radius:8px;background:#f59e0b;color:#fff;text-decoration:none;white-space:nowrap"><i class="bi bi-pencil-square"></i> Ubah</a>
                            <form method="post" action="{{ route('wilayah.destroy', $item->id) }}" data-pesan="Hapus wilayah {{ $item->nama }} beserta data terkait?" onsubmit="return confirm(this.dataset.pesan)">
                                @csrf @method('DELETE')
                                <button style="background:#dc2626;box-shadow:none;white-space:nowrap"><i class="bi bi-trash"></i> Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6">{{ request()->filled('q') ? 'Wilayah tidak ditemukan.' : 'Belum ada data. Isi formulir di atas.' }}</td></tr>
            @endforelse
        </table>
    </div>

    @if ($items->hasPages())
        <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;margin-top:14px">
            <span style="color:#64708a;font-size:12px">Menampilkan {{ $items->firstItem() }}-{{ $items->lastItem() }} dari {{ $items->total() }} wilayah</span>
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
<script>
(() => {
  const ta = document.getElementById('geojson'), st = document.getElementById('geo-status'), file = document.getElementById('geo-file');
  const URL_CARI = @json(route('wilayah.batas-desa'));
  const URL_DETAIL = @json(url('wilayah/batas-desa'));

  /* ---------- Cek format GeoJSON ---------- */
  function ukuran(teks) {
    const kb = new Blob([teks]).size / 1024;
    return kb >= 1024 ? (kb / 1024).toFixed(1) + ' MB' : Math.round(kb) + ' KB';
  }
  function cekGeo() {
    const v = ta.value.trim();
    st.className = 'fw-status';
    if (!v) { st.textContent = 'Belum diisi. Wilayah tanpa batas tidak akan tampil di peta.'; return; }
    try {
      const g = JSON.parse(v);
      const tipe = g?.type === 'FeatureCollection'
        ? [...new Set(g.features.map(f => f.geometry?.type).filter(Boolean))].join(', ')
        : g?.type === 'Feature' ? g.geometry?.type : g?.type;
      if (!tipe) throw new Error('bukan GeoJSON');
      const besar = new Blob([v]).size > 60 * 1024;
      st.classList.add(besar ? 'peringatan' : 'ok');
      st.textContent = '✓ Format GeoJSON valid (' + tipe + '), ukuran ' + ukuran(v) + '.'
        + (besar ? ' Ukuran cukup besar. Jika gagal disimpan, pilih tingkat detail yang lebih ringkas.' : '');
    } catch (e) {
      st.classList.add('salah');
      st.textContent = '✗ Format GeoJSON belum valid. Periksa kembali kode yang ditempel.';
    }
  }

  ta.addEventListener('input', cekGeo);
  file.addEventListener('change', () => {
    const f = file.files[0];
    if (!f) return;
    const r = new FileReader();
    r.onload = () => { ta.value = r.result; cekGeo(); };
    r.readAsText(f);
    file.value = '';
  });
  ta.form.addEventListener('reset', () => setTimeout(cekGeo));

  /* ---------- Pencarian data BIG ---------- */
  const formNama = document.getElementById('nama'), formKec = document.getElementById('kecamatan');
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
      // Lengkapi nama & kecamatan di form bila masih kosong
      if (!formNama.value.trim()) formNama.value = d.desa;
      if (!formKec.value.trim()) formKec.value = d.kecamatan;
      status('✓ Batas ' + d.desa + ' berhasil dimasukkan ke kolom GeoJSON.', 'ok');
    } catch (e) {
      status(e.message, 'salah');
    } finally { btn.disabled = false; btn.textContent = awal; }
  }

  tombol.addEventListener('click', cariBig);
  [nama, kec, kota].forEach(el => el.addEventListener('keydown', e => { if (e.key === 'Enter') { e.preventDefault(); cariBig(); } }));

  // Isi awal kolom pencarian dari data form (berguna saat mode ubah)
  const tanpaAwalan = s => s.replace(/^(kelurahan|kel\.?|desa)\s+/i, '').trim();
  if (formNama.value.trim()) nama.value = tanpaAwalan(formNama.value);
  if (formKec.value.trim()) kec.value = formKec.value.trim();

  cekGeo();
})();
</script>
@endpush