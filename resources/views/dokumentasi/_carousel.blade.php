{{-- resources/views/dokumentasi/_carousel.blade.php
     Dipakai di dashboard: @include('dokumentasi._carousel', ['dokumentasi' => $dokumentasi]) --}}

<section class="doc-card" aria-label="Dokumentasi Kejadian Banjir">
  <header class="doc-head">
    <h2>
      <span class="doc-icon">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 7h3l2-3h6l2 3h3a1 1 0 0 1 1 1v11a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V8a1 1 0 0 1 1-1z"/><circle cx="12" cy="13" r="4"/></svg>
      </span>
      Dokumentasi Kejadian Banjir
    </h2>
    <a class="doc-all" href="{{ route('dokumentasi.index') }}">Lihat Semua →</a>
  </header>

  @if($dokumentasi->isEmpty())
    <div class="doc-empty">Belum ada dokumentasi. Tambahkan foto dari halaman Dokumentasi.</div>
  @else
    <div class="doc-carousel">
      <button type="button" class="doc-nav prev" id="docPrev" aria-label="Sebelumnya">‹</button>
      <div class="doc-track" id="docTrack">
        @foreach($dokumentasi as $d)
          <a class="doc-item" href="{{ route('dokumentasi.index') }}">
            <img class="photo" src="{{ asset('storage/'.$d->foto) }}" alt="Banjir di {{ $d->kecamatan }}" loading="lazy">
            <div class="doc-meta">
              <div>
                <strong>{{ $d->kecamatan }}</strong>
                <small>{{ \Carbon\Carbon::parse($d->tanggal)->locale('id')->translatedFormat('j F Y') }}</small>
              </div>
              <span class="badge {{ strtolower($d->status) }}">{{ $d->status }}</span>
            </div>
          </a>
        @endforeach
      </div>
      <button type="button" class="doc-nav next" id="docNext" aria-label="Berikutnya">›</button>
    </div>
    <div class="doc-dots" id="docDots"></div>
  @endif
</section>

<style>
  .doc-card{background:#fff;border-radius:18px;padding:16px;box-shadow:0 2px 12px rgba(30,64,175,.08);margin:16px 0}
  .doc-head{display:flex;justify-content:space-between;align-items:center;margin-bottom:12px}
  .doc-head h2{display:flex;align-items:center;gap:10px;margin:0;font-size:1.05rem;color:#0b1f6b}
  .doc-icon{display:grid;place-items:center;width:34px;height:34px;border-radius:10px;background:#2563eb;color:#fff}
  .doc-all{font-size:.85rem;font-weight:600;color:#2563eb;text-decoration:none}
  .doc-all:hover{text-decoration:underline}
  .doc-carousel{position:relative}
  .doc-track{display:flex;gap:14px;overflow-x:auto;scroll-snap-type:x mandatory;scroll-behavior:smooth;scrollbar-width:none;padding:2px}
  .doc-track::-webkit-scrollbar{display:none}
  .doc-item{flex:0 0 calc((100% - 28px)/3);scroll-snap-align:start;background:#fff;border-radius:14px;overflow:hidden;box-shadow:0 1px 8px rgba(30,64,175,.12);text-decoration:none}
  .doc-item .photo{aspect-ratio:16/9;width:100%;object-fit:cover;display:block;background:#dbe5fb}
  .doc-meta{display:flex;justify-content:space-between;align-items:center;gap:8px;padding:10px 12px}
  .doc-meta strong{display:block;font-size:.82rem;color:#0b1f6b}
  .doc-meta small{color:#475a8f;font-size:.78rem}
  .badge{padding:6px 14px;border-radius:999px;font-size:.78rem;font-weight:700;white-space:nowrap}
  .badge.tinggi{background:#fde2e2;color:#dc2626}
  .badge.siaga{background:#fdebd0;color:#d97706}
  .badge.waspada{background:#dbe7ff;color:#2563eb}
  .doc-nav{position:absolute;top:calc(50% - 40px);width:38px;height:38px;border:0;border-radius:50%;background:#fff;color:#2563eb;font-size:1.5rem;line-height:1;cursor:pointer;box-shadow:0 2px 10px rgba(0,0,0,.2);z-index:2}
  .doc-nav.prev{left:-8px}.doc-nav.next{right:-8px}
  .doc-dots{display:flex;justify-content:center;gap:6px;margin-top:12px}
  .doc-dots button{width:22px;height:6px;border:0;border-radius:99px;background:#cbd5ea;cursor:pointer;padding:0}
  .doc-dots button.active{background:#2563eb}
  .doc-empty{padding:28px;text-align:center;color:#475a8f}
  @media (max-width:900px){.doc-item{flex-basis:calc((100% - 14px)/2)}}
  @media (max-width:560px){.doc-item{flex-basis:100%}}
</style>

@if($dokumentasi->isNotEmpty())
<script>
(function(){
  const track = document.getElementById('docTrack');
  const dots  = document.getElementById('docDots');
  const items = track.querySelectorAll('.doc-item');
  const step  = () => items[0].getBoundingClientRect().width + 14;

  document.getElementById('docPrev').onclick = () => track.scrollBy({left:-step()});
  document.getElementById('docNext').onclick = () => track.scrollBy({left: step()});

  dots.innerHTML = [...items].map((_,i)=>`<button type="button" aria-label="Foto ${i+1}"></button>`).join('');
  const btns = [...dots.children];
  btns.forEach((b,i)=> b.onclick = () => track.scrollTo({left:i*step()}));
  const sync = () => {
    const idx = Math.round(track.scrollLeft/step());
    btns.forEach((b,i)=>b.classList.toggle('active',i===idx));
  };
  track.addEventListener('scroll',sync,{passive:true}); sync();
})();
</script>
@endif