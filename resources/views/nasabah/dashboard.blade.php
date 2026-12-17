@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<div x-data="{ openTarik: false }">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
        <p class="text-gray-500 text-xs">Halo, <b>{{ $c->nama }}</b> ({{ $c->kode }}). Berikut ringkasan tabungan sampah Anda.</p>
        <button type="button" @click="openTarik = true" {{ $stats['saldo_tersedia'] < 5000 ? 'disabled' : '' }}
                class="bg-brand hover:bg-brand-dark disabled:bg-gray-300 disabled:cursor-not-allowed text-white font-semibold px-4 py-2 rounded-lg text-xs transition shadow-sm">
            💸 Ajukan Tarik Saldo
        </button>
    </div>

    {{-- Kartu Ringkasan Utama --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-5">
        <div class="bg-brand-dark text-white rounded-xl p-4 shadow-sm">
            <div class="text-xs text-white/80">Sisa Saldo Aktif</div>
            <div class="text-xl font-bold mt-2">Rp {{ number_format($stats['saldo'], 0, ',', '.') }}</div>
            @if ($stats['pending_tarik'] > 0)
                <div class="text-[11px] text-amber-200 mt-1">Pending ditarik: Rp {{ number_format($stats['pending_tarik'], 0, ',', '.') }}</div>
            @endif
        </div>
        <div class="bg-white rounded-xl p-4 shadow-sm">
            <div class="text-xs text-gray-500">Total Sudah Ditarik</div>
            <div class="text-xl font-bold text-red-600 mt-2">Rp {{ number_format($stats['total_tarik'], 0, ',', '.') }}</div>
        </div>
        <div class="bg-white rounded-xl p-4 shadow-sm">
            <div class="text-xs text-gray-500">Total Nilai Setoran</div>
            <div class="text-xl font-bold mt-2">Rp {{ number_format($stats['nominal'], 0, ',', '.') }}</div>
            <div class="text-[11px] text-gray-400 mt-1">{{ $stats['setoran'] }} kali setor ({{ number_format($stats['berat'], 1, ',', '.') }} kg)</div>
        </div>
        <div class="bg-white rounded-xl p-4 shadow-sm">
            <div class="text-xs text-gray-500">Setoran Bulan Ini</div>
            <div class="text-xl font-bold text-brand-dark mt-2">Rp {{ number_format($stats['bulanIni'], 0, ',', '.') }}</div>
        </div>
    </div>

    {{-- Grafik --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mb-5">
        <div class="lg:col-span-2 bg-white rounded-xl p-5 shadow-sm">
            <h3 class="font-bold text-xs mb-3">Berat setoran 6 bulan terakhir (kg)</h3>
            <div class="h-64"><canvas id="line"></canvas></div>
        </div>
        <div class="bg-white rounded-xl p-5 shadow-sm">
            <h3 class="font-bold text-xs mb-3">Komposisi jenis sampah</h3>
            <div class="h-64"><canvas id="donut"></canvas></div>
        </div>
    </div>

    {{-- Tabel Setoran & Penarikan Terbaru --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <div class="flex justify-between p-5">
                <h3 class="font-bold text-xs">Setoran terbaru</h3>
                <a href="{{ route('nasabah.riwayat') }}" class="text-brand-dark text-xs font-semibold">Lihat Semua</a>
            </div>
            <table class="w-full text-xs">
                <thead class="bg-gray-50 text-gray-500">
                    <tr>
                        <th class="text-left p-3 pl-5">No. Transaksi</th>
                        <th class="text-left p-3">Tanggal</th>
                        <th class="text-right p-3">Berat</th>
                        <th class="text-right p-3 pr-5">Nominal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($latest as $t)
                        <tr class="border-t">
                            <td class="p-3 pl-5 font-mono"><a class="hover:underline" href="{{ route('nasabah.riwayat.show', $t) }}">{{ $t->no_transaksi }}</a></td>
                            <td class="p-3 text-gray-500">{{ $t->tanggal->format('d/m/Y') }}</td>
                            <td class="p-3 text-right">{{ number_format($t->total_berat, 1, ',', '.') }} kg</td>
                            <td class="p-3 pr-5 text-right font-semibold text-brand-dark">+ Rp {{ number_format($t->total_nominal, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="p-6 text-center text-gray-400">Belum ada setoran.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <div class="flex justify-between p-5">
                <h3 class="font-bold text-xs">Riwayat Penarikan Saldo</h3>
                <span class="text-[11px] text-gray-400">5 terakhir</span>
            </div>
            <table class="w-full text-xs">
                <thead class="bg-gray-50 text-gray-500">
                    <tr>
                        <th class="text-left p-3 pl-5">No. Penarikan</th>
                        <th class="text-left p-3">Metode</th>
                        <th class="text-center p-3">Status</th>
                        <th class="text-right p-3 pr-5">Nominal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($withdrawals as $w)
                        <tr class="border-t">
                            <td class="p-3 pl-5">
                                <div class="font-mono">{{ $w->no_penarikan }}</div>
                                <div class="text-[11px] text-gray-400">{{ $w->tanggal->format('d/m/Y H:i') }}</div>
                            </td>
                            <td class="p-3">{{ $w->metode }}</td>
                            <td class="p-3 text-center">
                                <span class="px-2 py-0.5 rounded-full text-[11px] font-medium
                                    {{ $w->status === 'Disetujui' ? 'bg-green-100 text-green-700' : ($w->status === 'Pending' ? 'bg-amber-100 text-amber-700' : 'bg-red-100 text-red-700') }}">
                                    {{ $w->status }}
                                </span>
                            </td>
                            <td class="p-3 pr-5 text-right font-semibold {{ $w->status === 'Ditolak' ? 'text-gray-400 line-through' : 'text-red-600' }}">
                                - Rp {{ number_format($w->nominal, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="p-6 text-center text-gray-400">Belum ada riwayat penarikan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Modal Pengajuan Tarik Saldo oleh Nasabah --}}
    <div x-show="openTarik" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
        <div @click.outside="openTarik = false" class="bg-white rounded-xl shadow-lg max-w-md w-full p-6">
            <div class="flex items-center justify-between pb-3 mb-4 border-b">
                <h3 class="font-bold text-sm">Ajukan Penarikan Saldo</h3>
                <button type="button" @click="openTarik = false" class="text-gray-400 hover:text-gray-600">✕</button>
            </div>

            <div class="rounded-lg bg-brand-light px-3.5 py-2.5 flex items-center justify-between mb-4">
                <span class="text-xs text-gray-700">Saldo Dapat Ditarik:</span>
                <span class="font-bold text-sm text-brand-dark">Rp {{ number_format($stats['saldo_tersedia'], 0, ',', '.') }}</span>
            </div>

            <form method="POST" action="{{ route('nasabah.tarik') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Nominal Penarikan (Rp)</label>
                    <input type="number" name="nominal" min="5000" max="{{ $stats['saldo_tersedia'] }}" step="500" required
                           placeholder="Minimal Rp 5.000"
                           class="w-full rounded-lg border border-gray-300 px-3 py-2 text-xs focus:border-brand focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Metode Pencairan</label>
                    <select name="metode" required class="w-full rounded-lg border border-gray-300 px-3 py-2 text-xs focus:border-brand focus:outline-none">
                        <option value="Tunai">Tunai (Ambil di Pos Bank Sampah)</option>
                        <option value="Transfer">Transfer Bank / E-Wallet</option>
                        <option value="Sembako">Tukar Sembako</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Catatan / No. Rekening / E-Wallet (Opsional)</label>
                    <input type="text" name="keterangan" placeholder="Misal: DANA 0812xxx / Ambil hari Minggu"
                           class="w-full rounded-lg border border-gray-300 px-3 py-2 text-xs focus:border-brand focus:outline-none">
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="openTarik = false" class="px-4 py-2 rounded-lg border text-xs font-medium hover:bg-gray-50">Batal</button>
                    <button type="submit" class="bg-brand hover:bg-brand-dark text-white px-4 py-2 rounded-lg text-xs font-semibold">Kirim Pengajuan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
new Chart(document.getElementById('line'), { type: 'line',
    data: { labels: @json($labels), datasets: [{ data: @json($values), borderColor: '#1f8a5f', backgroundColor: 'rgba(31,138,95,.12)', fill: true, tension: .4 }] },
    options: { maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } } });
@php $k = $komposisi; $tot = max($k->sum(), 1); @endphp
new Chart(document.getElementById('donut'), { type: 'doughnut',
    data: { labels: @json($k->keys()->map(fn($n) => $n . ' ' . round($k[$n] / $tot * 100) . '%')->values()),
            datasets: [{ data: @json($k->values()), backgroundColor: ['#00a86b', '#0284c7', '#eab308', '#9ca3af'], borderWidth: 0 }] },
    options: { maintainAspectRatio: false, cutout: '70%', plugins: { legend: { position: 'right', labels: { boxWidth: 8, font: { size: 10 } } } } } });
</script>
@endpush