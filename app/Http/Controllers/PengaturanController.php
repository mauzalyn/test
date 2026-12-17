<?php

namespace App\Http\Controllers;

use App\Notifications\KejadianBanjirBaru;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PengaturanController extends Controller
{
    public function simpanPeta(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'basemap' => ['required', 'in:osm,satelit,gelap'],
            'lat' => ['required', 'numeric', 'between:-90,90'],
            'lng' => ['required', 'numeric', 'between:-180,180'],
            'zoom' => ['required', 'integer', 'between:3,19'],
            'layers' => ['nullable', 'array'],
            'layers.*' => ['in:kawasan,fasilitas,kejadian,batas'],
        ]);
        $data['layers'] = array_values($data['layers'] ?? []);

        $request->user()->forceFill(['pref_peta' => $data])->save();

        return back()->with('ok', 'Preferensi peta disimpan.');
    }

    public function simpanNotif(Request $request): RedirectResponse
    {
        $request->validate(['ambang' => ['required', 'integer', 'between:0,1000']]);

        $request->user()->forceFill(['pref_notif' => [
            'aktif' => $request->boolean('aktif'),
            'ambang' => (int) $request->input('ambang'),
        ]])->save();

        return back()->with('ok', 'Pengaturan notifikasi disimpan.');
    }

    public function tesNotif(Request $request): RedirectResponse
    {
        $request->user()->notify(new KejadianBanjirBaru([
            'judul' => 'Notifikasi uji',
            'pesan' => 'Jika kamu melihat ini di ikon lonceng, notifikasi berfungsi.',
            'tinggi_air' => 0,
            'url' => route('dashboard.index'),
        ]));

        return back()->with('ok', 'Notifikasi uji dikirim. Cek ikon lonceng di bagian atas.');
    }

    public function daftarNotif(Request $request): JsonResponse
    {
        $user = $request->user();

        return response()->json([
            'belum_dibaca' => $user->unreadNotifications()->count(),
            'items' => $user->notifications()->latest()->limit(15)->get()->map(fn ($n) => [
                'id' => $n->id,
                'judul' => $n->data['judul'] ?? 'Notifikasi',
                'pesan' => $n->data['pesan'] ?? '',
                'url' => $n->data['url'] ?? null,
                'baca' => $n->read_at !== null,
                'waktu' => $n->created_at->locale('id')->diffForHumans(),
            ]),
        ]);
    }

    public function bacaSemua(Request $request): JsonResponse
    {
        $request->user()->unreadNotifications->markAsRead();

        return response()->json(['ok' => true]);
    }
}
