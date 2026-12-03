@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<p class="text-gray-500 text-xs mb-5">Halo, <b>{{ $c->nama }}</b> ({{ $c->kode }}). Berikut ringkasan setoran sampah Anda.</p>
<div class="grid grid-cols-4 gap-5 mb-5">
    @foreach ([['Total setoran', $stats['setoran'] . ' kali'], ['Total berat', number_format($stats['berat'], 1, ',', '.') . ' kg'],
               ['Total nilai setoran', 'Rp ' . number_format($stats['nominal'], 0, ',', '.')], ['Setoran bulan ini', 'Rp ' . number_format($stats['bulanIni'], 0, ',', '.')]] as [$l, $v])
        <div class="bg-white rounded-xl p-4 shadow-sm"><div class="text-xs text-gray-500">{{ $l }}</div><div class="text-xl font-bold mt-2">{{ $v }}</div></div>
    @endforeach
</div>
<div class="grid grid-cols-3 gap-5 mb-5">
    <div class="col-span-2 bg-white rounded-xl p-5 shadow-sm"><h3 class="font-bold text-xs mb-3">Berat setoran 6 bulan terakhir (kg)</h3><div class="h-64"><canvas id="line"></canvas></div></div>
    <div class="bg-white rounded-xl p-5 shadow-sm"><h3 class="font-bold text-xs mb-3">Komposisi jenis sampah</h3><div class="h-64"><canvas id="donut"></canvas></div></div>
</div>
<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <div class="flex justify-between p-5"><h3 class="font-bold text-xs">Setoran terbaru</h3><a href="{{ route('nasabah.riwayat') }}" class="text-brand-dark text-xs font-semibold">Lihat Semua</a></div>
    <table class="w-full text-xs"><thead class="bg-gray-50 text-gray-500"><tr><th class="text-left p-3 pl-5">No. Transaksi</th><th class="text-left p-3">Tanggal</th><th class="text-left p-3">Petugas</th><th class="text-right p-3">Berat</th><th class="text-right p-3 pr-5">Nominal</th></tr></thead>
    <tbody>@forelse ($latest as $t)
        <tr class="border-t"><td class="p-3 pl-5 font-mono"><a class="hover:underline" href="{{ route('nasabah.riwayat.show', $t) }}">{{ $t->no_transaksi }}</a></td><td class="p-3">{{ $t->tanggal->format('d/m/Y H:i') }}</td>
            <td class="p-3 text-gray-500">{{ $t->user->name }}</td><td class="p-3 text-right">{{ number_format($t->total_berat, 1, ',', '.') }} kg</td>
            <td class="p-3 pr-5 text-right font-semibold text-brand-dark">Rp {{ number_format($t->total_nominal, 0, ',', '.') }}</td></tr>
    @empty<tr><td colspan="5" class="p-6 text-center text-gray-400">Belum ada setoran.</td></tr>@endforelse</tbody></table>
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
