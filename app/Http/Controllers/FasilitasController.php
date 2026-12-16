<?php
// app/Http/Controllers/FasilitasController.php

namespace App\Http\Controllers;

use App\Models\Fasilitas;
use App\Models\Wilayah;
use Illuminate\Http\Request;

class FasilitasController extends Controller
{
    // Daftar jenis fasilitas pada dropdown. Ubah sesuai kebutuhan.
    private const JENIS = [
        'Puskesmas',
        'Rumah sakit',
        'Posko banjir',
        'Tempat evakuasi',
        'Lainnya',
    ];

    public function index()
    {
        return $this->halaman(null);
    }

    public function edit(Fasilitas $fasilitas)
    {
        return $this->halaman($fasilitas);
    }

    public function store(Request $request)
    {
        Fasilitas::create($this->validasi($request));

        return redirect()->route('fasilitas.index')->with('success', 'Data fasilitas berhasil disimpan.');
    }

    public function update(Request $request, Fasilitas $fasilitas)
    {
        $fasilitas->update($this->validasi($request));

        return redirect()->route('fasilitas.index')->with('success', 'Data fasilitas berhasil diperbarui.');
    }

    public function destroy(Fasilitas $fasilitas)
    {
        $fasilitas->delete();

        return redirect()->route('fasilitas.index')->with('success', 'Data fasilitas berhasil dihapus.');
    }

    private function halaman(?Fasilitas $edit)
    {
        return view('fasilitas', [
            'fasilitas' => Fasilitas::with('wilayah')->latest()->get(),
            'wilayahs'  => Wilayah::orderBy('nama')->get(),
            'jenisList' => self::JENIS,
            'edit'      => $edit,
        ]);
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'nama'       => ['required', 'string', 'max:150'],
            'jenis'      => ['required', 'string', 'max:50'],
            'wilayah_id' => ['required', 'exists:wilayahs,id'],
            'latitude'   => ['nullable', 'numeric', 'between:-90,90'],
            'longitude'  => ['nullable', 'numeric', 'between:-180,180'],
        ], [
            'nama.required'       => 'Nama fasilitas wajib diisi.',
            'jenis.required'      => 'Jenis fasilitas wajib dipilih.',
            'wilayah_id.required' => 'Wilayah fasilitas wajib dipilih.',
            'wilayah_id.exists'   => 'Wilayah fasilitas tidak valid.',
            'latitude.numeric'    => 'Latitude hanya boleh berisi angka, contoh: 0.4698459.',
            'latitude.between'    => 'Latitude harus di antara -90 dan 90.',
            'longitude.numeric'   => 'Longitude hanya boleh berisi angka, contoh: 101.4637467.',
            'longitude.between'   => 'Longitude harus di antara -180 dan 180.',
        ]);
    }
}
