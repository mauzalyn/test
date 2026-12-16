@php $daftar = $daftar ?? false; @endphp
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ $daftar ? 'Daftar' : 'Masuk' }} | SIG Banjir</title>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<style>
*{box-sizing:border-box}
body{margin:0;min-height:100vh;display:flex;align-items:center;justify-content:flex-end;padding:24px 8vw;font:14px/1.5 system-ui,sans-serif;color:#12324a;background:#b9ddf5}

/* Peta full layar sebagai background */
.peta{position:fixed;inset:0;z-index:0;isolation:isolate;overflow:hidden}
#map{width:100%;height:100%;filter:sepia(.35) hue-rotate(140deg) saturate(.9)}
.judul{position:absolute;inset:0;z-index:1000;display:flex;flex-direction:column;justify-content:flex-end;align-items:flex-start;padding:48px 8vw;color:#fff;background:linear-gradient(transparent 35%,#00314fe6);pointer-events:none}
.judul h1{margin:0 0 8px;font-size:clamp(28px,4vw,44px);line-height:1.2}

/* Form melayang di atas peta */
.form{position:relative;z-index:1;width:min(400px,100%);padding:28px;background:#fff;border-radius:10px;box-shadow:0 20px 60px #00000040}
h2{margin:0}
input,button,.tombol{display:block;width:100%;margin-top:10px;padding:11px;border:1px solid #cdd6de;border-radius:7px;font:inherit}
button{background:#00426b;color:#fff;font-weight:600;cursor:pointer}
.tombol{text-align:center;color:#12324a;text-decoration:none;font-weight:600}
label{display:block;margin-top:8px;font-size:13px}label input{display:inline;width:auto;margin:0 6px 0 0}

#aturan{margin:8px 0 0;padding:0;list-style:none;font-size:12px;color:#b91c1c}
#aturan li::before{content:"✗ "}
#aturan li.ok{color:#15803d}
#aturan li.ok::before{content:"✓ "}
@media(max-width:720px){
  body{justify-content:center;align-items:flex-end;padding:16px}
  .judul{justify-content:flex-start;padding:24px 20px}
  .judul h1{font-size:24px}
}
</style>
</head>
<body>
<div class="peta">
    <div id="map"></div>
    <div class="judul">
        <h1>Sistem Informasi<br>Kawasan Banjir</h1>
        Pemetaan Kejadian dan Tingkat Kerawanan Banjir
    </div>
</div>

<form class="form" method="post" action="{{ route($daftar ? 'daftar' : 'login') }}">
    @csrf
    <h2>{{ $daftar ? 'Daftar' : 'Masuk' }}</h2>
    <div>{{ $daftar ? 'Buat akun petugas baru' : 'Silakan masukkan email dan password' }}</div>
    @foreach ($errors->all() as $e) <div style="color:#b91c1c">{{ $e }}</div> @endforeach
    @if ($daftar) <input name="name" value="{{ old('name') }}" placeholder="Nama lengkap" required> @endif
    <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" required>
   <input type="password" name="password" class="sandi" placeholder="Password" required
       minlength="8" maxlength="64"
       @if ($daftar) pattern="(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z0-9]).{8,64}"
       title="Minimal 8 karakter, wajib huruf besar, huruf kecil, angka, dan simbol" @endif>
@if ($daftar)
<ul id="aturan">
    <li data-r="len">Minimal 8 karakter</li>
    <li data-r="low">Huruf kecil (a-z)</li>
    <li data-r="up">Huruf besar (A-Z)</li>
    <li data-r="num">Angka (0-9)</li>
    <li data-r="sym">Simbol (!@#$%...)</li>
</ul>
@endif
    @if ($daftar) <input type="password" name="password_confirmation" class="sandi" placeholder="Ulangi password" required> @endif
    <label><input type="checkbox" onchange="document.querySelectorAll('.sandi').forEach(i => i.type = this.checked ? 'text' : 'password')">Tampilkan password</label>
    <button>{{ $daftar ? 'Daftar' : 'Masuk' }}</button>
    <a class="tombol" href="{{ route($daftar ? 'login' : 'daftar') }}">{{ $daftar ? 'Sudah punya akun? Masuk' : 'Daftar' }}</a>
</form>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
const map = L.map('map', { zoomControl: false, dragging: false, scrollWheelZoom: false, doubleClickZoom: false, keyboard: false }).setView([0.5333, 101.4478], 13);
L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '&copy; OpenStreetMap' }).addTo(map);
</script>
@if ($daftar)
<script>
const pw = document.querySelector('input[name=password]');
const cek = {
  len: v => v.length >= 8 && v.length <= 64,
  low: v => /[a-z]/.test(v),
  up:  v => /[A-Z]/.test(v),
  num: v => /\d/.test(v),
  sym: v => /[^A-Za-z0-9]/.test(v),
};
pw.addEventListener('input', () => {
  let semua = true;
  document.querySelectorAll('#aturan li').forEach(li => {
    const ok = cek[li.dataset.r](pw.value);
    li.classList.toggle('ok', ok);
    if (!ok) semua = false;
  });
  pw.setCustomValidity(semua ? '' : 'Password belum memenuhi syarat');
});
</script>
@endif
</body>
</html>