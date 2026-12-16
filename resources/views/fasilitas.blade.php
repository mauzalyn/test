{{-- resources/views/fasilitas.blade.php --}}
@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>
    .stat-grid { display:grid; grid-template-columns:1fr 1fr; gap:16px; margin-bottom:16px; }
    .stat-card { background:#fff; border-radius:16px; padding:20px; text-align:center; box-shadow:0 4px 16px rgba(0,80,200,.08); }
    .stat-icon { width:48px; height:48px; margin:0 auto 8px; border-radius:12px; display:grid; place-items:center; color:#fff; font-size:22px; background:linear-gradient(135deg,#2f80ff,#0050c8); }
    .stat-number { font-size:22px; font-weight:700; color:#0a2a5e; }
    .stat-label { font-size:13px; color:#555; }

    .panel { background:#fff; border-radius:16px; padding:24px; margin-bottom:16px; box-shadow:0 4px 16px rgba(0,80,200,.08); }
    .panel-title { font-size:22px; font-weight:700; color:#0a2a5e; margin:0 0 4px; }
    .panel-desc { font-size:14px; color:#444; margin:0; }
    .panel hr { border:0; border-top:1px solid #e6ecf5; margin:16px 0; }

    .section-head { display:flex; gap:12px; align-items:center; margin:20px 0 14px; }
    .section-head:first-of-type { margin-top:8px; }
    .step-badge { width:32px; height:32px; border-radius:8px; display:grid; place-items:center; color:#fff; font-weight:700; background:#2563eb; }
    .section-title { font-weight:700; color:#0a2a5e; }
    .section-sub { font-size:12px; color:#666; }

    .form-row { display:flex; gap:20px; flex-wrap:wrap; margin-bottom:16px; }
    .form-col { flex:1; min-width:260px; }
    .form-col label { font-weight:600; display:block; margin-bottom:2px; }
    .form-control, .form-select { width:100%; padding:10px 12px; border:1px solid #dbe4f3; border-radius:10px; background:#fff; font-size:14px; }
    .form-control:focus, .form-select:focus { outline:none; border-color:#2563eb; box-shadow:0 0 0 3px rgba(37,99,235,.15); }
    .help-text { display:block; margin-top:4px; font-size:12px; color:#666; }
    .help-top { margin:0 0 6px; }
    .text-danger { color:#dc2626; }
    .error-text { color:#dc2626; font-size:12px; margin-top:4px; display:block; }

    .gps-box { border:1px dashed #c9d6ee; border-radius:12px; padding:16px; margin-bottom:16px; background:#fbfcff; }
    .gps-title { font-weight:700; color:#0a2a5e; margin-bottom:2px; }
    .btn-gps { width:100%; padding:10px; border:1px solid #bcd3f7; border-radius:10px; background:#e8f2ff; color:#0050c8; font-weight:600; cursor:pointer; margin:8px 0 14px; }
    .btn-gps:disabled { opacity:.6; cursor:wait; }
    #gps-status { font-size:12px; margin-bottom:10px; display:none; }

    .info-box { background:#e8f2ff; border-radius:10px; padding:12px 16px; margin:8px 0 16px; }
    .info-title { font-weight:600; color:#0a2a5e; display:flex; align-items:center; gap:6px; }
    .info-text { font-size:12px; color:#2563eb; margin-top:4px; }

    .btn-primary-full { width:100%; padding:12px; border:0; border-radius:10px; color:#fff; font-weight:600; cursor:pointer; background:linear-gradient(135deg,#2f80ff,#0050c8); }
    .btn-outline-full { display:block; width:100%; margin-top:10px; padding:12px; text-align:center; border:1px solid #dbe4f3; border-radius:10px; color:#0050c8; text-decoration:none; background:#fff; }

    .list-head { display:flex; justify-content:space-between; align-items:flex-start; gap:12px; }
    .list-title { font-size:16px; font-weight:700; margin:0; color:#0a2a5e; }
    .count-badge { background:#eaf2ff; color:#2563eb; font-size:12px; padding:4px 10px; border-radius:999px; white-space:nowrap; }
    .badge-jenis { background:#eaf2ff; color:#2563eb; font-size:12px; padding:3px 10px; border-radius:999px; }

    .table-wrap { overflow-x:auto; }
    .table-plain { width:100%; margin-top:12px; border-collapse:collapse; }
    .table-plain th { font-size:12px; color:#666; text-align:left; padding:8px; }
    .table-plain td { padding:10px 8px; border-top:1px solid #eef1f6; font-size:14px; }
    .btn-ubah, .btn-hapus { border:0; border-radius:8px; padding:6px 12px; color:#fff; font-size:13px; text-decoration:none; cursor:pointer; display:inline-block; }
    .btn-ubah { background:#f59e0b; }
    .btn-hapus { background:#dc2626; }
    .d-inline { display:inline; }
    .alert-success { background:#e7f8ee; color:#166534; padding:12px 16px; border-radius:10px; margin-bottom:16px; font-size:14px; }

    @media (max-width:640px) { .stat-grid { grid-template-columns:1fr; } }
</style>

@if(session('success'))
    <div class="alert-success">{{ session('success') }}</div>
@endif

{{-- Kartu statistik --}}
<div class="stat-grid">
    <div class="stat-card">
        <div class="stat-icon"><i class="bi bi-building"></i></div>
        <div class="stat-number">{{ $fasilitas->count() }}</div>
        <div class="stat-label">Total fasilitas</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><i class="bi bi-geo-alt"></i></div>
        <div class="stat-number">
            {{ $fasilitas->filter(fn($f) => $f->latitude !== null && $f->longitude !== null)->count() }} dari {{ $fasilitas->count() }}
        </div>
        <div class="stat-label">Sudah punya titik koordinat</div>
    </div>
</div>

{{-- Form input --}}
<div class="panel">
    <h2 class="panel-title">{{ $edit ? 'Ubah Data Fasilitas' : 'Input Data Fasilitas' }}</h2>
    <p class="panel-desc">Tambahkan fasilitas yang dapat mendukung pemantauan dan penanganan kejadian banjir di wilayah Anda. Tanda <span class="text-danger">*</span> wajib diisi.</p>
    <hr>

    <form id="form-fasilitas" action="{{ $edit ? route('fasilitas.update', $edit->id) : route('fasilitas.store') }}" method="POST">
        @csrf
        @if($edit) @method('PUT') @endif

        {{-- Bagian 1 --}}
        <div class="section-head">
            <span class="step-badge">1</span>
            <div>
                <div class="section-title">Informasi Fasilitas</div>
                <div class="section-sub">Identitas, jenis, dan wilayah fasilitas.</div>
            </div>
        </div>

        <div class="form-row">
            <div class="form-col">
                <label for="nama">Nama fasilitas <span class="text-danger">*</span></label>
                <small class="help-text help-top">Masukkan nama tempat atau bangunan fasilitas yang akan didaftarkan.</small>
                <input type="text" id="nama" name="nama" class="form-control"
                       placeholder="Contoh: Puskesmas Simpang Tiga" value="{{ old('nama', $edit->nama ?? '') }}">
                @error('nama') <span class="error-text">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="form-row">
            <div class="form-col">
                <label for="jenis">Jenis fasilitas <span class="text-danger">*</span></label>
                <small class="help-text help-top">Pilih jenis fasilitas sesuai fungsi atau kegunaannya.</small>
                <select id="jenis" name="jenis" class="form-select">
                    <option value="">Pilih jenis fasilitas...</option>
                    @foreach($jenisList as $j)
                        <option value="{{ $j }}" @selected(old('jenis', $edit->jenis ?? '') == $j)>{{ $j }}</option>
                    @endforeach
                </select>
                <small class="help-text">Contoh kategori: Puskesmas, rumah sakit, posko banjir, tempat evakuasi, atau fasilitas lainnya sesuai kategori yang tersedia.</small>
                @error('jenis') <span class="error-text">{{ $message }}</span> @enderror
            </div>

            <div class="form-col">
                <label for="wilayah_id">Wilayah fasilitas <span class="text-danger">*</span></label>
                <small class="help-text help-top">Pilih desa atau kelurahan tempat fasilitas tersebut berada.</small>
                <select id="wilayah_id" name="wilayah_id" class="form-select">
                    <option value="">Pilih wilayah...</option>
                    @foreach($wilayahs as $w)
                        <option value="{{ $w->id }}" @selected(old('wilayah_id', $edit->wilayah_id ?? '') == $w->id)>{{ $w->nama }}</option>
                    @endforeach
                </select>
                @error('wilayah_id') <span class="error-text">{{ $message }}</span> @enderror
            </div>
        </div>

        {{-- Bagian 2 --}}
        <div class="section-head">
            <span class="step-badge">2</span>
            <div>
                <div class="section-title">Lokasi Fasilitas</div>
                <div class="section-sub">Tentukan titik koordinat lokasi fasilitas agar dapat ditampilkan pada peta SIG Banjir.</div>
            </div>
        </div>

        <div class="gps-box">
            <div class="gps-title">Titik lokasi GPS</div>
            <small class="help-text">Tekan tombol berikut ketika berada di lokasi fasilitas untuk mengambil koordinat secara otomatis.</small>

            <button type="button" id="btn-gps" class="btn-gps"><i class="bi bi-crosshair"></i> Ambil Lokasi GPS</button>
            <div id="gps-status"></div>

            <div class="form-row" style="margin-bottom:6px;">
                <div class="form-col">
                    <label for="latitude">Latitude</label>
                    <input type="text" id="latitude" name="latitude" class="form-control" inputmode="decimal"
                           placeholder="Contoh: 0.4698459" value="{{ old('latitude', $edit->latitude ?? '') }}">
                    <span id="latitude-warning" class="error-text" style="display:none;">Latitude hanya boleh berisi angka, contoh: 0.4698459 (antara -90 sampai 90).</span>
                    @error('latitude') <span class="error-text">{{ $message }}</span> @enderror
                </div>
                <div class="form-col">
                    <label for="longitude">Longitude</label>
                    <input type="text" id="longitude" name="longitude" class="form-control" inputmode="decimal"
                           placeholder="Contoh: 101.4637467" value="{{ old('longitude', $edit->longitude ?? '') }}">
                    <span id="longitude-warning" class="error-text" style="display:none;">Longitude hanya boleh berisi angka, contoh: 101.4637467 (antara -180 sampai 180).</span>
                    @error('longitude') <span class="error-text">{{ $message }}</span> @enderror
                </div>
            </div>
            <small class="help-text">Koordinat akan terisi otomatis jika GPS berhasil mendapatkan lokasi.</small>
        </div>

        <div class="info-box">
            <div class="info-title"><i class="bi bi-info-circle"></i> Informasi</div>
            <div class="info-text">Pastikan titik koordinat menunjukkan lokasi bangunan atau fasilitas yang sebenarnya, bukan lokasi tempat Anda mengisi formulir.</div>
        </div>

        <button type="submit" class="btn-primary-full">
            <i class="bi bi-save"></i> Simpan Data Fasilitas
        </button>
        <a href="{{ route('fasilitas.index') }}" class="btn-outline-full">Batal</a>
    </form>
</div>

{{-- Daftar fasilitas --}}
<div class="panel">
    <div class="list-head">
        <div>
            <h3 class="list-title">Daftar Fasilitas</h3>
            <p class="panel-desc">Seluruh fasilitas yang sudah tercatat di sistem.</p>
        </div>
        <span class="count-badge">{{ $fasilitas->count() }} fasilitas</span>
    </div>

    <div class="table-wrap">
        <table class="table-plain">
            <thead>
                <tr>
                    <th>NO</th>
                    <th>NAMA</th>
                    <th>JENIS</th>
                    <th>WILAYAH</th>
                    <th>KOORDINAT</th>
                    <th>AKSI</th>
                </tr>
            </thead>
            <tbody>
                @forelse($fasilitas as $i => $f)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $f->nama }}</td>
                    <td><span class="badge-jenis">{{ $f->jenis }}</span></td>
                    <td>{{ $f->wilayah->nama ?? '-' }}</td>
                    <td>
                        @if($f->latitude !== null && $f->longitude !== null)
                            {{ $f->latitude }}, {{ $f->longitude }}
                        @else
                            -
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('fasilitas.edit', $f->id) }}" class="btn-ubah"><i class="bi bi-pencil-square"></i> Ubah</a>
                        <form action="{{ route('fasilitas.destroy', $f->id) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Hapus fasilitas ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-hapus"><i class="bi bi-trash"></i> Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" style="text-align:center;color:#666;">Belum ada data fasilitas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
    (function () {
        const form = document.getElementById('form-fasilitas');
        const lat = document.getElementById('latitude');
        const lng = document.getElementById('longitude');
        const latWarn = document.getElementById('latitude-warning');
        const lngWarn = document.getElementById('longitude-warning');
        const btn = document.getElementById('btn-gps');
        const status = document.getElementById('gps-status');

        // Angka desimal dengan titik, boleh diawali minus. Kosong dianggap valid.
        function validAngka(nilai, min, max) {
            if (nilai.trim() === '') return true;
            if (!/^-?\d+(\.\d+)?$/.test(nilai.trim())) return false;
            const n = parseFloat(nilai);
            return n >= min && n <= max;
        }

        function cek(input, warn, min, max) {
            const ok = validAngka(input.value, min, max);
            warn.style.display = ok ? 'none' : 'block';
            input.style.borderColor = ok ? '' : '#dc2626';
            return ok;
        }

        lat.addEventListener('input', () => cek(lat, latWarn, -90, 90));
        lng.addEventListener('input', () => cek(lng, lngWarn, -180, 180));

        form.addEventListener('submit', function (e) {
            const a = cek(lat, latWarn, -90, 90);
            const b = cek(lng, lngWarn, -180, 180);
            if (!a || !b) {
                e.preventDefault();
                (a ? lng : lat).focus();
            }
        });

        function tampilStatus(teks, warna) {
            status.textContent = teks;
            status.style.color = warna;
            status.style.display = 'block';
        }

        btn.addEventListener('click', function () {
            if (!navigator.geolocation) {
                tampilStatus('Browser ini tidak mendukung GPS.', '#dc2626');
                return;
            }
            btn.disabled = true;
            tampilStatus('Sedang mengambil lokasi...', '#2563eb');

            navigator.geolocation.getCurrentPosition(
                function (pos) {
                    lat.value = pos.coords.latitude.toFixed(7);
                    lng.value = pos.coords.longitude.toFixed(7);
                    cek(lat, latWarn, -90, 90);
                    cek(lng, lngWarn, -180, 180);
                    tampilStatus('Lokasi berhasil diambil (akurasi sekitar ' + Math.round(pos.coords.accuracy) + ' meter).', '#166534');
                    btn.disabled = false;
                },
                function (err) {
                    const pesan = {
                        1: 'Izin lokasi ditolak. Izinkan akses lokasi di browser, lalu coba lagi.',
                        2: 'Lokasi tidak dapat ditentukan. Pastikan GPS atau internet aktif.',
                        3: 'Waktu pengambilan lokasi habis. Coba lagi.'
                    };
                    tampilStatus(pesan[err.code] || 'Gagal mengambil lokasi.', '#dc2626');
                    btn.disabled = false;
                },
                { enableHighAccuracy: true, timeout: 15000, maximumAge: 0 }
            );
        });
    })();
</script>
@endsection