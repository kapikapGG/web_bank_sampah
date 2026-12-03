<?php
namespace App\Http\Controllers;
use App\Models\WasteType;
use Illuminate\Http\Request;

class WasteTypeController extends Controller
{
    private function rules() {
        return ['kategori' => 'required|in:Plastik,Kertas,Logam,Lainnya', 'nama' => 'required|string|max:100',
                'harga' => 'required|integer|min:0', 'aktif' => 'nullable|boolean'];
    }

    public function index(Request $r)
    {
        $items = WasteType::when($r->q, fn ($q, $s) => $q->where('nama', 'like', "%$s%"))->orderBy('kode')->get();
        return view('master.sampah', compact('items'));
    }

    public function store(Request $r)
    {
        $d = $r->validate($this->rules());
        $d['kode'] = 'SMP-' . str_pad((WasteType::max('id') ?? 0) + 1, 3, '0', STR_PAD_LEFT);
        $d['aktif'] = $r->boolean('aktif', true);
        WasteType::create($d);
        return back()->with('success', 'Jenis sampah ditambahkan.');
    }

    public function update(Request $r, WasteType $waste)
    {
        $d = $r->validate($this->rules());
        $d['aktif'] = $r->boolean('aktif');
        $waste->update($d);
        return back()->with('success', 'Jenis sampah diperbarui.');
    }

    public function destroy(WasteType $waste)
    {
        try { $waste->delete(); } catch (\Throwable $e) {
            return back()->withErrors(['hapus' => 'Data sudah dipakai di transaksi, nonaktifkan saja.']);
        }
        return back()->with('success', 'Jenis sampah dihapus.');
    }
}
