@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.css">

<style>
    .panel { background:#fff; border:1px solid #d5e0f3; border-radius:12px; padding:24px; margin-bottom:16px; color:#0b2454; }
    .panel-head { display:flex; gap:18px; align-items:center; margin-bottom:18px; }
    .panel-head > i { width:64px; height:64px; flex:none; border-radius:50%; background:#dceaff; color:#0860c8; font-size:28px; display:grid; place-items:center; }
    .panel-head h2 { margin:0; font-size:22px; font-weight:700; }
    .panel-head p { margin:2px 0 0; font-size:14px; }

    .filter-row { display:flex; gap:48px; row-gap:16px; flex-wrap:wrap; margin-bottom:18px; }
    .filter-col { flex:1; min-width:240px; }
    .filter-col label { font-weight:600; display:block; margin-bottom:6px; }
    .input-wrap { position:relative; }
    .input-wrap i { position:absolute; right:14px; top:50%; transform:translateY(-50%); pointer-events:none; }
    .form-control { width:100%; padding:10px 40px 10px 16px; border:1px solid #c9d6ee; border-radius:8px; background:#fff; font-size:14px; }
    .form-control:focus { outline:none; border-color:#0860c8; box-shadow:0 0 0 3px rgba(8,96,200,.15); }
    .error-text { color:#dc2626; font-size:12px; margin-top:4px; display:block; }

    .btn-row { display:flex; gap:20px; flex-wrap:wrap; }
    .btn-lap { padding:11px 34px; border:1px solid #0860c8; border-radius:8px; background:#fff; color:#0b2454; font-weight:600; cursor:pointer; }
    .btn-lap.utama { background:#0860c8; color:#fff; }

    .info-box { display:flex; gap:18px; align-items:center; background:#dceaff; color:#0a4a9e; }
    .info-box > i { font-size:34px; color:#0860c8; }
    .info-box h2 { margin:0; font-size:18px; font-weight:700; }
    .info-box p { margin:2px 0 0; font-size:14px; }

    /* Dokumen laporan */
    #laporan { padding:20px; }
    .lap-hero { color:#fff; padding:20px 30px; border-radius:10px 10px 0 0; display:flex; justify-content:space-between; align-items:center; gap:16px; flex-wrap:wrap;
        background:radial-gradient(120% 100% at 80% 130%,#0398d8 55%,transparent 56%),linear-gradient(100deg,#005b8c,#0387c4); }
    .lap-hero h1 { margin:4px 0 0; font-size:38px; line-height:1.05; font-weight:700; color:#fff; }
    .lap-meta { font-size:14px; line-height:2.2; }
    .lap-title { margin:22px 0 10px; font-size:19px; font-weight:700; }
    .lap-title i { color:#0860c8; margin-right:10px; }

    .lap-stats { display:grid; grid-template-columns:repeat(auto-fit,minmax(190px,1fr)); gap:16px; margin-top:14px; }
    .lap-stat { display:flex; gap:14px; align-items:center; padding:16px; border:1px solid #d5e0f3; border-radius:10px; background:#f4f8ff; font-size:14px; }
    .lap-stat > i { width:52px; height:52px; flex:none; border-radius:50%; background:var(--w); color:#fff; font-size:23px; display:grid; place-items:center; }
    .lap-stat strong { display:block; font-size:26px; line-height:1.2; }
    .lap-stat small { display:block; color:#4b5b6b; }

    .lap-scroll { overflow-x:auto; }
    .lap-table { width:100%; border-collapse:collapse; text-align:center; font-size:14px; }
    .lap-table th { background:#173d70; color:#fff; }
    .lap-table th, .lap-table td { padding:11px; border:1px solid #d5e0f3; }

    .lap-extra { display:grid; grid-template-columns:repeat(auto-fit,minmax(260px,1fr)); gap:24px; font-size:14px; }
    .sering-row { display:flex; justify-content:space-between; padding:5px 0; border-bottom:1px solid #e2ebf3; }
    .sebaran { display:flex; gap:18px; align-items:center; }
    .pie { width:110px; height:110px; flex:none; border-radius:50%; }
    .legend { list-style:none; padding:0; margin:0; }
    .dot { width:10px; height:10px; margin-right:8px; border-radius:50%; display:inline-block; }

    @media print {
        @page { margin:10mm; }
        body * { visibility:hidden; }
        #laporan, #laporan * { visibility:visible; -webkit-print-color-adjust:exact; print-color-adjust:exact; }
        #laporan { position:absolute; left:0; top:0; width:100%; margin:0; padding:0; border:0; }
        .lap-stats { grid-template-columns:repeat(2,1fr); }
        .lap-table tr, .lap-stat, .lap-extra > div { page-break-inside:avoid; }
    }
</style>

{{-- Filter periode --}}
<div class="panel">
    <div class="panel-head">
        <i class="bi bi-file-earmark-text"></i>
        <div>
            <h2>Input Laporan</h2>
            <p>Pilih periode laporan untuk melihat dan mencetak laporan kejadian banjir.</p>
        </div>
    </div>

    <form id="form-filter" action="{{ route('laporan.index') }}" method="GET">
        <div class="filter-row">
            @foreach(['dari' => ['Tanggal Mulai', $dari], 'sampai' => ['Tanggal Selesai', $sampai]] as $nama => [$label, $nilai])
            <div class="filter-col">
                <label for="{{ $nama }}"><i class="bi bi-calendar3"></i> {{ $label }}</label>
                <div class="input-wrap">
                    <input type="text" id="{{ $nama }}" name="{{ $nama }}" class="tgl form-control"
                           placeholder="Pilih {{ strtolower($label) }}" value="{{ $nilai }}">
                    <i class="bi bi-calendar3"></i>
                </div>
                @if($galat->has($nama)) <span class="error-text">{{ $galat->first($nama) }}</span> @endif
            </div>
            @endforeach
        </div>

        <div class="btn-row">
            <button type="submit" class="btn-lap utama"><i class="bi bi-play-fill"></i> Tampilkan Laporan</button>
            <button type="button" class="btn-lap" onclick="window.print()"><i class="bi bi-printer"></i> Cetak Laporan</button>
        </div>
    </form>
</div>

<div class="panel info-box">
    <i class="bi bi-info-circle-fill"></i>
    <div>
        <h2>Pratinjau Laporan</h2>
        <p>Berikut tampilan laporan kejadian banjir berdasarkan periode yang dipilih. Silakan periksa informasinya sebelum mencetak.</p>
    </div>
</div>

@php
    $pT = $total ? $sebaran['tinggi'] / $total * 100 : 0;
    $pS = $total ? $sebaran['sedang'] / $total * 100 : 0;
    $pie = $total
        ? "conic-gradient(#0860c8 0 {$pT}%, #38bdf8 {$pT}% " . ($pT + $pS) . "%, #bae6fd " . ($pT + $pS) . "% 100%)"
        : '#d5e0f3';
@endphp

{{-- Dokumen laporan --}}
<div id="laporan" class="panel">
    <div class="lap-hero">
        <div>
            <b><i class="bi bi-water"></i> SIG KAWASAN BANJIR</b>
            <h1>Laporan<br>Kejadian Banjir</h1>
        </div>
        <div class="lap-meta">
            <div><i class="bi bi-calendar3"></i> <b>Periode:</b> {{ $periode }}</div>
            <div><i class="bi bi-printer"></i> Dicetak pada: {{ $dicetak }}</div>
        </div>
    </div>

    <h2 class="lap-title"><i class="bi bi-bar-chart-fill"></i>Ringkasan</h2>
    <div>Laporan ini memuat {{ $total }} kejadian banjir di {{ $wilayahTerdampak }} wilayah, beserta tinggi air dan tingkat kejadiannya.</div>

    <div class="lap-stats">
        <div class="lap-stat"><i class="bi bi-exclamation-lg" style="--w:#0860c8"></i><div>Total Kejadian<strong>{{ $total }}</strong></div></div>
        <div class="lap-stat"><i class="bi bi-geo-alt-fill" style="--w:#21854a"></i><div>Wilayah Terdampak<strong>{{ $wilayahTerdampak }}</strong></div></div>
        <div class="lap-stat"><i class="bi bi-water" style="--w:#f29b27"></i><div>Rata-rata Tinggi Air<strong>{{ $rata }} cm</strong></div></div>
        <div class="lap-stat">
            <i class="bi bi-trophy-fill" style="--w:#6a2fb5"></i>
            <div>Air Tertinggi
                <strong>{{ $tertinggi ? $tertinggi->tinggi_air . ' cm' : '-' }}</strong>
                @if($tertinggi)<small>{{ $tertinggi->wilayah->nama ?? '-' }}</small>@endif
            </div>
        </div>
    </div>

    <h2 class="lap-title"><i class="bi bi-list-ul"></i>Rincian Kejadian</h2>
    <div class="lap-scroll">
        <table class="lap-table">
            <thead>
                <tr><th>Tanggal</th><th>Wilayah</th><th>Tinggi Air</th><th>Keterangan</th></tr>
            </thead>
            <tbody>
                @forelse($kejadian as $k)
                <tr>
                    <td>{{ $k->tanggal_label }}</td>
                    <td>{{ $k->wilayah->nama ?? '-' }}</td>
                    <td>{{ $k->tinggi_air }} cm</td>
                    <td>{{ $k->keterangan ?: '-' }}</td>
                </tr>
                @empty
                <tr><td colspan="4">Tidak ada kejadian pada periode ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="lap-extra">
        <div>
            <h2 class="lap-title">Sebaran Tinggi Air</h2>
            <div class="sebaran">
                <div class="pie" style="background:{{ $pie }};"></div>
                <ul class="legend">
                    <li><span class="dot" style="background:#0860c8"></span>Tinggi (100 cm ke atas): <b>{{ $sebaran['tinggi'] }}</b></li>
                    <li><span class="dot" style="background:#38bdf8"></span>Sedang (50 sampai 99 cm): <b>{{ $sebaran['sedang'] }}</b></li>
                    <li><span class="dot" style="background:#bae6fd"></span>Rendah (di bawah 50 cm): <b>{{ $sebaran['rendah'] }}</b></li>
                </ul>
            </div>
        </div>
        <div>
            <h2 class="lap-title">Wilayah Paling Sering Banjir</h2>
            @forelse($sering as $s)
                <div class="sering-row"><span>{{ $s['nama'] }}</span><span>{{ $s['jumlah'] }} kali</span></div>
            @empty
                <div class="sering-row">-</div>
            @endforelse
        </div>
        <div>
            <h2 class="lap-title">Kesimpulan</h2>
            <div>{{ $kesimpulan }}</div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/l10n/id.js"></script>
<script>
    (function () {
        // Tampil "16 Desember 2026", tetapi yang dikirim ke server tetap 2026-12-16
        if (window.flatpickr) {
            flatpickr('.tgl', {
                locale: 'id',
                dateFormat: 'Y-m-d',  
                altInput: true,
                altFormat: 'j F Y',
                altInputClass: 'form-control',
                allowInput: false
            });
        }
    })();
</script>
@endsection