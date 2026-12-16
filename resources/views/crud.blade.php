@extends('layouts.app')
@section('content')
@php
    use Illuminate\Support\Carbon;
    use Illuminate\Support\Str;

    // Teks khusus per halaman
    $meta = [
        'petugas' => ['ikon' => 'people', 'judul' => 'Petugas', 'bagian' => 'Informasi Identitas Petugas', 'deskripsi' => 'Daftarkan petugas yang bertanggung jawab dalam pemantauan dan pelaporan kondisi banjir di wilayah tugasnya.'],
        'fasilitas' => ['ikon' => 'hospital', 'judul' => 'Fasilitas', 'bagian' => 'Informasi Fasilitas', 'deskripsi' => 'Catat fasilitas seperti posko, rumah sakit, atau tempat evakuasi yang dapat dimanfaatkan saat banjir.'],
        'parameter-kerawanan' => ['ikon' => 'sliders', 'judul' => 'Parameter Kerawanan', 'bagian' => 'Informasi Parameter', 'deskripsi' => 'Atur parameter dan bobot yang dipakai dalam analisis tingkat kerawanan banjir.'],
        'pengguna' => ['ikon' => 'person-gear', 'judul' => 'Pengguna', 'bagian' => 'Informasi Akun', 'deskripsi' => 'Kelola akun pengguna yang dapat mengakses sistem SIG Banjir.'],
    ][$route] ?? [];
    $ikonHal = $meta['ikon'] ?? 'database';
    $judulHal = $meta['judul'] ?? $title;
    $deskripsi = $meta['deskripsi'] ?? 'Lengkapi formulir berikut dengan data yang benar.';

    // Judul dan penjelasan tiap bagian formulir
    $grup = [
        'utama' => [$meta['bagian'] ?? 'Informasi Utama', 'Isi data utama dengan lengkap dan benar.'],
        'ukur' => ['Hasil Pengukuran', 'Masukkan nilai pengukuran atau penilaian.'],
        'koordinat' => ['Koordinat Lokasi', 'Titik lokasi bisa diambil dari GPS atau diisi manual.'],
        'ket' => ['Keterangan Tambahan', 'Catatan tambahan. Boleh dikosongkan.'],
    ];
    $kel = ['utama' => [], 'ukur' => [], 'koordinat' => [], 'ket' => []];
    foreach ($fields as $name => $f) {
        $g = match (true) {
            in_array($name, ['tinggi_air', 'luas', 'bobot']) => 'ukur',
            in_array($name, ['latitude', 'longitude']) => 'koordinat',
            in_array($name, ['keterangan', 'geojson']) => 'ket',
            default => 'utama',
        };
        $kel[$g][$name] = $f;
    }
    $kel = array_filter($kel);

    // Label, contoh isian, dan petunjuk per kolom
    $info = function (string $n, array $f) use ($route, $edit) {
        $label = $f[0];
        $ph = 'Masukkan '.strtolower($f[0]);
        $hint = null;
        if ($route === 'petugas' && $n === 'nama') $label = 'Nama lengkap petugas';
        if (Str::contains($n, ['telp', 'hp', 'phone'])) {
            $label = 'Nomor telepon aktif'; $ph = 'Contoh: 081234567890';
            $hint = 'Gunakan nomor yang masih aktif dan dapat menerima panggilan atau pesan.';
        } elseif (Str::contains($n, 'wilayah')) {
            if ($route === 'petugas') $label = 'Wilayah tugas';
            $hint = 'Pilih desa atau kelurahan yang menjadi wilayah terkait.';
        } elseif ($n === 'email') {
            $ph = 'Contoh: nama@email.com'; $hint = 'Gunakan alamat email yang aktif.';
        } elseif ($n === 'password') {
            $hint = $edit ? 'Kosongkan jika tidak ingin mengganti password.' : 'Gunakan password yang kuat dan mudah diingat.';
        } elseif ($n === 'latitude') {
            $ph = 'Contoh: 0.5071';
        } elseif ($n === 'longitude') {
            $ph = 'Contoh: 101.4478';
        } elseif ($n === 'bobot') {
            $hint = 'Gunakan angka, pisahkan desimal dengan titik.';
        } elseif ($n === 'geojson') {
            $ph = 'Tempel GeoJSON dari geojson.io'; $hint = 'Boleh dikosongkan dan dilengkapi nanti.';
        } elseif ($n === 'keterangan') {
            $ph = 'Tulis catatan di sini';
        }
        return [$label, $ph, $hint];
    };

    // Kartu statistik
    $total = $model::count();
    $sel = collect($fields)->filter(fn ($f) => $f[1] === 'select')->keys()->first();
    $punya = $sel ? $model::whereNotNull($sel)->count() : null;
    $labelSel = $sel ? strtolower($info($sel, $fields[$sel])[0]) : null;

    $adaTanggal = collect($fields)->contains(fn ($f) => $f[1] === 'date');
    $cols = collect($fields)->reject(fn ($f, $n) => in_array($n, ['password', 'geojson']));
    $no = 0;
