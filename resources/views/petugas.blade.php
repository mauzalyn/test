{{-- resources/views/petugas.blade.php --}}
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

    .section-head { display:flex; gap:12px; align-items:center; margin:8px 0 16px; }
    .step-badge { width:32px; height:32px; border-radius:8px; display:grid; place-items:center; color:#fff; background:#2563eb; }
    .section-title { font-weight:700; color:#0a2a5e; }

    .form-row { display:flex; gap:20px; flex-wrap:wrap; margin-bottom:16px; }
    .form-col { flex:1; min-width:260px; }
    .form-col label { font-weight:600; display:block; margin-bottom:2px; }
    .form-control, .form-select { width:100%; padding:10px 12px; border:1px solid #dbe4f3; border-radius:10px; background:#fff; font-size:14px; }
    .form-control:focus, .form-select:focus { outline:none; border-color:#2563eb; box-shadow:0 0 0 3px rgba(37,99,235,.15); }
    .help-text { display:block; margin-top:4px; font-size:12px; color:#666; }
    .help-top { margin:0 0 6px; }
    .text-danger { color:#dc2626; }
    .error-text { color:#dc2626; font-size:12px; margin-top:4px; display:block; }

    .info-box { background:#e8f2ff; border-radius:10px; padding:12px 16px; margin:8px 0 16px; }
    .info-title { font-weight:600; color:#0a2a5e; display:flex; align-items:center; gap:6px; }
    .info-text { font-size:12px; color:#2563eb; margin-top:4px; }

    .btn-primary-full { width:100%; padding:12px; border:0; border-radius:10px; color:#fff; font-weight:600; cursor:pointer; background:linear-gradient(135deg,#2f80ff,#0050c8); }
    .btn-outline-full { display:block; width:100%; margin-top:10px; padding:12px; text-align:center; border:1px solid #dbe4f3; border-radius:10px; color:#0050c8; text-decoration:none; background:#fff; }

    .list-head { display:flex; justify-content:space-between; align-items:flex-start; gap:12px; }
    .list-title { font-size:16px; font-weight:700; margin:0; color:#0a2a5e; }
    .count-badge { background:#eaf2ff; color:#2563eb; font-size:12px; padding:4px 10px; border-radius:999px; white-space:nowrap; }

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
        <div class="stat-icon"><i class="bi bi-people"></i></div>
        <div class="stat-number">{{ $petugas->count() }}</div>
        <div class="stat-label">Total petugas</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><i class="bi bi-geo-alt"></i></div>
        <div class="stat-number">{{ $petugas->whereNotNull('wilayah_id')->count() }} dari {{ $petugas->count() }}</div>
        <div class="stat-label">Sudah punya wilayah tugas</div>
    </div>
</div>

{{-- Form input --}}
<div class="panel">
    <h2 class="panel-title">{{ $edit ? 'Ubah Data Petugas' : 'Input Data Petugas' }}</h2>
    <p class="panel-desc">Daftarkan petugas yang bertanggung jawab dalam pemantauan dan pelaporan kondisi banjir di wilayah tugasnya.</p>
    <hr>

    <form action="{{ $edit ? route('petugas.update', $edit->id) : route('petugas.store') }}" method="POST">
        @csrf
        @if($edit) @method('PUT') @endif

        <div class="section-head">
            <span class="step-badge"><i class="bi bi-person"></i></span>
            <div class="section-title">Informasi Identitas Petugas</div>
        </div>

        <div class="form-row">
            <div class="form-col">
                <label for="nama">Nama lengkap petugas <span class="text-danger">*</span></label>
                <small class="help-text help-top">Masukkan nama lengkap petugas sesuai identitas resmi.</small>
                <input type="text" id="nama" name="nama" class="form-control"
                       placeholder="Contoh: Ahmad Fauzi" value="{{ old('nama', $edit->nama ?? '') }}">
                @error('nama') <span class="error-text">{{ $message }}</span> @enderror
            </div>

            <div class="form-col">
    <label for="telepon">Nomor telepon aktif <span class="text-danger">*</span></label>
    <small class="help-text help-top">Masukkan nomor HP yang dapat dihubungi untuk keperluan koordinasi dan pelaporan kejadian banjir.</small>
    <input type="text" id="telepon" name="telepon" class="form-control"
           inputmode="numeric" maxlength="15"
           placeholder="Contoh: 081234567890" value="{{ old('telepon', $edit->telepon ?? '') }}">
    <span id="telepon-warning" class="error-text" style="display:none;">
        Nomor telepon hanya boleh berisi angka, tidak boleh ada huruf atau simbol.
    </span>
    <small class="help-text">Gunakan nomor yang masih aktif dan dapat menerima panggilan atau pesan.</small>
    @error('telepon') <span class="error-text">{{ $message }}</span> @enderror
</div>
        </div>

        <div class="form-row">
            <div class="form-col">
                <label for="wilayah_id">Wilayah tugas <span class="text-danger">*</span></label>
                <small class="help-text help-top">Pilih desa atau kelurahan yang menjadi tanggung jawab petugas.</small>
                <select id="wilayah_id" name="wilayah_id" class="form-select">
                    <option value="">Pilih wilayah tugas...</option>
                    @foreach($wilayahs as $w)
                        <option value="{{ $w->id }}" @selected(old('wilayah_id', $edit->wilayah_id ?? '') == $w->id)>
                            {{ $w->nama }}
                        </option>
                    @endforeach
                </select>
                @error('wilayah_id') <span class="error-text">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="info-box">
            <div class="info-title"><i class="bi bi-info-circle"></i> Informasi</div>
            <div class="info-text">Pastikan data petugas benar agar memudahkan koordinasi ketika terjadi banjir di wilayah tugasnya.</div>
        </div>

        <button type="submit" class="btn-primary-full">
            <i class="bi bi-save"></i> Simpan Data Petugas
        </button>
        <a href="{{ route('petugas.index') }}" class="btn-outline-full">Batal</a>
    </form>
</div>

{{-- Daftar petugas --}}
<div class="panel">
    <div class="list-head">
        <div>
            <h3 class="list-title">Daftar Petugas</h3>
            <p class="panel-desc">Seluruh petugas yang sudah tercatat di sistem.</p>
        </div>
        <span class="count-badge">{{ $petugas->count() }} petugas</span>
    </div>

    <div class="table-wrap">
        <table class="table-plain">
            <thead>
                <tr>
                    <th>NO</th>
                    <th>NAMA</th>
                    <th>TELEPON</th>
                    <th>WILAYAH</th>
                    <th>AKSI</th>
                </tr>
            </thead>
            <tbody>
                @forelse($petugas as $i => $p)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $p->nama }}</td>
                    <td>{{ $p->telepon }}</td>
                    <td>{{ $p->wilayah->nama ?? '-' }}</td>
                    <td>
                        <a href="{{ route('petugas.edit', $p->id) }}" class="btn-ubah"><i class="bi bi-pencil-square"></i> Ubah</a>
                        <form action="{{ route('petugas.destroy', $p->id) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Hapus petugas ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-hapus"><i class="bi bi-trash"></i> Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" style="text-align:center;color:#666;">Belum ada data petugas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<script>
    (function () {
        const input = document.getElementById('telepon');
        const warning = document.getElementById('telepon-warning');
        const form = input.closest('form');

        // huruf atau simbol selain angka (tanda + hanya boleh di awal)
        function tidakValid(nilai) {
            return /[^0-9+]/.test(nilai) || /.\+/.test(nilai);
        }

        function cek() {
            const salah = tidakValid(input.value);
            warning.style.display = salah ? 'block' : 'none';
            input.style.borderColor = salah ? '#dc2626' : '';
            return !salah;
        }

        input.addEventListener('input', cek);

        form.addEventListener('submit', function (e) {
            if (!cek()) {
                e.preventDefault();
                input.focus();
            }
        });

        cek();
    })();
</script>
@endsection