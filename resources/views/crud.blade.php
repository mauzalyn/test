@extends('layouts.app')
@section('content')
@php
    $kelompok = ['Informasi utama' => ['info-circle', []], 'Hasil pengukuran' => ['rulers', []], 'Koordinat lokasi' => ['geo-alt', []], 'Keterangan tambahan' => ['pencil-square', []]];
    foreach ($fields as $name => $f) {
        $g = match (true) {
            in_array($name, ['tinggi_air', 'luas', 'bobot']) => 'Hasil pengukuran',
            in_array($name, ['latitude', 'longitude']) => 'Koordinat lokasi',
            in_array($name, ['keterangan', 'geojson']) => 'Keterangan tambahan',
            default => 'Informasi utama',
        };
        $kelompok[$g][1][$name] = $f;
    }
@endphp
<form class="formulir" method="post" action="{{ $edit ? route($route.'.update', $edit->id) : route($route.'.store') }}">
    @csrf
    @if ($edit) @method('PUT') @endif
    <h2>{{ $edit ? 'Ubah' : 'Input' }} data {{ strtolower($title) }}</h2>
    <small>Silakan lengkapi formulir berikut. Tanda * wajib diisi.</small>

    @foreach ($kelompok as $judul => [$ikon, $isi])
        @continue(empty($isi))
        <fieldset>
            <h3><i class="bi bi-{{ $ikon }}"></i> {{ $judul }}</h3>
            <div @class(['dua' => $judul === 'Koordinat lokasi'])>
                @foreach ($isi as $name => $f)
                    @php
                        $val = $f[1] === 'password' ? '' : old($name, $edit?->$name);
                        $wajib = str_contains($f[2], 'required') && ! ($edit && $name === 'password');
                    @endphp
                    <div>
                        <label for="{{ $name }}">{{ $f[0] }} @if ($wajib) <b style="color:#dc2626">*</b> @endif</label>
                        @if ($f[1] === 'select')
                            <select id="{{ $name }}" name="{{ $name }}" @required($wajib)>
                                <option value="">Pilih {{ strtolower($f[0]) }}</option>
                                @foreach ($f[3] as $id => $text) <option value="{{ $id }}" @selected($val == $id)>{{ $text }}</option> @endforeach
                            </select>
                        @elseif ($f[1] === 'textarea')
                            <textarea id="{{ $name }}" name="{{ $name }}" rows="4" placeholder="{{ $name === 'geojson' ? 'Tempel GeoJSON dari geojson.io' : 'Tulis catatan di sini' }}">{{ $val }}</textarea>
                        @else
                            <input id="{{ $name }}" name="{{ $name }}" type="{{ $f[1] }}" value="{{ $val }}" placeholder="Masukkan {{ strtolower($f[0]) }}" @required($wajib)>
                        @endif
                    </div>
                @endforeach
            </div>
            @if ($judul === 'Koordinat lokasi')
                <button type="button" class="gps" onclick="ambilLokasi()"><i class="bi bi-crosshair"></i> Ambil lokasi GPS</button>
            @endif
        </fieldset>
    @endforeach

    <button class="lebar"><i class="bi bi-floppy"></i> {{ $edit ? 'Simpan perubahan' : 'Simpan data' }}</button>
    @if ($edit) <a class="lebar batal" href="{{ route($route.'.index') }}">Batal</a>
    @else <button type="reset" class="lebar batal">Batal</button> @endif
</form>

@php $cols = collect($fields)->reject(fn ($f, $n) => in_array($n, ['password', 'geojson'])); @endphp
<div class="panel scroll">
    <table>
        <tr>@foreach ($cols as $f) <th>{{ $f[0] }}</th> @endforeach <th>Aksi</th></tr>
        @forelse ($items as $item)
            <tr>
                @foreach ($cols as $name => $f) <td>{{ $f[1] === 'select' ? ($f[3][$item->$name] ?? '-') : $item->$name }}</td> @endforeach
                <td>
                    <div style="display:flex;gap:8px">
                        <a href="{{ route($route.'.index', ['edit' => $item->id]) }}" style="padding:7px 14px;border-radius:8px;background:#f59e0b;color:#fff;text-decoration:none;white-space:nowrap"><i class="bi bi-pencil-square"></i> Ubah</a>
                        <form method="post" action="{{ route($route.'.destroy', $item->id) }}" onsubmit="return confirm('Hapus data ini beserta data terkait?')">
                            @csrf @method('DELETE')
                            <button style="background:#dc2626;white-space:nowrap"><i class="bi bi-trash"></i> Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="{{ $cols->count() + 1 }}">Belum ada data. Isi formulir di atas.</td></tr>
        @endforelse
    </table>
</div>
@if ($items->hasPages())
    <div style="display:flex;gap:12px">
        @if (! $items->onFirstPage()) <a href="{{ $items->previousPageUrl() }}">« Sebelumnya</a> @endif
        <span>Halaman {{ $items->currentPage() }} dari {{ $items->lastPage() }}</span>
        @if ($items->hasMorePages()) <a href="{{ $items->nextPageUrl() }}">Berikutnya »</a> @endif
    </div>
@endif
@endsection
@push('scripts')
<script>
function ambilLokasi() {
    navigator.geolocation.getCurrentPosition(
        p => {
            document.getElementById('latitude').value = p.coords.latitude.toFixed(7);
            document.getElementById('longitude').value = p.coords.longitude.toFixed(7);
        },
        () => alert('Lokasi tidak bisa diambil. Izinkan akses lokasi di browser.')
    );
}
</script>
@endpush