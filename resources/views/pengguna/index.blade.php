@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
@if(session('ok')) <div class="up">{{ session('ok') }}</div> @endif
<style>
    .up { background:#fff; border:1px solid #d5e0f3; border-radius:16px; padding:24px; margin-bottom:16px; color:#0b2454; box-shadow:0 4px 16px rgba(0,80,200,.08); }
    .up h2 { margin:0 0 4px; font-size:22px; font-weight:700; }
    .up h3 { margin:0; font-size:16px; font-weight:700; }
    .up p { margin:0; font-size:13px; color:#4b5b6b; }
    .up-bagian { border-top:1px solid #e2ebf3; margin-top:18px; padding-top:18px; }
    .up label { display:block; margin:12px 0 6px; font-weight:600; font-size:14px; }
    .up label b { color:#dc2626; }
    .up input, .up select { width:100%; padding:10px 14px; margin-bottom:4px; border:1px solid #c9d6ee; border-radius:10px; background:#fff; font-size:14px; color:#0b2454; }
    .up input:focus, .up select:focus { outline:none; border-color:#0860c8; box-shadow:0 0 0 3px rgba(8,96,200,.15); }
    .up .galat { display:block; color:#dc2626; font-size:12px; }
    .up-info { background:#e6f2ff; border-radius:10px; padding:12px 14px; margin:12px 0; }
    .up-btn { display:block; width:100%; padding:12px; margin-top:10px; border:1px solid #c9d6ee; border-radius:10px; background:#fff; color:#0050c8; font-weight:600; text-align:center; text-decoration:none; cursor:pointer; }
    .up-btn.utama { border:0; color:#fff; background:linear-gradient(135deg,#0086f5,#0050c8); }
    .up-tabel { overflow-x:auto; }
    .up-tabel table { width:100%; border-collapse:collapse; font-size:14px; }
    .up-tabel th, .up-tabel td { text-align:left; padding:12px 10px; border-bottom:1px solid #e2ebf3; }
    .up-tabel td form { display:inline; }
    .aksi { display:inline-block; border:0; border-radius:8px; padding:8px 14px; color:#fff; text-decoration:none; cursor:pointer; }
    .aksi.ubah { background:#ff9800; }
    .aksi.hapus { background:#e60000; }
</style>

<form class="up" action="{{ $edit ? route('pengguna.update', $edit->id) : route('pengguna.store') }}" method="POST">
    @csrf
    @if($edit) @method('PUT') @endif

    <h2>{{ $edit ? 'Ubah' : 'Tambah' }} Pengguna</h2>
    <p>Daftarkan akun pengguna baru untuk mengakses aplikasi SIG Banjir. Lengkapi informasi berikut sesuai identitas dan hak akses pengguna.</p>

    <div class="up-bagian">
        <h3>Informasi Identitas</h3>
        <p>Masukkan identitas pengguna yang akan didaftarkan.</p>

        <label for="name">Nama Lengkap <b>*</b></label>
        <input type="text" id="name" name="name" value="{{ old('name', $edit?->name) }}" placeholder="Contoh: Budi Santoso" required>
        @error('name') <span class="galat">{{ $message }}</span> @enderror

        <label for="email">Alamat Email <b>*</b></label>
        <input type="email" id="email" name="email" value="{{ old('email', $edit?->email) }}" placeholder="Contoh: budi@gmail.com" autocomplete="off" required>
        <p>Gunakan alamat email aktif dan valid.</p>
        @error('email') <span class="galat">{{ $message }}</span> @enderror
    </div>

    <div class="up-bagian">
        <h3>Keamanan Akun</h3>
        <p>Buat kata sandi untuk melindungi akun pengguna.</p>

        <label for="password">Kata Sandi @unless($edit)<b>*</b>@endunless</label>
        <input type="password" id="password" name="password" placeholder="{{ $edit ? 'Kosongkan jika tidak diganti' : 'Masukkan kata sandi' }}" autocomplete="new-password" @required(!$edit)>
        <p>Minimal 8 karakter. Gunakan kombinasi huruf dan angka agar kata sandi lebih kuat.</p>
        @error('password') <span class="galat">{{ $message }}</span> @enderror
    </div>

    <div class="up-bagian">
        <h3>Hak Akses Pengguna</h3>
        <p>Pilih jenis peran sesuai tanggung jawab pengguna dalam sistem.</p>

        <label for="role_id">Hak Akses <b>*</b></label>
        <select id="role_id" name="role_id" required>
            <option value="">Pilih hak akses pengguna...</option>
            @foreach($fields['role_id'][3] as $id => $nama)
                <option value="{{ $id }}" @selected(old('role_id', $edit?->role_id) == $id)>{{ $nama }}</option>
            @endforeach
        </select>
        @error('role_id') <span class="galat">{{ $message }}</span> @enderror

        <div class="up-info">
            <h3><i class="bi bi-info-circle"></i> Informasi Hak Akses</h3>
            <p>Admin memiliki akses pengelolaan sistem, sedangkan Petugas memiliki akses sesuai tugas operasional yang diberikan.</p>
        </div>
    </div>

    <button type="submit" class="up-btn utama"><i class="bi bi-floppy"></i> Simpan Pengguna</button>
    <a href="{{ route('pengguna.index') }}" class="up-btn">Batal</a>
</form>

<div class="up up-tabel">
    <table>
        <thead><tr><th>Nama</th><th>Email</th><th>Role</th><th>Aksi</th></tr></thead>
        <tbody>
        @forelse($items as $item)
            <tr>
                <td>{{ $item->name }}</td>
                <td>{{ $item->email }}</td>
                <td>{{ $fields['role_id'][3][$item->role_id] ?? '-' }}</td>
                <td>
                    <a class="aksi ubah" href="{{ route('pengguna.index', ['edit' => $item->id]) }}"><i class="bi bi-pencil-square"></i> Ubah</a>
                    <form action="{{ route('pengguna.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus pengguna ini?')">
                        @csrf @method('DELETE')
                        <button class="aksi hapus"><i class="bi bi-trash"></i> Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="4">Belum ada pengguna.</td></tr>
        @endforelse
        </tbody>
    </table>
    {{ $items->links() }}
</div>
@endsection