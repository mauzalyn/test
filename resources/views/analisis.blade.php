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
    #skor-note { font-size:12px; color:#b45309; margin-top:4px; display:none; }

    /* Skala penilaian */
    .skala-box { border:1px solid #e6ecf5; border-radius:12px; padding:16px; margin-bottom:16px; background:#fbfcff; }
    .skala-title { font-weight:700; color:#0a2a5e; margin-bottom:10px; }
    .skala-grid { display:grid; grid-template-columns:repeat(5,1fr); gap:10px; }
    .skala-card { border:2px solid transparent; border-radius:10px; padding:12px 6px; text-align:center; cursor:pointer; background:var(--bg); color:var(--fg); transition:.15s; }
    .skala-card:hover { transform:translateY(-2px); }
    .skala-card.aktif { border-color:var(--fg); box-shadow:0 0 0 3px rgba(37,99,235,.12); }
    .skala-card .angka { font-size:20px; font-weight:700; }
    .skala-card .teks { font-size:11px; }
    .s1 { --bg:#e3f6ef; --fg:#0f766e; }
    .s2 { --bg:#e8f4e5; --fg:#3f7d20; }
    .s3 { --bg:#fff7d6; --fg:#b45309; }
    .s4 { --bg:#ffe8d6; --fg:#c2410c; }
    .s5 { --bg:#fde2e4; --fg:#b91c1c; }

    .info-box { background:#e8f2ff; border-radius:10px; padding:12px 16px; margin:8px 0 16px; }
    .info-title { font-weight:600; color:#0a2a5e; display:flex; align-items:center; gap:6px; }
    .info-text { font-size:12px; color:#2563eb; margin-top:4px; }

    .btn-primary-full { width:100%; padding:12px; border:0; border-radius:10px; color:#fff; font-weight:600; cursor:pointer; background:linear-gradient(135deg,#2f80ff,#0050c8); }
    .btn-outline-full { display:block; width:100%; margin-top:10px; padding:12px; text-align:center; border:1px solid #dbe4f3; border-radius:10px; color:#0050c8; text-decoration:none; background:#fff; }

    .langkah { display:flex; justify-content:space-between; align-items:center; gap:16px; flex-wrap:wrap; }
    .btn-proses { padding:10px 20px; border:0; border-radius:10px; color:#fff; font-weight:600; cursor:pointer; background:linear-gradient(135deg,#2f80ff,#0050c8); }

    .list-head { display:flex; justify-content:space-between; align-items:flex-start; gap:12px; }
    .list-title { font-size:16px; font-weight:700; margin:0; color:#0a2a5e; }
    .count-badge { background:#eaf2ff; color:#2563eb; font-size:12px; padding:4px 10px; border-radius:999px; white-space:nowrap; }
    .badge-skor { display:inline-block; min-width:28px; text-align:center; font-weight:700; border-radius:8px; padding:3px 8px; background:var(--bg); color:var(--fg); }

    .table-wrap { overflow-x:auto; }
    .table-plain { width:100%; margin-top:12px; border-collapse:collapse; }
    .table-plain th { font-size:12px; color:#666; text-align:left; padding:8px; }
    .table-plain td { padding:10px 8px; border-top:1px solid #eef1f6; font-size:14px; }
    .btn-ubah { border:0; border-radius:8px; padding:6px 12px; color:#fff; font-size:13px; cursor:pointer; background:#f59e0b; }
    .alert { padding:12px 16px; border-radius:10px; margin-bottom:16px; font-size:14px; }
    .alert-success { background:#e7f8ee; color:#166534; }
    .alert-danger { background:#fde2e4; color:#b91c1c; }

    @media (max-width:640px) { .stat-grid { grid-template-columns:1fr; } .skala-grid { grid-template-columns:repeat(3,1fr); } }
</style>

@php
    $labelSkor = [1 => 'Sangat rendah', 2 => 'Rendah', 3 => 'Sedang', 4 => 'Tinggi', 5 => 'Sangat tinggi'];
    $targetSkor = $wilayahs->count() * $parameters->count();
    $wilayahLengkap = $nilais->groupBy('wilayah_id')->filter(fn($g) => $g->count() >= $parameters->count() && $parameters->count() > 0)->count();
@endphp

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

{{-- Kartu statistik --}}
<div class="stat-grid">
    <div class="stat-card">
        <div class="stat-icon"><i class="bi bi-clipboard-data"></i></div>
        <div class="stat-number">{{ $nilais->count() }} dari {{ $targetSkor }}</div>
        <div class="stat-label">Skor yang sudah diisi</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><i class="bi bi-check2-square"></i></div>
        <div class="stat-number">{{ $wilayahLengkap }} dari {{ $wilayahs->count() }}</div>
        <div class="stat-label">Wilayah dengan skor lengkap</div>
    </div>
</div>

{{-- Form input skor --}}
<div class="panel" id="form-skor-panel">
    <h2 class="panel-title">Input Skor Parameter</h2>
    <p class="panel-desc">Berikan skor 1 sampai 5 pada setiap parameter untuk menilai tingkat kerawanan banjir di tiap wilayah. Tanda <span class="text-danger">*</span> wajib diisi.</p>
    <hr>

    <form id="form-skor" action="{{ route('analisis.nilai') }}" method="POST">
        @csrf

        {{-- Bagian 1 --}}
        <div class="section-head">
            <span class="step-badge">1</span>
            <div>
                <div class="section-title">Pilih Wilayah dan Parameter</div>
                <div class="section-sub">Tentukan wilayah dan faktor yang akan dinilai.</div>
            </div>
        </div>

        <div class="form-row">
            <div class="form-col">
                <label for="wilayah_id">Wilayah yang dinilai <span class="text-danger">*</span></label>
                <small class="help-text help-top">Pilih desa atau kelurahan yang akan diberikan penilaian.</small>
                <select id="wilayah_id" name="wilayah_id" class="form-select">
                    <option value="">Pilih wilayah...</option>
                    @foreach($wilayahs as $w)
                        <option value="{{ $w->id }}" @selected(old('wilayah_id') == $w->id)>{{ $w->nama }}</option>
                    @endforeach
                </select>
                @error('wilayah_id') <span class="error-text">{{ $message }}</span> @enderror
            </div>

            <div class="form-col">
                <label for="parameter_id">Parameter penilaian <span class="text-danger">*</span></label>
                <small class="help-text help-top">Pilih faktor kerawanan yang akan dinilai untuk wilayah tersebut.</small>
                <select id="parameter_id" name="parameter_id" class="form-select">
                    <option value="">Pilih parameter...</option>
                    @foreach($parameters as $p)
                        <option value="{{ $p->id }}" @selected(old('parameter_id') == $p->id)>{{ $p->nama }}</option>
                    @endforeach
                </select>
                @error('parameter_id') <span class="error-text">{{ $message }}</span> @enderror
            </div>
        </div>

        {{-- Bagian 2 --}}
        <div class="section-head">
            <span class="step-badge">2</span>
            <div>
                <div class="section-title">Berikan Skor Penilaian</div>
                <div class="section-sub">Tentukan skor berdasarkan kondisi parameter di wilayah yang dipilih.</div>
            </div>
        </div>

        <div class="skala-box">
            <div class="skala-title">Skala penilaian</div>
            <div class="skala-grid">
                @foreach($labelSkor as $angka => $teks)
                    <div class="skala-card s{{ $angka }}" data-skor="{{ $angka }}">
                        <div class="angka">{{ $angka }}</div>
                        <div class="teks">{{ $teks }}</div>
                    </div>
                @endforeach
            </div>
            <small class="help-text">Ilustrasi skala penilaian. Arti dan arah skor harus disesuaikan dengan karakteristik masing-masing parameter.</small>
        </div>

        <div class="form-row">
            <div class="form-col">
                <label for="skor">Skor parameter <span class="text-danger">*</span></label>
                <small class="help-text help-top">Pilih skor berdasarkan hasil penilaian atau klik salah satu kartu skala di atas.</small>
                <select id="skor" name="skor" class="form-select">
                    <option value="">Pilih skor berdasarkan hasil penilaian...</option>
                    @foreach($labelSkor as $angka => $teks)
                        <option value="{{ $angka }}" @selected(old('skor') == $angka)>{{ $angka }} - {{ $teks }}</option>
                    @endforeach
                </select>
                <span id="skor-note">Skor untuk kombinasi ini sudah pernah diisi. Menyimpan akan memperbarui skor tersebut.</span>
                @error('skor') <span class="error-text">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="info-box">
            <div class="info-title"><i class="bi bi-info-circle"></i> Petunjuk penilaian</div>
            <div class="info-text">Berikan skor sesuai data, hasil pengamatan, atau klasifikasi parameter yang digunakan. Jangan menentukan skor hanya berdasarkan perkiraan.</div>
        </div>

        <button type="submit" class="btn-primary-full">
            <i class="bi bi-save"></i> Simpan Skor
        </button>
        <a href="{{ route('analisis.index') }}" class="btn-outline-full">Batal</a>
    </form>

    <hr style="margin-top:24px;">

    {{-- Langkah selanjutnya --}}
    <div class="langkah">
        <div>
            <div class="section-title">Langkah selanjutnya</div>
            <div class="section-title" style="margin-top:6px;"><i class="bi bi-gear"></i> Proses Analisis</div>
            <small class="help-text">Setelah seluruh parameter pada wilayah yang diperlukan memiliki skor, jalankan proses analisis untuk menghasilkan tingkat kerawanan banjir.</small>
        </div>
        <form action="{{ route('analisis.proses') }}" method="POST"
              onsubmit="return confirm('Jalankan proses analisis sekarang?')">
            @csrf
            <button type="submit" class="btn-proses"><i class="bi bi-play-fill"></i> Proses analisis</button>
        </form>
    </div>
</div>

{{-- Daftar skor --}}
<div class="panel">
    <div class="list-head">
        <div>
            <h3 class="list-title">Daftar Skor Parameter</h3>
            <p class="panel-desc">Seluruh skor yang sudah tercatat. Klik Ubah untuk memperbarui skor.</p>
        </div>
        <span class="count-badge">{{ $nilais->count() }} skor</span>
    </div>

    <div class="table-wrap">
        <table class="table-plain">
            <thead>
                <tr><th>NO</th><th>WILAYAH</th><th>PARAMETER</th><th>SKOR</th><th>AKSI</th></tr>
            </thead>
            <tbody>
                @forelse($nilais as $i => $n)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $n->wilayah->nama ?? '-' }}</td>
                    <td>{{ $n->parameter->nama ?? '-' }}</td>
                    <td>
                        <span class="badge-skor s{{ $n->skor }}">{{ $n->skor }}</span>
                        <small class="help-text" style="display:inline;margin-left:6px;">{{ $labelSkor[$n->skor] ?? '' }}</small>
                    </td>
                    <td>
                        <button type="button" class="btn-ubah"
                                data-wilayah="{{ $n->wilayah_id }}"
                                data-parameter="{{ $n->parameter_id }}"
                                data-skor="{{ $n->skor }}">
                            <i class="bi bi-pencil-square"></i> Ubah
                        </button>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" style="text-align:center;color:#666;">Belum ada skor yang diisi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Hasil analisis --}}
<div class="panel">
    <div class="list-head">
        <div>
            <h3 class="list-title">Hasil Analisis Kerawanan Banjir</h3>
            <p class="panel-desc">Tingkat kerawanan tiap wilayah setelah proses analisis dijalankan.</p>
        </div>
        <span class="count-badge">{{ $hasil->count() }} wilayah</span>
    </div>

    <div class="table-wrap">
        <table class="table-plain">
            <thead>
                <tr><th>NO</th><th>WILAYAH</th><th>SKOR AKHIR</th><th>KATEGORI</th><th>DIPROSES</th></tr>
            </thead>
            <tbody>
                @forelse($hasil as $i => $h)
                @php
                    $namaKategori = strtolower($h->kategori->nama ?? '');
                    $kelasKategori = match (true) {
                        str_contains($namaKategori, 'sangat rendah') => 's1',
                        str_contains($namaKategori, 'sangat tinggi') => 's5',
                        str_contains($namaKategori, 'rendah') => 's2',
                        str_contains($namaKategori, 'tinggi') => 's4',
                        default => 's3',
                    };
                @endphp
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $h->wilayah->nama ?? '-' }}</td>
                    <td>{{ number_format($h->total_skor, 2) }}</td>
                    <td><span class="badge-skor {{ $kelasKategori }}" style="padding:3px 12px;">{{ $h->kategori->nama ?? '-' }}</span></td>
                    <td>{{ $h->updated_at?->format('d/m/Y H:i') }}</td>
                </tr>
                @empty
                <tr><td colspan="5" style="text-align:center;color:#666;">Belum ada hasil. Isi skor, lalu klik Proses analisis.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
    (function () {
        const wilayah = document.getElementById('wilayah_id');
        const parameter = document.getElementById('parameter_id');
        const skor = document.getElementById('skor');
        const note = document.getElementById('skor-note');
        const kartu = document.querySelectorAll('.skala-card');
        const form = document.getElementById('form-skor');

        // Peta skor yang sudah ada: "wilayahId_parameterId" => skor
        const dataNilai = @json($nilais->mapWithKeys(fn($n) => [$n->wilayah_id . '_' . $n->parameter_id => $n->skor]));

        function tandaiKartu() {
            kartu.forEach(k => k.classList.toggle('aktif', k.dataset.skor === skor.value));
        }

        function cekSudahAda(isiOtomatis) {
            const kunci = wilayah.value + '_' + parameter.value;
            const ada = wilayah.value && parameter.value && dataNilai[kunci] !== undefined;
            note.style.display = ada ? 'block' : 'none';
            if (ada && isiOtomatis) {
                skor.value = dataNilai[kunci];
                tandaiKartu();
            }
        }

        kartu.forEach(k => k.addEventListener('click', function () {
            skor.value = k.dataset.skor;
            tandaiKartu();
        }));

        skor.addEventListener('change', tandaiKartu);
        wilayah.addEventListener('change', () => cekSudahAda(true));
        parameter.addEventListener('change', () => cekSudahAda(true));

        document.querySelectorAll('.btn-ubah').forEach(function (tombol) {
            tombol.addEventListener('click', function () {
                wilayah.value = tombol.dataset.wilayah;
                parameter.value = tombol.dataset.parameter;
                skor.value = tombol.dataset.skor;
                tandaiKartu();
                cekSudahAda(false);
                document.getElementById('form-skor-panel').scrollIntoView({ behavior: 'smooth' });
            });
        });

        form.addEventListener('submit', function (e) {
            if (!wilayah.value || !parameter.value || !skor.value) {
                e.preventDefault();
                alert('Wilayah, parameter, dan skor wajib diisi.');
            }
        });

        tandaiKartu();
        cekSudahAda(false);
    })();
</script>
@endsection