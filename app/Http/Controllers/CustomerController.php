<?php
namespace App\Http\Controllers;
use App\Models\{Customer, User};
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CustomerController extends Controller
{
    private function rules(?Customer $c = null, ?Request $r = null)
    {
        return [
            'nama' => 'required|string|max:100', 'alamat' => 'nullable|string|max:255', 'telepon' => 'nullable|string|max:20',
            'email' => ['nullable', 'email', Rule::unique('users', 'email')->ignore($c?->user_id)],
            'password' => ['nullable', 'min:6', Rule::requiredIf(fn () => $r && $r->filled('email') && !$c?->user_id)],
        ];
    }
    private function nextKode(): string { return 'NSB-' . str_pad((Customer::max('id') ?? 0) + 1, 3, '0', STR_PAD_LEFT); }

    // Buat / perbarui akun login nasabah (opsional)
    private function syncAccount(Customer $c, Request $r): void
    {
        if (!$r->filled('email')) return;
        $data = ['name' => $c->nama, 'email' => $r->email, 'phone' => $c->telepon];
        if ($r->filled('password')) $data['password'] = $r->password;
        if ($c->user) {
            $c->user->update($data);
        } else {
            $user = User::create($data + ['kode' => $c->kode, 'role' => 'nasabah']);
            $c->update(['user_id' => $user->id]);
        }
    }

    public function index(Request $r)
    {
        $items = Customer::with('user:id,email')->when($r->q, fn ($q, $s) => $q->where('nama', 'like', "%$s%"))->orderBy('nama')->get();
        return view('master.nasabah', compact('items'));
    }

    public function store(Request $r)
    {
        $d = $r->validate($this->rules(null, $r));
        $c = Customer::create(['kode' => $this->nextKode()] + collect($d)->only(['nama', 'alamat', 'telepon'])->all());
        $this->syncAccount($c, $r);
        return back()->with('success', 'Nasabah ditambahkan.');
    }

    public function update(Request $r, Customer $customer)
    {
        $d = $r->validate($this->rules($customer, $r));
        $customer->update(collect($d)->only(['nama', 'alamat', 'telepon'])->all() + ['aktif' => $r->boolean('aktif')]);
        $this->syncAccount($customer, $r);
        return back()->with('success', 'Nasabah diperbarui.');
    }

    public function destroy(Customer $customer)
    {
        $user = $customer->user;
        try { $customer->delete(); } catch (\Throwable $e) {
            return back()->withErrors(['hapus' => 'Nasabah sudah punya transaksi, nonaktifkan saja.']);
        }
        $user?->delete();
        return back()->with('success', 'Nasabah dihapus.');
    }

    public function search(Request $r)
    {
        return Customer::where('aktif', true)->where('nama', 'like', '%' . $r->q . '%')->limit(8)->get(['id', 'nama', 'alamat', 'telepon']);
    }

    public function quickStore(Request $r)
    {
        $d = $r->validate(['nama' => 'required|string|max:100', 'alamat' => 'nullable|string|max:255', 'telepon' => 'nullable|string|max:20']);
        return Customer::create($d + ['kode' => $this->nextKode()])->only('id', 'nama', 'alamat', 'telepon');
    }
}