@endphp
@if ($adaTanggal)<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.css">@endif
<style>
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
.fw .fw-penuh{grid-column:1/-1}
.fw label.fw-l{display:block;margin-bottom:5px;font-weight:600;color:#0b2a66}
.fw label.fw-l b{color:#dc2626}
.fw input,.fw select,.fw textarea{max-width:none;margin-bottom:4px;background:#fff}
.fw input:focus,.fw select:focus,.fw textarea:focus{outline:2px solid #2563eb55;border-color:#2563eb}
.fw .fw-bantu{display:block;margin-bottom:12px;font-size:12px;color:#64708a}
.fw .fw-err{margin-bottom:10px;font-size:12px;color:#b91c1c}
.fw .tidak-valid{border-color:#dc2626}
.fw .fw-geo{border:1px dashed #b9cdf2;border-radius:12px;padding:16px;background:#f6f9ff;margin-top:6px}
.fw .gps{display:flex;align-items:center;justify-content:center;gap:8px;width:100%;margin:0 0 12px;padding:10px;border-radius:10px;background:#e3effc;color:#0b5cad;box-shadow:none;font-weight:600}
.fw .fw-status{margin-top:6px;font-size:13px;color:#64708a}
.fw .fw-status.ok{color:#15803d}
.fw .fw-status.salah{color:#b91c1c}
.fw .fw-info{display:flex;gap:10px;align-items:flex-start;margin-top:18px;padding:12px 14px;border-radius:10px;background:#e6f1ff;color:#0b3d85}
.fw .fw-info i{margin-top:2px}
.fw .tombol-simpan{display:block;width:100%;margin-top:16px;padding:12px;text-align:center;border-radius:10px;font-weight:600}
.fw .batal{display:block;width:100%;margin-top:10px;padding:11px;text-align:center;border-radius:10px;border:1px solid #d5dbee;background:#fff;color:#0b5cad;text-decoration:none;box-shadow:none}
tr.fw-sedang-ubah td{background:#eef4ff}
.flatpickr-day.selected,.flatpickr-day.selected:hover{background:#2563eb;border-color:#2563eb}
.flatpickr-day.today{border-color:#2563eb}
.flatpickr-calendar{font-family:system-ui,sans-serif;border-radius:12px;box-shadow:0 10px 30px #0003}
body.gelap .fw h2,body.gelap .fw label.fw-l,body.gelap .fw .fw-judul h3,body.gelap .fw-stat b{color:#e6ecff}
body.gelap .fw .fw-sub,body.gelap .fw .fw-judul small,body.gelap .fw .fw-bantu,body.gelap .fw-stat span{color:#9fb0d8}
body.gelap .fw .fw-geo{background:#0f1a36;border-color:#34456f}
body.gelap .fw .fw-bagian{border-color:#2b3a66}
@media(max-width:700px){.fw .fw-dua{grid-template-columns:1fr}}
</style>

<div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(220px,1fr))">
    <div class="panel fw-stat"><span class="ik"><i class="bi bi-{{ $ikonHal }}"></i></span><div><b>{{ $total }}</b><span>Total {{ strtolower($judulHal) }}</span></div></div>
    @if ($sel)
        <div class="panel fw-stat"><span class="ik"><i class="bi bi-geo-alt"></i></span><div><b>{{ $punya }} dari {{ $total }}</b><span>Sudah punya {{ $labelSel }}</span></div></div>
    @endif
</div>

<form class="fw" method="post" action="{{ $edit ? route($route.'.update', $edit->id) : route($route.'.store') }}">
    @csrf
    @if ($edit) @method('PUT') @endif

    <h2>{{ $edit ? 'Ubah Data' : 'Input Data' }} {{ $judulHal }}</h2>
    <p class="fw-sub">{{ $deskripsi }} Tanda <b style="color:#dc2626">*</b> wajib diisi.</p>

    @foreach ($kel as $kode => $isi)
        @php $no++; [$judulBagian, $ketBagian] = $grup[$kode]; @endphp
        <div class="fw-bagian">
            <div class="fw-judul">
                <span class="fw-no">{{ $no }}</span>
                <div><h3>{{ $judulBagian }}</h3><small>{{ $ketBagian }}</small></div>
            </div>
            <div class="fw-dua">
                @foreach ($isi as $name => $f)
                    @php
                        [$label, $ph, $hint] = $info($name, $f);
                        $val = $f[1] === 'password' ? '' : old($name, $edit?->$name);
                        if ($f[1] === 'date' && filled($val)) $val = rescue(fn () => Carbon::parse($val)->format('Y-m-d'), $val, false);
                        $wajib = str_contains($f[2], 'required') && ! ($edit && $name === 'password');
                        $angka = str_contains($f[2], 'numeric') || str_contains($f[2], 'integer');
                    @endphp
                    <div @class(['fw-penuh' => $f[1] === 'textarea'])>
                        <label class="fw-l" for="{{ $name }}">{{ $label }} @if ($wajib) <b>*</b> @endif</label>
                        @if ($f[1] === 'select')
                            <select id="{{ $name }}" name="{{ $name }}" @class(['tidak-valid' => $errors->has($name)]) @required($wajib)>
                                <option value="">Pilih {{ strtolower($label) }}...</option>
                                @foreach ($f[3] as $id => $text) <option value="{{ $id }}" @selected($val == $id)>{{ $text }}</option> @endforeach
                            </select>
                        @elseif ($f[1] === 'textarea')
                            <textarea id="{{ $name }}" name="{{ $name }}" rows="{{ $name === 'geojson' ? 7 : 4 }}" placeholder="{{ $ph }}" @class(['tidak-valid' => $errors->has($name)])>{{ $val }}</textarea>
                        @else
                            <input id="{{ $name }}" name="{{ $name }}" type="{{ $f[1] === 'date' ? 'text' : $f[1] }}" {{ $f[1] === 'date' ? 'data-tgl' : '' }} @if ($angka) inputmode="decimal" @endif value="{{ $val }}" placeholder="{{ $f[1] === 'date' ? 'Pilih tanggal' : $ph }}" @class(['tidak-valid' => $errors->has($name)]) @required($wajib)>
                        @endif
                        @if ($hint) <span class="fw-bantu">{{ $hint }}</span> @endif
                        @error($name) <div class="fw-err">{{ $message }}</div> @enderror
                    </div>
                @endforeach
            </div>
            @if ($kode === 'koordinat')
                <div class="fw-geo" style="margin-top:12px">
                    <button type="button" class="gps" onclick="ambilLokasi()"><i class="bi bi-crosshair"></i> Ambil lokasi GPS</button>
                    <div id="gps-status" class="fw-status">Koordinat bisa diambil otomatis dari GPS perangkat atau diisi manual.</div>
                </div>
            @endif
        </div>
    @endforeach

    <div class="fw-info">
        <i class="bi bi-info-circle"></i>
        <span>Pastikan data yang dimasukkan sudah benar dan sesuai kondisi sebenarnya agar sistem berjalan dengan baik.</span>
    </div>

    <button class="tombol-simpan"><i class="bi bi-floppy"></i> {{ $edit ? 'Simpan Perubahan' : 'Simpan Data '.$judulHal }}</button>
    @if ($edit)
        <a class="batal" href="{{ route($route.'.index') }}">Batal</a>
    @else
        <button type="reset" class="batal">Batal</button>
    @endif
</form>

<div class="panel" style="padding:20px">
    <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;margin-bottom:12px">
        <div>
            <b style="font-size:16px">Daftar {{ $judulHal }}</b><br>
            <span style="color:#64708a">Seluruh data yang sudah tercatat di sistem.</span>
        </div>
        <span style="background:#e8f0ff;color:#2563eb;padding:3px 10px;border-radius:20px;font-size:12px">{{ $items->total() }} data</span>
    </div>

    <div class="scroll">
        <table>
            <tr style="font-size:12px;text-transform:uppercase;color:#64708a">
                <th>No</th>
                @foreach ($cols as $name => $f) <th>{{ $info($name, $f)[0] }}</th> @endforeach
                <th>Aksi</th>
            </tr>
            @forelse ($items as $item)
                <tr @class(['fw-sedang-ubah' => $edit && $edit->id === $item->id])>
                    <td>{{ $items->firstItem() + $loop->index }}</td>
                    @foreach ($cols as $name => $f)
                        <td>
                            @if ($f[1] === 'select') {{ $f[3][$item->$name] ?? '-' }}
                            @elseif ($f[1] === 'date') {{ filled($item->$name) ? Carbon::parse($item->$name)->format('d/m/Y') : '-' }}
                            @elseif (Str::contains($name, ['telp', 'hp', 'phone']) && filled($item->$name)) <a href="tel:{{ preg_replace('/[^0-9+]/', '', $item->$name) }}" style="color:#2563eb;text-decoration:none">{{ $item->$name }}</a>
                            @else {{ Str::limit((string) $item->$name, 50) ?: '-' }}
                            @endif
                        </td>
                    @endforeach
                    <td>
                        <div style="display:flex;gap:8px">
                            <a href="{{ route($route.'.index', ['edit' => $item->id]) }}" style="padding:7px 14px;border-radius:8px;background:#f59e0b;color:#fff;text-decoration:none;white-space:nowrap"><i class="bi bi-pencil-square"></i> Ubah</a>
                            <form method="post" action="{{ route($route.'.destroy', $item->id) }}" onsubmit="return confirm('Hapus data ini beserta data terkait?')">
                                @csrf @method('DELETE')
                                <button style="background:#dc2626;box-shadow:none;white-space:nowrap"><i class="bi bi-trash"></i> Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="{{ $cols->count() + 2 }}">Belum ada data. Isi formulir di atas.</td></tr>
            @endforelse
        </table>
    </div>

    @if ($items->hasPages())
        <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;margin-top:14px">
            <span style="color:#64708a;font-size:12px">Menampilkan {{ $items->firstItem() }}-{{ $items->lastItem() }} dari {{ $items->total() }} data</span>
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
@if ($adaTanggal)
<script src="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/l10n/id.js"></script>
@endif
<script>
(() => {
  @if ($adaTanggal)
  document.querySelectorAll('[data-tgl]').forEach(el => {
    const fp = flatpickr(el, { locale: 'id', dateFormat: 'Y-m-d', altInput: true, altFormat: 'j F Y', altInputClass: el.className, disableMobile: true });
    el.form.addEventListener('reset', () => setTimeout(() => fp.clear()));
  });
  @endif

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