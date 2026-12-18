<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>SIG Banjir</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<style>
*{box-sizing:border-box}body{margin:0;display:flex;font:14px/1.5 system-ui,sans-serif;background:#eef2fd;color:#142050}
aside{width:210px;flex:none;position:sticky;top:8px;height:calc(100vh - 16px);margin:8px;overflow-y:auto;padding:14px;border-radius:14px;background:linear-gradient(#0d52c9,#062a86);color:#fff}
aside a,aside button{display:flex;gap:10px;width:100%;padding:8px 10px;border-radius:9px;color:#fff;text-decoration:none}
aside a.aktif{background:#fff;color:#0d47b5;font-weight:600}aside small{display:block;margin:14px 0 4px;opacity:.7}
main{flex:1;min-width:0;padding:14px}h1{font-size:28px;margin:0}
.panel,.top,main>form{background:#fff;border-radius:12px;padding:14px;margin-bottom:14px;box-shadow:0 3px 14px #1c3a8012}
.top{display:flex;gap:14px;align-items:center;justify-content:space-between}.top input{margin:0;background:#f1f4fd}
.grid{display:grid;gap:14px;grid-template-columns:repeat(auto-fit,minmax(200px,1fr))}.grid>*{min-width:0}
.scroll{overflow-x:auto}table{width:100%;border-collapse:collapse}th,td{padding:9px;text-align:left;border-bottom:1px solid #e6eaf6}
input,select,textarea{display:block;width:100%;max-width:420px;padding:9px;margin-bottom:10px;border:1px solid #d5dbee;border-radius:8px;font:inherit}
button{padding:7px 14px;border:0;border-radius:8px;background:#2563eb;color:#fff;cursor:pointer;font:inherit}
#map{height:75vh;border-radius:12px}
@media(max-width:800px){body{display:block}aside{position:static;width:auto;height:auto}}
@media print{aside,.kepala,main>form{display:none}}
main>form.formulir{width:100%;margin:0 0 18px;padding:22px}
@media(min-width:900px){.formulir fieldset>div:not(.dua){display:grid;grid-template-columns:1fr 1fr;gap:0 16px}.formulir fieldset>div>div:only-child{grid-column:1/-1}}
.formulir h2{margin:0;color:#0b2a66}
.formulir fieldset{border:0;border-top:1px solid #e6eaf6;margin:16px 0 0;padding:12px 0 0;min-width:0}
.formulir h3{font-size:15px;margin:0 0 10px}.formulir h3 i{background:#e8f0ff;color:#2563eb;padding:6px 8px;border-radius:7px}
.formulir input,.formulir select,.formulir textarea{max-width:none}
.formulir .dua{display:grid;grid-template-columns:1fr 1fr;gap:10px}
.formulir .gps{width:100%;background:#e3effc;color:#0b5cad}
.formulir .lebar{display:block;width:100%;margin-top:10px;padding:11px;text-align:center;border-radius:8px}
.formulir .batal{background:#fff;color:#0b5cad;border:1px solid #d5dbee;text-decoration:none}

/* Kepala: topbar + welcome dalam satu panel */
.kepala{padding:14px}
.kepala .top{background:none;box-shadow:none;padding:0;margin:0}
.kepala .welcome{margin-top:18px}
.cari{position:relative;width:100%;max-width:420px}
.cari input{max-width:none;padding-left:40px}
.cari-ikon{position:absolute;left:14px;top:50%;transform:translateY(-50%);color:#6b7c93;pointer-events:none}
#hasil{position:absolute;z-index:50;left:0;right:0;top:calc(100% + 6px);margin:0;padding:6px;list-style:none;background:#fff;border-radius:8px;box-shadow:0 10px 30px #0002;max-height:260px;overflow:auto}
#hasil li{padding:9px 12px;border-radius:6px;cursor:pointer}
#hasil li:hover{background:#e8f0ff}
#hasil li.kosong{color:#6b7c93;cursor:default}

/* Tema gradient */
body{background:linear-gradient(135deg,#e6efff 0%,#d3e2ff 50%,#eaf2ff 100%) fixed}
.panel,main>form{background:linear-gradient(145deg,#fff 0%,#f0f6ff 100%);border:1px solid #ffffffcc}
.kepala.dengan-welcome{background:linear-gradient(110deg,#fff 0%,#dbe8ff 55%,#bcd4ff 100%)}
button{background:linear-gradient(135deg,#3b82f6,#0d52c9);box-shadow:0 3px 10px #2563eb40}
button:hover{filter:brightness(1.08)}
aside button{background:none;box-shadow:none}
.cari input{background:#ffffffb3}

/* Grid dashboard: panel satu baris sama tinggi, jarak rata */
.grid{align-items:stretch;gap:16px;margin-bottom:16px}
.grid>.panel{margin-bottom:0;display:flex;flex-direction:column}
.grid>.panel>p:last-child{margin-bottom:0}
.chart{position:relative;height:230px;margin-top:10px}
.stat{flex:1;align-content:space-evenly;margin-top:6px}
.stat p{margin:0}

/* Peta mini yang bisa diklik */
.peta-mini{position:relative;height:230px;margin-top:10px;border-radius:10px;overflow:hidden;isolation:isolate}
#mini{height:100%}
.peta-link{position:absolute;inset:0;z-index:1000;display:flex;align-items:flex-end;justify-content:flex-end;padding:10px;text-decoration:none}
.peta-link span{padding:6px 12px;border-radius:20px;color:#fff;font-size:12px;font-weight:600;background:linear-gradient(135deg,#3b82f6,#0d52c9);box-shadow:0 3px 10px #0003}
.peta-link:hover{background:#2563eb14}

/* Kartu statistik halaman data: slim, ikon di kiri, teks rata tengah */
.grid>.panel.fw-stat{flex-direction:row;align-items:center;justify-content:center;gap:14px;text-align:center}
.panel.fw-stat>div{min-width:0;text-align:center}
.panel.fw-stat b{display:block;font-size:22px;line-height:1.2;color:#0b1f4d}
.panel.fw-stat>div>span{display:block;font-size:12px;color:#64708a}

/* Petugas, Fasilitas, Parameter, Analisis: kartu slim seperti Zona risiko.
   Awalan "body .stat-grid" membuatnya menang atas <style> di tiap view. */
body .stat-grid{gap:16px;margin-bottom:16px}
body .stat-grid .stat-card{display:grid;grid-template-columns:auto auto;justify-content:center;align-content:center;column-gap:14px;padding:14px;border-radius:12px;text-align:center;background:linear-gradient(145deg,#fff 0%,#f0f6ff 100%);border:1px solid #ffffffcc;box-shadow:0 3px 14px #1c3a8012}
body .stat-grid .stat-icon{grid-column:1;grid-row:1 / span 2;align-self:center;width:44px;height:44px;margin:0;font-size:20px;border-radius:12px}
body .stat-grid .stat-number{grid-column:2;font-size:22px;line-height:1.2;color:#0b1f4d}
body .stat-grid .stat-label{grid-column:2;font-size:12px;color:#64708a}
body.gelap .stat-grid .stat-card{background:#172242;border-color:#2b3a66}
body.gelap .stat-grid .stat-number{color:#e6ecff}
body.gelap .stat-grid .stat-label{color:#9fb0d8}

/* Tema gelap */
body.gelap{background:#0d1428;color:#e6ecff}
body.gelap .panel,body.gelap main>form,body.gelap .kepala.dengan-welcome{background:#172242!important;border-color:#2b3a66;color:#e6ecff}
body.gelap .kepala .top{background:none!important}
body.gelap input,body.gelap select,body.gelap textarea,body.gelap #hasil{background:#0f1a36;color:#e6ecff;border-color:#34456f}
body.gelap th,body.gelap td,body.gelap .baris{border-color:#2b3a66}
body.gelap td:first-child,body.gelap .formulir h2{color:#c5d2f5}
body.gelap main a{color:#8fbaff}
body.gelap .panel.fw-stat b{color:#e6ecff}
body.gelap .panel.fw-stat>div>span{color:#9fb0d8}

/* Google Translate: sembunyikan banner dan widget bawaan */
body{top:0!important;position:static!important}
.skiptranslate iframe,.goog-te-banner-frame,.goog-te-gadget{display:none!important}
.goog-tooltip,.goog-text-highlight{background:none!important;box-shadow:none!important}
</style>

{{-- Perbaikan tema gelap: harus dimuat SETELAH <style> di atas agar bisa menimpanya --}}
<link rel="stylesheet" href="{{ asset('css/tem-gelap-tambahan.css') }}?v={{ file_exists(public_path('css/tem-gelap-tambahan.css')) ? filemtime(public_path('css/tem-gelap-tambahan.css')) : 1 }}">
</head>
<body class="{{ session('tema', 'terang') }} {{ request()->routeIs('petugas.*', 'fasilitas.*', 'parameter-kerawanan.*', 'analisis.*') ? 'kartu-slim' : '' }}">

{{-- Widget Google Translate disembunyikan; dikendalikan dari pilihan Bahasa di halaman profil --}}
<div id="google_translate_element" style="position:absolute;left:-9999px;top:0" aria-hidden="true"></div>

<aside>
    <b style="font-size:18px"><i class="bi bi-water"></i> SIG Banjir</b>
    @php
        $menu = ['Grup utama' => ['dashboard' => ['grid', 'Dashboard'], 'peta' => ['map', 'Peta'], 'wilayah' => ['geo-alt', 'Wilayah'], 'kejadian-banjir' => ['cloud-rain-heavy', 'Kejadian banjir'], 'kawasan-rawan' => ['exclamation-triangle', 'Zona risiko'], 'petugas' => ['people', 'Petugas'], 'fasilitas' => ['hospital', 'Fasilitas']],
            'Analisis' => ['parameter-kerawanan' => ['sliders', 'Parameter'], 'analisis' => ['graph-up', 'Analisis'], 'laporan' => ['file-earmark-text', 'Laporan']]];
        if (auth()->user()->can('admin')) {
            $menu['Grup admin'] = ['pengguna' => ['person-gear', 'Manajemen pengguna'], 'profil' => ['person', 'Profil']];
        } else {
            $menu['Akun'] = ['profil' => ['person', 'Profil']];
        }
        $adaWelcome = trim($__env->yieldContent('welcome')) !== '';
    @endphp
    @foreach ($menu as $grup => $isi)
        <small>{{ __($grup) }}</small>
        @foreach ($isi as $r => [$ikon, $label])
            <a href="{{ route($r.'.index') }}" @class(['aktif' => request()->routeIs($r.'.*') && ! request()->routeIs('profil.layanan')])><i class="bi bi-{{ $ikon }}"></i>{{ __($label) }}</a>
        @endforeach
    @endforeach
    <a href="{{ route('profil.layanan') }}" @class(['aktif' => request()->routeIs('profil.layanan')])><i class="bi bi-book"></i>{{ __('Panduan') }}</a>
    <form method="post" action="{{ route('logout') }}">@csrf <button style="margin-top:16px;border:1px solid #ffffff55;background:none"><i class="bi bi-box-arrow-right"></i>{{ __('Keluar') }}</button></form>
</aside>
<main>
    <div @class(['panel', 'kepala', 'dengan-welcome' => $adaWelcome])>
        <div class="top">
            <form action="{{ route('wilayah.index') }}" style="flex:1">
                <div class="cari">
                    <i class="bi bi-search cari-ikon"></i>
                    <input type="search" id="cari" name="q" value="{{ request('q') }}" placeholder="Cari nama wilayah..." aria-label="Cari wilayah" autocomplete="off">
                    <ul id="hasil" hidden></ul>
                </div>
            </form>
            @include('partials.lonceng-notifikasi')

            <a href="{{ route('profil.index') }}" style="display:flex;align-items:center;gap:10px;color:inherit;text-decoration:none">
                @if (auth()->user()->foto)
                    <img src="{{ asset('storage/'.auth()->user()->foto) }}" alt="Foto profil"
                         style="width:44px;height:44px;border-radius:50%;object-fit:cover;border:2px solid #fff;box-shadow:0 2px 8px #0003">
                @else
                    <span style="width:44px;height:44px;border-radius:50%;background:#2563eb;color:#fff;display:grid;place-items:center;font-size:18px">
                        {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                    </span>
                @endif
                <span style="line-height:1.3">
                    <b>{{ auth()->user()->name }}</b><br>
                    <span style="background:#2563eb;color:#fff;padding:1px 10px;border-radius:20px;font-size:12px">
                        <i class="bi bi-shield-check"></i> {{ auth()->user()->role?->nama }}
                    </span>
                </span>
            </a>
        </div>

        @if ($adaWelcome)
            <div class="welcome">@yield('welcome')</div>
        @endif
    </div>

    @if (session('ok')) <p role="status">{{ session('ok') }}</p> @endif
    @foreach ($errors->all() as $e) <p style="color:#b91c1c">{{ $e }}</p> @endforeach
    @yield('content')
</main>

<script>
(() => {
  const input = document.getElementById('cari'), hasil = document.getElementById('hasil');
  let timer, ctrl;
  input.addEventListener('input', () => {
    clearTimeout(timer);
    const q = input.value.trim();
    if (!q) { hasil.hidden = true; return; }
    timer = setTimeout(() => cari(q), 150);
  });
  async function cari(q) {
    ctrl?.abort(); ctrl = new AbortController();
    try {
      const res = await fetch(@json(route('wilayah.cari')) + '?q=' + encodeURIComponent(q), {
        headers: { Accept: 'application/json' }, signal: ctrl.signal });
      tampil(await res.json());
    } catch (e) { if (e.name !== 'AbortError') console.error(e); }
  }
  function tampil(data) {
    hasil.replaceChildren();
    if (!data.length) {
      const li = document.createElement('li');
      li.className = 'kosong'; li.textContent = 'Wilayah tidak ditemukan';
      hasil.append(li);
    } else data.forEach(w => {
      const li = document.createElement('li');
      li.textContent = w.nama;
      li.onclick = () => location.href = @json(route('wilayah.index')) + '?q=' + encodeURIComponent(w.nama);
      hasil.append(li);
    });
    hasil.hidden = false;
  }
  document.addEventListener('click', e => { if (!e.target.closest('.cari')) hasil.hidden = true; });
  input.addEventListener('focus', () => { if (hasil.children.length) hasil.hidden = false; });
})();
</script>
 @include('partials.peta-pref')

@stack('scripts')

{{-- Penghubung: pilihan Bahasa di halaman profil -> Google Translate --}}
<script>
(() => {
  const bacaBahasa = () => {
    const m = document.cookie.match(/googtrans=\/id\/(\w+)/);
    return m ? m[1] : 'id';
  };

  function setBahasa(lang) {
    if (lang === bacaBahasa()) return;
    const hapus = 'googtrans=;expires=Thu, 01 Jan 1970 00:00:00 GMT;path=/';
    if (lang === 'id') {
      document.cookie = hapus;
      document.cookie = hapus + ';domain=' + location.hostname;
    } else {
      document.cookie = 'googtrans=/id/' + lang + ';path=/';
    }
    location.reload();
  }

  // Tampilkan pilihan sesuai bahasa yang sedang aktif
  const pilih = document.querySelector('select[name="bahasa"]');
  if (pilih) {
    pilih.value = bacaBahasa();
    pilih.classList.add('notranslate');
  }

  // Tangkap perubahan pilihan bahasa di halaman profil
  document.addEventListener('change', e => {
    if (e.target.matches('select[name="bahasa"]')) {
      e.stopImmediatePropagation();
      setBahasa(e.target.value);
    }
  }, true);
})();
</script>

<script>
function googleTranslateElementInit() {
    new google.translate.TranslateElement({
        pageLanguage: 'id',
        includedLanguages: 'en,id',
        layout: google.translate.TranslateElement.InlineLayout.SIMPLE
    }, 'google_translate_element');
}
</script>
<script src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
</body>
</html>