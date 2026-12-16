@extends('layouts.app')
@section('content')
@php
    use Illuminate\Support\Carbon;
    use Illuminate\Support\Str;

    $total = $model::count();
    $rata = (float) $model::avg('tinggi_air');
    $tertinggi = (float) $model::max('tinggi_air');

    // Pengelompokan field ke bagian formulir
    $bagian2 = ['tinggi_air'];
    $bagian3 = ['latitude', 'longitude'];
    $bagian4 = ['keterangan'];
    $f1 = collect($fields)->except(array_merge($bagian2, $bagian3, $bagian4, ['password', 'geojson']));
    $f2 = collect($fields)->only($bagian2);
    $f3 = collect($fields)->only($bagian3);
    $f4 = collect($fields)->only($bagian4);

    $bantu = [
        'wilayah_id' => 'Pilih wilayah tempat banjir terjadi.',
        'tanggal' => 'Pilih tanggal saat banjir terjadi.',
    ];

    $statusTinggi = fn ($cm) => $cm >= 100 ? ['Tinggi', 'tinggi'] : ($cm >= 50 ? ['Sedang', 'sedang'] : ['Rendah', 'rendah']);

    $cols = collect($fields)->reject(fn ($f, $n) => in_array($n, ['password', 'geojson']));
@endphp
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.css">
<style>
/* Halaman Kejadian banjir */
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
.fw .fw-satuan{position:relative}
.fw .fw-satuan input{padding-right:48px}
.fw .fw-satuan span{position:absolute;right:14px;top:10px;color:#64708a}
.fw .fw-geo{border:1px dashed #b9cdf2;border-radius:12px;padding:16px;background:#f6f9ff}
.fw .fw-geo-kepala{display:flex;align-items:center;justify-content:space-between;gap:10px;margin-bottom:6px}
.fw .fw-geo-kepala b{color:#0b2a66}
.fw .gps{display:flex;align-items:center;justify-content:center;gap:8px;width:100%;margin:6px 0 10px;padding:10px;border-radius:10px;background:#e3effc;color:#0b5cad;box-shadow:none;font-weight:600}
.fw .fw-status{margin-top:6px;font-size:13px;color:#64708a}
.fw .fw-status.ok{color:#15803d}
.fw .fw-status.salah{color:#b91c1c}
.fw .fw-info{display:flex;gap:10px;align-items:flex-start;margin-top:18px;padding:12px 14px;border-radius:10px;background:#e6f1ff;color:#0b3d85}
.fw .fw-info i{margin-top:2px}
.fw .tombol-simpan{display:block;width:100%;margin-top:16px;padding:12px;text-align:center;border-radius:10px;font-weight:600}
.fw .batal{display:block;width:100%;margin-top:10px;padding:11px;text-align:center;border-radius:10px;border:1px solid #d5dbee;background:#fff;color:#0b5cad;text-decoration:none;box-shadow:none}

.fw-lencana{display:inline-block;padding:2px 10px;border-radius:20px;font-size:12px;font-weight:600}
.fw-lencana.tinggi{background:#fee2e2;color:#dc2626}
.fw-lencana.sedang{background:#ffedd5;color:#ea580c}
.fw-lencana.rendah{background:#dcfce7;color:#15803d}
tr.fw-sedang-ubah td{background:#eef4ff}

/* Kalender bahasa Indonesia: warna disesuaikan tema */
.flatpickr-day.selected,.flatpickr-day.selected:hover{background:#2563eb;border-color:#2563eb}
.flatpickr-day.today{border-color:#2563eb}
.flatpickr-calendar{font-family:system-ui,sans-serif;border-radius:12px;box-shadow:0 10px 30px #0003}
@media(max-width:700px){.fw .fw-dua{grid-template-columns:1fr}}
</style>

<div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(220px,1fr))">
    <div class="panel fw-stat"><span class="ik"><i class="bi bi-cloud-rain-heavy"></i></span><div><b>{{ $total }}</b><span>Total kejadian banjir</span></div></div>
    <div class="panel fw-stat"><span class="ik"><i class="bi bi-rulers"></i></span><div><b>{{ number_format($rata, 0, ',', '.') }} cm</b><span>Rata-rata tinggi air</span></div></div>
    <div class="panel fw-stat"><span class="ik"><i class="bi bi-exclamation-triangle"></i></span><div><b>{{ number_format($tertinggi, 0, ',', '.') }} cm</b><span>Air tertinggi</span></div></div>
</div>

<form class="fw" method="post" action="{{ $edit ? route($route.'.update', $edit->id) : route($route.'.store') }}">
    @csrf
    @if ($edit) @method('PUT') @endif

    <h2>{{ $edit ? 'Ubah Data Kejadian Banjir' : 'Input Data Kejadian Banjir' }}</h2>
    <p class="fw-sub">Catat kejadian banjir berdasarkan hasil pengamatan langsung di lokasi. Tanda <b style="color:#dc2626">*</b> wajib diisi.</p>

    {{-- 1. Informasi kejadian --}}
    <div class="fw-bagian">
        <div class="fw-judul">
            <span class="fw-no">1</span>
            <div><h3>Informasi Kejadian</h3><small>Wilayah dan tanggal terjadinya banjir.</small></div>
        </div>
        <div class="fw-dua">
            @foreach ($f1 as $name => $f)
                @php
                    $val = old($name, $edit?->$name);
                    if ($f[1] === 'date' && filled($val)) $val = rescue(fn () => Carbon::parse($val)->format('Y-m-d'), $val, false);
                    $wajib = str_contains($f[2], 'required');
                    $tgl = $f[1] === 'date';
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
                        <input id="{{ $name }}" name="{{ $name }}" type="{{ $tgl ? 'text' : $f[1] }}" {{ $tgl ? 'data-tgl' : '' }} value="{{ $val }}" placeholder="{{ $tgl ? 'Pilih tanggal' : 'Masukkan '.strtolower($f[0]) }}" @class(['tidak-valid' => $errors->has($name)]) @required($wajib)>
                    @endif
                    @isset($bantu[$name]) <span class="fw-bantu">{{ $bantu[$name] }}</span> @endisset
                    @error($name) <div class="fw-err">{{ $message }}</div> @enderror
                </div>
            @endforeach
        </div>
    </div>

    {{-- 2. Pengukuran ketinggian air --}}
    @foreach ($f2 as $name => $f)
        @php $wajib = str_contains($f[2], 'required'); @endphp
        <div class="fw-bagian">
            <div class="fw-judul">
                <span class="fw-no">2</span>
                <div><h3>Pengukuran Ketinggian Air</h3><small>Ukur tinggi air dari permukaan tanah hingga permukaan air banjir.</small></div>
            </div>
            <label class="fw-l" for="{{ $name }}">{{ $f[0] }} @if ($wajib) <b>*</b> @endif</label>
            <div class="fw-satuan">
                <input id="{{ $name }}" name="{{ $name }}" type="{{ $f[1] === 'number' ? 'number' : 'text' }}" step="any" min="0" inputmode="decimal" value="{{ old($name, $edit?->$name) }}" placeholder="Contoh: 50" @class(['tidak-valid' => $errors->has($name)]) @required($wajib)>
                <span>cm</span>
            </div>
            <span class="fw-bantu">Kategori otomatis: di bawah 50 cm Rendah, 50 sampai 99 cm Sedang, 100 cm atau lebih Tinggi.</span>
            <div id="tinggi-status" class="fw-status"></div>
            @error($name) <div class="fw-err">{{ $message }}</div> @enderror
        </div>
    @endforeach

    {{-- 3. Lokasi GPS --}}
    @if ($f3->isNotEmpty())
        <div class="fw-bagian">
            <div class="fw-judul">
                <span class="fw-no">3</span>
                <div><h3>Lokasi Kejadian</h3><small>Titik koordinat tempat banjir dicatat. Titik ini tampil di peta sebaran banjir.</small></div>
            </div>
            <div class="fw-geo">
                <div class="fw-geo-kepala"><b><i class="bi bi-geo-alt"></i> Lokasi GPS</b></div>
                <button type="button" class="gps" onclick="ambilLokasi()"><i class="bi bi-crosshair"></i> Ambil lokasi GPS</button>
                <div class="fw-dua">
                    @foreach ($f3 as $name => $f)
                        @php $wajib = str_contains($f[2], 'required'); @endphp
                        <div>
                            <label class="fw-l" for="{{ $name }}">{{ $f[0] }} @if ($wajib) <b>*</b> @endif</label>
                            <input id="{{ $name }}" name="{{ $name }}" type="{{ $f[1] }}" step="any" value="{{ old($name, $edit?->$name) }}" placeholder="{{ $name === 'latitude' ? 'Contoh: 0.5071' : 'Contoh: 101.4478' }}" @class(['tidak-valid' => $errors->has($name)]) @required($wajib)>
                            @error($name) <div class="fw-err">{{ $message }}</div> @enderror
                        </div>
                    @endforeach
                </div>
                <div id="gps-status" class="fw-status">Koordinat bisa diambil otomatis dari GPS perangkat atau diisi manual.</div>
            </div>
        </div>
    @endif

    {{-- 4. Keterangan tambahan --}}
    @foreach ($f4 as $name => $f)
        <div class="fw-bagian">
            <div class="fw-judul">
                <span class="fw-no">4</span>
                <div><h3>Keterangan Tambahan</h3><small>Catatan kondisi di lapangan. Boleh dikosongkan.</small></div>
            </div>
            <label class="fw-l" for="{{ $name }}">Kondisi banjir</label>
            <textarea id="{{ $name }}" name="{{ $name }}" rows="4" placeholder="Contoh: Banjir menggenangi jalan utama dengan ketinggian air sekitar 50 cm." @class(['tidak-valid' => $errors->has($name)])>{{ old($name, $edit?->$name) }}</textarea>
            <span class="fw-bantu">Catat kondisi air, jalan yang tergenang, rumah terdampak, atau informasi penting lainnya.</span>
            @error($name) <div class="fw-err">{{ $message }}</div> @enderror
        </div>
    @endforeach

    <div class="fw-info">
        <i class="bi bi-info-circle"></i>
        <span>Pastikan data kejadian sesuai dengan hasil pengamatan di lapangan, karena akan dipakai untuk analisis kerawanan banjir.</span>
    </div>

    <button class="tombol-simpan"><i class="bi bi-floppy"></i> {{ $edit ? 'Simpan Perubahan' : 'Simpan Data Kejadian' }}</button>
    @if ($edit)
        <a class="batal" href="{{ route($route.'.index') }}">Batal</a>
    @else
        <button type="reset" class="batal">Batal</button>
    @endif
</form>

<div class="panel" style="padding:20px">
    <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;margin-bottom:12px">
        <div>
            <b style="font-size:16px">Daftar Kejadian Banjir</b><br>
            <span style="color:#64708a">Seluruh kejadian yang sudah tercatat, dari yang terbaru.</span>
        </div>
        <span style="background:#e8f0ff;color:#2563eb;padding:3px 10px;border-radius:20px;font-size:12px">{{ $items->total() }} kejadian</span>
    </div>

    <div class="scroll">
        <table>
            <tr style="font-size:12px;text-transform:uppercase;color:#64708a">
                <th>No</th>
                @foreach ($cols as $name => $f) <th>{{ $f[0] }}</th> @endforeach
                <th>Status</th><th>Aksi</th>
            </tr>
            @forelse ($items as $item)
                @php [$stTeks, $stKelas] = $statusTinggi((float) $item->tinggi_air); @endphp
                <tr @class(['fw-sedang-ubah' => $edit && $edit->id === $item->id])>
                    <td>{{ $items->firstItem() + $loop->index }}</td>
                    @foreach ($cols as $name => $f)
                        <td>
                            @if ($f[1] === 'select') {{ $f[3][$item->$name] ?? '-' }}
                            @elseif ($f[1] === 'date') {{ filled($item->$name) ? Carbon::parse($item->$name)->format('d/m/Y') : '-' }}
                            @elseif ($name === 'tinggi_air') <b>{{ $item->$name }} cm</b>
                            @elseif ($name === 'keterangan') {{ Str::limit($item->$name, 40) ?: '-' }}
                            @else {{ $item->$name }}
                            @endif
                        </td>
                    @endforeach
                    <td><span class="fw-lencana {{ $stKelas }}">{{ $stTeks }}</span></td>
                    <td>
                        <div style="display:flex;gap:8px">
                            <a href="{{ route($route.'.index', ['edit' => $item->id]) }}" style="padding:7px 14px;border-radius:8px;background:#f59e0b;color:#fff;text-decoration:none;white-space:nowrap"><i class="bi bi-pencil-square"></i> Ubah</a>
                            <form method="post" action="{{ route($route.'.destroy', $item->id) }}" onsubmit="return confirm('Hapus kejadian ini beserta data terkait?')">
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
            <span style="color:#64708a;font-size:12px">Menampilkan {{ $items->firstItem() }}-{{ $items->lastItem() }} dari {{ $items->total() }} kejadian</span>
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
<script src="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/l10n/id.js"></script>
<script>
(() => {
  // Kalender bahasa Indonesia untuk kolom tanggal
  document.querySelectorAll('[data-tgl]').forEach(el => {
    const fp = flatpickr(el, {
      locale: 'id',
      dateFormat: 'Y-m-d',   // nilai yang dikirim ke server
      altInput: true,
      altFormat: 'j F Y',    // tampilan, contoh: 16 Desember 2026
      altInputClass: el.className,
      disableMobile: true
    });
    el.form.addEventListener('reset', () => setTimeout(() => fp.clear()));
  });

  // Kategori tinggi air langsung saat mengetik
  const tinggi = document.getElementById('tinggi_air'), st = document.getElementById('tinggi-status');
  function cekTinggi() {
    if (!tinggi || !st) return;
    const v = parseFloat(String(tinggi.value).replace(',', '.'));
    st.className = 'fw-status';
    if (isNaN(v)) { st.textContent = ''; return; }
    const [teks, kelas] = v >= 100 ? ['Tinggi', 'salah'] : v >= 50 ? ['Sedang', ''] : ['Rendah', 'ok'];
    if (kelas) st.classList.add(kelas);
    st.textContent = 'Kategori: ' + teks;
  }
  tinggi?.addEventListener('input', cekTinggi);
  tinggi?.form.addEventListener('reset', () => setTimeout(cekTinggi));
  cekTinggi();

  // Ambil lokasi GPS
  window.ambilLokasi = function () {
    const info = document.getElementById('gps-status');
    info.className = 'fw-status';
    if (!navigator.geolocation) { info.classList.add('salah'); info.textContent = 'Browser ini tidak mendukung GPS. Isi koordinat secara manual.'; return; }
    info.textContent = 'Mengambil lokasi...';
    navigator.geolocation.getCurrentPosition(
      p => {
        document.getElementById('latitude').value = p.coords.latitude.toFixed(7);
        document.getElementById('longitude').value = p.coords.longitude.toFixed(7);
        info.classList.add('ok');
        info.textContent = '✓ Lokasi berhasil diambil (akurasi sekitar ' + Math.round(p.coords.accuracy) + ' m).';
      },
      () => { info.classList.add('salah'); info.textContent = 'Lokasi tidak bisa diambil. Izinkan akses lokasi di browser atau isi koordinat secara manual.'; }
    );
  };
})();
</script>
@endpush