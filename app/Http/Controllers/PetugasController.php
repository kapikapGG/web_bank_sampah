<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;

class PetugasController extends Controller
{
    public function index() { return view('master.petugas', ['items' => User::where('role', '!=', 'nasabah')->orderBy('name')->get()]); }

    public function store(Request $r)
    {
        abort_unless(auth()->user()->role === 'admin', 403);
        $d = $r->validate(['name' => 'required|max:100', 'email' => 'required|email|unique:users', 'phone' => 'nullable|max:20',
            'role' => 'required|in:admin,petugas', 'password' => 'required|min:6']);
        $d['kode'] = 'PETUGAS-' . now()->year . '-' . str_pad((User::max('id') ?? 0) + 1, 3, '0', STR_PAD_LEFT);
        User::create($d);
        return back()->with('success', 'Petugas ditambahkan.');
    }

    public function destroy(User $user)
    {
        abort_unless(auth()->user()->role === 'admin', 403);
        if ($user->id === auth()->id()) return back()->withErrors(['hapus' => 'Tidak bisa menghapus akun sendiri.']);
        try { $user->delete(); } catch (\Throwable $e) { return back()->withErrors(['hapus' => 'Petugas sudah punya transaksi.']); }
        return back()->with('success', 'Petugas dihapus.');
    }
}
