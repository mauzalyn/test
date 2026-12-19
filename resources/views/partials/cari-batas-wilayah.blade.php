{{--
    Kartu "Ambil batas dari data BIG".
    Parameter (semua opsional):
      mode        'kelurahan' (default) = cari satu kelurahan. 'kecamatan' = cari satu kecamatan utuh.
      desaId      id input nama kelurahan yang SUDAH ada di halaman. Kosong = tampilkan kolom sendiri (hanya mode kelurahan).
      kecId       id input kecamatan yang SUDAH ada di halaman. Kosong = tampilkan kolom sendiri.
      kotaId      id input kota yang SUDAH ada di halaman. Kosong = tampilkan kolom sendiri.
      pakaiDetail true = tampilkan pilihan "Tingkat detail batas". Default false.
      kotaAwal    isi awal kolom kota sendiri. Default 'Pekanbaru'.
      target      id textarea GeoJSON tujuan. Default 'geojson'.
--}}
@php
    $mode = $mode ?? 'kelurahan';
    $desaId = $desaId ?? null;
    $kecId = $kecId ?? null;
    $kotaId = $kotaId ?? null;
    $pakaiDetail = $pakaiDetail ?? false;
    $kotaAwal = $kotaAwal ?? 'Pekanbaru';
    $target = $target ?? 'geojson';
    $modeKec = $mode === 'kecamatan';
@endphp

