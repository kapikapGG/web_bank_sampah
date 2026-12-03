@extends('layouts.app')
@section('title', 'Riwayat Transaksi')
@section('content')
<form method="GET" class="no-print bg-white rounded-xl p-4 shadow-sm flex gap-3 mb-5 text-xs items-center">
    <input name="q" value="{{ request('q') }}" placeholder="Cari No. Transaksi / Nasabah..." class="flex-1 border rounded-lg px-3 py-2">
    <input type="date" name="tanggal" value="{{ request('tanggal') }}" class="border rounded-lg px-3 py-2">
    <select name="status" class="border rounded-lg px-3 py-2"><option value="">Semua status</option>
        @foreach (['Selesai', 'Diproses'] as $s)<option {{ request('status') == $s ? 'selected' : '' }}>{{ $s }}</option>@endforeach</select>
    <button class="bg-brand text-white rounded-lg px-4 py-2 font-semibold">Filter</button>
    <button type="button" onclick="window.print()" class="bg-gray-100 rounded-lg px-4 py-2 font-semibold">PDF</button>
    <a href="{{ route('transactions.export', request()->query()) }}" class="bg-gray-100 rounded-lg px-4 py-2 font-semibold">Excel</a>
</form>
<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <table class="w-full text-xs">
        <thead class="bg-gray-50 text-gray-500 uppercase"><tr>
            <th class="text-left p-3 pl-5">No. Transaksi</th><th class="text-left p-3">Tanggal</th><th class="text-left p-3">Nasabah</th><th class="text-left p-3">Petugas</th>
            <th class="text-right p-3">Total Berat</th><th class="text-right p-3">Total Nominal</th><th class="p-3">Status</th><th class="p-3 no-print">Aksi</th></tr></thead>
        <tbody>@forelse ($transactions as $t)
            <tr class="border-t"><td class="p-3 pl-5 font-mono font-bold">{{ $t->no_transaksi }}</td><td class="p-3">{{ $t->tanggal->format('d/m/Y H:i') }}</td>
                <td class="p-3 font-medium">{{ $t->customer->nama }}</td><td class="p-3">{{ $t->user->name }}</td>
                <td class="p-3 text-right">{{ number_format($t->total_berat, 1, ',', '.') }} kg</td>
                <td class="p-3 text-right font-semibold text-brand-dark">Rp {{ number_format($t->total_nominal, 0, ',', '.') }}</td>
                <td class="p-3 text-center"><span class="rounded-full px-2.5 py-0.5 text-[10px] font-semibold {{ $t->status == 'Selesai' ? 'bg-brand-light text-brand-dark' : 'bg-amber-100 text-amber-700' }}">{{ $t->status }}</span></td>
                <td class="p-3 text-center no-print"><a href="{{ route('transactions.show', $t) }}" title="Lihat / cetak">👁</a></td></tr>
        @empty<tr><td colspan="8" class="p-8 text-center text-gray-400">Tidak ada transaksi.</td></tr>@endforelse</tbody>
    </table>
    <div class="flex items-center justify-between p-4 border-t text-xs no-print">
        <span class="text-gray-500">Menampilkan {{ $transactions->firstItem() ?? 0 }}-{{ $transactions->lastItem() ?? 0 }} dari {{ $transactions->total() }} transaksi</span>
        {{ $transactions->links() }}
    </div>
</div>
@endsection
