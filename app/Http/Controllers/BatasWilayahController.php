<?php

namespace App\Http\Controllers;

use App\Exceptions\BatasWilayahGagal;
use App\Services\BatasWilayahService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

class BatasWilayahController extends Controller
{
    // Batas satu kelurahan (dipakai halaman Zona risiko)
    public function cari(Request $request, BatasWilayahService $layanan): JsonResponse
    {
        $v = $request->validate([
            'desa' => 'required|string|max:100',
            'kecamatan' => 'nullable|string|max:100',
            'kota' => 'nullable|string|max:100',
            'detail' => 'nullable|string|max:40',
            'segarkan' => 'nullable|boolean',
        ], [
            'desa.required' => 'Nama kelurahan wajib diisi dulu.',
        ]);

        return $this->jalankan(fn () => $layanan->cari(
            $v['desa'],
            $v['kecamatan'] ?? null,
            $v['kota'] ?? null,
            $v['detail'] ?? 'sedang',
            (bool) ($v['segarkan'] ?? false),
        ));
    }

    // Batas satu kecamatan utuh (dipakai halaman Wilayah)
    public function kecamatan(Request $request, BatasWilayahService $layanan): JsonResponse
    {
        $v = $request->validate([
            'kecamatan' => 'required|string|max:100',
            'kota' => 'nullable|string|max:100',
            'detail' => 'nullable|string|max:40',
            'segarkan' => 'nullable|boolean',
        ], [
            'kecamatan.required' => 'Nama kecamatan wajib diisi dulu.',
        ]);

        return $this->jalankan(fn () => $layanan->cariKecamatan(
            $v['kecamatan'],
            $v['kota'] ?? null,
            $v['detail'] ?? 'sedang',
            (bool) ($v['segarkan'] ?? false),
        ));
    }

    private function jalankan(callable $aksi): JsonResponse
    {
        try {
            return response()->json(['ok' => true] + $aksi());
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