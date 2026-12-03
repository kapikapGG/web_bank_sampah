<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin() { return view('login'); }

    public function login(Request $r)
    {
        $r->validate(['email' => 'required|email', 'password' => 'required', 'tipe' => 'required|in:petugas,nasabah']);

        // Tab "Petugas" hanya menerima admin & petugas, tab "Nasabah" hanya menerima nasabah
        $roles = $r->tipe === 'nasabah' ? ['nasabah'] : ['admin', 'petugas'];

        $ok = Auth::attempt([
            'email' => $r->email,
            'password' => $r->password,
            fn ($query) => $query->whereIn('role', $roles),
        ], $r->boolean('remember'));

        if ($ok) {
            $r->session()->regenerate();
            return redirect()->intended('/');
        }

        return back()->withErrors(['email' => 'Email atau kata sandi salah, atau akun ini bukan akun ' . $r->tipe . '.'])
            ->onlyInput('email', 'tipe');
    }

    public function logout(Request $r)
    {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();
        return redirect()->route('login');
    }
}
