@extends('layouts.app')
@section('content')
<form class="formulir" method="post" action="{{ route('analisis.nilai') }}">
    @csrf
    <h2>Input skor parameter</h2>
    <small>Beri skor 1 sampai 5 untuk tiap wilayah. Tanda * wajib diisi.</small>
    <fieldset>
        <h3><i class="bi bi-sliders"></i> Penilaian</h3>
        <label for="wilayah_id">Wilayah *</label>
        <select id="wilayah_id" name="wilayah_id" required>
            <option value="">Pilih wilayah</option>
            @foreach ($wilayah as $x) <option value="{{ $x->id }}">{{ $x->nama }}</option> @endforeach
        </select>
        <label for="parameter_id">Parameter *</label>
        <select id="parameter_id" name="parameter_id" required>
            <option value="">Pilih parameter</option>
            @foreach ($parameter as $x) <option value="{{ $x->id }}">{{ $x->nama }}</option> @endforeach
        </select>
        <label for="skor">Skor *</label>
        <input id="skor" type="number" name="skor" min="1" max="5" placeholder="1 sampai 5" required>
    </fieldset>
    <button class="lebar"><i class="bi bi-floppy"></i> Simpan skor</button>
    <button type="reset" class="lebar batal">Batal</button>
</form>
<form method="post" action="{{ route('analisis.proses') }}">@csrf <button><i class="bi bi-play-fill"></i> Proses analisis</button></form>
<div class="panel scroll">
    <table>
        <tr><th>Wilayah</th><th>Skor</th><th>Kategori</th></tr>
        @forelse ($hasil as $h) <tr><td>{{ $h->wilayah->nama }}</td><td>{{ $h->total_skor }}</td><td>{{ $h->kategori->nama }}</td></tr>
        @empty <tr><td colspan="3">Belum ada hasil analisis.</td></tr>
        @endforelse
    </table>
</div>
<div class="panel scroll">
    <b>Skor yang sudah disimpan</b>
    <table>
        <tr><th>Wilayah</th><th>Parameter</th><th>Skor</th></tr>
        @forelse ($nilai as $n)
            <tr><td>{{ $n->wilayah->nama }}</td><td>{{ $n->parameter->nama }}</td><td>{{ $n->skor }}</td></tr>
        @empty
            <tr><td colspan="3">Belum ada skor.</td></tr>
        @endforelse
    </table>
</div>
@endsection