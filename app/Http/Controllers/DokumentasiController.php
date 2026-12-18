<?php

namespace App\Http\Controllers;

use App\Models\Dokumentasi;
use Illuminate\Http\Request;

class DokumentasiController extends Controller
{
    public function index()
    {
        $dokumentasi = Dokumentasi::latest('tanggal')->get();

        return view('dokumentasi.index', compact('dokumentasi'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'foto'      => 'required|image|max:4096',
            'kecamatan' => 'required|string|max:100',
            'tanggal'   => 'required|date',
            'status'    => 'required|in:Tinggi,Siaga,Waspada',
        ]);

        $data['foto'] = $request->file('foto')->store('dokumentasi', 'public');

        Dokumentasi::create($data);

        return back()->with('success', 'Foto berhasil disimpan.');
    }
}