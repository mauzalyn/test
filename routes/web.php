<?php
use App\Http\Controllers as C;
use Illuminate\Support\Facades\Route;

Route::get('login', [C\AuthController::class, 'form'])->middleware('guest')->name('login');
Route::post('login', [C\AuthController::class, 'login'])->middleware('throttle:5,1');

Route::get('daftar', [C\AuthController::class, 'daftarForm'])->middleware('guest')->name('daftar');
Route::post('daftar', [C\AuthController::class, 'daftar'])->middleware(['guest', 'throttle:5,1']);

Route::middleware(['auth'])->group(function () {
    Route::get('profil', [C\ProfilController::class, 'index'])->name('profil.index');
    Route::put('profil', [C\ProfilController::class, 'update'])->name('profil.update');
    Route::put('profil/password', [C\ProfilController::class, 'password'])->name('profil.password');
    Route::post('profil/foto', [C\ProfilController::class, 'foto'])->name('profil.foto');
    Route::get('profil/layanan', [C\ProfilController::class, 'layanan'])->name('profil.layanan');
    Route::post('profil/preferensi', [C\ProfilController::class, 'preferensi'])->name('profil.preferensi');
    Route::post('profil/keluar-lain', [C\ProfilController::class, 'keluarLain'])->name('profil.keluar-lain');
    Route::post('logout', [C\AuthController::class, 'logout'])->name('logout');

    // Preferensi peta dan notifikasi bencana
    Route::post('profil/peta', [C\PengaturanController::class, 'simpanPeta'])->name('profil.peta');
    Route::post('profil/notifikasi', [C\PengaturanController::class, 'simpanNotif'])->name('profil.notifikasi');
    Route::post('profil/notifikasi/tes', [C\PengaturanController::class, 'tesNotif'])->name('profil.notifikasi.tes');
    Route::get('notifikasi', [C\PengaturanController::class, 'daftarNotif'])->name('notifikasi.index');
    Route::post('notifikasi/baca', [C\PengaturanController::class, 'bacaSemua'])->name('notifikasi.baca');

    Route::redirect('/', '/dashboard');
    Route::get('dashboard', [C\DashboardController::class, 'index'])->name('dashboard.index');
    Route::get('peta', [C\PetaController::class, 'index'])->name('peta.index');
    Route::get('laporan', [C\LaporanController::class, 'index'])->name('laporan.index');
    Route::get('analisis', [C\AnalisisSpasialController::class, 'index'])->name('analisis.index');
    Route::post('analisis/nilai', [C\AnalisisSpasialController::class, 'nilai'])->name('analisis.nilai');
    Route::post('analisis/proses', [C\AnalisisSpasialController::class, 'proses'])->name('analisis.proses');

    // BARU: pencarian batas desa/kelurahan, dipakai bersama oleh halaman Wilayah dan Zona risiko.
    // Urutan sumber: cache -> BIG -> BIG cadangan -> OpenStreetMap. Dibatasi 20 permintaan per menit per pengguna.
    Route::get('batas-wilayah/cari', [C\BatasWilayahController::class, 'cari'])
        ->middleware('throttle:20,1')
        ->name('batas-wilayah.cari');

    // Wilayah: pencarian nama + ambil batas dari data BIG
    Route::get('wilayah/cari', [C\WilayahController::class, 'cari'])->name('wilayah.cari');
    Route::get('wilayah/batas-desa', [C\WilayahController::class, 'batasDesa'])->name('wilayah.batas-desa');
    Route::get('wilayah/batas-desa/{id}', [C\WilayahController::class, 'batasDesaDetail'])->whereNumber('id')->name('wilayah.batas-desa.detail');
    Route::resource('wilayah', C\WilayahController::class)->only(['index', 'store', 'update', 'destroy']);

    // Kejadian banjir: lokasi dicari lewat OpenStreetMap langsung dari browser,
    // jadi tidak perlu route khusus (route lokasi-google dihapus).
    Route::resource('kejadian-banjir', C\KejadianBanjirController::class)->only(['index', 'store', 'update', 'destroy']);

    // Zona risiko: ambil batas dari data BIG
    Route::get('kawasan-rawan/batas-desa', [C\KawasanRawanBanjirController::class, 'batasDesa'])->name('kawasan-rawan.batas-desa');
    Route::get('kawasan-rawan/batas-desa/{id}', [C\KawasanRawanBanjirController::class, 'batasDesaDetail'])->whereNumber('id')->name('kawasan-rawan.batas-desa.detail');
    Route::resource('kawasan-rawan', C\KawasanRawanBanjirController::class)->only(['index', 'store', 'update', 'destroy']);

    Route::resource('petugas', C\PetugasController::class)
        ->only(['index', 'store', 'edit', 'update', 'destroy'])
        ->parameters(['petugas' => 'petugas']);
    Route::resource('fasilitas', C\FasilitasController::class)
        ->only(['index', 'store', 'edit', 'update', 'destroy'])
        ->parameters(['fasilitas' => 'fasilitas']);

    // Dokumentasi foto kejadian banjir (menu setelah Fasilitas)
    Route::resource('dokumentasi', C\DokumentasiController::class)
        ->only(['index', 'store'])
        ->parameters(['dokumentasi' => 'dokumentasi']);

    Route::resource('parameter-kerawanan', C\ParameterKerawananController::class)
        ->only(['index', 'store', 'edit', 'update', 'destroy'])
        ->parameters(['parameter-kerawanan' => 'parameter']);

    Route::middleware('can:admin')->group(function () {
        Route::resource('pengguna', C\ManajemenPenggunaController::class)->only(['index', 'store', 'update', 'destroy']);
    });
});