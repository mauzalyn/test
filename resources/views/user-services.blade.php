@extends('layouts.app')
@section('content')
<style>
    .pg-atas { display:flex; gap:28px; align-items:center; padding:16px 20px; }
    .pg-atas > i { width:84px; height:84px; flex:none; border-radius:50%; background:#dceaff; color:#0860d8; font-size:40px; display:grid; place-items:center; }
    .pg-atas h1 { font-size:26px; }
    .pg-kisi { display:grid; grid-template-columns:repeat(auto-fit,minmax(min(100%,440px),1fr)); gap:14px; margin-bottom:14px; }
    .pg-kisi > .panel { margin:0; display:flex; gap:16px; align-items:center; }
    .pg-isi { flex:1; min-width:0; }
    .pg-isi h3 { display:flex; gap:12px; align-items:center; margin:0 0 10px; font-size:17px; }
    .pg-isi h3 i { width:40px; height:40px; flex:none; border-radius:50%; background:var(--w); color:#fff; display:grid; place-items:center; }
    .pg-isi ol { list-style:none; margin:0; padding:0 0 0 6px; counter-reset:n; }
    .pg-isi li { counter-increment:n; display:flex; gap:14px; margin-bottom:8px; }
    .pg-isi li::before { content:counter(n); width:20px; height:20px; flex:none; border-radius:50%; background:var(--w); color:#fff; font-size:11px; display:grid; place-items:center; }
    .pg-gambar { width:130px; height:130px; flex:none; border-radius:14px; background:#e3eefd; color:var(--w); font-size:68px; display:grid; place-items:center; }
    .pg-bantu { display:flex; gap:18px; align-items:center; flex-wrap:wrap; }
    .pg-bantu > i { font-size:36px; color:#0860d8; }
    .pg-bantu div { flex:1; min-width:220px; }
    .pg-bantu a { border:1px solid #c9d6ee; border-radius:10px; padding:9px 18px; text-decoration:none; font-weight:600; }
    @media (max-width:560px) { .pg-gambar { display:none; } }
</style>

<div class="panel pg-atas">
    <i class="bi bi-book-half"></i>
    <div>
        <h1>Panduan Input Data</h1>
        <div>Pelajari cara mengisi data pada setiap menu di aplikasi SIG Banjir dengan benar.</div>
    </div>
</div>

@php
    // [judul, warna, ikon, gambar, langkah]
    $panduan = [
        ['Urutan Pengisian Data', '#0860d8', 'geo-alt-fill', 'clipboard2-check', ['Isi data wilayah lebih dulu.', 'Setelah wilayahnya ada, catat kejadian banjir.', 'Lengkapi data petugas, fasilitas, dan parameter sesuai kebutuhan.', 'Cek hasilnya di Analisis, Peta, dan Laporan.']],
        ['Menambah Data', '#1f9d62', 'floppy-fill', 'laptop', ['Buka menu yang sesuai di sebelah kiri, misalnya Wilayah.', 'Isi formulir input data. Jika ada tombol GPS, pastikan lokasinya sudah benar.', 'Klik Simpan Data.', 'Pastikan muncul pesan “Data disimpan.” dan data tampil di tabel.']],
        ['Mencatat Kejadian Banjir', '#7048d8', 'exclamation-triangle-fill', 'house-exclamation-fill', ['Buka menu Kejadian Banjir.', 'Pilih tanggal dan wilayah kejadian.', 'Isi tinggi air dalam sentimeter, angka saja. Contoh: 100, 50.', 'Tambahkan keterangan bila perlu, lalu simpan.']],
        ['Mengubah atau Menghapus Data', '#0b9fb5', 'bar-chart-fill', 'trash3-fill', ['Cari data di tabel.', 'Klik Ubah, perbaiki isinya, lalu simpan.', 'Klik Hapus hanya jika data memang salah. Data yang dihapus tidak bisa dikembalikan.']],
        ['Mencetak Laporan', '#178a5a', 'file-earmark-text-fill', 'printer-fill', ['Buka menu Laporan.', 'Pilih tanggal mulai dan tanggal selesai.', 'Klik Tampilkan Laporan, periksa isinya, lalu klik Cetak Laporan.']],
    ];
    if (auth()->user()->can('admin')) {
        $panduan[] = ['Menambah Pengguna (Admin)', '#f0901e', 'person-fill', 'people-fill', ['Buka menu Manajemen Pengguna.', 'Isi nama dan email yang belum pernah dipakai.', 'Buat kata sandi minimal 8 karakter.', 'Pilih role, lalu simpan.']];
    }
    $admin = \App\Models\User::whereHas('role', fn ($q) => $q->where('nama', 'Admin'))->first();
@endphp

<div class="pg-kisi">
    @foreach ($panduan as [$judul, $warna, $ikon, $gambar, $langkah])
        <div class="panel" style="--w:{{ $warna }}">
            <div class="pg-isi">
                <h3><i class="bi bi-{{ $ikon }}"></i>{{ $loop->iteration }}. {{ $judul }}</h3>
                <ol>@foreach ($langkah as $isi)<li>{{ $isi }}</li>@endforeach</ol>
            </div>
            <div class="pg-gambar"><i class="bi bi-{{ $gambar }}"></i></div>
        </div>
    @endforeach
</div>

<div class="panel pg-bantu">
    <i class="bi bi-info-circle-fill"></i>
    <div><b>Butuh Bantuan?</b><br>Jika mengalami kendala, silakan hubungi administrator sistem.</div>
    @if ($admin) <a href="mailto:{{ $admin->email }}"><i class="bi bi-headset"></i> Hubungi Admin</a> @endif
</div>

<details class="panel">
    <summary><b>Sesi login dan keamanan perangkat</b></summary>
    <div class="scroll">
        <table>
            @forelse ($sesi as $s)
                <tr>
                    <td>{{ \Illuminate\Support\Carbon::createFromTimestamp($s->last_activity, 'Asia/Jakarta')->format('d/m/Y H:i') }} WIB</td>
                    <td>{{ $s->ip_address }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($s->user_agent, 60) }}</td>
                </tr>
            @empty
                <tr><td>-</td></tr>
            @endforelse
        </table>
    </div>
    <form method="post" action="{{ route('profil.keluar-lain') }}">
        @csrf
        <input type="password" name="password_lama" placeholder="Kata sandi saat ini" required>
        <button>Keluar dari perangkat lain</button>
    </form>
</details>
@endsection