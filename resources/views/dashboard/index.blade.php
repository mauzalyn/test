@extends('layouts.app')
@section('welcome')
    <b>Selamat datang di</b><h1>Dashboard SIG Banjir</h1>Ringkasan data kejadian dan kerawanan banjir.
@endsection
@section('content')
<style>
.ringkasan .rk-kepala{display:flex;align-items:center;justify-content:space-between;font-size:14px}
.ringkasan .rk-kepala i{font-size:18px;color:#2563eb}
.ringkasan .rk-grid{flex:1;display:grid;grid-template-columns:1fr 1fr;grid-auto-rows:1fr;gap:10px;margin-top:12px}
.ringkasan .rk-kotak{background:linear-gradient(145deg,#f3f7ff,#e3edff);border:1px solid #d5e2fb;border-radius:12px;padding:12px 14px;display:flex;flex-direction:column;justify-content:center;user-select:none}
.ringkasan .rk-kotak i{font-size:18px;color:#2563eb}
.ringkasan .rk-kotak b{display:block;margin:6px 0 2px;font-size:26px;line-height:1.1;color:#0b2a66}
.ringkasan .rk-kotak span{font-size:13px;color:#4a5a80}

/* Peta mengisi tinggi kartu, tidak ada ruang kosong */
.panel .peta-mini{flex:1;height:auto;min-height:230px}
.panel .peta-mini #mini{position:absolute;inset:0;height:auto}

/* Aktivitas terbaru: tinggi mengikuti kartu lain, daftar bisa di-scroll */
.panel.aktivitas{position:relative;min-height:320px;padding:0}
.aktivitas .ak-dalam{position:absolute;inset:0;display:flex;flex-direction:column;padding:14px;min-height:0}
.aktivitas .ak-daftar{flex:1;min-height:0;margin-top:6px;padding-right:6px;overflow-y:auto;scrollbar-width:thin;scrollbar-color:#b9cdf2 transparent}
.aktivitas .ak-daftar::-webkit-scrollbar{width:6px}
.aktivitas .ak-daftar::-webkit-scrollbar-thumb{background:#b9cdf2;border-radius:6px}
.aktivitas .ak-item{display:flex;align-items:center;gap:12px;padding:12px 0;border-bottom:1px solid #e6eaf6}
.aktivitas .ak-item:last-child{border-bottom:0}
.aktivitas .ak-ikon{width:42px;height:42px;flex:none;display:grid;place-items:center;border-radius:12px;font-size:18px;color:#fff;background:linear-gradient(135deg,#3b82f6,#0d52c9);box-shadow:0 3px 10px #2563eb30}
.aktivitas .ak-isi{min-width:0}
.aktivitas .ak-isi b{display:block;font-size:14px;color:#0b1f4d}
.aktivitas .ak-isi small{display:block;font-size:12px;color:#142050;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.aktivitas .ak-isi .ak-waktu{font-size:12px;color:#2563eb}
.aktivitas .ak-semua{display:block;flex:none;padding-top:10px;border-top:1px solid #e6eaf6;text-align:center;color:#2563eb;text-decoration:none;font-size:13px}
.aktivitas .ak-semua:hover{text-decoration:underline}
.aktivitas .ak-kosong{padding:16px 0;color:#64708a}
</style>
<style>
.fw-stat .ik{width:44px;height:44px;flex:none;display:grid;place-items:center;border-radius:12px;font-size:20px;color:#fff;background:linear-gradient(135deg,#3b82f6,#0d52c9)}
</style>
<div class="grid">
    @foreach ($kartu as [$ikon, $label, $nilai])
        <div class="panel fw-stat">
            <span class="ik"><i class="bi bi-{{ $ikon }}"></i></span>
            <div><b>{{ $nilai }}</b><span>{{ $label }}</span></div>
        </div>
    @endforeach
</div>
<div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(300px,1fr))">
    <div class="panel"><b>Tren kejadian</b>
        <div style="margin-top:6px">@foreach ([7 => '7 hari', 30 => '30 hari', 90 => '90 hari', 365 => '1 tahun'] as $h => $t) <button onclick="tren({{ $h }})">{{ $t }}</button> @endforeach</div>
        <div class="chart"><canvas id="tren"></canvas></div>
    </div>
    <div class="panel"><b>Peta sebaran banjir</b>
        <div class="peta-mini">
            <div id="mini"></div>
            <a class="peta-link" href="{{ route('peta.index') }}" aria-label="Buka halaman peta"><span>Buka peta <i class="bi bi-arrow-right"></i></span></a>
        </div>
    </div>
    <div class="panel aktivitas">
        @php
            $jenisAk = function (string $judul): string {
                $j = mb_strtolower($judul);
                return match (true) {
                    str_contains($j, 'petugas') => 'person-gear',
                    str_contains($j, 'banjir'), str_contains($j, 'kejadian') => 'cloud-rain-heavy',
                    str_contains($j, 'wilayah') => 'geo-alt',
                    str_contains($j, 'fasilitas') => 'hospital',
                    str_contains($j, 'zona'), str_contains($j, 'kawasan') => 'exclamation-triangle',
                    default => 'bell',
                };
            };
        @endphp
        <div class="ak-dalam">
            <b>Aktivitas terbaru</b>
            <div class="ak-daftar">
                @forelse ($aktivitas as $a)
                    <div class="ak-item">
                        <span class="ak-ikon"><i class="bi bi-{{ $jenisAk($a['judul']) }}"></i></span>
                        <div class="ak-isi">
                            <b>{{ $a['judul'] }}</b>
                            <small>{{ $a['ket'] }}</small>
                            <span class="ak-waktu">{{ $a['waktu']->locale('id')->diffForHumans() }}</span>
                        </div>
                    </div>
                @empty
                    <div class="ak-kosong">Belum ada aktivitas.</div>
                @endforelse
            </div>
            <a class="ak-semua" href="{{ route('laporan.index') }}">Lihat semua aktivitas →</a>
        </div>
    </div>
    <div class="panel"><b>Kejadian per kecamatan</b><div class="chart"><canvas id="kec"></canvas></div></div>
    <div class="panel ringkasan">
        <div class="rk-kepala"><b>Ringkasan Data</b><i class="bi bi-grid"></i></div>
        <div class="rk-grid">
            @php
                $ikonRk = ['wilayah' => 'map', 'kawasan rawan' => 'shield-exclamation', 'petugas' => 'people', 'fasilitas' => 'building'];
            @endphp
            @foreach ($cepat as $label => $n)
                <div class="rk-kotak">
                    <i class="bi bi-{{ $ikonRk[mb_strtolower($label)] ?? 'circle' }}"></i>
                    <b>{{ str_pad($n, 2, '0', STR_PAD_LEFT) }}</b>
                    <span>{{ ucwords($label) }}</span>
                </div>
            @endforeach
        </div>
    </div>
    <div class="panel"><b>Tingkat kerawanan kawasan</b>
        @if ($kategori->isEmpty()) <p>Belum ada zona risiko.</p> @endif
        <div class="chart"><canvas id="rawan"></canvas></div>
    </div>
</div>
<div class="panel" style="padding:20px;border:1px solid #dbe5f8">
    <div style="display:flex;align-items:center;gap:12px;padding-bottom:16px;border-bottom:1px solid #e6eaf6">
        <i class="bi bi-water" style="font-size:22px;color:#fff;background:linear-gradient(135deg,#3b82f6,#0d52c9);padding:6px 12px;border-radius:10px"></i>
        <div style="flex:1">
            <b style="font-size:16px">Kejadian Terbaru</b><br>
            <span style="color:#64708a">Daftar kejadian banjir terkini</span>
        </div>
        <span style="background:#e8f0ff;color:#2563eb;padding:3px 10px;border-radius:20px;font-size:12px">{{ $terbaru->count() }} Kejadian</span>
    </div>

    <div style="display:flex;justify-content:space-between;align-items:center;margin:18px 0 10px">
        <b style="font-size:16px">Data kejadian</b>
        <a href="{{ route('kejadian-banjir.index') }}" style="color:#2563eb;text-decoration:none">Lihat semua →</a>
    </div>

    <div class="scroll">
        <table>
            <tr style="font-size:12px;text-transform:uppercase;color:#64708a">
                <th>Tanggal</th><th>Wilayah</th><th>Tinggi air</th><th>Status</th>
            </tr>
            @forelse ($terbaru as $k)
                @php
                    [$status, $latar, $teks] = $k->tinggi_air >= 100
                        ? ['Tinggi', '#fee2e2', '#dc2626']
                        : ($k->tinggi_air >= 50 ? ['Sedang', '#ffedd5', '#ea580c'] : ['Rendah', '#dcfce7', '#15803d']);
                @endphp
                <tr>
                    <td><b>{{ \Illuminate\Support\Carbon::parse($k->tanggal)->format('d/m/Y') }}</b></td>
                    <td>{{ $k->wilayah->nama }}</td>
                    <td><b>{{ $k->tinggi_air }} cm</b></td>
                    <td><span style="display:block;background:{{ $latar }};color:{{ $teks }};padding:3px 10px;border-radius:8px">{{ $status }}</span></td>
                </tr>
            @empty
                <tr><td colspan="4">Belum ada kejadian.</td></tr>
            @endforelse
        </table>
    </div>

    <div style="display:flex;justify-content:space-between;margin-top:14px;color:#64708a;font-size:12px">
        <span>Menampilkan {{ $terbaru->count() }} kejadian terbaru</span>
        <span>SIG Banjir</span>
    </div>
</div>
@endsection
@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
const buat = (id, type, labels, data, warna) => new Chart(document.getElementById(id), {
    type,
    data: { labels, datasets: [{ label: 'Jumlah', data, backgroundColor: warna, borderColor: '#2563eb', fill: true, tension: .3 }] },
    options: {
        maintainAspectRatio: false,
        plugins: { legend: { display: type === 'doughnut' } },
        ...(type !== 'doughnut' && { scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } })
    }
});
const tanggal = @json($tanggal), kec = @json($kecamatan), rawan = @json($kategori);
let grafik;
function tren(hari) {
    const per = hari === 365 ? 7 : 10; // kunci per bulan (YYYY-MM) atau per hari
    const hitung = {};
    for (let i = hari - 1; i >= 0; i--) {
        const d = new Date(); d.setDate(d.getDate() - i);
        hitung[d.toLocaleDateString('en-CA').slice(0, per)] = 0;
    }
    tanggal.forEach(t => { const k = t.slice(0, per); if (k in hitung) hitung[k]++; });
    grafik?.destroy();
    grafik = buat('tren', 'line', Object.keys(hitung), Object.values(hitung), '#2563eb22');
}
tren(30);
buat('kec', 'bar', Object.keys(kec), Object.values(kec), '#3b72f6');
if (rawan.length) buat('rawan', 'doughnut', rawan.map(r => r.nama), rawan.map(r => r.jumlah), rawan.map(r => r.warna));

// Peta mini: posisi, peta dasar, dan layer mengikuti Preferensi Peta pengguna
const P = window.PETA_PREF;
const map = L.map('mini', { zoomControl: false, dragging: false, scrollWheelZoom: false, doubleClickZoom: false, touchZoom: false, boxZoom: false, keyboard: false })
    .setView([P.lat, P.lng], Math.max(P.zoom - 1, 3)); // peta mini dibuat satu tingkat lebih jauh
window.petaTileLayer().addTo(map);
// Hapus tulisan "Leaflet" dan pindahkan kredit peta ke kiri bawah
map.attributionControl.setPrefix(false).setPosition('bottomleft');
if (P.layers.includes('kawasan')) {
    @json($area).forEach(a => L.geoJSON(a.geo, { style: { color: a.warna } }).addTo(map));
}
if (P.layers.includes('kejadian')) {
    @json($titik).forEach(t => L.circleMarker(t, { color: '#dc2626' }).addTo(map));
}
setTimeout(() => map.invalidateSize(), 200);
</script>
@endpush
