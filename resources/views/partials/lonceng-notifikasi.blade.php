{{-- Dipasang di topbar layouts/app.blade.php, antara form pencarian dan link profil --}}
<style>
.lonceng{--ln-bg:#fff;--ln-text:#142050;--ln-muted:#5b6784;--ln-border:#dfe7f6;--ln-hover:#f1f6ff;--ln-unread:#e8f0ff;--ln-link:#1f56d6;position:relative;flex:none}
body.gelap .lonceng{--ln-bg:#172242;--ln-text:#eef2ff;--ln-muted:#a8b6dc;--ln-border:#2f3f6e;--ln-hover:#1e2d57;--ln-unread:#1f2f5f;--ln-link:#9cc2ff}
.lonceng .lonceng-tombol{position:relative;display:grid;place-items:center;width:42px;height:42px;padding:0;border-radius:50%;background:var(--ln-bg);border:1px solid var(--ln-border);box-shadow:none;font-size:18px}
.lonceng .lonceng-tombol i{color:var(--ln-text)}
.lonceng .lonceng-tombol:focus-visible,.lonceng .lonceng-baca:focus-visible{outline:2px solid var(--ln-link);outline-offset:2px}
.lonceng-badge{position:absolute;top:-4px;right:-4px;min-width:18px;height:18px;padding:0 5px;border-radius:9px;background:#dc2626;color:#fff;font-size:11px;font-weight:700;line-height:18px;text-align:center}
.lonceng-panel{position:absolute;right:0;top:calc(100% + 8px);width:min(360px,92vw);z-index:60;background:var(--ln-bg);color:var(--ln-text);border:1px solid var(--ln-border);border-radius:14px;box-shadow:0 14px 40px #0003;overflow:hidden}
.lonceng-kepala{display:flex;align-items:center;justify-content:space-between;gap:10px;padding:12px 14px;border-bottom:1px solid var(--ln-border)}
.lonceng-kepala b{color:var(--ln-text)}
.lonceng .lonceng-baca{padding:4px 8px;border-radius:8px;background:none;box-shadow:none;color:var(--ln-link);font-size:12px;font-weight:600}
.lonceng-panel ul{list-style:none;margin:0;padding:0;max-height:360px;overflow:auto}
.lonceng-panel li{border-bottom:1px solid var(--ln-border)}
.lonceng-panel li:last-child{border-bottom:0}
.lonceng-item,body.gelap main .lonceng a.lonceng-item,.lonceng a.lonceng-item{display:grid;gap:2px;padding:12px 14px;color:var(--ln-text);text-decoration:none}
.lonceng a.lonceng-item:hover{background:var(--ln-hover)}
.lonceng-item.baru{background:var(--ln-unread)}
.lonceng-item b{color:var(--ln-text);font-size:13px}
.lonceng-item span{color:var(--ln-text);font-size:12.5px}
.lonceng-item small{color:var(--ln-muted);font-size:11.5px}
.lonceng-kosong{padding:22px 14px;text-align:center;color:var(--ln-muted)}
</style>

<div class="lonceng">
    <button type="button" class="lonceng-tombol" id="lonceng-tombol" aria-label="Notifikasi" aria-haspopup="true" aria-expanded="false">
        <i class="bi bi-bell"></i><span class="lonceng-badge" id="lonceng-badge" hidden>0</span>
    </button>
    <div class="lonceng-panel" id="lonceng-panel" hidden>
        <div class="lonceng-kepala">
            <b>Notifikasi</b>
            <button type="button" class="lonceng-baca" id="lonceng-baca">Tandai semua dibaca</button>
        </div>
        <ul id="lonceng-daftar"></ul>
    </div>
</div>

<script>
(() => {
  const tombol = document.getElementById('lonceng-tombol'), panel = document.getElementById('lonceng-panel'),
        badge = document.getElementById('lonceng-badge'), daftar = document.getElementById('lonceng-daftar'),
        baca = document.getElementById('lonceng-baca');
  const URL_DAFTAR = @json(route('notifikasi.index')), URL_BACA = @json(route('notifikasi.baca')), CSRF = @json(csrf_token());

  async function muat(paksa = false) {
    if (document.hidden && !paksa) return;
    try {
      const r = await fetch(URL_DAFTAR, { headers: { Accept: 'application/json' } });
      if (r.ok) tampil(await r.json());
    } catch (e) { /* jaringan putus: coba lagi pada siklus berikutnya */ }
  }

  function tampil(d) {
    badge.hidden = !d.belum_dibaca;
    badge.textContent = d.belum_dibaca > 99 ? '99+' : d.belum_dibaca;
    daftar.replaceChildren();
    if (!d.items.length) {
      const li = document.createElement('li');
      li.className = 'lonceng-kosong'; li.textContent = 'Belum ada notifikasi.';
      daftar.append(li); return;
    }
    d.items.forEach(n => {
      const li = document.createElement('li');
      const a = document.createElement(n.url ? 'a' : 'div');
      if (n.url) a.href = n.url;
      a.className = 'lonceng-item' + (n.baca ? '' : ' baru');
      const j = document.createElement('b'); j.textContent = n.judul;
      const p = document.createElement('span'); p.textContent = n.pesan;
      const w = document.createElement('small'); w.textContent = n.waktu;
      a.append(j, p, w); li.append(a); daftar.append(li);
    });
  }

  function atur(buka) {
    panel.hidden = !buka;
    tombol.setAttribute('aria-expanded', buka);
    if (buka) muat(true);
  }

  tombol.addEventListener('click', () => atur(panel.hidden));
  document.addEventListener('click', e => { if (!e.target.closest('.lonceng')) atur(false); });
  document.addEventListener('keydown', e => { if (e.key === 'Escape') atur(false); });
  baca.addEventListener('click', async () => {
    await fetch(URL_BACA, { method: 'POST', headers: { 'X-CSRF-TOKEN': CSRF, Accept: 'application/json' } });
    muat(true);
  });

  muat(true);
  setInterval(muat, 60000);
})();
</script>
