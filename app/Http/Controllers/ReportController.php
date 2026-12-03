<?php
namespace App\Http\Controllers;
use App\Models\{Customer, Transaction, TransactionItem};
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    private function items(Carbon $from, Carbon $to, ?string $kategori)
    {
        return TransactionItem::join('transactions', 'transactions.id', '=', 'transaction_items.transaction_id')
            ->join('waste_types', 'waste_types.id', '=', 'transaction_items.waste_type_id')
            ->whereBetween('transactions.tanggal', [$from, $to])
            ->when($kategori, fn ($q) => $q->where('waste_types.kategori', $kategori));
    }

    public function index(Request $r)
    {
        $bulan = Carbon::createFromFormat('Y-m', $r->get('bulan', now()->format('Y-m')))->startOfMonth();
        $kategori = $r->get('kategori');
        $prev = $bulan->copy()->subMonth();

        $berat = (float) $this->items($bulan, $bulan->copy()->endOfMonth(), $kategori)->sum('transaction_items.berat');
        $nominal = (int) $this->items($bulan, $bulan->copy()->endOfMonth(), $kategori)->sum('transaction_items.subtotal');
        $beratPrev = (float) $this->items($prev, $prev->copy()->endOfMonth(), $kategori)->sum('transaction_items.berat');
        $nominalPrev = (int) $this->items($prev, $prev->copy()->endOfMonth(), $kategori)->sum('transaction_items.subtotal');
        $pct = fn ($a, $b) => $b > 0 ? round(($a - $b) / $b * 100) : null;

        $jumlah = Transaction::whereBetween('tanggal', [$bulan, $bulan->copy()->endOfMonth()])->count();
        $top = Customer::withCount(['transactions' => fn ($q) => $q->whereBetween('tanggal', [$bulan, $bulan->copy()->endOfMonth()])])
            ->orderByDesc('transactions_count')->first();

        $labels = $values = [];
        for ($i = 5; $i >= 0; $i--) {
            $m = $bulan->copy()->subMonths($i);
            $labels[] = $m->locale('id')->isoFormat('MMM');
            $values[] = (float) $this->items($m->copy()->startOfMonth(), $m->copy()->endOfMonth(), $kategori)->sum('transaction_items.berat');
        }

        $options = collect(range(0, 11))->mapWithKeys(fn ($i) => [now()->subMonths($i)->format('Y-m') => now()->subMonths($i)->locale('id')->isoFormat('MMMM YYYY')]);

        return view('reports.index', [
            'bulan' => $bulan, 'kategori' => $kategori, 'options' => $options,
            'berat' => $berat, 'nominal' => $nominal, 'jumlah' => $jumlah, 'top' => $top,
            'pctBerat' => $pct($berat, $beratPrev), 'pctNominal' => $pct($nominal, $nominalPrev),
            'labels' => $labels, 'values' => $values,
        ]);
    }
}
