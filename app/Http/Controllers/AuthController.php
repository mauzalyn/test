<?php
namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function form() { return view('login'); }

    public function login(Request $request)
    {
       $data = $request->validate([
    'email' => 'required|email',
    'password' => ['required', 'min:8', 'max:64'],
]);
        if (! Auth::attempt($data)) return back()->withErrors(['email' => 'Email atau password salah.'])->onlyInput('email');
        $request->session()->regenerate();
        return redirect()->intended('/dashboard');
    }

    public function daftarForm() { return view('login', ['daftar' => true]); }

    public function daftar(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
           'password' => ['required', 'confirmed', 'max:64',
            Password::min(8)->letters()->mixedCase()->numbers()->symbols()],
        ]);
        // Akun dari halaman daftar selalu Petugas, tidak pernah Admin
        $data['role_id'] = Role::firstOrCreate(['nama' => 'Petugas'])->id;
        Auth::login(User::create($data));
        $request->session()->regenerate();
        return redirect('/dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return to_route('login');
    }
}