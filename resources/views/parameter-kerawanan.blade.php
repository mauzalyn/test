{{-- resources/views/parameter-kerawanan.blade.php --}}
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
    .form-control { width:100%; padding:10px 12px; border:1px solid #dbe4f3; border-radius:10px; background:#fff; font-size:14px; }
    .form-control:focus { outline:none; border-color:#2563eb; box-shadow:0 0 0 3px rgba(37,99,235,.15); }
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
    .badge-ok { background:#e7f8ee; color:#166534; font-size:12px; padding:3px 10px; border-radius:999px; }
    .badge-warn { background:#fff4e0; color:#b45309; font-size:12px; padding:3px 10px; border-radius:999px; }

    .table-wrap { overflow-x:auto; }
    .table-plain { width:100%; margin-top:12px; border-collapse:collapse; }
    .table-plain th { font-size:12px; color:#666; text-align:left; padding:8px; }
    .table-plain td { padding:10px 8px; border-top:1px solid #eef1f6; font-size:14px; }
    .table-plain tfoot td { font-weight:700; color:#0a2a5e; }
    .btn-ubah, .btn-hapus { border:0; border-radius:8px; padding:6px 12px; color:#fff; font-size:13px; text-decoration:none; cursor:pointer; display:inline-block; }
    .btn-ubah { background:#f59e0b; }
    .btn-hapus { background:#dc2626; }
    .d-inline { display:inline; }
    .alert-success { background:#e7f8ee; color:#166534; padding:12px 16px; border-radius:10px; margin-bottom:16px; font-size:14px; }

    @media (max-width:640px) { .stat-grid { grid-template-columns:1fr; } }
</style>

@php
    $totalBobot = round($parameters->sum('bobot'), 2);
    $lengkap = abs($totalBobot - 1) < 0.001;
@endphp

@if(session('success'))
    <div class="alert-success">{{ session('success') }}</div>
@endif

{{-- Kartu statistik --}}
<div class="stat-grid">
    <div class="stat-card">
        <div class="stat-icon"><i class="bi bi-sliders"></i></div>
        <div class="stat-number">{{ $parameters->count() }}</div>
        <div class="stat-label">Total parameter</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><i class="bi bi-percent"></i></div>
        <div class="stat-number">{{ number_format($totalBobot, 2) }}</div>
        <div class="stat-label">
            Total bobot
            <span class="{{ $lengkap ? 'badge-ok' : 'badge-warn' }}">{{ $lengkap ? 'Sudah 1,00' : 'Belum 1,00' }}</span>
        </div>
    </div>
</div>

{{-- Form input --}}
<div class="panel">
    <h2 class="panel-title">{{ $edit ? 'Ubah Parameter Kerawanan Banjir' : 'Input Parameter Kerawanan Banjir' }}</h2>
    <p class="panel-desc">Tambahkan faktor-faktor yang digunakan untuk menentukan tingkat kerawanan banjir melalui proses analisis SIG. Tanda <span class="text-danger">*</span> wajib diisi.</p>
    <hr>

    <form id="form-parameter" action="{{ $edit ? route('parameter-kerawanan.update', $edit->id) : route('parameter-kerawanan.store') }}" method="POST">
        @csrf
        @if($edit) @method('PUT') @endif

        {{-- Bagian 1 --}}
        <div class="section-head">
            <span class="step-badge">1</span>
            <div>
                <div class="section-title">Informasi Parameter</div>
                <div class="section-sub">Faktor yang dipakai dalam analisis kerawanan.</div>
            </div>
        </div>

        <div class="form-row">
            <div class="form-col">
                <label for="nama">Nama parameter <span class="text-danger">*</span></label>
                <small class="help-text help-top">Masukkan nama faktor yang digunakan untuk menganalisis tingkat kerawanan banjir.</small>
                <input type="text" id="nama" name="nama" class="form-control"
                       placeholder="Contoh: Curah Hujan" value="{{ old('nama', $edit->nama ?? '') }}">
                <small class="help-text">Contoh lainnya: ketinggian wilayah, kemiringan lereng, dan jarak dari sungai.</small>
                @error('nama') <span class="error-text">{{ $message }}</span> @enderror
            </div>
        </div>

        {{-- Bagian 2 --}}
        <div class="section-head">
            <span class="step-badge">2</span>
            <div>
                <div class="section-title">Nilai Bobot Parameter</div>
                <div class="section-sub">Tingkat pengaruh parameter dalam perhitungan.</div>
            </div>
        </div>

        <div class="form-row">
            <div class="form-col">
                <label for="bobot">Bobot parameter <span class="text-danger">*</span></label>
                <small class="help-text help-top">Masukkan nilai bobot yang menunjukkan tingkat pengaruh atau kepentingan parameter dalam perhitungan kerawanan banjir.</small>
                <input type="text" id="bobot" name="bobot" class="form-control" inputmode="decimal"
                       placeholder="Contoh: 0.30" value="{{ old('bobot', $edit->bobot ?? '') }}">
                <span id="bobot-warning" class="error-text" style="display:none;">
                    Bobot hanya boleh berisi angka antara 0 sampai 1, contoh: 0.30.
                </span>
                @error('bobot') <span class="error-text">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="info-box">
            <div class="info-title"><i class="bi bi-info-circle"></i> Informasi bobot</div>
            <div class="info-text">Nilai bobot harus mengikuti metode pembobotan yang digunakan dalam penelitian atau analisis SIG. Pastikan seluruh bobot memenuhi ketentuan metode tersebut.</div>
        </div>

        <button type="submit" class="btn-primary-full">
            <i class="bi bi-save"></i> Simpan Parameter
        </button>
        <a href="{{ route('parameter-kerawanan.index') }}" class="btn-outline-full">Batal</a>
    </form>
</div>

{{-- Daftar parameter --}}
<div class="panel">
    <div class="list-head">
        <div>
            <h3 class="list-title">Daftar Parameter Kerawanan</h3>
            <p class="panel-desc">Seluruh parameter yang digunakan dalam analisis.</p>
        </div>
        <span class="count-badge">{{ $parameters->count() }} parameter</span>
    </div>

    <div class="table-wrap">
        <table class="table-plain">
            <thead>
                <tr><th>NO</th><th>NAMA PARAMETER</th><th>BOBOT</th><th>AKSI</th></tr>
            </thead>
            <tbody>
                @forelse($parameters as $i => $p)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $p->nama }}</td>
                    <td>{{ rtrim(rtrim(number_format($p->bobot, 2, '.', ''), '0'), '.') }}</td>
                    <td>
                        <a href="{{ route('parameter-kerawanan.edit', $p->id) }}" class="btn-ubah"><i class="bi bi-pencil-square"></i> Ubah</a>
                        <form action="{{ route('parameter-kerawanan.destroy', $p->id) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Hapus parameter ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-hapus"><i class="bi bi-trash"></i> Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" style="text-align:center;color:#666;">Belum ada parameter.</td></tr>
                @endforelse
            </tbody>
            @if($parameters->count())
            <tfoot>
                <tr><td></td><td>Total bobot</td><td>{{ number_format($totalBobot, 2) }}</td><td></td></tr>
            </tfoot>
            @endif
        </table>
    </div>
</div>

<script>
    (function () {
        const form = document.getElementById('form-parameter');
        const input = document.getElementById('bobot');
        const warning = document.getElementById('bobot-warning');

        // Angka desimal (titik atau koma), nilai 0 sampai 1. Kosong dianggap valid di sini.
        function valid(nilai) {
            const v = nilai.trim().replace(',', '.');
            if (v === '') return true;
            if (!/^\d+(\.\d+)?$/.test(v)) return false;
            const n = parseFloat(v);
            return n >= 0 && n <= 1;
        }

        function cek() {
            const ok = valid(input.value);
            warning.style.display = ok ? 'none' : 'block';
            input.style.borderColor = ok ? '' : '#dc2626';
            return ok;
        }

        input.addEventListener('input', cek);
        form.addEventListener('submit', function (e) {
            if (!cek()) { e.preventDefault(); input.focus(); }
        });
        cek();
    })();
</script>
@endsection