<style>
.bw-kartu{border:1px solid #e6eaf6;border-radius:12px;padding:16px;margin-bottom:16px;background:#fff}
.bw-kartu .bw-judul{color:#0b2a66}
.bw-kartu .bw-ket{margin:4px 0 12px;font-size:12px;color:#64708a}
.bw-kartu .bw-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:14px}
.bw-kartu label{display:block;margin-bottom:5px;font-weight:600;color:#0b2a66}
.bw-kartu input,.bw-kartu select{max-width:none;margin-bottom:4px;background:#fff}
.bw-kartu #bw-tombol{display:block;width:100%;margin-top:12px;padding:12px;text-align:center;border-radius:10px;font-weight:600}
.bw-kartu #bw-status{margin-top:8px;font-size:13px;color:#64708a;line-height:1.5}
.bw-kartu #bw-status.ok{color:#15803d}
.bw-kartu #bw-status.salah{color:#b91c1c}
.bw-kartu #bw-status.peringatan{color:#b45309}
</style>

<div class="bw-kartu">
    <b class="bw-judul"><i class="bi bi-cloud-download"></i> {{ $modeKec ? 'Ambil batas kecamatan' : 'Ambil batas kelurahan' }}</b>
    <p class="bw-ket">
        Dicari otomatis dari BIG. Kalau BIG tidak bisa dihubungi, dicoba layanan cadangan lalu OpenStreetMap.
        Hasil yang pernah berhasil disimpan, jadi pencarian berikutnya lebih cepat.
        @if ($modeKec) Seluruh kelurahan di kecamatan itu diambil sekaligus, sehingga tampil sebagai satu kecamatan utuh. @endif
    </p>

    <div class="bw-grid">
        @unless ($modeKec || $desaId)
            <div><label for="bw-desa">Kelurahan</label><input id="bw-desa" type="text" placeholder="Contoh: Simpang Tiga" autocomplete="off"></div>
        @endunless
        @unless ($kecId)
            <div><label for="bw-kec">Kecamatan</label><input id="bw-kec" type="text" placeholder="Contoh: Bukit Raya" autocomplete="off"></div>
        @endunless
        @unless ($kotaId)
            <div><label for="bw-kota">Kota/Kabupaten</label><input id="bw-kota" type="text" value="{{ $kotaAwal }}" placeholder="Contoh: Pekanbaru" autocomplete="off"></div>
        @endunless
        @if ($pakaiDetail)
            <div>
                <label for="bw-detail">Tingkat detail batas</label>
                <select id="bw-detail">
                    <option value="rinci">Rinci (data besar)</option>
                    <option value="sedang" selected>Sedang (disarankan)</option>
                    <option value="kasar">Kasar (data kecil)</option>
                </select>
            </div>
        @endif
    </div>

    {{-- type="button" wajib, supaya klik tidak mengirim form --}}
    <button type="button" id="bw-tombol" class="tombol-simpan"><i class="bi bi-search"></i> {{ $modeKec ? 'Cari batas kecamatan' : 'Cari batas kelurahan' }}</button>
    <div id="bw-status"></div>
</div>

@push('scripts')
<script>
(() => {
  const MODE_KEC = @json($modeKec);
  const URL_CARI = @json($modeKec ? route('batas-wilayah.kecamatan') : route('batas-wilayah.cari'));
  const ID_DESA = @json($desaId), ID_KEC = @json($kecId), ID_KOTA = @json($kotaId), ID_TARGET = @json($target);

  const tombol = document.getElementById('bw-tombol');
  const status = document.getElementById('bw-status');
  const ambil = (idLuar, idSendiri) => (document.getElementById(idLuar || idSendiri)?.value || '').trim();

  function pesan(kelas, teks) { status.className = kelas; status.textContent = teks; }

  async function cari() {
    const desa = MODE_KEC ? '' : ambil(ID_DESA, 'bw-desa');
    const kecamatan = ambil(ID_KEC, 'bw-kec');
    const kota = ambil(ID_KOTA, 'bw-kota');
    const detail = document.getElementById('bw-detail')?.value || 'sedang';

    if (MODE_KEC && !kecamatan) { pesan('peringatan', ID_KEC ? 'Isi kolom kecamatan di atas dulu.' : 'Isi nama kecamatan dulu.'); return; }
    if (!MODE_KEC && !desa) { pesan('peringatan', ID_DESA ? 'Isi kolom kelurahan di atas dulu.' : 'Isi nama kelurahan dulu.'); return; }

    const ta = document.getElementById(ID_TARGET);
    if (!ta) { pesan('salah', 'Kolom GeoJSON (#' + ID_TARGET + ') tidak ditemukan di halaman ini.'); return; }

    tombol.disabled = true;
    pesan('peringatan', 'Mencari batas wilayah... (bisa sampai 1 menit kalau server BIG lambat)');

    try {
      const q = new URLSearchParams(MODE_KEC ? { kecamatan, kota, detail } : { desa, kecamatan, kota, detail });
      let res, teks;
      try {
        res = await fetch(URL_CARI + '?' + q, { headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' }, credentials: 'same-origin' });
        teks = await res.text();
      } catch (e) {
        pesan('salah', 'Tidak bisa menghubungi server aplikasi. Pastikan "php artisan serve" masih berjalan.');
        return;
      }

      let data;
      try { data = JSON.parse(teks); }
      catch (e) {
        pesan('salah', res.status === 404
          ? 'Route pencarian batas belum terdaftar. Jalankan "php artisan route:clear" lalu cek routes/web.php.'
          : res.status === 419 || res.status === 401
            ? 'Sesi habis, muat ulang halaman lalu coba lagi.'
            : 'Server mengembalikan balasan tak terduga (HTTP ' + res.status + '). Lihat storage/logs/laravel.log.');
        return;
      }

      if (!res.ok || !data.ok) {
        const validasi = data.errors ? Object.values(data.errors).flat().join(' ') : '';
        pesan('salah', data.pesan || validasi || data.message || 'Gagal mencari (HTTP ' + res.status + ').');
        return;
      }

      ta.value = JSON.stringify(data.geojson);
      ta.dispatchEvent(new Event('input', { bubbles: true })); // supaya validasi/pratinjau di halaman ikut jalan

      let info = '✓ Ditemukan di ' + data.sumber + (data.dari_cache ? ' (dari cache)' : '') + (MODE_KEC ? ', ' + data.jumlah + ' bagian wilayah' : '') + '.';
      if (data.sumber === 'OpenStreetMap') info += ' Data OpenStreetMap bukan data resmi, cocokkan dulu dengan batas yang sebenarnya. ' + (data.atribusi || '');
      pesan(data.sumber === 'OpenStreetMap' ? 'peringatan' : 'ok', info);
    } finally {
      tombol.disabled = false;
    }
  }

  tombol.addEventListener('click', cari);
  document.querySelectorAll('.bw-kartu input').forEach(el => el.addEventListener('keydown', e => {
    if (e.key === 'Enter') { e.preventDefault(); cari(); }
  }));
})();
</script>
@endpush