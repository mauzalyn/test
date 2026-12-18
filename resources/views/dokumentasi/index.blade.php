{{-- resources/views/dokumentasi/index.blade.php
     Ganti 'layouts.app' dan @section('content') sesuai layout yang sudah kamu pakai
     (cek file view lain, misalnya halaman Fasilitas, lalu samakan bagian paling atasnya). --}}
@extends('layouts.app')

@section('content')
<div class="dok-page">
  <div class="bc">Beranda › Dokumentasi</div>
  <h1>Dokumentasi Kejadian Banjir</h1>
  <p class="sub">Kumpulan foto lapangan. Semua foto ditampilkan dengan rasio 16:9.</p>

  @if(session('success'))
    <div class="alert-ok">{{ session('success') }}</div>
  @endif
  @if($errors->any())
    <div class="alert-err">
      <ul style="margin:0;padding-left:18px">
        @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
      </ul>
    </div>
  @endif

  <div class="bar">
    <select id="fKec" aria-label="Filter kecamatan">
      <option value="">Semua kecamatan</option>
      @foreach($dokumentasi->pluck('kecamatan')->unique()->sort() as $k)
        <option value="{{ $k }}">{{ $k }}</option>
      @endforeach
    </select>
    <select id="fStatus" aria-label="Filter status">
      <option value="">Semua status</option>
      <option>Tinggi</option><option>Siaga</option><option>Waspada</option>
    </select>
    <button type="button" class="btn" id="btnTambah">+ Tambah foto</button>
  </div>

  <div class="grid" id="grid">
    @forelse($dokumentasi as $d)
      <article class="item" tabindex="0"
               data-kec="{{ $d->kecamatan }}" data-status="{{ $d->status }}"
               data-foto="{{ asset('storage/'.$d->foto) }}"
               data-tgl="{{ \Carbon\Carbon::parse($d->tanggal)->locale('id')->translatedFormat('j F Y') }}">
        <img src="{{ asset('storage/'.$d->foto) }}" alt="Banjir di {{ $d->kecamatan }}" loading="lazy">
        <div class="meta">
          <div>
            <strong>{{ $d->kecamatan }}</strong>
            <small>{{ \Carbon\Carbon::parse($d->tanggal)->locale('id')->translatedFormat('j F Y') }}</small>
          </div>
          <span class="badge {{ strtolower($d->status) }}">{{ $d->status }}</span>
        </div>
      </article>
    @empty
      <div class="empty">Belum ada dokumentasi. Klik "Tambah foto" untuk memulai.</div>
    @endforelse
  </div>
  <div class="empty" id="kosong" hidden>Tidak ada foto untuk filter ini.</div>
</div>

{{-- Dialog tambah foto --}}
<dialog id="dlgTambah">
  <form class="box" method="POST" action="{{ route('dokumentasi.store') }}" enctype="multipart/form-data" id="form">
    @csrf
    <h2 style="margin:0">Tambah dokumentasi</h2>
    <label>Foto (otomatis dipotong 16:9)
      <input type="file" name="foto" id="file" accept="image/jpeg,image/png,image/webp" required>
    </label>
    <img class="preview" id="preview" alt="Pratinjau foto">
    <label>Kecamatan <input name="kecamatan" required maxlength="100" placeholder="Contoh: Kec. Kedaton" value="{{ old('kecamatan') }}"></label>
    <label>Tanggal kejadian <input type="date" name="tanggal" required value="{{ old('tanggal', date('Y-m-d')) }}"></label>
    <label>Status
      <select name="status">
        @foreach(['Tinggi','Siaga','Waspada'] as $s)
          <option {{ old('status') === $s ? 'selected' : '' }}>{{ $s }}</option>
        @endforeach
      </select>
    </label>
    <div class="row">
      <button type="button" class="btn ghost" id="batal">Batal</button>
      <button type="submit" class="btn">Simpan foto</button>
    </div>
  </form>
</dialog>

{{-- Dialog lihat foto besar --}}
<dialog id="dlgLihat"><div class="viewer" id="viewer"></div></dialog>

