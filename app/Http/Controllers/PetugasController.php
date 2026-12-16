<?php
// app/Http/Controllers/PetugasController.php

namespace App\Http\Controllers;

use App\Models\Petugas;
use App\Models\Wilayah;
use Illuminate\Http\Request;

class PetugasController extends Controller
{
    public function index()
    {
        return $this->halaman(null);
    }

    public function edit(Petugas $petugas)
    {
        return $this->halaman($petugas);
    }

    public function store(Request $request)
    {
        Petugas::create($this->validasi($request));

        return redirect()->route('petugas.index')->with('success', 'Data petugas berhasil disimpan.');
    }

    public function update(Request $request, Petugas $petugas)
    {
        $petugas->update($this->validasi($request));

        return redirect()->route('petugas.index')->with('success', 'Data petugas berhasil diperbarui.');
    }

    public function destroy(Petugas $petugas)
    {
        $petugas->delete();

        return redirect()->route('petugas.index')->with('success', 'Data petugas berhasil dihapus.');
    }

    private function halaman(?Petugas $edit)
    {
        return view('petugas', [
            'petugas'  => Petugas::with('wilayah')->latest()->get(),
            'wilayahs' => Wilayah::orderBy('nama')->get(),
            'edit'     => $edit,
        ]);
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'nama'       => ['required', 'string', 'max:100'],
            // 08xxxxxxxxxx, 628xxxxxxxxxx, atau +628xxxxxxxxxx (hanya angka)
            'telepon'    => ['bail', 'required', 'regex:/^(\+62|62|0)8[0-9]{8,12}$/'],
            'wilayah_id' => ['required', 'exists:wilayahs,id'],
        ], [
            'nama.required'       => 'Nama lengkap petugas wajib diisi.',
            'nama.max'            => 'Nama maksimal 100 karakter.',
            'telepon.required'    => 'Nomor telepon wajib diisi.',
            'telepon.regex'       => 'Nomor telepon hanya boleh berisi angka dan harus diawali 08 atau +628, contoh: 081234567890.',
            'wilayah_id.required' => 'Wilayah tugas wajib dipilih.',
            'wilayah_id.exists'   => 'Wilayah tugas tidak valid.',
        ]);
    }
}