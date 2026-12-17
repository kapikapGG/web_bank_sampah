<?php

namespace App\Http\Controllers;

use App\Models\{Customer, Transaction, WasteType};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class TransactionController extends Controller
{
    private function filtered(Request $r)
    {
        return Transaction::with(['customer', 'user'])
            ->when($r->q, fn ($q, $s) => $q->where(fn ($w) => $w->where('no_transaksi', 'like', "%$s%")
                ->orWhereHas('customer', fn ($c) => $c->where('nama', 'like', "%$s%"))))
            ->when($r->tanggal, fn ($q, $d) => $q->whereDate('tanggal', '>=', $d))
            ->when($r->status, fn ($q, $s) => $q->where('status', $s))
            ->latest('tanggal');
    }

    public function index(Request $r)
    {
        $transactions = $this->filtered($r)->paginate(10)->withQueryString();
        return view('transactions.index', compact('transactions'));
    }

    public function create()
    {
        $wastes = WasteType::where('aktif', true)->orderBy('nama')->get(['id', 'nama', 'harga']);
        return view('transactions.create', [
            'wastes' => $wastes,
            'noTransaksi' => Transaction::generateNo(),
        ]);
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'customer_id' => ['required', Rule::exists('customers', 'id')->where('aktif', true)],
            'tanggal' => 'required|date',
            'items' => 'required|array|min:1',
            'items.*.waste_type_id' => ['required', 'distinct', Rule::exists('waste_types', 'id')->where('aktif', true)],
            'items.*.berat' => 'required|numeric|min:0.01|max:10000',
        ], [
            'customer_id.required' => 'Pilih nasabah terlebih dahulu.',
            'customer_id.exists' => 'Nasabah tidak ditemukan atau berstatus nonaktif.',
            'items.required' => 'Tambahkan minimal satu item sampah.',
            'items.*.waste_type_id.exists' => 'Jenis sampah tidak valid atau sudah nonaktif.',
        ]);

        $trx = DB::transaction(function () use ($data) {
            $trx = Transaction::create([
                'no_transaksi' => Transaction::generateNo(),
                'tanggal' => $data['tanggal'] . ' ' . now()->format('H:i:s'),
                'customer_id' => $data['customer_id'],
                'user_id' => auth()->id(),
                'status' => 'Selesai',
            ]);

            $berat = $nominal = 0;
            foreach ($data['items'] as $it) {
                $w = WasteType::findOrFail($it['waste_type_id']);
                $sub = (int) round($w->harga * $it['berat']);
                $trx->items()->create([
                    'waste_type_id' => $w->id,
                    'harga' => $w->harga,
                    'berat' => $it['berat'],
                    'subtotal' => $sub,
                ]);
                $berat += $it['berat'];
                $nominal += $sub;
            }

            $trx->update(['total_berat' => $berat, 'total_nominal' => $nominal]);

            // Tambahkan saldo tabungan nasabah secara atomik
            Customer::where('id', $data['customer_id'])->increment('saldo', $nominal);

            return $trx;
        });

        return redirect()->route('transactions.show', $trx)->with('success', 'Transaksi berhasil disimpan & saldo nasabah bertambah.');
    }

    public function show(Transaction $transaction)
    {
        $transaction->load(['customer', 'user', 'items.wasteType']);
        return view('transactions.show', compact('transaction'));
    }

    public function export(Request $r)
    {
        $rows = $this->filtered($r)->get();
        return response()->streamDownload(function () use ($rows) {
            $f = fopen('php://output', 'w');
            // Tambahkan BOM UTF-8 agar rapi saat dibuka langsung di Microsoft Excel
            fprintf($f, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($f, ['No. Transaksi', 'Tanggal', 'Nasabah', 'Petugas', 'Total Berat (kg)', 'Total Nominal', 'Status']);
            foreach ($rows as $t) {
                fputcsv($f, [
                    $t->no_transaksi,
                    $t->tanggal->format('d/m/Y H:i'),
                    $t->customer->nama,
                    $t->user->name,
                    $t->total_berat,
                    $t->total_nominal,
                    $t->status,
                ]);
            }
            fclose($f);
        }, 'riwayat-transaksi-' . now()->format('Ymd') . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}