<?php

namespace App\Http\Controllers;

use App\Models\{Transaction, TransactionItem, Withdrawal};
use Carbon\Carbon;
use Illuminate\Http\Request;

class NasabahController extends Controller
{
    private function customer()
    {
        return auth()->user()->customer
            ?? abort(403, 'Akun Anda belum terhubung dengan data nasabah. Hubungi petugas.');
    }

    public function dashboard()
    {
        $c = $this->customer();
        $base = Transaction::where('customer_id', $c->id)->where('status', 'Selesai');

        $pendingTarik = Withdrawal::where('customer_id', $c->id)->where('status', 'Pending')->sum('nominal');

        $stats = [
            'saldo' => $c->saldo,
            'saldo_tersedia' => max(0, $c->saldo - $pendingTarik),
            'pending_tarik' => $pendingTarik,
            'setoran' => (clone $base)->count(),
            'berat' => (clone $base)->sum('total_berat'),
            'nominal' => (clone $base)->sum('total_nominal'),
            'total_tarik' => Withdrawal::where('customer_id', $c->id)->where('status', 'Disetujui')->sum('nominal'),
            'bulanIni' => (clone $base)
                ->whereBetween('tanggal', [now()->startOfMonth(), now()->endOfMonth()])
                ->sum('total_nominal'),
        ];

        $labels = $values = [];
        for ($i = 5; $i >= 0; $i--) {
            $m = Carbon::now()->subMonths($i);
            $labels[] = $m->locale('id')->isoFormat('MMM');
            $values[] = (float) Transaction::where('customer_id', $c->id)
                ->where('status', 'Selesai')
                ->whereBetween('tanggal', [$m->copy()->startOfMonth(), $m->copy()->endOfMonth()])
                ->sum('total_berat');
        }

        $komposisi = TransactionItem::join('transactions', 'transactions.id', '=', 'transaction_items.transaction_id')
            ->join('waste_types', 'waste_types.id', '=', 'transaction_items.waste_type_id')
            ->where('transactions.customer_id', $c->id)
            ->where('transactions.status', 'Selesai')
            ->selectRaw('waste_types.kategori as kategori, SUM(transaction_items.berat) as total')
            ->groupBy('waste_types.kategori')
            ->pluck('total', 'kategori');

        $latest = Transaction::with('user')->where('customer_id', $c->id)->latest('tanggal')->limit(5)->get();
        $withdrawals = Withdrawal::with('user')->where('customer_id', $c->id)->latest('tanggal')->limit(5)->get();

        return view('nasabah.dashboard', compact('c', 'stats', 'labels', 'values', 'komposisi', 'latest', 'withdrawals'));
    }

    public function requestTarik(Request $r)
    {
        $c = $this->customer();
        $pendingTarik = Withdrawal::where('customer_id', $c->id)->where('status', 'Pending')->sum('nominal');
        $maksimal = max(0, $c->saldo - $pendingTarik);

        $data = $r->validate([
            'nominal' => ['required', 'integer', 'min:5000', 'max:' . $maksimal],
            'metode' => 'required|in:Tunai,Transfer,Sembako',
            'keterangan' => 'nullable|string|max:255',
        ], [
            'nominal.min' => 'Minimal pengajuan penarikan adalah Rp 5.000.',
            'nominal.max' => 'Saldo tersedia tidak mencukupi (Maksimal Rp ' . number_format($maksimal, 0, ',', '.') . ').',
        ]);

        Withdrawal::create([
            'no_penarikan' => Withdrawal::generateNo(),
            'tanggal' => now(),
            'customer_id' => $c->id,
            'user_id' => auth()->id(),
            'nominal' => $data['nominal'],
            'metode' => $data['metode'],
            'status' => 'Pending',
            'keterangan' => $data['keterangan'] ?? 'Pengajuan mandiri oleh nasabah',
        ]);

        return back()->with('success', 'Pengajuan penarikan saldo berhasil dikirim. Menunggu persetujuan petugas.');
    }

    public function riwayat(Request $r)
    {
        $c = $this->customer();
        $transactions = Transaction::with('user')
            ->where('customer_id', $c->id)
            ->when($r->q, fn ($q, $s) => $q->where('no_transaksi', 'like', "%$s%"))
            ->when($r->tanggal, fn ($q, $d) => $q->whereDate('tanggal', '>=', $d))
            ->latest('tanggal')
            ->paginate(10)
            ->withQueryString();

        $withdrawals = Withdrawal::with('user')
            ->where('customer_id', $c->id)
            ->latest('tanggal')
            ->paginate(10, ['*'], 'tarik_page')
            ->withQueryString();

        return view('nasabah.riwayat', compact('c', 'transactions', 'withdrawals'));
    }

    public function show(Transaction $transaction)
    {
        abort_unless($transaction->customer_id === $this->customer()->id, 404);
        $transaction->load(['customer', 'user', 'items.wasteType']);
        return view('transactions.show', compact('transaction'));
    }
}