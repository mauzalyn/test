@extends('layouts.app')
@section('content')
<style>
.pf h1{margin:0}.pf h3{margin:0 0 10px}.pf h3 i{color:#2563eb}
.kepala-pf,.kartu{display:flex;gap:20px;align-items:center}.kepala-pf{margin:6px 0 16px}
.bulat{width:74px;height:74px;border-radius:50%;background:#dceaff;color:#2563eb;display:grid;place-items:center;font-size:32px}
.dua-kolom{display:grid;grid-template-columns:repeat(auto-fit,minmax(340px,1fr));gap:16px;align-items:start}
.kartu{background:linear-gradient(110deg,#fff 40%,#c4dbff)!important}
.avatar{width:110px;height:110px;border-radius:50%;object-fit:cover;border:4px solid #fff;box-shadow:0 4px 14px #0002;display:grid;place-items:center;font-size:44px;background:#2563eb;color:#fff}
.lencana{background:#2563eb;color:#fff;padding:3px 16px;border-radius:20px}
.pf summary{cursor:pointer}

/* Tema gelap untuk halaman profil */
body.gelap .pf h3 i{color:#8fbaff}
body.gelap .bulat{background:#243670;color:#9cc2ff}
body.gelap .kartu{background:linear-gradient(110deg,#172242 40%,#1f3a7a)!important}
body.gelap .avatar{border-color:#2f3f6e}
body.gelap .pf .lencana,body.gelap .pf .lencana *{color:#fff}
body.gelap .pf summary p{color:#8fbaff}
</style>
<div class="pf">
    <a href="{{ route('dashboard.index') }}"><i class="bi bi-house"></i></a> › {{ __('Profil Pengguna') }}
    <div class="kepala-pf">
        <div class="bulat"><i class="bi bi-person-fill"></i></div>
        <div><h1>{{ __('Profil Pengguna') }}</h1>{{ __('Kelola informasi profil dan pengaturan akun Anda.') }}</div>
    </div>
    <div class="dua-kolom">
        {{-- ====== KOLOM KIRI ====== --}}
        <div>
            <div class="panel kartu">
                @if ($user->foto) <img class="avatar" src="{{ asset('storage/'.$user->foto) }}" alt="Foto profil">
                @else <div class="avatar">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</div> @endif
                <div>
                    <h1>{{ $user->name }}</h1>
                    <span class="lencana"><i class="bi bi-shield-check"></i> {{ $user->role?->nama ?? '-' }}</span>
                    <p><i class="bi bi-calendar3"></i> {{ __('Bergabung sejak') }} {{ $user->created_at?->format('d/m/Y') ?? '-' }}</p>
                </div>
            </div>
            <div class="panel">
                <h3><i class="bi bi-person-fill"></i> {{ __('Informasi Pribadi') }}</h3>
                <table>
                    @foreach (['Nama Lengkap' => $user->name, 'Email' => $user->email, 'Nomor Telepon' => $user->telepon, 'Alamat' => $user->alamat] as $label => $isi)
                        <tr><td>{{ __($label) }}</td><td>{{ $isi ?: '-' }}</td></tr>
                    @endforeach
                </table>
                <details>
                    <summary><p><i class="bi bi-pencil"></i> {{ __('Ubah Profil') }}</p></summary>
                    <form method="post" action="{{ route('profil.update') }}">
                        @csrf @method('PUT')
                        @foreach (['name' => 'Nama Lengkap', 'email' => 'Email', 'telepon' => 'Nomor Telepon', 'alamat' => 'Alamat'] as $n => $label)
                            <label>{{ __($label) }} <input type="{{ $n === 'email' ? 'email' : 'text' }}" name="{{ $n }}" value="{{ old($n, $user->$n) }}" @required(in_array($n, ['name', 'email']))></label>
                        @endforeach
                        <button>{{ __('Simpan') }}</button>
                    </form>
                </details>
            </div>
            <div class="panel scroll">
                <h3><i class="bi bi-clock-history"></i> {{ __('Sesi Login') }}</h3>
                <table>
                    @forelse ($sesi as $s)
                        <tr><td>{{ \Illuminate\Support\Carbon::createFromTimestamp($s->last_activity, 'Asia/Jakarta')->format('d/m/Y H:i') }} WIB</td><td>{{ $s->ip_address }}</td></tr>
                    @empty <tr><td>-</td></tr>
                    @endforelse
                </table>
            </div>

            {{-- Butuh bantuan: dipindah ke kolom kiri supaya tinggi kedua kolom seimbang --}}
            <div class="panel">
                <h3><i class="bi bi-info-circle-fill"></i> {{ __('Butuh bantuan?') }}</h3>
                <p>{{ __('Jika mengalami kendala, silakan hubungi administrator sistem.') }}</p>
                @php $admin = \App\Models\User::whereHas('role', fn ($q) => $q->where('nama', 'Admin'))->first(); @endphp
                @if ($admin) <a href="mailto:{{ $admin->email }}"><i class="bi bi-headset"></i> {{ __('Hubungi Admin') }}</a> @endif
            </div>
        </div>

        {{-- ====== KOLOM KANAN ====== --}}
        <div>
            {{-- Pengaturan Akun: Bahasa, Tampilan, Preferensi Peta, Notifikasi Bencana, Layanan Bantuan, Keamanan, Foto Profil, Tentang, Keluar --}}
            @include('partials.pengaturan-akun')
        </div>
    </div>
</div>
@endsection