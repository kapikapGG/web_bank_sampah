@extends('layouts.app')
@section('title', 'Penarikan Saldo Nasabah')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    {{-- Form Pencairan Langsung oleh Petugas --}}
    <div class="bg-white rounded-xl shadow-sm p-6 h-fit"
         x-data="{
            selectedSaldo: 0,
            nominal: '{{ old('nominal') }}',
            customers: {{ $customers->map(fn($c) => ['id' => $c->id, 'saldo' => $c->saldo])->values()->toJson() }},
            updateSaldo(id) {
                const found = this.customers.find(c => c.id == id);
                this.selectedSaldo = found ? found.saldo : 0;
            },
            tarikSemua() {
                if (this.selectedSaldo > 0) this.nominal = this.selectedSaldo;
            }
         }"
         x-init="updateSaldo('{{ old('customer_id') }}')">
        <h2 class="font-bold text-sm mb-4 pb-3 border-b">Input Penarikan Langsung</h2>

        <form method="POST" action="{{ route('withdrawals.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Pilih Nasabah</label>
                <select name="customer_id" required @change="updateSaldo($event.target.value)"
                        class="w-full rounded-lg border border-gray-300 px-3 py-2 text-xs focus:border-brand focus:outline-none">
                    <option value="">-- Pilih Nasabah (Saldo > Rp 0) --</option>
                    @foreach ($customers as $c)
                        <option value="{{ $c->id }}" {{ old('customer_id') == $c->id ? 'selected' : '' }}>
                            {{ $c->kode }} - {{ $c->nama }} (Rp {{ number_format($c->saldo, 0, ',', '.') }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div x-show="selectedSaldo > 0" x-cloak class="rounded-lg bg-brand-light px-3.5 py-2.5 flex items-center justify-between">
                <span class="text-xs text-gray-700">Saldo Tersedia:</span>
                <span class="font-bold text-sm text-brand-dark" x-text="'Rp ' + Number(selectedSaldo).toLocaleString('id-ID')"></span>
            </div>

            <div>
                <div class="flex items-center justify-between mb-1">
                    <label class="block text-xs font-medium text-gray-600">Nominal Penarikan (Rp)</label>
                    <button type="button" x-show="selectedSaldo > 0" @click="tarikSemua()"
                            class="text-[11px] font-semibold text-brand hover:underline">
                        Tarik Semua
                    </button>
                </div>
                <input type="number" name="nominal" x-model="nominal" min="1000" step="500" required placeholder="Contoh: 50000"
                       class="w-full rounded-lg border border-gray-300 px-3 py-2 text-xs focus:border-brand focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Metode Pencairan</label>
                <select name="metode" required class="w-full rounded-lg border border-gray-300 px-3 py-2 text-xs focus:border-brand focus:outline-none">
                    <option value="Tunai" {{ old('metode') == 'Tunai' ? 'selected' : '' }}>Tunai (Uang Cash)</option>
                    <option value="Transfer" {{ old('metode') == 'Transfer' ? 'selected' : '' }}>Transfer Bank / E-Wallet</option>
                    <option value="Sembako" {{ old('metode') == 'Sembako' ? 'selected' : '' }}>Tukar Sembako</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Keterangan (Opsional)</label>
                <input type="text" name="keterangan" value="{{ old('keterangan') }}" placeholder="Misal: Diterima langsung / Beras 5kg"
                       class="w-full rounded-lg border border-gray-300 px-3 py-2 text-xs focus:border-brand focus:outline-none">
            </div>

            <button type="submit" class="w-full bg-brand hover:bg-brand-dark text-white font-semibold py-2.5 rounded-lg text-xs transition">
                Proses Penarikan Saldo
            </button>
        </form>
    </div>

    {{-- Tabel Riwayat & Persetujuan Pengajuan Penarikan --}}
    <div class="lg:col-span-2 bg-white rounded-xl shadow-sm p-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4 pb-3 border-b">
            <h2 class="font-bold text-sm">Daftar Pengajuan & Riwayat Penarikan</h2>
            <form method="GET" class="flex gap-2">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari no. penarikan / nasabah..."
                       class="rounded-lg border border-gray-300 px-3 py-1.5 text-xs focus:border-brand focus:outline-none">
                <button class="bg-gray-800 text-white px-3 py-1.5 rounded-lg text-xs font-medium hover:bg-gray-700">Cari</button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b text-[11px] uppercase text-gray-500">
                        <th class="py-2.5 px-2">No. & Tanggal</th>
                        <th class="py-2.5 px-2">Nasabah</th>
                        <th class="py-2.5 px-2">Metode</th>
                        <th class="py-2.5 px-2 text-right">Nominal</th>
                        <th class="py-2.5 px-2 text-center">Status / Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y text-xs">
                    @forelse ($withdrawals as $w)
                        <tr class="hover:bg-gray-50 {{ $w->status === 'Pending' ? 'bg-amber-50/40' : '' }}">
                            <td class="py-2.5 px-2">
                                <div class="font-mono font-semibold text-gray-700">{{ $w->no_penarikan }}</div>
                                <div class="text-[11px] text-gray-400">{{ $w->tanggal->format('d/m/Y H:i') }}</div>
                            </td>
                            <td class="py-2.5 px-2 font-medium">
                                {{ $w->customer->nama }}
                                @if ($w->keterangan)
                                    <div class="text-[11px] text-gray-400">{{ $w->keterangan }}</div>
                                @endif
                            </td>
                            <td class="py-2.5 px-2">{{ $w->metode }}</td>
                            <td class="py-2.5 px-2 text-right font-semibold {{ $w->status === 'Ditolak' ? 'text-gray-400 line-through' : 'text-red-600' }}">
                                Rp {{ number_format($w->nominal, 0, ',', '.') }}
                            </td>
                            <td class="py-2.5 px-2 text-center">
                                @if ($w->status === 'Pending')
                                    <div class="inline-flex items-center gap-1">
                                        <form method="POST" action="{{ route('withdrawals.approve', $w) }}">
                                            @csrf
                                            <button class="bg-brand hover:bg-brand-dark text-white px-2.5 py-1 rounded text-[11px] font-semibold">Setujui</button>
                                        </form>
                                        <form method="POST" action="{{ route('withdrawals.reject', $w) }}">
                                            @csrf
                                            <button class="bg-red-100 hover:bg-red-200 text-red-700 px-2.5 py-1 rounded text-[11px] font-semibold">Tolak</button>
                                        </form>
                                    </div>
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-[11px] font-medium
                                        {{ $w->status === 'Disetujui' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                        {{ $w->status }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-gray-400">Belum ada data penarikan saldo.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $withdrawals->links() }}
        </div>
    </div>
</div>
@endsection