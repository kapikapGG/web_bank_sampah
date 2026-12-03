<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function edit() { return view('profile', ['user' => auth()->user()]); }

    public function update(Request $r)
    {
        $d = $r->validate(['name' => 'required|max:100', 'email' => ['required', 'email', Rule::unique('users')->ignore(auth()->id())],
            'phone' => 'nullable|max:20']);
        auth()->user()->update($d);
        return back()->with('success', 'Profil berhasil disimpan.');
    }

    public function password(Request $r)
    {
        $r->validate(['current_password' => 'required|current_password', 'password' => 'required|min:6|confirmed']);
        auth()->user()->update(['password' => $r->password]);
        return back()->with('success', 'Kata sandi berhasil diubah.');
    }
}