<style>
  .dok-page{--navy:#0b1f6b;--teks:#475a8f;--biru:#2563eb;color:var(--navy)}
  .dok-page .bc{font-size:.85rem;color:var(--teks)}
  .dok-page h1{margin:6px 0 2px}
  .dok-page .sub{color:var(--teks);margin:0 0 18px}
  .alert-ok{background:#dcfce7;color:#166534;padding:10px 14px;border-radius:10px;margin-bottom:14px}
  .alert-err{background:#fde2e2;color:#991b1b;padding:10px 14px;border-radius:10px;margin-bottom:14px}
  .bar{display:flex;flex-wrap:wrap;gap:10px;margin-bottom:18px}
  .bar select{padding:9px 12px;border:1px solid #c7d4f2;border-radius:10px;background:#fff;font:inherit}
  .btn{padding:9px 16px;border:0;border-radius:10px;background:var(--biru,#2563eb);color:#fff;font-weight:600;cursor:pointer;font:inherit;font-weight:600}
  .bar .btn{margin-left:auto}
  .grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:16px}
  .item{background:#fff;border-radius:14px;overflow:hidden;box-shadow:0 1px 8px rgba(30,64,175,.12);cursor:pointer}
  .item img{aspect-ratio:16/9;width:100%;object-fit:cover;display:block;background:#dbe5fb}
  .meta{display:flex;justify-content:space-between;align-items:center;padding:10px 12px;gap:8px}
  .meta strong{display:block;font-size:.9rem}
  .meta small{color:var(--teks,#475a8f)}
  .badge{padding:6px 14px;border-radius:999px;font-size:.78rem;font-weight:700}
  .badge.tinggi{background:#fde2e2;color:#dc2626}
  .badge.siaga{background:#fdebd0;color:#d97706}
  .badge.waspada{background:#dbe7ff;color:#2563eb}
  .empty{padding:40px;text-align:center;color:#475a8f;grid-column:1/-1}
  dialog{border:0;border-radius:16px;padding:0;width:min(560px,92vw);box-shadow:0 10px 40px rgba(0,0,0,.3)}
  dialog::backdrop{background:rgba(10,20,60,.5)}
  .box{padding:20px;display:grid;gap:12px;color:#0b1f6b}
  .box label{display:grid;gap:4px;font-size:.88rem;font-weight:600}
  .box input,.box select{padding:9px 12px;border:1px solid #c7d4f2;border-radius:10px;font:inherit}
  .preview{aspect-ratio:16/9;width:100%;object-fit:cover;border-radius:10px;background:#dbe5fb;display:none}
  .row{display:flex;gap:8px;justify-content:flex-end}
  .btn.ghost{background:#e8eefc;color:#0b1f6b}
  .viewer img{aspect-ratio:16/9;width:100%;object-fit:cover;display:block}
  .viewer .meta{color:#0b1f6b}
  .dok-page :focus-visible,dialog :focus-visible{outline:3px solid #93b4ff;outline-offset:2px}
</style>

<script>
(function(){
  const $ = id => document.getElementById(id);
  const esc = s => String(s).replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));

  // Filter
  function filter(){
    const kec = $('fKec').value, sts = $('fStatus').value;
    let tampil = 0;
    document.querySelectorAll('#grid .item').forEach(el=>{
      const ok = (!kec || el.dataset.kec===kec) && (!sts || el.dataset.status===sts);
      el.hidden = !ok; if(ok) tampil++;
    });
    $('kosong').hidden = tampil > 0 || !document.querySelector('#grid .item');
  }
  $('fKec').onchange = $('fStatus').onchange = filter;

  // Lihat foto besar
  function buka(e){
    const el = e.target.closest('.item'); if(!el) return;
    $('viewer').innerHTML = `<img src="${esc(el.dataset.foto)}" alt="">
      <div class="meta"><div><strong>${esc(el.dataset.kec)}</strong><small>${esc(el.dataset.tgl)}</small></div>
      <span class="badge ${esc(el.dataset.status.toLowerCase())}">${esc(el.dataset.status)}</span></div>`;
    $('dlgLihat').showModal();
  }
  $('grid').onclick = buka;
  $('grid').onkeydown = e => { if(e.key==='Enter') buka(e); };
  $('dlgLihat').onclick = e => { if(e.target.id==='dlgLihat') e.target.close(); };

  // Dialog tambah
  $('btnTambah').onclick = () => $('dlgTambah').showModal();
  $('batal').onclick = () => $('dlgTambah').close();

  // Potong foto ke 16:9 (1280x720) di browser sebelum dikirim ke server
  $('file').onchange = e => {
    const f = e.target.files[0]; if(!f) return;
    const img = new Image();
    img.onload = () => {
      const W = 1280, H = 720, c = document.createElement('canvas'); c.width = W; c.height = H;
      const r = Math.max(W/img.width, H/img.height), w = img.width*r, h = img.height*r;
      c.getContext('2d').drawImage(img,(W-w)/2,(H-h)/2,w,h);
      c.toBlob(b => {
        const dt = new DataTransfer();
        dt.items.add(new File([b], 'dokumentasi.jpg', {type:'image/jpeg'}));
        $('file').files = dt.files;               // ganti file asli dengan hasil potongan 16:9
        $('preview').src = URL.createObjectURL(b);
        $('preview').style.display = 'block';
      }, 'image/jpeg', .85);
    };
    img.src = URL.createObjectURL(f);
  };

  // Jika ada error validasi dari server, buka lagi dialog-nya
  @if($errors->any()) $('dlgTambah').showModal(); @endif
})();
</script>
@endsection