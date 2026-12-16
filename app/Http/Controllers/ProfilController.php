<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProfilController extends Controller
{
    public function index(Request $request)
    {
        return view('profil', ['user' => $request->user(), 'sesi' => $this->sesi($request)]);
    }

    public function layanan(Request $request)
    {
        return view('user-services', ['user' => $request->user(), 'sesi' => $this->sesi($request)]);
    }

    private function sesi(Request $request)
    {
        return config('session.driver') === 'database'
            ? DB::table('sessions')->where('user_id', $request->user()->id)->orderByDesc('last_activity')->limit(5)->get()
            : collect();
    }

    public function preferensi(Request $request)
    {
        session($request->validate(['bahasa' => 'sometimes|in:id,en', 'tema' => 'sometimes|in:terang,gelap']));
        return back();
    }

    public function keluarLain(Request $request)
    {
        $request->validate(['password_lama' => 'required|current_password']);
        if (config('session.driver') !== 'database') {
            return back()->withErrors('Fitur ini memerlukan SESSION_DRIVER=database.');
        }
        DB::table('sessions')->where('user_id', $request->user()->id)
            ->where('id', '!=', $request->session()->getId())->delete();
        $request->user()->setRememberToken(\Illuminate\Support\Str::random(60));
        $request->user()->save();
        return back()->with('ok', 'Perangkat lain sudah dikeluarkan.');
    }

    public function update(Request $request)
    {
        $request->user()->update($request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$request->user()->id,
            'telepon' => 'nullable|string|max:20',
            'alamat' => 'nullable|string|max:255',
        ]));
        return back()->with('ok', 'Profil diperbarui.');
    }

    public function password(Request $request)
    {
        $data = $request->validate([
            'password_lama' => 'required|current_password',
            'password' => 'required|min:8|confirmed',
        ]);
        $request->user()->update(['password' => $data['password']]);
        return back()->with('ok', 'Password diganti.');
    }

    public function foto(Request $request)
    {
        $request->validate(['foto' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048']);
        $user = $request->user();
        if ($user->foto) Storage::disk('public')->delete($user->foto);
        $user->update(['foto' => $request->file('foto')->store('profil', 'public')]);
        return back()->with('ok', 'Foto profil diganti.');
    }
}