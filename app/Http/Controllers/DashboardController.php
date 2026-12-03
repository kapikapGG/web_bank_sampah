<?php
namespace App\Http\Controllers;
use App\Models\{Customer, Transaction, TransactionItem};
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Transaction::whereDate('tanggal', today());
        $stats = [
            'setoran' => (clone $today)->count(),
            'berat' => (clone $today)->sum('total_berat'),
            'rupiah' => (clone $today)->sum('total_nominal'),
            'nasabah' => Customer::where('aktif', true)->count(),
        ];

        $labels = $values = [];
        for ($i = 6; $i >= 0; $i--) {
            $d = Carbon::today()->subDays($i);
            $labels[] = $d->locale('id')->isoFormat('ddd');
            $values[] = (float) Transaction::whereDate('tanggal', $d)->sum('total_berat');
        }

        $komposisi = TransactionItem::join('waste_types', 'waste_types.id', '=', 'transaction_items.waste_type_id')
            ->selectRaw('waste_types.kategori as kategori, SUM(transaction_items.berat) as total')
            ->groupBy('waste_types.kategori')->pluck('total', 'kategori');

        $latest = Transaction::with(['customer', 'user'])->latest('tanggal')->limit(5)->get();

        return view('dashboard', compact('stats', 'labels', 'values', 'komposisi', 'latest'));
    }
}
