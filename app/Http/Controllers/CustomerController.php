<?php

namespace App\Http\Controllers;

use App\Models\{Customer, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CustomerController extends Controller
{
    private function rules(?Customer $c = null, ?Request $r = null): array
    {
        return [
            'nama' => 'required|string|max:100',
            'alamat' => 'nullable|string|max:255',
            'telepon' => 'nullable|string|max:20',
            'email' => ['nullable', 'email', Rule::unique('users', 'email')->ignore($c?->user_id)],
            'password' => ['nullable', 'min:6', Rule::requiredIf(fn () => $r && $r->filled('email') && !$c?->user_id)],
        ];
    }

    private function nextKode(): string
    {
        $lastId = Customer::max('id') ?? 0;
        return 'NSB-' . str_pad($lastId + 1, 3, '0', STR_PAD_LEFT);
    }

    private function syncAccount(Customer $c, Request $r): void
    {
        if (!$r->filled('email')) {
            return;
        }

        $data = [
            'name' => $c->nama,
            'email' => $r->email,
            'phone' => $c->telepon,
        ];

        if ($r->filled('password')) {
            $data['password'] = $r->password;
        }

        if ($c->user) {
            $c->user->update($data);
        } else {
            $user = User::create($data + ['kode' => $c->kode, 'role' => 'nasabah']);
            $c->update(['user_id' => $user->id]);
        }
    }

    public function index(Request $r)
    {
        $items = Customer::with('user:id,email')
            ->when($r->q, fn ($q, $s) => $q->where('nama', 'like', "%$s%")->orWhere('kode', 'like', "%$s%"))
            ->orderBy('nama')
            ->get();

        return view('master.nasabah', compact('items'));
    }

    public function store(Request $r)
    {
        $d = $r->validate($this->rules(null, $r));

        DB::transaction(function () use ($d, $r) {
            $c = Customer::create(['kode' => $this->nextKode()] + collect($d)->only(['nama', 'alamat', 'telepon'])->all());
            $this->syncAccount($c, $r);
        });

        return back()->with('success', 'Nasabah berhasil ditambahkan.');
    }

    public function update(Request $r, Customer $customer)
    {
        $d = $r->validate($this->rules($customer, $r));

        DB::transaction(function () use ($d, $r, $customer) {
            $customer->update(collect($d)->only(['nama', 'alamat', 'telepon'])->all() + ['aktif' => $r->boolean('aktif')]);
            $this->syncAccount($customer, $r);
        });

        return back()->with('success', 'Data nasabah diperbarui.');
    }

    public function destroy(Customer $customer)
    {
        if ($customer->saldo > 0) {
            return back()->withErrors(['hapus' => 'Nasabah masih memiliki sisa saldo Rp ' . number_format($customer->saldo, 0, ',', '.') . '.']);
        }

        $user = $customer->user;
        try {
            $customer->delete();
        } catch (\Throwable $e) {
            return back()->withErrors(['hapus' => 'Nasabah sudah memiliki riwayat transaksi, silakan nonaktifkan saja.']);
        }

        $user?->delete();
        return back()->with('success', 'Nasabah dihapus.');
    }

    public function search(Request $r)
    {
        return Customer::where('aktif', true)
            ->where(fn ($q) => $q->where('nama', 'like', '%' . $r->q . '%')->orWhere('kode', 'like', '%' . $r->q . '%'))
            ->limit(8)
            ->get(['id', 'kode', 'nama', 'alamat', 'telepon', 'saldo']);
    }

    public function quickStore(Request $r)
    {
        $d = $r->validate([
            'nama' => 'required|string|max:100',
            'alamat' => 'nullable|string|max:255',
            'telepon' => 'nullable|string|max:20',
        ]);

        return Customer::create($d + ['kode' => $this->nextKode(), 'saldo' => 0])
            ->only('id', 'kode', 'nama', 'alamat', 'telepon', 'saldo');
    }
}