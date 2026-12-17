@extends('layouts.app')
@section('title', 'Riwayat Tabungan')
@section('content')
<div x-data="{ tab: '{{ request()->has('tarik_page') ? 'penarikan' : 'setoran' }}' }">
    {{-- Tab Navigasi --}}
    <div class="flex gap-2 mb-5 border-b pb-3">
        <button type="button" @click="tab = 'setoran'"
                :class="tab === 'setoran' ? 'bg-brand text-white font-semibold' : 'bg-white text-gray-600 hover:bg-gray-50'"
                class="px-4 py-2 rounded-lg text-xs transition shadow-sm">
            ♻ Riwayat Setoran ({{ $transactions->total() }})
        </button>
        <button type="button" @click="tab = 'penarikan'"
                :class="tab === 'penarikan' ? 'bg-brand text-white font-semibold' : 'bg-white text-gray-600 hover:bg-gray-50'"
                class="px-4 py-2 rounded-lg text-xs transition shadow-sm">
            💸 Riwayat Penarikan ({{ $withdrawals->total() }})
        </button>
    </div>

    {{-- TAB 1: RIWAYAT SETORAN --}}
    <div x-show="tab === 'setoran'">
        <form method="GET" class="bg-white rounded-xl p-4 shadow-sm flex gap-3 mb-5 text-xs items-center">
            <input name="q" value="{{ request('q') }}" placeholder="Cari No. Transaksi..." class="flex-1 border rounded-lg px-3 py-2">
            <input type="date" name="tanggal" value="{{ request('tanggal') }}" class="border rounded-lg px-3 py-2">
            <button class="bg-brand text-white rounded-lg px-4 py-2 font-semibold">Filter</button>
        </form>

        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <table class="w-full text-xs">
                <thead class="bg-gray-50 text-gray-500 uppercase">
                    <tr>
                        <th class="text-left p-3 pl-5">No. Transaksi</th>
                        <th class="text-left p-3">Tanggal</th>
                        <th class="text-left p-3">Petugas</th>
                        <th class="text-right p-3">Total Berat</th>
                        <th class="text-right p-3">Total Nominal</th>
                        <th class="p-3">Status</th>
                        <th class="p-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transactions as $t)
                        <tr class="border-t hover:bg-gray-50">
                            <td class="p-3 pl-5 font-mono font-bold">{{ $t->no_transaksi }}</td>
                            <td class="p-3">{{ $t->tanggal->format('d/m/Y H:i') }}</td>
                            <td class="p-3">{{ $t->user->name }}</td>
                            <td class="p-3 text-right">{{ number_format($t->total_berat, 1, ',', '.') }} kg</td>
                            <td class="p-3 text-right font-semibold text-brand-dark">+ Rp {{ number_format($t->total_nominal, 0, ',', '.') }}</td>
                            <td class="p-3 text-center">
                                <span class="rounded-full px-2.5 py-0.5 text-[10px] font-semibold {{ $t->status == 'Selesai' ? 'bg-brand-light text-brand-dark' : 'bg-amber-100 text-amber-700' }}">
                                    {{ $t->status }}
                                </span>
                            </td>
                            <td class="p-3 text-center"><a href="{{ route('nasabah.riwayat.show', $t) }}" title="Lihat Struk">👁</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="p-8 text-center text-gray-400">Belum ada setoran.</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div class="flex items-center justify-between p-4 border-t text-xs">
                <span class="text-gray-500">Total {{ $transactions->total() }} transaksi</span>
                {{ $transactions->links() }}
            </div>
        </div>
    </div>

    {{-- TAB 2: RIWAYAT PENARIKAN SALDO --}}
    <div x-show="tab === 'penarikan'" x-cloak>
        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <table class="w-full text-xs">
                <thead class="bg-gray-50 text-gray-500 uppercase">
                    <tr>
                        <th class="text-left p-3 pl-5">No. Penarikan</th>
                        <th class="text-left p-3">Tanggal</th>
                        <th class="text-left p-3">Metode</th>
                        <th class="text-left p-3">Keterangan</th>
                        <th class="text-right p-3">Nominal</th>
                        <th class="p-3 pr-5">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($withdrawals as $w)
                        <tr class="border-t hover:bg-gray-50">
                            <td class="p-3 pl-5 font-mono font-bold">{{ $w->no_penarikan }}</td>
                            <td class="p-3">{{ $w->tanggal->format('d/m/Y H:i') }}</td>
                            <td class="p-3">{{ $w->metode }}</td>
                            <td class="p-3 text-gray-500">{{ $w->keterangan ?? '-' }}</td>
                            <td class="p-3 text-right font-semibold {{ $w->status === 'Ditolak' ? 'text-gray-400 line-through' : 'text-red-600' }}">
                                - Rp {{ number_format($w->nominal, 0, ',', '.') }}
                            </td>
                            <td class="p-3 pr-5 text-center">
                                <span class="rounded-full px-2.5 py-0.5 text-[10px] font-semibold
                                    {{ $w->status === 'Disetujui' ? 'bg-green-100 text-green-700' : ($w->status === 'Pending' ? 'bg-amber-100 text-amber-700' : 'bg-red-100 text-red-700') }}">
                                    {{ $w->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="p-8 text-center text-gray-400">Belum ada riwayat penarikan saldo.</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div class="flex items-center justify-between p-4 border-t text-xs">
                <span class="text-gray-500">Total {{ $withdrawals->total() }} penarikan</span>
                {{ $withdrawals->links() }}
            </div>
        </div>
    </div>
</div>
@endsection