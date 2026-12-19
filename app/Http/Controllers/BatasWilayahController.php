<?php

namespace App\Http\Controllers;

use App\Exceptions\BatasWilayahGagal;
use App\Services\BatasWilayahService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

/*
 | Daftarkan di routes/web.php (di dalam grup middleware auth yang sama dengan halaman Wilayah dan Zona risiko):
 |
 |   use App\Http\Controllers\BatasWilayahController;
 |   Route::get('/batas-wilayah/cari', [BatasWilayahController::class, 'cari'])->name('batas-wilayah.cari');
 */
class BatasWilayahController extends Controller
{
    public function cari(Request $request, BatasWilayahService $layanan): JsonResponse
    {
        $v = $request->validate([
            'desa' => 'required|string|max:100',
            'kecamatan' => 'nullable|string|max:100',
            'kota' => 'nullable|string|max:100',
            'detail' => 'nullable|string|max:40',
            'segarkan' => 'nullable|boolean',
        ], [
            'desa.required' => 'Nama desa/kelurahan wajib diisi dulu.',
        ]);

        try {
            $hasil = $layanan->cari(
                $v['desa'],
                $v['kecamatan'] ?? null,
                $v['kota'] ?? null,
                $v['detail'] ?? 'sedang',
                (bool) ($v['segarkan'] ?? false),
            );

            return response()->json(['ok' => true] + $hasil);
        } catch (BatasWilayahGagal $e) {
            return response()->json(['ok' => false, 'pesan' => $e->getMessage(), 'rincian' => $e->rincian], $e->status);
        } catch (Throwable $e) {
            report($e);

            return response()->json([
                'ok' => false,
                'pesan' => 'Terjadi kesalahan di server aplikasi: ' . $e->getMessage() . ' (rincian ada di storage/logs/laravel.log)',
            ], 500);
        }
    }
}