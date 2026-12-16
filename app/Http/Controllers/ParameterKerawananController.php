<?php

namespace App\Http\Controllers;

use App\Models\ParameterKerawanan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ParameterKerawananController extends Controller
{
    public function index()
    {
        return $this->halaman(null);
    }

    public function edit(ParameterKerawanan $parameter)
    {
        return $this->halaman($parameter);
    }

    public function store(Request $request)
    {
        ParameterKerawanan::create($this->validasi($request));

        return redirect()->route('parameter-kerawanan.index')->with('success', 'Parameter berhasil disimpan.');
    }

    public function update(Request $request, ParameterKerawanan $parameter)
    {
        $parameter->update($this->validasi($request, $parameter));

        return redirect()->route('parameter-kerawanan.index')->with('success', 'Parameter berhasil diperbarui.');
    }

    public function destroy(ParameterKerawanan $parameter)
    {
        $parameter->delete();

        return redirect()->route('parameter-kerawanan.index')->with('success', 'Parameter berhasil dihapus.');
    }

    private function halaman(?ParameterKerawanan $edit)
    {
        return view('parameter-kerawanan', [
            'parameters' => ParameterKerawanan::orderBy('id')->get(),
            'edit'       => $edit,
        ]);
    }

    private function validasi(Request $request, ?ParameterKerawanan $parameter = null): array
    {
        // Izinkan penulisan koma (0,30) dengan mengubahnya menjadi titik
        if ($request->filled('bobot')) {
            $request->merge(['bobot' => str_replace(',', '.', trim($request->input('bobot')))]);
        }

        return $request->validate([
            'nama'  => [
                'required', 'string', 'max:100',
                Rule::unique(ParameterKerawanan::class, 'nama')->ignore($parameter?->id),
            ],
            'bobot' => ['required', 'numeric', 'between:0,1'],
        ], [
            'nama.required'  => 'Nama parameter wajib diisi.',
            'nama.unique'    => 'Nama parameter ini sudah ada.',
            'bobot.required' => 'Bobot parameter wajib diisi.',
            'bobot.numeric'  => 'Bobot hanya boleh berisi angka, contoh: 0.30.',
            'bobot.between'  => 'Bobot harus di antara 0 dan 1.',
        ]);
    }
}

