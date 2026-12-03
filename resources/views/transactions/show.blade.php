@extends('layouts.app')
@section('title', 'Detail Transaksi')
@section('content')
<div class="bg-white rounded-xl shadow-sm p-6 max-w-2xl text-xs">
    <div class="flex justify-between mb-4">
        <div><div class="font-mono font-bold text-base">{{ $transaction->no_transaksi }}</div><div class="text-gray-500">{{ $transaction->tanggal->format('d/m/Y H:i') }} · Petugas: {{ $transaction->user->name }}</div></div>
        <div class="no-print flex gap-2"><button onclick="window.print()" class="border rounded-lg px-3 py-1.5 font-semibold">🖨 Cetak</button>
            <a href="{{ (auth()->user()->role === 'nasabah' ? route('nasabah.riwayat') : route('transactions.index')) }}" class="border rounded-lg px-3 py-1.5 font-semibold">Kembali</a></div>
    </div>
    <div class="mb-4"><b>{{ $transaction->customer->nama }}</b><br><span class="text-gray-500">{{ $transaction->customer->alamat }} · {{ $transaction->customer->telepon }}</span></div>
    <table class="w-full"><thead class="text-gray-500 border-b"><tr><th class="text-left py-2">Jenis</th><th class="text-right">Harga/kg</th><th class="text-right">Berat</th><th class="text-right">Subtotal</th></tr></thead>
        <tbody>@foreach ($transaction->items as $i)
            <tr class="border-b"><td class="py-2">{{ $i->wasteType->nama }}</td><td class="text-right">Rp {{ number_format($i->harga, 0, ',', '.') }}</td>
                <td class="text-right">{{ number_format($i->berat, 1, ',', '.') }} kg</td><td class="text-right">Rp {{ number_format($i->subtotal, 0, ',', '.') }}</td></tr>@endforeach</tbody>
        <tfoot><tr><td colspan="2" class="pt-3 font-bold">Total</td><td class="pt-3 text-right font-bold">{{ number_format($transaction->total_berat, 1, ',', '.') }} kg</td>
            <td class="pt-3 text-right font-bold text-brand-dark">Rp {{ number_format($transaction->total_nominal, 0, ',', '.') }}</td></tr></tfoot></table>
</div>
@endsection
