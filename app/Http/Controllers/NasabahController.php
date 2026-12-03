<?php
namespace App\Http\Controllers;
use App\Models\{Transaction, TransactionItem};
use Carbon\Carbon;
use Illuminate\Http\Request;

class NasabahController extends Controller
{
    private function customer()
    {
        return auth()->user()->customer ?? abort(403, 'Akun Anda belum terhubung dengan data nasabah. Hubungi petugas.');
    }

    public function dashboard()
    {
        $c = $this->customer();
        $base = Transaction::where('customer_id', $c->id);
        $stats = [
            'setoran' => (clone $base)->count(),
            'berat' => (clone $base)->sum('total_berat'),
            'nominal' => (clone $base)->sum('total_nominal'),
            'bulanIni' => (clone $base)->whereBetween('tanggal', [now()->startOfMonth(), now()->endOfMonth()])->sum('total_nominal'),
        ];

        $labels = $values = [];
        for ($i = 5; $i >= 0; $i--) {
            $m = Carbon::now()->subMonths($i);
            $labels[] = $m->locale('id')->isoFormat('MMM');
            $values[] = (float) Transaction::where('customer_id', $c->id)
                ->whereBetween('tanggal', [$m->copy()->startOfMonth(), $m->copy()->endOfMonth()])->sum('total_berat');
        }

        $komposisi = TransactionItem::join('transactions', 'transactions.id', '=', 'transaction_items.transaction_id')
            ->join('waste_types', 'waste_types.id', '=', 'transaction_items.waste_type_id')
            ->where('transactions.customer_id', $c->id)
            ->selectRaw('waste_types.kategori as kategori, SUM(transaction_items.berat) as total')
            ->groupBy('waste_types.kategori')->pluck('total', 'kategori');

        $latest = Transaction::with('user')->where('customer_id', $c->id)->latest('tanggal')->limit(5)->get();
        return view('nasabah.dashboard', compact('c', 'stats', 'labels', 'values', 'komposisi', 'latest'));
    }

    public function riwayat(Request $r)
    {
        $c = $this->customer();
        $transactions = Transaction::with('user')->where('customer_id', $c->id)
            ->when($r->q, fn ($q, $s) => $q->where('no_transaksi', 'like', "%$s%"))
            ->when($r->tanggal, fn ($q, $d) => $q->whereDate('tanggal', '>=', $d))
            ->latest('tanggal')->paginate(10)->withQueryString();
        return view('nasabah.riwayat', compact('transactions'));
    }

    public function show(Transaction $transaction)
    {
        abort_unless($transaction->customer_id === $this->customer()->id, 404);
        $transaction->load(['customer', 'user', 'items.wasteType']);
        return view('transactions.show', compact('transaction'));
    }
}
