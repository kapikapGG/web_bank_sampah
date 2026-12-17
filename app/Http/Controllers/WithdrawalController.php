<?php

namespace App\Http\Controllers;

use App\Models\{Customer, Withdrawal};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WithdrawalController extends Controller
{
    public function index(Request $r)
    {
        $withdrawals = Withdrawal::with(['customer', 'user'])
            ->when($r->q, fn ($q, $s) => $q->where('no_penarikan', 'like', "%$s%")
                ->orWhereHas('customer', fn ($c) => $c->where('nama', 'like', "%$s%")))
            ->orderByRaw("FIELD(status, 'Pending', 'Disetujui', 'Ditolak')")
            ->latest('tanggal')
            ->paginate(10)
            ->withQueryString();

        $customers = Customer::where('aktif', true)
            ->where('saldo', '>', 0)
            ->orderBy('nama')
            ->get();

        return view('withdrawals.index', compact('withdrawals', 'customers'));
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'customer_id' => 'required|exists:customers,id',
            'nominal' => 'required|integer|min:1000',
            'metode' => 'required|in:Tunai,Transfer,Sembako',
            'keterangan' => 'nullable|string|max:255',
        ]);

        try {
            DB::transaction(function () use ($data) {
                $customer = Customer::where('id', $data['customer_id'])->lockForUpdate()->firstOrFail();

                if ($customer->saldo < $data['nominal']) {
                    throw new \Exception('Saldo nasabah tidak mencukupi (Sisa saldo: Rp ' . number_format($customer->saldo, 0, ',', '.') . ').');
                }

                Withdrawal::create([
                    'no_penarikan' => Withdrawal::generateNo(),
                    'tanggal' => now(),
                    'customer_id' => $customer->id,
                    'user_id' => auth()->id(),
                    'nominal' => $data['nominal'],
                    'metode' => $data['metode'],
                    'status' => 'Disetujui',
                    'keterangan' => $data['keterangan'] ?? null,
                ]);

                $customer->decrement('saldo', $data['nominal']);
            });
        } catch (\Exception $e) {
            return back()->withErrors(['nominal' => $e->getMessage()])->withInput();
        }

        return back()->with('success', 'Penarikan saldo berhasil diproses.');
    }

    public function approve(Withdrawal $withdrawal)
    {
        if ($withdrawal->status !== 'Pending') {
            return back()->withErrors(['status' => 'Pengajuan ini sudah diproses sebelumnya.']);
        }

        try {
            DB::transaction(function () use ($withdrawal) {
                $customer = Customer::where('id', $withdrawal->customer_id)->lockForUpdate()->firstOrFail();

                if ($customer->saldo < $withdrawal->nominal) {
                    throw new \Exception('Saldo nasabah tidak mencukupi untuk menyetujui penarikan ini.');
                }

                $withdrawal->update([
                    'status' => 'Disetujui',
                    'user_id' => auth()->id(),
                ]);

                $customer->decrement('saldo', $withdrawal->nominal);
            });
        } catch (\Exception $e) {
            return back()->withErrors(['status' => $e->getMessage()]);
        }

        return back()->with('success', 'Pengajuan penarikan disetujui & saldo nasabah telah dipotong.');
    }

    public function reject(Withdrawal $withdrawal)
    {
        if ($withdrawal->status !== 'Pending') {
            return back()->withErrors(['status' => 'Pengajuan ini sudah diproses sebelumnya.']);
        }

        $withdrawal->update([
            'status' => 'Ditolak',
            'user_id' => auth()->id(),
        ]);

        return back()->with('success', 'Pengajuan penarikan ditolak.');
    }
}