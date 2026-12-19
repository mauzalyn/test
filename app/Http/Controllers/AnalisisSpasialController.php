<?php
// app/Http/Controllers/AnalisisSpasialController.php

namespace App\Http\Controllers;

use App\Models\HasilAnalisis;
use App\Models\KategoriKerawanan;
use App\Models\NilaiParameter;
use App\Models\ParameterKerawanan;
use App\Models\Wilayah;
use App\Services\Gis\KlasifikasiKerawananService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AnalisisSpasialController extends Controller
{
    public function index()
    {
        return view('analisis', [
           'wilayahs'   => Wilayah::orderBy('kecamatan')->get(),
            'parameters' => ParameterKerawanan::orderBy('id')->get(),
            'nilais'     => NilaiParameter::with(['wilayah', 'parameter'])
                                ->orderBy('wilayah_id')
                                ->orderBy('parameter_id')
                                ->get(),
            'hasil'      => HasilAnalisis::with(['wilayah', 'kategori'])
                                ->orderByDesc('total_skor')
                                ->get(),
        ]);
    }

    public function nilai(Request $request)
    {
        $data = $request->validate([
            'wilayah_id'   => ['required', Rule::exists((new Wilayah)->getTable(), 'id')],
            'parameter_id' => ['required', Rule::exists((new ParameterKerawanan)->getTable(), 'id')],
            'skor'         => ['required', 'integer', 'between:1,5'],
        ], [
            'wilayah_id.required'   => 'Wilayah yang dinilai wajib dipilih.',
            'wilayah_id.exists'     => 'Wilayah tidak valid.',
            'parameter_id.required' => 'Parameter penilaian wajib dipilih.',
            'parameter_id.exists'   => 'Parameter tidak valid.',
            'skor.required'         => 'Skor parameter wajib dipilih.',
            'skor.integer'          => 'Skor harus berupa angka bulat.',
            'skor.between'          => 'Skor harus di antara 1 dan 5.',
        ]);

        // Satu skor per kombinasi wilayah + parameter: kalau sudah ada, diperbarui
        $nilai = NilaiParameter::updateOrCreate(
            ['wilayah_id' => $data['wilayah_id'], 'parameter_id' => $data['parameter_id']],
            ['skor' => $data['skor']]
        );

        $pesan = $nilai->wasRecentlyCreated ? 'Skor berhasil disimpan.' : 'Skor berhasil diperbarui.';

        return redirect()->route('analisis.index')->with('success', $pesan);
    }

    /**
     * Menghitung skor dan kategori tiap wilayah memakai KlasifikasiKerawananService.
     * Hanya wilayah yang semua parameternya sudah diberi skor yang diproses.
     */
    public function proses(KlasifikasiKerawananService $service)
    {
        $jumlahParameter = ParameterKerawanan::count();
        if ($jumlahParameter === 0) {
            return back()->with('error', 'Belum ada parameter. Tambahkan parameter kerawanan terlebih dahulu.');
        }

        $daftarKategori = KategoriKerawanan::all();
        if ($daftarKategori->isEmpty()) {
            return back()->with('error', 'Belum ada data kategori kerawanan. Isi tabel kategori_kerawanan terlebih dahulu.');
        }

        $nilaiPerWilayah = NilaiParameter::with('parameter')->get()->groupBy('wilayah_id');

        $diproses = 0;
        $belumLengkap = 0;
        $tanpaKategori = 0;

        DB::transaction(function () use ($service, $daftarKategori, $nilaiPerWilayah, $jumlahParameter, &$diproses, &$belumLengkap, &$tanpaKategori) {
            foreach (Wilayah::all() as $wilayah) {
                $nilai = $nilaiPerWilayah->get($wilayah->id, collect());

                if ($nilai->count() < $jumlahParameter) {
                    $belumLengkap++;
                    continue;
                }

                $total = $service->skor($nilai);
                $kategori = $service->kategori($total, $daftarKategori);

                if (! $kategori) {
                    $tanpaKategori++;
                    continue;
                }

                HasilAnalisis::updateOrCreate(
                    ['wilayah_id' => $wilayah->id],
                    ['kategori_id' => $kategori->id, 'total_skor' => $total]
                );
                $diproses++;
            }
        });

        if ($diproses === 0) {
            $alasan = $belumLengkap > 0
                ? 'Belum ada wilayah dengan skor lengkap untuk semua parameter.'
                : 'Tidak ada kategori kerawanan yang cocok dengan skor yang dihasilkan.';
            return back()->with('error', $alasan);
        }

        $pesan = "Analisis selesai: {$diproses} wilayah diproses";
        if ($belumLengkap > 0) {
            $pesan .= ", {$belumLengkap} wilayah dilewati karena skornya belum lengkap";
        }
        if ($tanpaKategori > 0) {
            $pesan .= ", {$tanpaKategori} wilayah dilewati karena tidak ada kategori yang cocok";
        }

        return redirect()->route('analisis.index')->with('success', $pesan . '.');
    }
}